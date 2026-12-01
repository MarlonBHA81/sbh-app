<?php

namespace App\Notifications;

/** Sent to attendees (going or interested) when an upcoming event is removed. */
class EventCancelled extends EventNotification
{
    public function type(): string
    {
        return 'event_cancelled';
    }

    protected function subject(): string
    {
        return 'Cancelled: '.$this->event['title'];
    }

    protected function introLines(): array
    {
        return ['Unfortunately an event you signed up for has been cancelled by the host.'];
    }
}
