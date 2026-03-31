<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class FileAttachment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'filename',
        'original_filename',
        'file_path',
        'file_size',
        'mime_type',
        'attachable_type',
        'attachable_id',
        'uploaded_by',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'file_size' => 'integer',
    ];

    /**
     * Get the parent attachable model (Assignment or Submission).
     */
    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the user who uploaded the file.
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get the file URL for display/download.
     * Uses signed URL so downloads work in new tabs without session issues.
     */
    public function getFileUrlAttribute(): string
    {
        return URL::temporarySignedRoute(
            'attachments.download',
            now()->addHours(1),
            ['fileAttachment' => $this->id]
        );
    }

    /**
     * Get the file size in human readable format.
     */
    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Check if the file is an image.
     */
    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    /**
     * Check if the file is a PDF.
     */
    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    /**
     * Check if the file is an Excel file.
     */
    public function isExcel(): bool
    {
        return in_array($this->mime_type, [
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/csv',
            'application/csv'
        ]);
    }

    /**
     * Get the file icon based on type.
     */
    public function getFileIconAttribute(): string
    {
        if ($this->isImage()) {
            return 'image';
        }
        
        if ($this->isPdf()) {
            return 'document-text';
        }
        
        if ($this->isExcel()) {
            return 'table-cells';
        }
        
        return 'document';
    }

    /**
     * Get the normalized file path (forward slashes for Linux compatibility).
     */
    public function getNormalizedFilePathAttribute(): string
    {
        return str_replace('\\', '/', $this->file_path);
    }

    /**
     * Delete the file from storage when the model is deleted.
     */
    protected static function booted()
    {
        static::deleting(function ($fileAttachment) {
            $path = str_replace('\\', '/', $fileAttachment->file_path);
            foreach (['local', 'public'] as $disk) {
                if (Storage::disk($disk)->exists($path)) {
                    Storage::disk($disk)->delete($path);
                    break;
                }
            }
        });
    }
}
