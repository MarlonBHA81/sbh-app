<?php

namespace App\Console\Commands;

use App\Models\Media;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * One-off move of attachments uploaded before CB-7 from the public disk to the
 * private attachment disk, so their old static URLs stop working. Copies, then
 * repoints the row, then deletes the public copy, so a failure never leaves a
 * row pointing at a missing file. Safe to re-run.
 */
class MakeMediaPrivate extends Command
{
    protected $signature = 'media:make-private {--dry-run : List what would move without changing anything}';

    protected $description = 'Move post/message attachments off the public disk onto the private attachment disk';

    public function handle(): int
    {
        $from = (string) config('media.public_disk');
        $to = (string) config('media.attachment_disk');

        if ($from === $to) {
            $this->warn("Attachment disk is the public disk [{$from}]; nothing to do.");

            return self::SUCCESS;
        }

        $source = Storage::disk($from);
        $target = Storage::disk($to);
        $moved = 0;
        $missing = 0;

        Media::query()->where('disk', $from)->chunkById(100, function ($rows) use ($source, $target, $to, &$moved, &$missing) {
            foreach ($rows as $media) {
                $paths = array_values(array_filter([$media->path, $media->thumb_path]));

                if ($this->option('dry-run')) {
                    $this->line("would move {$media->ulid}: ".implode(', ', $paths));
                    $moved++;

                    continue;
                }

                foreach ($paths as $path) {
                    if (! $source->exists($path)) {
                        $missing++;

                        continue;
                    }

                    $stream = $source->readStream($path);
                    $target->writeStream($path, $stream);
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                }

                $media->forceFill(['disk' => $to])->save();

                foreach ($paths as $path) {
                    $source->delete($path);
                }

                $moved++;
            }
        });

        $verb = $this->option('dry-run') ? 'Would move' : 'Moved';
        $this->info("{$verb} {$moved} attachment(s) to [{$to}]".($missing ? "; {$missing} file(s) were already missing" : '').'.');

        return self::SUCCESS;
    }
}
