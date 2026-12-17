<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PresupuestoAutologinController extends Controller
{
    public function redirect()
    {
        $user = Auth::user();
        $presupuestoUrl = rtrim((string) config('app.presupuesto_url'), '/');
        $secret = (string) config('app.presupuesto_api_secret');

        if (!$user || $presupuestoUrl === '') {
            return redirect()->away($presupuestoUrl . '/login');
        }

        try {
            $response = Http::acceptJson()
                ->timeout(10)
                ->post($presupuestoUrl . '/api/autologin/generate-token', [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'user_name' => $user->name,
                    'secret' => $secret,
                ]);

            $data = $response->json();

            if ($response->successful() && ($data['success'] ?? false) && !empty($data['url'])) {
                return redirect()->away($data['url']);
            }

            Log::warning('Presupuesto autologin rechazado', [
                'user_id' => $user->id,
                'status' => $response->status(),
                'response' => $data,
            ]);
        } catch (\Throwable $e) {
            Log::error('Presupuesto autologin error: ' . $e->getMessage(), [
                'user_id' => $user->id,
            ]);
        }

        return redirect()->away($presupuestoUrl . '/login');
    }
}
