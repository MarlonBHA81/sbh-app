<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\EventRsvp;
use App\Notifications\EventReminder;
use Illuminate\Console\Command;

/**
 * Remind attendees marked "going" when an event starts within 24 hours.
 * Each RSVP is reminded at most once (event_rsvps.reminded_at).
 */
class SendEventReminders extends Command
{
    protected $signature = 'events:send-reminders';

    protected $description = 'Email and notify attendees of events starting within 24 hours';

    public function handle(): int
    {
        $sent = 0;

        EventRsvp::query()
            ->where('status', Event::RSVP_GOING)
            ->whereNull('reminded_at')
            ->whereHas('event', fn ($q) => $q
                ->where('starts_at', '>', now())
                ->where('starts_at', '<=', now()->addDay())
                ->whereHas('post', fn ($p) => $p->where('status', 'published')))
            ->with(['event.post.profile', 'profile.user'])
            ->chunkById(200, function ($rsvps) use (&$sent) {
                foreach ($rsvps as $rsvp) {
                    // Claim first so an overlapping run cannot double-send.
                    $claimed = EventRsvp::query()
                        ->whereKey($rsvp->id)
                        ->whereNull('reminded_at')
                        ->update(['reminded_at' => now()]);

                    if ($claimed === 0) {
                        continue;
                    }

                    $event = $rsvp->event;
                    $host = $event->post->profile;

                    if ($host->id === $rsvp->profile_id) {
                        continue;
                    }

                    $rsvp->profile->user?->notify(new EventReminder($host, $rsvp->profile, $event, $event->post->ulid));
                    $sent++;
                }
            });

        $this->info("Sent {$sent} event reminder(s).");

        return self::SUCCESS;
    }
}
