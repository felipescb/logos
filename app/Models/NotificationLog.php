<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Read-only model for the notifications table (Laravel database channel).
 * Used by admin to display a notification log for debugging.
 */
class NotificationLog extends Model
{
    protected $table = 'notifications';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = true;

    protected $fillable = [];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];

    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Human-readable notification type for display.
     */
    public function getTypeLabelAttribute(): string
    {
        $type = $this->type;
        if (str_contains($type, 'AssignmentCreated')) {
            return 'Assignment created';
        }
        if (str_contains($type, 'SubmissionSubmitted')) {
            return 'Submission submitted';
        }
        if (str_contains($type, 'SubmissionGraded')) {
            return 'Submission graded';
        }
        if (str_contains($type, 'AnnouncementCreated')) {
            return 'Announcement created';
        }
        if (str_contains($type, 'CourseEnrollment')) {
            return 'Course enrollment';
        }

        return class_basename($type);
    }
}
