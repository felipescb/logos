<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lesson_id',
        'is_completed',
        'watch_time_seconds',
        'started_at',
        'completed_at',
        'last_accessed_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_accessed_at' => 'datetime',
    ];

    /**
     * Get the user that owns this progress
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the lesson for this progress
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Mark lesson as started
     */
    public function markAsStarted()
    {
        $this->update([
            'started_at' => now(),
            'last_accessed_at' => now(),
        ]);
    }

    /**
     * Mark lesson as completed
     */
    public function markAsCompleted()
    {
        $this->update([
            'is_completed' => true,
            'completed_at' => now(),
            'last_accessed_at' => now(),
        ]);
    }

    /**
     * Update watch time
     */
    public function updateWatchTime(int $seconds)
    {
        $this->update([
            'watch_time_seconds' => $seconds,
            'last_accessed_at' => now(),
        ]);
    }

    /**
     * Get progress percentage based on watch time vs lesson duration
     */
    public function getProgressPercentageAttribute()
    {
        if (!$this->lesson->duration_minutes || $this->lesson->duration_minutes == 0) {
            return $this->is_completed ? 100 : 0;
        }

        $totalSeconds = $this->lesson->duration_minutes * 60;
        $percentage = min(100, ($this->watch_time_seconds / $totalSeconds) * 100);
        
        return round($percentage, 1);
    }

    /**
     * Check if lesson is in progress
     */
    public function isInProgress()
    {
        return $this->started_at && !$this->is_completed;
    }
}
