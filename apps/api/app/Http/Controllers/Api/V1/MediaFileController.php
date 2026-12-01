<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves a post/message attachment from the private attachment disk. Reached
 * only through the short-lived signed URL that Media::url() issues (the route
 * carries the `signed` middleware), so the file has no permanent public
 * address (audit CB-7). Local disks are served as a BinaryFileResponse, which
 * supports HTTP Range requests for video seeking.
 */
class MediaFileController extends Controller
{
    public function __invoke(Media $media, string $variant): Response
    {
        abort_unless(in_array($variant, ['full', 'thumb'], true), 404);
        abort_if($media->status === Media::STATUS_INFECTED, 404);

        $path = $variant === 'thumb' ? $media->thumb_path : $media->path;
        abort_if($path === null, 404);

        $disk = Storage::disk($media->disk);
        abort_unless($disk->exists($path), 404);

        $mime = $variant === 'thumb' ? 'image/webp' : ($media->mime ?: 'application/octet-stream');

        $headers = [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
        ];

        if (config("filesystems.disks.{$media->disk}.driver") === 'local') {
            return response()->file($disk->path($path), $headers);
        }

        return $disk->response($path, null, $headers);
    }
}
