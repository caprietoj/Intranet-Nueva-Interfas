<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    private const CALENDAR_SCOPE = 'https://www.googleapis.com/auth/calendar.events';

    /**
     * Redirige al usuario a la página de autenticación de Google
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Solicita autorización de Google Calendar para el usuario autenticado.
     */
    public function redirectToCalendar(\Illuminate\Http\Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $redirectTo = session('google_calendar_redirect') ?: (url()->previous() ?: route('events.create'));

        if ($request->filled('event')) {
            session(['pending_google_calendar_event_id' => (int) $request->input('event')]);
            $redirectTo = route('events.show', $request->input('event'));
        }

        session([
            'google_calendar_connect' => Auth::id(),
            'google_calendar_redirect' => $redirectTo,
        ]);

        return Socialite::driver('google')
            ->scopes([self::CALENDAR_SCOPE])
            ->with([
                'access_type' => 'offline',
                'prompt' => 'consent',
            ])
            ->redirect();
    }

    /**
     * Maneja el callback de Google después de la autenticación
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Flujo para conectar Google Calendar de un usuario ya autenticado
            if (session('google_calendar_connect') && Auth::check()) {
                $user = Auth::user();
                $this->storeGoogleCalendarToken($user, $googleUser);

                // Guardar también como cuenta institucional si es administrador
                if ($user->hasAnyRole(['admin', 'Admin']) || $user->email === 'jefesistemas@tvs.edu.co') {
                    app(\App\Services\GoogleCalendarService::class)->saveCentralTokenFromUser(
                        $user,
                        $googleUser->token,
                        $googleUser->refreshToken ?: $user->google_refresh_token,
                        (int) ($googleUser->expiresIn ?? 3600)
                    );
                }

                $redirectTo = session()->pull('google_calendar_redirect', route('events.create'));
                session()->forget('google_calendar_connect');

                $pendingEventId = session()->pull('pending_google_calendar_event_id');
                if ($pendingEventId) {
                    $pendingEvent = \App\Models\Event::find($pendingEventId);
                    if ($pendingEvent) {
                        $result = app(\App\Services\GoogleCalendarService::class)
                            ->createInstitutionalEventForUser($user, $pendingEvent);

                        if ($result['success'] ?? false) {
                            return redirect($redirectTo)->with('swal', [
                                'icon' => 'success',
                                'title' => 'Evento creado y sincronizado',
                                'text' => 'El evento fue agregado a tu calendario de Google y se enviaron las invitaciones a los servicios requeridos.',
                            ]);
                        }

                        return redirect($redirectTo)->with('swal', [
                            'icon' => 'warning',
                            'title' => 'Calendario conectado, pero el evento no se sincronizó',
                            'text' => 'Google Calendar: ' . ($result['error'] ?? 'Error desconocido.'),
                        ]);
                    }
                }

                return redirect($redirectTo)
                    ->with('success', 'Calendario de Google conectado correctamente. Los eventos se agregarán automáticamente.');
            }

            // Buscar usuario por google_id
            $user = User::where('google_id', $googleUser->getId())->first();

            // Si no existe, buscar por email
            if (!$user) {
                $user = User::where('email', $googleUser->getEmail())->first();

                // Si existe usuario con ese email, vincular google_id
                if ($user) {
                    $user->google_id = $googleUser->getId();
                    $user->save();
                } else {
                    // Crear nuevo usuario
                    $user = User::create([
                        'name' => $googleUser->getName(),
                        'email' => $googleUser->getEmail(),
                        'google_id' => $googleUser->getId(),
                        'password' => Hash::make(Str::random(32)), // Password aleatorio
                        'email_verified_at' => now(),
                    ]);
                }
            }

            // Autenticar al usuario
            Auth::login($user, true);

            return redirect()->intended('/home');

        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Error al autenticar con Google: ' . $e->getMessage());
        }
    }

    private function storeGoogleCalendarToken(User $user, $googleUser): void
    {
        $user->forceFill([
            'google_id' => $user->google_id ?: $googleUser->getId(),
            'google_access_token' => $googleUser->token,
            'google_refresh_token' => $googleUser->refreshToken ?: $user->google_refresh_token,
            'google_token_expires_at' => now()->addSeconds((int) ($googleUser->expiresIn ?? 3600)),
        ])->save();
    }
}
