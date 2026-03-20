<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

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
        'responsible_teacher_id',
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
     * Get the teacher responsible for this assignment
     */
    public function responsibleTeacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_teacher_id');
    }

    /**
     * Get the responsible teacher for this assignment based on hierarchy:
     * 1. Assignment creator (responsible_teacher_id)
     * 2. Module's primary professor (if modular course and lesson-based assignment)
     * 3. Course's first professor (if non-modular course or course-wide assignment)
     */
    public function getResponsibleTeacherAttribute()
    {
        // 1. If assignment has a specific responsible teacher, return that
        if ($this->responsible_teacher_id) {
            return \App\Models\User::find($this->responsible_teacher_id);
        }

        // 2. If lesson-based assignment and modular course, get module's primary professor
        if ($this->lesson_id && $this->lesson && $this->lesson->module && $this->lesson->module->primary_professor_id) {
            return $this->lesson->module->primaryProfessor;
        }

        // 3. For course-wide assignments or non-modular courses, get course's first professor
        $course = $this->course;
        if ($course && $course->professors()->count() > 0) {
            return $course->professors()->first();
        }

        return null;
    }

    /**
     * Check if a user is authorized to grade this assignment
     */
    public function isAuthorizedToGrade($user): bool
    {
        // Admin can always grade
        if ($user->isAdmin()) {
            return true;
        }

        $responsibleTeacher = $this->responsible_teacher;

        // If no responsible teacher found, deny access
        if (! $responsibleTeacher) {
            return false;
        }

        // Check if user is the responsible teacher
        return $responsibleTeacher->id === $user->id;
    }

    /**
     * Get the submissions for this assignment
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * End of the due calendar day in the display timezone (deadline is inclusive until this instant).
     */
    public function dueEndOfDay(): Carbon
    {
        $tz = config('app.display_timezone', config('app.timezone'));

        return $this->due_date->copy()->timezone($tz)->endOfDay();
    }

    /**
     * True when the student submitted strictly after the due day (late delivery).
     */
    public function wasSubmittedLate(?Submission $submission): bool
    {
        if (! $this->due_date || ! $submission?->submitted_at) {
            return false;
        }

        $tz = config('app.display_timezone', config('app.timezone'));
        $deadline = $this->dueEndOfDay();
        $submitted = $submission->submitted_at->copy()->timezone($tz);

        return $submitted->isAfter($deadline);
    }

    /**
     * For professor/student assignment UI: show "overdue/late" beside the due date.
     * - With a submission: only if it was handed in after the deadline.
     * - Without a submission: if the deadline (end of due day) has passed.
     */
    public function isOverdueInStudentContext(?Submission $submission): bool
    {
        if (! $this->due_date) {
            return false;
        }

        if ($submission?->submitted_at) {
            return $this->wasSubmittedLate($submission);
        }

        return now()->isAfter($this->dueEndOfDay());
    }

    /**
     * Check if the assignment is overdue (current time is past the end of the due day).
     */
    public function isOverdue(): bool
    {
        if (! $this->due_date) {
            return false;
        }

        return now()->isAfter($this->dueEndOfDay());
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
        $course = $this->course;

        return $course ? $course->students()->count() : 0;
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
