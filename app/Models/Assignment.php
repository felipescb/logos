<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Assignment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'lesson_id',
        'course_id',
        'title',
        'description',
        'due_date',
        'max_grade',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'due_date' => 'date',
    ];

    /**
     * Get the lesson that owns this assignment
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Get the course that owns this assignment
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the submissions for this assignment
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Get the course that owns this assignment
     */
    public function getCourseAttribute()
    {
        return $this->lesson->course;
    }

    /**
     * Check if the assignment is overdue
     */
    public function isOverdue(): bool
    {
        if (!$this->due_date) {
            return false;
        }
        
        return now()->isAfter($this->due_date);
    }

    /**
     * Get the number of students who have submitted
     */
    public function getSubmittedCountAttribute(): int
    {
        return $this->submissions()->count();
    }

    /**
     * Get the number of students enrolled in the course
     */
    public function getEnrolledCountAttribute(): int
    {
        return $this->course->students()->count();
    }

    /**
     * Get the submission for a specific student
     */
    public function getSubmissionForStudent(User $student)
    {
        return $this->submissions()->where('user_id', $student->id)->first();
    }

    /**
     * Get the file attachments for this assignment
     */
    public function fileAttachments(): MorphMany
    {
        return $this->morphMany(FileAttachment::class, 'attachable');
    }
}
