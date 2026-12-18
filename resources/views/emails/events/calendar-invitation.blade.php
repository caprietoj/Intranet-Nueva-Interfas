@component('mail::message')
# Invitación de calendario

Se ha programado el siguiente evento institucional:

**Evento:** {{ $event->event_name }}  
**Consecutivo:** {{ $event->consecutive }}  
**Fecha:** {{ $event->service_date?->format('d/m/Y') }}  
**Hora:** {{ $event->event_time }} - {{ $event->end_time }}  
**Lugar:** {{ $event->location }}  
**Responsable:** {{ $event->responsible }}

Adjuntamos la invitación de calendario para agregar el evento a tu Google Calendar.

@component('mail::button', ['url' => route('events.show', $event)])
Ver Detalles del Evento
@endcomponent

Gracias,<br>
{{ config('app.name') }}
@endcomponent
