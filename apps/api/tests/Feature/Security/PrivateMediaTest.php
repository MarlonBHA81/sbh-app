<?php

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

// CB-7: post and DM attachments must not be world-readable at a permanent
// public URL. They live on a disk the web server doesn't serve, and are only
// reachable through a short-lived signed link.

beforeEach(function () {
    Storage::fake('local');
    Storage::fake('public');
});

function uploadPhoto($test): Media
{
    $test->actingAs(userWithProfile())
        ->post('/api/v1/media', ['file' => UploadedFile::fake()->image('dm.jpg', 800, 600)], ['Accept' => 'application/json'])
        ->assertCreated();

    return Media::firstOrFail();
}

test('uploaded attachments are stored off the public disk', function () {
    $media = uploadPhoto($this);

    expect($media->disk)->toBe('local');
    Storage::disk('local')->assertExists($media->path);
    Storage::disk('public')->assertMissing($media->path);
});

test('attachment URLs are signed, expiring and serve the file', function () {
    $media = uploadPhoto($this);

    expect($media->url())->toContain('/api/v1/media-files/'.$media->ulid.'/full')
        ->toContain('signature=')->toContain('expires=')
        ->and($media->url())->not->toContain('/storage/');

    $this->get($media->url())->assertOk()->assertHeader('Content-Type', 'image/webp');
    $this->get($media->thumbUrl())->assertOk();
});

test('an attachment cannot be fetched without a valid signature', function () {
    $media = uploadPhoto($this);

    $this->get("/api/v1/media-files/{$media->ulid}/full")->assertForbidden();
    $this->get($media->url().'x')->assertForbidden();
});

test('an attachment link stops working after it expires', function () {
    $media = uploadPhoto($this);
    $url = $media->url();

    $this->travel(config('media.attachment_url_ttl') + 1)->minutes();

    $this->get($url)->assertForbidden();
});

test('media:make-private moves legacy public attachments and repoints them', function () {
    Storage::disk('public')->put('media/p/legacy.webp', 'img');
    Storage::disk('public')->put('media/p/legacy_thumb.webp', 'thumb');
    $media = Media::factory()->create([
        'disk' => 'public',
        'path' => 'media/p/legacy.webp',
        'thumb_path' => 'media/p/legacy_thumb.webp',
    ]);

    $this->artisan('media:make-private')->assertSuccessful();

    expect($media->fresh()->disk)->toBe('local');
    Storage::disk('local')->assertExists('media/p/legacy.webp');
    Storage::disk('local')->assertExists('media/p/legacy_thumb.webp');
    Storage::disk('public')->assertMissing('media/p/legacy.webp');
});
