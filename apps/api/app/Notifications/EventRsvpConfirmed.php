<?php

namespace App\Notifications;

/** Sent to an attendee when they mark themselves as going to an event. */
class EventRsvpConfirmed extends EventNotification
{
    public function type(): string
    {
        return 'event_rsvp_confirmed';
    }

    protected function subject(): string
    {
        return "You're going: ".$this->event['title'];
    }

    protected function introLines(): array
    {
        return ["You're on the list. We'll send you a reminder 24 hours before it starts."];
    }
}
