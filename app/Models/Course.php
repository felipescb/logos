<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    ];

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
     * Get all users associated with this course
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_user')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    /**
     * Get the lessons for this course
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    /**
     * Get all assignments for this course through lessons
     */
    public function assignments()
    {
        return $this->hasManyThrough(Assignment::class, Lesson::class);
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
     * Check if a user has access to this course (either as student or professor)
     */
    public function hasAccess(User $user): bool
    {
        return $this->users()->where('user_id', $user->id)->exists();
    }
}
