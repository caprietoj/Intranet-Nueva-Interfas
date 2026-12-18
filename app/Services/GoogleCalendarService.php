<?php

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;
use Google\Service\Calendar\EventAttendee;
use App\Models\Event as InstitutionalEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GoogleCalendarService
{
    private $client;
    private $calendar;
    private $calendarId;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setApplicationName(config('google.calendar.application_name'));
        
        // Configurar las credenciales según el método disponible
        if (config('google.oauth.client_id')) {
            // Usar OAuth 2.0
            $this->client->setClientId(config('google.oauth.client_id'));
            $this->client->setClientSecret(config('google.oauth.client_secret'));
            $this->client->setRedirectUri(config('google.oauth.redirect_uri'));
            $this->client->setScopes(config('google.oauth.scopes'));
        } else {
            // Usar Service Account (archivo de credenciales)
            $credentialsPath = config('google.calendar.credentials_path');
            if (file_exists($credentialsPath)) {
                $this->client->setAuthConfig($credentialsPath);
                $this->client->setScopes(config('google.oauth.scopes'));
            }
        }

        $this->calendar = new Calendar($this->client);
        $this->calendarId = config('google.calendar.calendar_id');
    }

    /**
     * Crear un evento de sesión de retroalimentación en Google Calendar
     */
    public function createFeedbackSession($data)
    {
        try {
            $event = new Event([
                'summary' => $data['title'],
                'description' => $data['description'],
                'location' => $data['location'] ?? '',
                'start' => new EventDateTime([
                    'dateTime' => $data['start_datetime']->format('c'),
                    'timeZone' => config('google.calendar.time_zone'),
                ]),
                'end' => new EventDateTime([
                    'dateTime' => $data['end_datetime']->format('c'),
                    'timeZone' => config('google.calendar.time_zone'),
                ]),
                'attendees' => $this->formatAttendees($data['attendees'] ?? []),
                'reminders' => [
                    'useDefault' => false,
                    'overrides' => [
                        ['method' => 'email', 'minutes' => 24 * 60], // 24 horas antes
                        ['method' => 'popup', 'minutes' => 30], // 30 minutos antes
                    ],
                ],
                'visibility' => 'private',
                'status' => 'confirmed'
            ]);

            $createdEvent = $this->calendar->events->insert($this->calendarId, $event);
            
            Log::info('Evento de retroalimentación creado en Google Calendar', [
                'event_id' => $createdEvent->getId(),
                'title' => $data['title'],
                'datetime' => $data['start_datetime']->format('Y-m-d H:i:s')
            ]);

            return [
                'success' => true,
                'event_id' => $createdEvent->getId(),
                'html_link' => $createdEvent->getHtmlLink(),
                'event' => $createdEvent
            ];
            
        } catch (\Exception $e) {
            Log::error('Error creando evento en Google Calendar', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Actualizar un evento existente
     */
    public function updateEvent($eventId, $data)
    {
        try {
            $event = $this->calendar->events->get($this->calendarId, $eventId);
            
            if (isset($data['title'])) {
                $event->setSummary($data['title']);
            }
            
            if (isset($data['description'])) {
                $event->setDescription($data['description']);
            }
            
            if (isset($data['start_datetime'])) {
                $event->setStart(new EventDateTime([
                    'dateTime' => $data['start_datetime']->format('c'),
                    'timeZone' => config('google.calendar.time_zone'),
                ]));
            }
            
            if (isset($data['end_datetime'])) {
                $event->setEnd(new EventDateTime([
                    'dateTime' => $data['end_datetime']->format('c'),
                    'timeZone' => config('google.calendar.time_zone'),
                ]));
            }

            $updatedEvent = $this->calendar->events->update($this->calendarId, $eventId, $event);
            
            return [
                'success' => true,
                'event' => $updatedEvent
            ];
            
        } catch (\Exception $e) {
            Log::error('Error actualizando evento en Google Calendar', [
                'event_id' => $eventId,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Eliminar un evento
     */
    public function deleteEvent($eventId)
    {
        try {
            $this->calendar->events->delete($this->calendarId, $eventId);
            
            return ['success' => true];
            
        } catch (\Exception $e) {
            Log::error('Error eliminando evento en Google Calendar', [
                'event_id' => $eventId,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Formatear asistentes para Google Calendar
     */
    private function formatAttendees($attendees)
    {
        $formattedAttendees = [];
        
        foreach ($attendees as $attendee) {
            $formattedAttendees[] = [
                'email' => $attendee['email'],
                'displayName' => $attendee['name'] ?? $attendee['email'],
                'responseStatus' => 'needsAction'
            ];
        }
        
        return $formattedAttendees;
    }

    /**
     * Verificar si el servicio está configurado correctamente
     */
    public function isConfigured()
    {
        try {
            // Verificar si tenemos las credenciales necesarias
            if (config('google.oauth.client_id')) {
                return !empty(config('google.oauth.client_id')) && 
                       !empty(config('google.oauth.client_secret'));
            } else {
                $credentialsPath = config('google.calendar.credentials_path');
                return file_exists($credentialsPath);
            }
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Obtener la URL de autorización OAuth (si se usa OAuth)
     */
    public function getAuthUrl()
    {
        if (!config('google.oauth.client_id')) {
            return null;
        }
        
        return $this->client->createAuthUrl();
    }

    /**
     * Configurar token de acceso
     */
    public function setAccessToken($token)
    {
        $this->client->setAccessToken($token);
    }
    /**
     * Crea el evento institucional en Google Calendar:
     * 1. Si el creador conectó su calendario, lo crea en su calendario.
     * 2. Si no, usa la cuenta institucional conectada (token central).
     * 3. Agrega como invitados a los correos de los servicios requeridos y,
     *    cuando se usa la cuenta institucional, también al creador.
     */
    public function createInstitutionalEventForUser(User $user, InstitutionalEvent $event): array
    {
        try {
            if (empty(config('google.oauth.client_id')) || empty(config('google.oauth.client_secret'))) {
                return ['success' => false, 'error' => 'La integración con Google OAuth no está configurada.'];
            }

            $dates = $this->getInstitutionalEventDates($event);
            if (empty($dates)) {
                return ['success' => false, 'error' => 'El evento no tiene fechas de servicio válidas.'];
            }

            $timeZone = config('google.calendar.time_zone', 'America/Bogota');
            $startTime = $this->normalizeCalendarTime($event->getRawOriginal('event_time') ?: $event->event_time);
            $endTime = $this->normalizeCalendarTime($event->getRawOriginal('end_time') ?: $event->end_time);
            $location = $this->getInstitutionalEventLocation($event);
            $description = $this->buildInstitutionalEventDescription($event, $dates, $startTime, $endTime, $location);

            $client = null;
            $usingCentral = false;
            $accountLabel = $user->email;

            if ($user->hasGoogleCalendarConnected()) {
                try {
                    $client = $this->clientForUser($user);
                } catch (\Throwable $e) {
                    Log::warning('No se pudo usar el Google Calendar del creador, se intentará la cuenta institucional', [
                        'user_id' => $user->id,
                        'error' => $e->getMessage(),
                    ]);
                    $client = null;
                }
            }

            if (! $client) {
                $central = $this->getCentralTokenData();
                if ($central) {
                    try {
                        $client = $this->clientForCentralToken($central);
                        $usingCentral = true;
                        $accountLabel = $central['email'] ?? 'cuenta institucional';
                    } catch (\Throwable $e) {
                        Log::warning('No se pudo usar la cuenta institucional de Google Calendar', [
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            }

            if (! $client) {
                return [
                    'success' => false,
                    'error' => 'No hay una cuenta de Google Calendar disponible (ni del usuario ni institucional).',
                ];
            }

            $attendees = $this->buildInstitutionalEventAttendees($event, $user, $usingCentral);
            $calendarService = new Calendar($client);
            $createdIds = [];
            $errors = [];

            foreach ($dates as $date) {
                try {
                    $start = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $startTime, $timeZone);
                    $end = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $endTime, $timeZone);

                    if (! $start || ! $end) {
                        $errors[] = "Fecha u hora inválida para {$date}";
                        continue;
                    }

                    if ($end->lessThanOrEqualTo($start)) {
                        $end->addDay();
                    }

                    $googleEvent = new Event([
                        'summary' => $event->event_name,
                        'description' => $description,
                        'location' => $location,
                        'start' => new EventDateTime([
                            'dateTime' => $start->format('c'),
                            'timeZone' => $timeZone,
                        ]),
                        'end' => new EventDateTime([
                            'dateTime' => $end->format('c'),
                            'timeZone' => $timeZone,
                        ]),
                        'reminders' => [
                            'useDefault' => false,
                            'overrides' => [
                                ['method' => 'email', 'minutes' => 24 * 60],
                                ['method' => 'popup', 'minutes' => 30],
                            ],
                        ],
                        'status' => 'confirmed',
                    ]);

                    if (! empty($attendees)) {
                        $googleEvent->setAttendees($attendees);
                    }

                    $created = $calendarService->events->insert('primary', $googleEvent, [
                        'sendUpdates' => 'all',
                    ]);

                    $createdIds[] = $created->getId();
                } catch (\Throwable $e) {
                    $errors[] = "{$date}: " . $e->getMessage();
                    Log::error('Error creando fecha de evento institucional en Google Calendar', [
                        'event_id' => $event->id,
                        'date' => $date,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            if (empty($createdIds)) {
                return [
                    'success' => false,
                    'error' => $errors[0] ?? 'No se pudo crear el evento en Google Calendar.',
                    'errors' => $errors,
                ];
            }

            $event->forceFill([
                'google_event_ids' => $createdIds,
                'google_calendar_synced_at' => now(),
            ])->save();

            Log::info('Evento institucional agregado a Google Calendar', [
                'event_id' => $event->id,
                'account' => $accountLabel,
                'using_central' => $usingCentral,
                'google_event_ids' => $createdIds,
                'attendees' => array_map(fn ($a) => $a->getEmail(), $attendees),
            ]);

            return [
                'success' => true,
                'event_ids' => $createdIds,
                'errors' => $errors,
            ];
        } catch (\Throwable $e) {
            Log::error('Error agregando evento institucional a Google Calendar', [
                'event_id' => $event->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function hasCentralCalendar(): bool
    {
        return $this->getCentralTokenData() !== null;
    }

    public function getCentralTokenData(): ?array
    {
        $config = \App\Models\Configuration::where('key', 'google_calendar_central_token')->first();
        if (! $config || empty($config->value)) {
            return null;
        }

        $data = json_decode($config->value, true);
        if (! is_array($data) || (empty($data['refresh_token']) && empty($data['access_token']))) {
            return null;
        }

        return $data;
    }

    public function saveCentralTokenFromUser(User $user, string $accessToken, ?string $refreshToken, int $expiresIn = 3600): void
    {
        $existing = $this->getCentralTokenData() ?? [];

        \App\Models\Configuration::updateOrCreate(
            ['key' => 'google_calendar_central_token'],
            ['value' => json_encode([
                'access_token' => $accessToken,
                'refresh_token' => $refreshToken ?: ($existing['refresh_token'] ?? null),
                'expires_at' => now()->addSeconds($expiresIn)->toIso8601String(),
                'email' => $user->email,
                'connected_by' => $user->id,
            ])]
        );
    }

    private function saveCentralTokenData(array $data): void
    {
        \App\Models\Configuration::updateOrCreate(
            ['key' => 'google_calendar_central_token'],
            ['value' => json_encode($data)]
        );
    }

    private function clientForUser(User $user): Client
    {
        return $this->buildClientForToken([
            'access_token' => $user->google_access_token,
            'refresh_token' => $user->google_refresh_token,
            'expires_at' => $user->google_token_expires_at ? $user->google_token_expires_at->toIso8601String() : null,
        ], function (array $newToken) use ($user) {
            $user->forceFill([
                'google_access_token' => $newToken['access_token'] ?? $user->google_access_token,
                'google_refresh_token' => $newToken['refresh_token'] ?? $user->google_refresh_token,
                'google_token_expires_at' => now()->addSeconds((int) ($newToken['expires_in'] ?? 3600)),
            ])->save();
        });
    }

    private function clientForCentralToken(array $tokenData): Client
    {
        return $this->buildClientForToken($tokenData, function (array $newToken) use ($tokenData) {
            $tokenData['access_token'] = $newToken['access_token'] ?? ($tokenData['access_token'] ?? null);
            $tokenData['refresh_token'] = $newToken['refresh_token'] ?? ($tokenData['refresh_token'] ?? null);
            $tokenData['expires_at'] = now()->addSeconds((int) ($newToken['expires_in'] ?? 3600))->toIso8601String();
            $this->saveCentralTokenData($tokenData);
        });
    }

    private function buildClientForToken(array $tokenData, callable $onRefresh): Client
    {
        $client = new Client();
        $client->setClientId(config('google.oauth.client_id'));
        $client->setClientSecret(config('google.oauth.client_secret'));
        $client->setRedirectUri(config('google.oauth.redirect_uri'));
        $client->setScopes(['https://www.googleapis.com/auth/calendar.events']);

        $expiresAt = ! empty($tokenData['expires_at']) ? Carbon::parse($tokenData['expires_at']) : null;
        $expiresIn = $expiresAt ? max(0, now()->diffInSeconds($expiresAt, false)) : 0;

        $client->setAccessToken([
            'access_token' => $tokenData['access_token'] ?? null,
            'refresh_token' => $tokenData['refresh_token'] ?? null,
            'expires_in' => $expiresIn,
            'created' => time(),
        ]);

        if ($client->isAccessTokenExpired()) {
            if (empty($tokenData['refresh_token'])) {
                throw new \RuntimeException('El token de Google Calendar expiró y no hay refresh token disponible.');
            }

            $newToken = $client->fetchAccessTokenWithRefreshToken($tokenData['refresh_token']);

            if (isset($newToken['error'])) {
                throw new \RuntimeException('No se pudo renovar el acceso a Google Calendar: ' . ($newToken['error_description'] ?? $newToken['error']));
            }

            $client->setAccessToken($newToken);
            $onRefresh($newToken);
        }

        return $client;
    }

    /**
     * Envía invitaciones .ics por correo al creador y a los servicios requeridos
     * como respaldo cuando no hay tokens de Google Calendar disponibles.
     */
    public function sendInstitutionalInvitationsByEmail(InstitutionalEvent $event, ?User $creator = null): bool
    {
        try {
            $emails = $this->getInstitutionalServiceEmails($event);

            if ($creator && ! empty($creator->email) && filter_var($creator->email, FILTER_VALIDATE_EMAIL)) {
                $emails[strtolower($creator->email)] = $creator->email;
            } elseif ($event->user && ! empty($event->user->email) && filter_var($event->user->email, FILTER_VALIDATE_EMAIL)) {
                $emails[strtolower($event->user->email)] = $event->user->email;
            }

            if (empty($emails)) {
                return false;
            }

            $organizer = config('mail.from.address') ?: 'jefesistemas@tvs.edu.co';
            if (! filter_var($organizer, FILTER_VALIDATE_EMAIL)) {
                $organizer = 'jefesistemas@tvs.edu.co';
            }

            $ics = $this->buildIcsInvitation($event, array_values($emails), $organizer);
            $sent = 0;

            foreach (array_values($emails) as $email) {
                try {
                    \Illuminate\Support\Facades\Mail::to($email)
                        ->send(new \App\Mail\CalendarInvitation($event, $ics));
                    $sent++;
                } catch (\Throwable $e) {
                    Log::error('Error enviando invitación .ics de evento', [
                        'event_id' => $event->id,
                        'email' => $email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            Log::info('Invitaciones .ics enviadas para evento', [
                'event_id' => $event->id,
                'sent' => $sent,
                'emails' => array_values($emails),
            ]);

            return $sent > 0;
        } catch (\Throwable $e) {
            Log::error('Error enviando invitaciones .ics', [
                'event_id' => $event->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function getInstitutionalServiceEmails(InstitutionalEvent $event): array
    {
        $services = [
            'systems', 'purchases', 'maintenance', 'general_services',
            'communications', 'aldimark', 'metro_junior', 'nursing',
        ];

        $emails = [];

        foreach ($services as $service) {
            if ($event->{$service . '_required'}) {
                foreach (config("notifications.events.{$service}_emails", []) as $email) {
                    $email = trim((string) $email);
                    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $emails[strtolower($email)] = $email;
                    }
                }
            }
        }

        return $emails;
    }

    private function getInstitutionalEventDates(InstitutionalEvent $event): array
    {
        $dates = $event->service_dates;

        if (is_string($dates)) {
            $decoded = json_decode($dates, true);
            $dates = is_array($decoded) ? $decoded : [];
        }

        if (! is_array($dates) || empty($dates)) {
            $dates = $event->service_date ? [$event->service_date->format('Y-m-d')] : [];
        }

        $normalized = [];
        foreach ($dates as $date) {
            if ($date instanceof \DateTimeInterface) {
                $value = $date->format('Y-m-d');
            } else {
                $value = trim((string) $date);
            }

            if ($value !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                $normalized[$value] = $value;
            }
        }

        return array_values($normalized);
    }

    private function normalizeCalendarTime($value): string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('H:i:s');
        }

        $time = trim((string) $value);

        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            return $time . ':00';
        }

        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $time)) {
            return $time;
        }

        return '00:00:00';
    }

    private function getInstitutionalEventLocation(InstitutionalEvent $event): string
    {
        $locations = $event->locations;

        if (is_string($locations)) {
            $decoded = json_decode($locations, true);
            $locations = is_array($decoded) ? $decoded : [];
        }

        if (is_array($locations) && ! empty($locations)) {
            return implode(', ', array_filter($locations));
        }

        return (string) ($event->location ?? '');
    }

    private function buildInstitutionalEventAttendees(InstitutionalEvent $event, User $creator, bool $includeCreator = false): array
    {
        $emails = $this->getInstitutionalServiceEmails($event);

        if ($includeCreator && ! empty($creator->email) && filter_var($creator->email, FILTER_VALIDATE_EMAIL)) {
            $emails[strtolower($creator->email)] = $creator->email;
        }

        if (! $includeCreator && ! empty($creator->email)) {
            unset($emails[strtolower($creator->email)]);
        }

        return array_map(
            fn (string $email) => new EventAttendee(['email' => $email]),
            array_values($emails)
        );
    }

    private function buildInstitutionalEventDescription(
        InstitutionalEvent $event,
        array $dates,
        string $startTime,
        string $endTime,
        string $location
    ): string {
        $services = [
            'metro_junior' => 'Metro Junior',
            'aldimark' => 'Aldimark',
            'maintenance' => 'Mantenimiento',
            'general_services' => 'Servicios Generales',
            'systems' => 'Sistemas',
            'purchases' => 'Compras',
            'communications' => 'Comunicaciones',
            'nursing' => 'Enfermería',
        ];

        $requiredServices = [];
        foreach ($services as $field => $label) {
            if ($event->{$field . '_required'}) {
                $requiredServices[] = $label;
            }
        }

        $lines = [
            'Evento institucional: ' . $event->event_name,
            'Consecutivo: ' . $event->consecutive,
            'Sección: ' . $event->section,
            'Responsable: ' . $event->responsible,
            'Fecha(s): ' . implode(', ', $dates),
            'Horario: ' . substr($startTime, 0, 5) . ' - ' . substr($endTime, 0, 5),
            'Lugar: ' . $location,
            'Servicios requeridos: ' . (empty($requiredServices) ? 'Ninguno' : implode(', ', $requiredServices)),
        ];

        if ($event->cafam_parking) {
            $lines[] = 'Parqueadero CAFAM: Sí' . ($event->cafam_parking_details ? ' - ' . $event->cafam_parking_details : '');
        }

        $detailFields = [
            'route' => 'Ruta Metro Junior',
            'general_services_requirement' => 'Requerimiento Servicios Generales',
            'maintenance_requirement' => 'Requerimiento Mantenimiento',
            'systems_requirement' => 'Requerimiento Sistemas',
            'aldimark_requirement' => 'Requerimiento Aldimark',
            'communications_coverage' => 'Cobertura Comunicaciones',
            'nursing_requirement' => 'Requerimiento Enfermería',
        ];

        foreach ($detailFields as $field => $label) {
            if (! empty($event->{$field})) {
                $lines[] = $label . ': ' . $event->{$field};
            }
        }

        if ($event->id) {
            $lines[] = '';
            $lines[] = 'Ver evento: ' . route('events.show', $event);
        }

        return implode("\n", $lines);
    }

    private function buildIcsInvitation(InstitutionalEvent $event, array $attendeeEmails, string $organizerEmail): string
    {
        $timeZone = config('google.calendar.time_zone', 'America/Bogota');
        $dates = $this->getInstitutionalEventDates($event);
        $startTime = $this->normalizeCalendarTime($event->getRawOriginal('event_time') ?: $event->event_time);
        $endTime = $this->normalizeCalendarTime($event->getRawOriginal('end_time') ?: $event->end_time);
        $location = $this->getInstitutionalEventLocation($event);
        $description = $this->buildInstitutionalEventDescription($event, $dates, $startTime, $endTime, $location);
        $dtstamp = gmdate('Ymd\THis\Z');

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Intranet TVS//Eventos//ES',
            'CALSCALE:GREGORIAN',
            'METHOD:REQUEST',
            'BEGIN:VTIMEZONE',
            'TZID:' . $timeZone,
            'BEGIN:STANDARD',
            'DTSTART:19700101T000000',
            'TZOFFSETFROM:-0500',
            'TZOFFSETTO:-0500',
            'TZNAME:COT',
            'END:STANDARD',
            'END:VTIMEZONE',
        ];

        foreach ($dates as $date) {
            $start = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $startTime, $timeZone);
            $end = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $endTime, $timeZone);
            if (! $start || ! $end) {
                continue;
            }
            if ($end->lessThanOrEqualTo($start)) {
                $end->addDay();
            }

            $lines[] = 'BEGIN:VEVENT';
            $lines[] = 'UID:event-' . $event->id . '-' . $date . '@intranet.tvs.edu.co';
            $lines[] = 'DTSTAMP:' . $dtstamp;
            $lines[] = 'DTSTART;TZID=' . $timeZone . ':' . $start->format('Ymd\THis');
            $lines[] = 'DTEND;TZID=' . $timeZone . ':' . $end->format('Ymd\THis');
            $lines[] = 'SUMMARY:' . $this->icsEscape($event->event_name);
            $lines[] = 'DESCRIPTION:' . $this->icsEscape($description);
            $lines[] = 'LOCATION:' . $this->icsEscape($location);
            $lines[] = 'ORGANIZER;CN=Intranet TVS:mailto:' . $organizerEmail;
            foreach ($attendeeEmails as $email) {
                $lines[] = 'ATTENDEE;CN=' . $email . ';ROLE=REQ-PARTICIPANT;PARTSTAT=NEEDS-ACTION;RSVP=TRUE:mailto:' . $email;
            }
            $lines[] = 'STATUS:CONFIRMED';
            $lines[] = 'SEQUENCE:0';
            $lines[] = 'BEGIN:VALARM';
            $lines[] = 'TRIGGER:-PT30M';
            $lines[] = 'ACTION:DISPLAY';
            $lines[] = 'DESCRIPTION:Recordatorio de evento';
            $lines[] = 'END:VALARM';
            $lines[] = 'END:VEVENT';
        }

        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", $lines) . "\r\n";
    }

    private function icsEscape(string $text): string
    {
        $text = str_replace(['\\', ';', ','], ['\\\\', '\\;', '\\,'], $text);
        $text = str_replace(["\r\n", "\r", "\n"], '\\n', $text);
        return $text;
    }

}
