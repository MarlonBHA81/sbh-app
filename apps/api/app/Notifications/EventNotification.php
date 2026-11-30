<?php

namespace App\Notifications;

use App\Models\Event;
use App\Models\Profile;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Carbon;

/**
 * Base for event-attendance notifications (RSVP confirmation, reminder,
 * cancellation). Delivered in-app + push like other activity, and also by
 * email so attendees have a confirmation they can find later.
 *
 * The event is carried as a plain snapshot rather than a model: a cancelled
 * event's row is deleted before the queued notification runs, so a model
 * reference could not be restored.
 */
abstract class EventNotification extends ActivityNotification
{
    /** @var array{title: string, starts_at: string, ends_at: ?string, venue: ?string, post_ulid: ?string} */
    public array $event;

    public function __construct(Profile $host, Profile $recipient, Event $event, ?string $postUlid)
    {
        $this->event = [
            'title' => $event->title,
            'starts_at' => $event->starts_at->toIso8601String(),
            'ends_at' => $event->ends_at?->toIso8601String(),
            'venue' => $event->venue,
            'post_ulid' => $postUlid,
        ];

        parent::__construct(actor: $host, recipient: $recipient, preview: $event->title);
    }

    abstract protected function subject(): string;

    /** @return array<int, string> Body lines above the event details. */
    abstract protected function introLines(): array;

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = parent::via($notifiable);

        if (! empty($notifiable->email)) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return parent::toArray($notifiable) + [
            'post_ulid' => $this->event['post_ulid'],
            'event' => $this->event,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->subject())
            ->greeting('Hi '.$this->recipient->name.',');

        foreach ($this->introLines() as $line) {
            $mail->line($line);
        }

        $mail->line('**'.$this->event['title'].'**')
            ->line('When: '.$this->formatWhen($notifiable));

        if (! empty($this->event['venue'])) {
            $mail->line('Where: '.$this->event['venue']);
        }

        $mail->line('Hosted by '.$this->actor->name.'.');

        if ($this->event['post_ulid'] !== null) {
            $mail->action('View event', rtrim((string) config('app.frontend_url'), '/').'/p/'.$this->event['post_ulid']);
        }

        return $mail;
    }

    protected function formatWhen(object $notifiable): string
    {
        $tz = $notifiable->timezone ?? null;
        $tz = is_string($tz) && $tz !== '' ? $tz : config('app.timezone', 'UTC');

        return Carbon::parse($this->event['starts_at'])->setTimezone($tz)->format('l j F Y, H:i').' ('.$tz.')';
    }
}
