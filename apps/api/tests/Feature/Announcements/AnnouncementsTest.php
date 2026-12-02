<?php

use App\Filament\Resources\Announcements\Pages\CreateAnnouncement;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Post;
use Livewire\Livewire;

test('only live announcements are returned, highest priority first', function () {
    $viewer = userWithProfile();

    Announcement::create(['title' => 'Low', 'sort_order' => 1]);
    Announcement::create(['title' => 'High', 'sort_order' => 9]);
    Announcement::create(['title' => 'Off', 'is_active' => false]);
    Announcement::create(['title' => 'Future', 'starts_at' => now()->addDay()]);
    Announcement::create(['title' => 'Ended', 'ends_at' => now()->subMinute()]);

    $titles = collect($this->actingAs($viewer)->getJson('/api/v1/announcements')
        ->assertOk()->json('data'))->pluck('title')->all();

    expect($titles)->toBe(['High', 'Low']);
});

test('an announcement can highlight an event post', function () {
    $viewer = userWithProfile();
    $host = userWithProfile();
    $post = Post::factory()->create(['profile_id' => $host->personalProfile->id, 'type' => 'event']);
    Event::create(['post_id' => $post->id, 'title' => 'Founders Breakfast', 'starts_at' => now()->addWeek()]);

    Announcement::create(['title' => 'Don\'t miss this', 'post_id' => $post->id]);

    $item = $this->actingAs($viewer)->getJson('/api/v1/announcements')->assertOk()->json('data.0');

    expect($item['title'])->toBe('Don\'t miss this')
        ->and($item['post']['ulid'])->toBe($post->ulid)
        ->and($item['post']['type'])->toBe('event');
});

test('a linked post the viewer cannot see is left out but the announcement stays', function () {
    $viewer = userWithProfile();
    $author = userWithProfile();
    $hidden = Post::factory()->followersOnly()->create(['profile_id' => $author->personalProfile->id]);
    $draft = Post::factory()->draft()->create(['profile_id' => $author->personalProfile->id]);

    Announcement::create(['title' => 'Followers only', 'post_id' => $hidden->id]);
    Announcement::create(['title' => 'Draft', 'post_id' => $draft->id]);

    $data = $this->actingAs($viewer)->getJson('/api/v1/announcements')->assertOk()->json('data');

    expect($data)->toHaveCount(2)
        ->and(collect($data)->pluck('post')->filter()->all())->toBe([]);
});

test('announcements require sign in', function () {
    $this->getJson('/api/v1/announcements')->assertUnauthorized();
});

test('admins can open the announcements pages and create one', function () {
    $admin = adminWithProfile();

    $this->actingAs($admin)->get('/admin/announcements')->assertSuccessful();
    $this->actingAs($admin)->get('/admin/announcements/create')->assertSuccessful();

    Livewire::actingAs($admin)
        ->test(CreateAnnouncement::class)
        ->fillForm(['title' => 'Welcome', 'body' => 'Hello members', 'is_active' => true])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Announcement::where('title', 'Welcome')->first())
        ->not->toBeNull()
        ->created_by->toBe($admin->id);
});

test('admins can turn an event into an announcement from the posts list', function () {
    $admin = adminWithProfile();
    $host = userWithProfile();
    $post = Post::factory()->create(['profile_id' => $host->personalProfile->id, 'type' => 'event']);
    $ends = now()->addWeek()->addHours(2)->startOfMinute();
    Event::create(['post_id' => $post->id, 'title' => 'Pitch Night', 'starts_at' => now()->addWeek(), 'ends_at' => $ends]);

    Livewire::actingAs($admin)
        ->test(ListPosts::class)
        ->callTableAction('make_announcement', $post)
        ->assertHasNoTableActionErrors();

    $a = Announcement::firstOrFail();
    expect($a->post_id)->toBe($post->id)
        ->and($a->title)->toBe('Pitch Night')
        ->and($a->ends_at->equalTo($ends))->toBeTrue();
});
