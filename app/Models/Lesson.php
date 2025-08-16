<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'course_id',
        'title',
        'content',
        'order',
    ];

    /**
     * Get the course that owns this lesson
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the assignments for this lesson
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    /**
     * Get the next lesson in the course
     */
    public function nextLesson()
    {
        return $this->course->lessons()
                           ->where('order', '>', $this->order)
                           ->orderBy('order')
                           ->first();
    }

    /**
     * Get the previous lesson in the course
     */
    public function previousLesson()
    {
        return $this->course->lessons()
                           ->where('order', '<', $this->order)
                           ->orderBy('order', 'desc')
                           ->first();
    }
}
