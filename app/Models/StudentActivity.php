<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentActivity extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'type',
        'detail',
        'occurred_at',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Log a lesson completed event (idempotent: only if not already logged for this lesson).
     */
    public static function logLessonCompleted(int $userId, int $courseId, string $lessonTitle, \DateTimeInterface $occurredAt): void
    {
        static::firstOrCreate(
            [
                'user_id' => $userId,
                'course_id' => $courseId,
                'type' => 'lesson_completed',
                'detail' => $lessonTitle,
            ],
            ['occurred_at' => $occurredAt]
        );
    }

    /**
     * Log a lesson viewed event (once per user per lesson - use lesson_id in detail or a separate unique key).
     * We use detail as lesson title; to avoid duplicates we check existing by user_id, course_id, type, detail.
     */
    public static function logLessonViewed(int $userId, int $courseId, string $lessonTitle, \DateTimeInterface $occurredAt): void
    {
        $exists = static::where('user_id', $userId)
            ->where('course_id', $courseId)
            ->where('type', 'lesson_viewed')
            ->where('detail', $lessonTitle)
            ->exists();
        if (! $exists) {
            static::create([
                'user_id' => $userId,
                'course_id' => $courseId,
                'type' => 'lesson_viewed',
                'detail' => $lessonTitle,
                'occurred_at' => $occurredAt,
            ]);
        }
    }

    /**
     * Log submission submitted (one per submission).
     */
    public static function logSubmissionSubmitted(int $userId, int $courseId, string $assignmentTitle, \DateTimeInterface $occurredAt): void
    {
        static::create([
            'user_id' => $userId,
            'course_id' => $courseId,
            'type' => 'submission_submitted',
            'detail' => $assignmentTitle,
            'occurred_at' => $occurredAt,
        ]);
    }

    /**
     * Log submission graded (one per grading event).
     */
    public static function logSubmissionGraded(int $userId, int $courseId, string $detail, \DateTimeInterface $occurredAt): void
    {
        static::create([
            'user_id' => $userId,
            'course_id' => $courseId,
            'type' => 'submission_graded',
            'detail' => $detail,
            'occurred_at' => $occurredAt,
        ]);
    }
}
