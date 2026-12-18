<?php

namespace App\Mail;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CalendarInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public $event;
    public $icsContent;

    public function __construct(Event $event, string $icsContent)
    {
        $this->event = $event;
        $this->icsContent = $icsContent;
    }

    public function build()
    {
        return $this->subject('Invitación de calendario: ' . $this->event->event_name)
            ->markdown('emails.events.calendar-invitation')
            ->attachData($this->icsContent, 'evento-' . $this->event->consecutive . '.ics', [
                'mime' => 'text/calendar; method=REQUEST; charset=UTF-8',
            ]);
    }
}
