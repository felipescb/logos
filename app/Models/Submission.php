<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Submission extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'assignment_id',
        'user_id',
        'content',
        'grade',
        'feedback',
        'submitted_at',
        'graded_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'grade' => 'decimal:1',
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
    ];

    /**
     * Get the assignment that owns this submission
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /**
     * Get the student who made this submission
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the course through the assignment
     */
    public function course()
    {
        return $this->assignment->course;
    }

    /**
     * Check if the submission has been graded
     */
    public function isGraded(): bool
    {
        return ! is_null($this->grade);
    }

    /**
     * Get the grade percentage
     */
    public function getGradePercentageAttribute(): ?float
    {
        if (! $this->grade || ! $this->assignment->max_grade) {
            return null;
        }

        return round(($this->grade / $this->assignment->max_grade) * 100, 2);
    }

    /**
     * Get the grade letter (A, B, C, D, F)
     */
    public function getGradeLetterAttribute(): ?string
    {
        if (! $this->grade_percentage) {
            return null;
        }

        if ($this->grade_percentage >= 90) {
            return 'A';
        }
        if ($this->grade_percentage >= 80) {
            return 'B';
        }
        if ($this->grade_percentage >= 70) {
            return 'C';
        }
        if ($this->grade_percentage >= 60) {
            return 'D';
        }

        return 'F';
    }

    /**
     * Scope to get only graded submissions
     */
    public function scopeGraded($query)
    {
        return $query->whereNotNull('grade');
    }

    /**
     * Scope to get only ungraded submissions
     */
    public function scopeUngraded($query)
    {
        return $query->whereNull('grade');
    }

    /**
     * Get the file attachments for this submission
     */
    public function fileAttachments(): MorphMany
    {
        return $this->morphMany(FileAttachment::class, 'attachable');
    }
}
