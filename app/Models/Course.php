<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'description',
        'image',
        'structure',
        'core_professor_id',
        'slug',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::creating(function (Course $course) {
            if (empty($course->slug) && ! empty($course->name)) {
                $course->slug = static::generateUniqueSlug($course->name);
            }
        });
        static::updating(function (Course $course) {
            if ($course->isDirty('name')) {
                $new = static::generateUniqueSlug($course->name, $course->id);
                $course->slug = $new;
            }
        });
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'curso';
        $slug = $base;
        $i = 2;
        while (static::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    /**
     * Get the professors teaching this course
     */
    public function professors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_user')
            ->wherePivot('role', 'professor')
            ->withTimestamps();
    }

    /**
     * Get the students enrolled in this course
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_user')
            ->wherePivot('role', 'student')
            ->withTimestamps();
    }

    /**
     * Get the tutors assigned to this course
     */
    public function tutors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_user')
            ->wherePivot('role', 'tutor')
            ->withTimestamps();
    }

    /**
     * Get all users associated with this course
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Get the course-level core professor (coordenador academico).
     */
    public function coreProfessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'core_professor_id');
    }

    /**
     * Get the lessons for this course
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    /**
     * Get the modules for this course (for modular structure)
     */
    public function modules(): HasMany
    {
        return $this->hasMany(Module::class)->orderBy('order');
    }

    /**
     * Get all assignments for this course (both lesson-based and course-wide)
     */
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    /**
     * Get the announcements for this course
     */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get the course materials (files not tied to a lesson or assignment)
     */
    public function materials(): MorphMany
    {
        return $this->morphMany(FileAttachment::class, 'attachable')->orderBy('created_at', 'desc');
    }

    /**
     * Indicates if this course is modular
     */
    public function isModular(): bool
    {
        return $this->structure === 'modular';
    }

    /**
     * Get ordered lessons accounting for modules if modular
     */
    public function orderedLessons()
    {
        if (! $this->isModular()) {
            return $this->lessons()->orderBy('order');
        }

        // For modular courses, order by module order then lesson order
        // lessons.course_id — required: modules also has course_id (ambiguous in JOIN)
        return Lesson::where('lessons.course_id', $this->id)
            ->leftJoin('modules', 'lessons.module_id', '=', 'modules.id')
            ->orderBy('modules.order')
            ->orderBy('lessons.order')
            ->select('lessons.*');
    }

    /**
     * Check if a user is enrolled in this course
     */
    public function isEnrolled(User $user): bool
    {
        return $this->students()->where('user_id', $user->id)->exists();
    }

    /**
     * Check if a user is teaching this course
     */
    public function isTeaching(User $user): bool
    {
        return $this->professors()->where('user_id', $user->id)->exists();
    }

    /**
     * Check if a user is tutoring this course
     */
    public function isTutoring(User $user): bool
    {
        return $this->tutors()->where('user_id', $user->id)->exists();
    }

    /**
     * Check if a user has admin access to this course
     */
    public function hasAdminAccess(User $user): bool
    {
        return $user->isAdmin() || $this->isCoreProfessor($user);
    }

    /**
     * Check if a user is the course-level core professor.
     */
    public function isCoreProfessor(User $user): bool
    {
        return $this->isModular()
            && $this->core_professor_id !== null
            && (int) $this->core_professor_id === (int) $user->id;
    }

    /**
     * Check if a user has access to this course through any membership
     */
    public function hasAccess(User $user): bool
    {
        return $this->users()->where('user_id', $user->id)->exists();
    }

    /**
     * Check if a user can manage course content
     */
    public function canManageContent(User $user): bool
    {
        return $this->hasAdminAccess($user)
            || $this->isTeaching($user)
            || $this->isTutoring($user);
    }

    /**
     * Get total course duration in minutes
     */
    public function getTotalDurationAttribute()
    {
        return $this->lessons()->sum('duration_minutes');
    }

    /**
     * Get formatted total duration
     */
    public function getFormattedTotalDurationAttribute()
    {
        $totalMinutes = $this->total_duration;
        if ($totalMinutes === 0) {
            return 'No duration set';
        }

        $hours = intval($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }

        return "{$minutes}m";
    }

    /**
     * Get course statistics
     */
    public function getStatsAttribute()
    {
        return [
            'total_lessons' => $this->lessons()->count(),
            'total_assignments' => $this->assignments()->count(),
            'total_students' => $this->students()->count(),
            'total_duration' => $this->total_duration,
            'formatted_duration' => $this->formatted_total_duration,
        ];
    }

    /**
     * Get next lesson for a user
     */
    public function getNextLessonForUser(User $user)
    {
        $lastCompletedLesson = $user->lessonProgress()
            ->whereHas('lesson', function ($query) {
                $query->where('course_id', $this->id);
            })
            ->where('is_completed', true)
            ->orderBy('completed_at', 'desc')
            ->first();

        if (! $lastCompletedLesson) {
            return $this->lessons()->first();
        }

        return $this->lessons()
            ->where('order', '>', $lastCompletedLesson->lesson->order)
            ->orderBy('order')
            ->first();
    }

    /**
     * Get course completion percentage for a user
     */
    public function getCompletionPercentageForUser(User $user)
    {
        return $user->getCourseProgress($this->id);
    }

    /**
     * Get the course image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/'.$this->image);
        }

        // Return a default placeholder image
        return asset('images/course-placeholder.svg');
    }
}
