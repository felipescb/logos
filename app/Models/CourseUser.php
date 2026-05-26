<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CourseUser extends Pivot
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'course_user';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'course_id',
        'user_id',
        'role',
    ];

    /**
     * Get the course associated with this relationship
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the user associated with this relationship
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if the user is a professor in this course
     */
    public function isProfessor(): bool
    {
        return $this->role === 'professor';
    }

    /**
     * Check if the user is a student in this course
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * Check if the user is a tutor in this course
     */
    public function isTutor(): bool
    {
        return $this->role === 'tutor';
    }
}
