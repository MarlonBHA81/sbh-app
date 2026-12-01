<?php

namespace App\Notifications;

/** Sent to attendees marked as going, roughly 24 hours before the event. */
class EventReminder extends EventNotification
{
    public function type(): string
    {
        return 'event_reminder';
    }

    protected function subject(): string
    {
        return 'Reminder: '.$this->event['title'].' is coming up';
    }

    protected function introLines(): array
    {
        return ['A quick reminder that an event you are going to starts soon.'];
    }
}
