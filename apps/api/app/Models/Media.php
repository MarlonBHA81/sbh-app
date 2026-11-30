<?php

namespace App\Models;

use Database\Factories\MediaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class Media extends Model
{
    /** @use HasFactory<MediaFactory> */
    use HasFactory;

    public const TYPE_IMAGE = 'image';

    public const TYPE_VIDEO = 'video';

    public const TYPE_AUDIO = 'audio';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_READY = 'ready';

    public const STATUS_FAILED = 'failed';

    /** Rejected by the virus scanner; the file has been removed from storage. */
    public const STATUS_INFECTED = 'infected';

    protected $table = 'media';

    protected $fillable = [
        'ulid',
        'profile_id',
        'type',
        'disk',
        'path',
        'thumb_path',
        'width',
        'height',
        'duration_seconds',
        'size_bytes',
        'mime',
        'status',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'width' => 'integer',
            'height' => 'integer',
            'duration_seconds' => 'integer',
            'size_bytes' => 'integer',
            'order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Media $media) {
            $media->ulid ??= (string) Str::ulid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'ulid';
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    public function isAttached(): bool
    {
        return $this->mediable_id !== null;
    }

    public function url(): ?string
    {
        return $this->fileUrl('full', $this->path);
    }

    public function thumbUrl(): ?string
    {
        return $this->thumb_path === null ? null : $this->fileUrl('thumb', $this->thumb_path);
    }

    /**
     * Public-disk rows (legacy, pre-CB-7) keep their static URL. Rows on a
     * non-public disk get a short-lived signed link served by
     * MediaFileController, so attachments of private posts and DMs are not
     * world-readable at a permanent address.
     */
    private function fileUrl(string $variant, string $path): string
    {
        if ($this->disk === config('media.public_disk')) {
            return Storage::disk($this->disk)->url($path);
        }

        return URL::temporarySignedRoute(
            'media.file',
            now()->addMinutes((int) config('media.attachment_url_ttl', 60)),
            ['media' => $this->ulid, 'variant' => $variant],
        );
    }
}
