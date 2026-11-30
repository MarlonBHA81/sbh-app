<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Models\Profile;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function store(StoreMediaRequest $request, MediaService $service): JsonResponse
    {
        /** @var Profile|null $profile */
        $profile = $request->attributes->get('activeProfile');

        abort_unless($profile, 403, 'An active profile is required to upload media.');

        $media = $service->storeImage($profile, $request->file('file'));

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    /**
     * Processing-status polling for a media item (owner only).
     */
    public function show(Request $request, Media $media): MediaResource
    {
        /** @var Profile|null $profile */
        $profile = $request->attributes->get('activeProfile');

        abort_unless($profile && $media->profile_id === $profile->id, 403);

        return new MediaResource($media);
    }

    /**
     * Attach a browser-captured poster frame to the owner's video (audit
     * CB-4). Shared hosting has no ffmpeg, so the client grabs a frame with a
     * <video> + <canvas> and sends it here, along with the dimensions and
     * duration it read from the file. Server-side values (from ffmpeg, when
     * present) are never overwritten.
     */
    public function poster(Request $request, Media $media, MediaService $service): MediaResource
    {
        /** @var Profile|null $profile */
        $profile = $request->attributes->get('activeProfile');

        abort_unless($profile && $media->profile_id === $profile->id, 403);
        abort_unless($media->type === Media::TYPE_VIDEO, 422, 'Only videos take a poster image.');

        $data = $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'width' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'height' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'duration_seconds' => ['nullable', 'integer', 'min:0', 'max:86400'],
        ]);

        $thumbPath = $service->storeThumbFromFrame($media, $request->file('file')->getRealPath());

        $media->forceFill(array_filter([
            'thumb_path' => $thumbPath,
            'width' => $media->width ?? ($data['width'] ?? null),
            'height' => $media->height ?? ($data['height'] ?? null),
            'duration_seconds' => $media->duration_seconds ?? ($data['duration_seconds'] ?? null),
        ], fn ($v) => $v !== null))->save();

        return new MediaResource($media->fresh());
    }
}
