<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesión de Retroalimentación - The Victoria School</title>
    
    <!-- Microdatos estructurados para Gmail Events -->
    <script type="application/ld+json">
    {
        "@context": "http://schema.org",
        "@type": "Event",
        "name": "Sesión de Retroalimentación - {{ $employee->name }}",
        "startDate": "{{ $feedbackSession->scheduled_datetime->toISOString() }}",
        "endDate": "{{ $feedbackSession->scheduled_datetime->copy()->addMinutes(60)->toISOString() }}",
        "location": {
            "@type": "Place",
            "name": "{{ $feedbackSession->location ?: 'Por definir' }}"
        },
        "description": "Sesión de retroalimentación programada",
        "organizer": {
            "@type": "Person",
            "name": "{{ $supervisor->name }}",
            "email": "{{ $supervisor->email }}"
        },
        "attendee": [
            {
                "@type": "Person",
                "name": "{{ $employee->name }}",
                "email": "{{ $employee->email }}"
            },
            {
                "@type": "Person",
                "name": "{{ $supervisor->name }}",
                "email": "{{ $supervisor->email }}"
            }
        ]
    }
    </script>
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #233E6C;
            margin: 0;
            padding: 0;
            background-color: #FAFAFA;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(35, 62, 108, 0.1);
            overflow: hidden;
        }
        .email-header {
            background-color: #233E6C;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .email-body {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 25px;
            color: #233E6C;
        }
        .message-content {
            font-size: 15px;
            line-height: 1.6;
            color: #4a5568;
            margin-bottom: 30px;
        }
        .event-details {
            background-color: #f8fafc;
            border-left: 4px solid #233E6C;
            padding: 25px;
            margin: 25px 0;
            border-radius: 6px;
        }
        .event-details h3 {
            margin: 0 0 20px 0;
            color: #233E6C;
            font-size: 18px;
            font-weight: 600;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .detail-label {
            font-weight: 600;
            color: #233E6C;
            flex-shrink: 0;
            width: 120px;
        }
        .detail-value {
            color: #4a5568;
            text-align: right;
            flex-grow: 1;
        }
        .instructions {
            background-color: #eff6ff;
            padding: 20px;
            border-radius: 6px;
            margin: 25px 0;
            border: 1px solid #bfdbfe;
        }
        .instructions h4 {
            margin: 0 0 10px 0;
            color: #233E6C;
            font-size: 16px;
        }
        .instructions p {
            margin: 0;
            color: #4a5568;
            font-size: 14px;
        }
        .email-footer {
            background-color: #f8fafc;
            padding: 25px 30px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }
        .footer-text {
            color: #718096;
            font-size: 13px;
            margin: 0;
        }
        .calendar-button {
            display: inline-block;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            margin: 5px;
            box-shadow: 0 4px 12px rgba(35, 62, 108, 0.3);
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #233E6C 0%, #1a2d4d 100%);
        }
        .calendar-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(35, 62, 108, 0.4);
            color: white;
            text-decoration: none;
        }
        .calendar-service-button {
            display: inline-block;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            margin: 3px;
            transition: all 0.3s ease;
        }
        .calendar-service-button:hover {
            transform: translateY(-1px);
            color: white;
            text-decoration: none;
        }
        .google-calendar {
            background-color: #4285f4;
            box-shadow: 0 2px 8px rgba(66, 133, 244, 0.3);
        }
        .google-calendar:hover {
            box-shadow: 0 4px 15px rgba(66, 133, 244, 0.4);
        }
        .outlook-calendar {
            background-color: #0078d4;
            box-shadow: 0 2px 8px rgba(0, 120, 212, 0.3);
        }
        .outlook-calendar:hover {
            box-shadow: 0 4px 15px rgba(0, 120, 212, 0.4);
        }
        @media (max-width: 600px) {
            .email-container {
                margin: 10px;
                border-radius: 0;
            }
            .email-header, .email-body, .email-footer {
                padding: 20px;
            }
            .detail-row {
                flex-direction: column;
                align-items: flex-start;
            }
            .detail-label {
                width: 100%;
                margin-bottom: 5px;
            }
            .detail-value {
                text-align: left;
            }
            .calendar-button {
                display: block;
                text-align: center;
                margin: 10px 0;
                padding: 15px 20px;
            }
            .calendar-service-button {
                display: block;
                text-align: center;
                margin: 8px 0;
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>📅 Sesión de Retroalimentación</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">{{ $recipientType === 'employee' ? 'Programación de Sesión' : 'Confirmación de Programación' }} - The Victoria School</p>
        </div>

        <!-- Body -->
        <div class="email-body">
            <!-- Greeting -->
            <div class="greeting">
                Estimado/a <strong>{{ $recipientType === 'employee' ? $employee->name : $supervisor->name }}</strong>,
            </div>

            <!-- Message Content -->
            <div class="message-content">
                @if($recipientType === 'employee')
                    <p>Se ha programado una sesión de retroalimentación con su jefe inmediato como parte del proceso de evaluación de desempeño. Esta reunión es una oportunidad valiosa para revisar sus logros, identificar áreas de crecimiento y establecer objetivos para el futuro.</p>
                @else
                    <p>Esta es la confirmación de la sesión de retroalimentación que ha programado para el colaborador <strong>{{ $employee->name }}</strong>. Gracias por invertir tiempo en el desarrollo de su equipo.</p>
                @endif
            </div>

            <!-- Event Details -->
            <div class="event-details">
                <h3>📅 Evento Programado</h3>
                
                <div class="detail-row">
                    <div class="detail-label">Título:</div>
                    <div class="detail-value">Sesión de Retroalimentación - {{ $employee->name }}</div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Fecha:</div>
                    <div class="detail-value">{{ $feedbackSession->scheduled_datetime->locale('es')->isoFormat('dddd, MMMM D, YYYY') }}</div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Hora:</div>
                    <div class="detail-value">{{ $feedbackSession->scheduled_datetime->format('g:i A') }} - {{ $feedbackSession->scheduled_datetime->copy()->addMinutes(60)->format('g:i A') }}</div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">Ubicación:</div>
                    <div class="detail-value">{{ $feedbackSession->location ?: 'Por definir' }}</div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-label">{{ $recipientType === 'employee' ? 'Jefe Inmediato:' : 'Colaborador:' }}</div>
                    <div class="detail-value">{{ $recipientType === 'employee' ? $supervisor->name : $employee->name }} ({{ $recipientType === 'employee' ? $supervisor->email : $employee->email }})</div>
                </div>
            </div>

            <!-- Calendar Actions -->
            <div class="instructions">
                <h4>Agregar al Calendario</h4>
                <p style="margin-bottom: 15px;">Agregue esta reunión directamente a su calendario con un solo clic:</p>
                
                <div style="text-align: center; margin: 20px 0;">
                    
                    <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text={{ urlencode('Sesión de Retroalimentación - ' . $employee->name) }}&dates={{ $feedbackSession->scheduled_datetime->utc()->format('Ymd\THis\Z') }}/{{ $feedbackSession->scheduled_datetime->copy()->addMinutes(60)->utc()->format('Ymd\THis\Z') }}&details={{ urlencode('Sesión de retroalimentación programada como parte del proceso de evaluación de desempeño.') }}&location={{ urlencode($feedbackSession->location ?: 'Por definir') }}&sf=true&output=xml" 
                       target="_blank"
                       class="calendar-service-button google-calendar">
                        📅 Google Calendar
                    </a>
                    
                    <a href="https://outlook.live.com/calendar/0/deeplink/compose?subject={{ urlencode('Sesión de Retroalimentación - ' . $employee->name) }}&startdt={{ $feedbackSession->scheduled_datetime->utc()->format('Y-m-d\TH:i:s\Z') }}&enddt={{ $feedbackSession->scheduled_datetime->copy()->addMinutes(60)->utc()->format('Y-m-d\TH:i:s\Z') }}&body={{ urlencode('Sesión de retroalimentación programada como parte del proceso de evaluación de desempeño.') }}&location={{ urlencode($feedbackSession->location ?: 'Por definir') }}" 
                       target="_blank"
                       class="calendar-service-button outlook-calendar">
                        📅 Outlook
                    </a>
                </div>
                
                <p style="font-size: 13px; color: #718096; text-align: center; margin-top: 15px;">
                    💡 También se ha adjuntado un archivo .ics que puede abrir con cualquier aplicación de calendario
                </p>
            </div>

            @if($recipientType === 'employee')
            <!-- Preparation Tips -->
            <div class="instructions">
                <h4>💡 Preparación para la Sesión</h4>
                <p>Se recomienda revisar su autoevaluación y los objetivos establecidos anteriormente. Esta sesión es una oportunidad para el diálogo constructivo sobre su desarrollo profesional.</p>
            </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p class="footer-text">
                Sistema de Evaluación de Desempeño<br>
                The Victoria School - Desarrollo del Talento Humano
            </p>
        </div>
    </div>
</body>
</html>
