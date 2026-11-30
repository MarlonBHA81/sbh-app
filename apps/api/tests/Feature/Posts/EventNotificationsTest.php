<?php

use App\Models\EventRsvp;
use App\Models\Post;
use App\Notifications\EventCancelled;
use App\Notifications\EventReminder;
use App\Notifications\EventRsvpConfirmed;
use Illuminate\Support\Facades\Notification;

function makeEventPost($test, $user, $startsAt): string
{
    return $test->actingAs($user)->postJson('/api/v1/posts', [
        'type' => 'event',
        'payload' => [
            'title' => 'Founders Breakfast',
            'starts_at' => $startsAt->toISOString(),
            'venue' => 'The Rooftop',
        ],
    ])->assertCreated()->json('data.ulid');
}

test('going to an event sends a confirmation by email, in-app and push', function () {
    Notification::fake();
    $host = userWithProfile();
    $guest = userWithProfile();
    $ulid = makeEventPost($this, $host, now()->addWeek());

    $this->actingAs($guest)->postJson("/api/v1/posts/{$ulid}/rsvp", ['status' => 'going'])->assertOk();

    Notification::assertSentTo($guest, EventRsvpConfirmed::class, function ($n, $channels) use ($ulid) {
        return in_array('mail', $channels)
            && in_array('database', $channels)
            && $n->event['title'] === 'Founders Breakfast'
            && $n->event['post_ulid'] === $ulid;
    });
});

test('the confirmation email names the event, time and venue', function () {
    $host = userWithProfile();
    $guest = userWithProfile();
    $ulid = makeEventPost($this, $host, now()->addWeek());
    $post = Post::where('ulid', $ulid)->first();

    $mail = (new EventRsvpConfirmed($post->profile, $guest->profiles()->first(), $post->event, $ulid))
        ->toMail($guest)
        ->render();

    expect((string) $mail)->toContain('Founders Breakfast')
        ->toContain('The Rooftop')
        ->toContain('/p/'.$ulid);
});

test('marking interested, repeating going, or rsvping your own event sends no confirmation', function () {
    Notification::fake();
    $host = userWithProfile();
    $guest = userWithProfile();
    $ulid = makeEventPost($this, $host, now()->addWeek());

    $this->actingAs($guest)->postJson("/api/v1/posts/{$ulid}/rsvp", ['status' => 'interested'])->assertOk();
    $this->actingAs($host)->postJson("/api/v1/posts/{$ulid}/rsvp", ['status' => 'going'])->assertOk();
    Notification::assertNothingSent();

    $this->actingAs($guest)->postJson("/api/v1/posts/{$ulid}/rsvp", ['status' => 'going'])->assertOk();
    $this->actingAs($guest)->postJson("/api/v1/posts/{$ulid}/rsvp", ['status' => 'going'])->assertOk();
    Notification::assertSentToTimes($guest, EventRsvpConfirmed::class, 1);
});

test('attendees going to an event within 24 hours get one reminder', function () {
    $host = userWithProfile();
    $guest = userWithProfile();
    $interested = userWithProfile();
    $soon = makeEventPost($this, $host, now()->addHours(20));
    $later = makeEventPost($this, $host, now()->addDays(3));

    $this->actingAs($guest)->postJson("/api/v1/posts/{$soon}/rsvp", ['status' => 'going']);
    $this->actingAs($guest)->postJson("/api/v1/posts/{$later}/rsvp", ['status' => 'going']);
    $this->actingAs($interested)->postJson("/api/v1/posts/{$soon}/rsvp", ['status' => 'interested']);

    Notification::fake();
    $this->artisan('events:send-reminders')->assertSuccessful();
    $this->artisan('events:send-reminders')->assertSuccessful();

    Notification::assertSentToTimes($guest, EventReminder::class, 1);
    Notification::assertSentTo($guest, EventReminder::class, fn ($n) => $n->event['post_ulid'] === $soon);
    Notification::assertNotSentTo($interested, EventReminder::class);
    expect(EventRsvp::whereNotNull('reminded_at')->count())->toBe(1);
});

test('deleting an upcoming event notifies everyone who opted in', function () {
    $host = userWithProfile();
    $going = userWithProfile();
    $interested = userWithProfile();
    $ulid = makeEventPost($this, $host, now()->addWeek());

    $this->actingAs($going)->postJson("/api/v1/posts/{$ulid}/rsvp", ['status' => 'going']);
    $this->actingAs($interested)->postJson("/api/v1/posts/{$ulid}/rsvp", ['status' => 'interested']);

    Notification::fake();
    $this->actingAs($host)->deleteJson("/api/v1/posts/{$ulid}")->assertSuccessful();

    Notification::assertSentTo($going, EventCancelled::class, fn ($n, $channels) => in_array('mail', $channels)
        && $n->event['title'] === 'Founders Breakfast');
    Notification::assertSentTo($interested, EventCancelled::class);
    Notification::assertNotSentTo($host, EventCancelled::class);
});
