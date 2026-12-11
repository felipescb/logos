<?php

namespace App\Console\Commands;

use App\Models\FileAttachment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DiagnoseAttachment extends Command
{
    protected $signature = 'attachment:diagnose {id : The FileAttachment ID to diagnose}';

    protected $description = 'Diagnose why an attachment download may be failing';

    public function handle(): int
    {
        $id = $this->argument('id');
        $attachment = FileAttachment::find($id);

        if (! $attachment) {
            $this->error("FileAttachment with ID {$id} not found in database.");

            return 1;
        }

        $this->info("Attachment #{$id} found.");
        $this->table(
            ['Property', 'Value'],
            [
                ['original_filename', $attachment->original_filename],
                ['file_path', $attachment->file_path],
                ['mime_type', $attachment->mime_type],
                ['attachable_type', $attachment->attachable_type],
                ['attachable_id', $attachment->attachable_id],
            ]
        );

        $disk = Storage::disk('local')->exists($attachment->file_path) ? 'local'
            : (Storage::disk('public')->exists($attachment->file_path) ? 'public' : null);

        $this->line('');
        if ($disk) {
            $this->info("✓ File exists on '{$disk}' disk.");
            $fullPath = Storage::disk($disk)->path($attachment->file_path);
            $this->line("  Full path: {$fullPath}");
            if ($disk === 'public') {
                $this->warn('  File is on the public disk — run php artisan attachments:migrate-to-private');
            }
        } else {
            $this->error('✗ File NOT found on local or public disk.');
            $this->line('  Expected path: storage/app/private/'.$attachment->file_path);
            $this->line('');
            $this->warn('Common causes:');
            $this->line('  - File was uploaded on a different server (e.g. local vs production)');
            $this->line('  - storage:link not run: php artisan storage:link');
            $this->line('  - Files not deployed (storage/app/public/ is often empty on fresh deploy)');
        }

        $attachable = $attachment->attachable;
        if (! $attachable) {
            $this->warn('Attachable record (assignment/submission) not found - orphaned attachment.');
        }

        return 0;
    }
}
