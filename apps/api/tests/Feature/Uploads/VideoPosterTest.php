<?php

use App\Jobs\ProcessVideoUpload;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

// CB-4: shared hosting has no ffmpeg. Videos are served as uploaded, and the
// browser supplies the preview frame and dimensions.

beforeEach(function () {
    Storage::fake('local');
});

function ownVideo($user, array $attributes = []): Media
{
    return Media::factory()->create(array_merge([
        'profile_id' => $user->personalProfile->id,
        'type' => Media::TYPE_VIDEO,
        'disk' => 'local',
        'path' => 'media/p/clip.mp4',
        'thumb_path' => null,
        'mime' => 'video/mp4',
        'status' => Media::STATUS_PROCESSING,
        'width' => null,
        'height' => null,
        'duration_seconds' => null,
    ], $attributes));
}

test('the owner can attach a browser-captured poster with dimensions', function () {
    $user = userWithProfile();
    $media = ownVideo($user);

    $this->actingAs($user)->post("/api/v1/media/{$media->ulid}/poster", [
        'file' => UploadedFile::fake()->image('frame.jpg', 1280, 720),
        'width' => 1280,
        'height' => 720,
        'duration_seconds' => 42,
    ], ['Accept' => 'application/json'])->assertOk();

    $media->refresh();

    expect($media->thumb_path)->not->toBeNull()
        ->and($media->width)->toBe(1280)
        ->and($media->height)->toBe(720)
        ->and($media->duration_seconds)->toBe(42);
    Storage::disk('local')->assertExists($media->thumb_path);
});

test('a poster never overwrites dimensions measured on the server', function () {
    $user = userWithProfile();
    $media = ownVideo($user, ['width' => 640, 'height' => 360, 'duration_seconds' => 10]);

    $this->actingAs($user)->post("/api/v1/media/{$media->ulid}/poster", [
        'file' => UploadedFile::fake()->image('frame.jpg', 100, 100),
        'width' => 9999, 'height' => 9999, 'duration_seconds' => 999,
    ], ['Accept' => 'application/json'])->assertOk();

    expect($media->fresh()->only(['width', 'height', 'duration_seconds']))
        ->toBe(['width' => 640, 'height' => 360, 'duration_seconds' => 10]);
});

test('only the owner can set a poster, and only on a video', function () {
    $owner = userWithProfile();
    $media = ownVideo($owner);
    $image = ownVideo($owner, ['type' => Media::TYPE_IMAGE]);

    $this->actingAs(userWithProfile())->post("/api/v1/media/{$media->ulid}/poster", [
        'file' => UploadedFile::fake()->image('frame.jpg'),
    ], ['Accept' => 'application/json'])->assertForbidden();

    $this->actingAs($owner)->post("/api/v1/media/{$image->ulid}/poster", [
        'file' => UploadedFile::fake()->image('frame.jpg'),
    ], ['Accept' => 'application/json'])->assertStatus(422);
});

test('without ffmpeg the job marks the video ready and keeps the client poster', function () {
    putenv('FFMPEG_BINARIES=/nonexistent/ffmpeg');
    $_ENV['FFMPEG_BINARIES'] = $_SERVER['FFMPEG_BINARIES'] = '/nonexistent/ffmpeg';

    $user = userWithProfile();
    $media = ownVideo($user, ['thumb_path' => 'media/p/clip_thumb.webp']);
    Storage::disk('local')->put($media->path, 'video-bytes');

    try {
        (new ProcessVideoUpload($media))->handle(app(\App\Services\MediaService::class), app(\App\Contracts\VirusScanner::class));
    } finally {
        putenv('FFMPEG_BINARIES');
        unset($_ENV['FFMPEG_BINARIES'], $_SERVER['FFMPEG_BINARIES']);
    }

    expect($media->fresh()->status)->toBe(Media::STATUS_READY)
        ->and($media->fresh()->thumb_path)->toBe('media/p/clip_thumb.webp');
});
