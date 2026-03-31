<?php

namespace App\Console\Commands;

use App\Models\FileAttachment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MigrateAttachmentsToPrivateDisk extends Command
{
    protected $signature = 'attachments:migrate-to-private {--dry-run : Show what would be moved without moving}';

    protected $description = 'Migrate file attachments from the public disk to the private (local) disk';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->info('DRY RUN — no files will be moved.');
        }

        $attachments = FileAttachment::all();
        $moved = 0;
        $alreadyPrivate = 0;
        $missing = 0;

        foreach ($attachments as $attachment) {
            $path = str_replace('\\', '/', $attachment->file_path);

            if (Storage::disk('local')->exists($path)) {
                $alreadyPrivate++;
                continue;
            }

            if (! Storage::disk('public')->exists($path)) {
                $this->warn("  Missing on both disks: #{$attachment->id} — {$path}");
                $missing++;
                continue;
            }

            if ($dryRun) {
                $this->line("  Would move: #{$attachment->id} — {$path}");
            } else {
                $contents = Storage::disk('public')->get($path);
                Storage::disk('local')->put($path, $contents);
                Storage::disk('public')->delete($path);
                $this->line("  Moved: #{$attachment->id} — {$path}");
            }

            $moved++;
        }

        $this->newLine();
        $this->info("Total attachments: {$attachments->count()}");
        $this->info("Already on private disk: {$alreadyPrivate}");
        $this->info(($dryRun ? 'Would move' : 'Moved') . ": {$moved}");

        if ($missing > 0) {
            $this->warn("Missing on both disks: {$missing}");
        }

        return self::SUCCESS;
    }
}
