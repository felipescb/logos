<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Module extends Model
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
        'description',
        'order',
        'primary_professor_id',
        'image',
    ];

    /**
     * Get the course this module belongs to
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the lessons in this module
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    /**
     * Get the module image URL
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        // Add timestamp to prevent browser caching
        $url = asset('storage/' . $this->image);
        return $url . '?t=' . $this->updated_at->timestamp;
    }

    /**
     * Professors assigned to this module
     */
    public function professors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'module_user')
            ->wherePivot('role', 'professor')
            ->withTimestamps();
    }

    /**
     * Primary professor for this module
     */
    public function primaryProfessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'primary_professor_id');
    }

    /**
     * Get the module materials (files not tied to a lesson or assignment)
     */
    public function materials(): MorphMany
    {
        return $this->morphMany(FileAttachment::class, 'attachable')->orderBy('created_at', 'desc');
    }

    protected static function booted(): void
    {
        static::created(function (Module $module) {
            // Ensure a module has a primary professor and at least one professor in pivot
            if (!$module->primary_professor_id) {
                $firstProfessor = $module->course?->professors()->first();
                if ($firstProfessor) {
                    $module->primary_professor_id = $firstProfessor->id;
                    $module->saveQuietly();
                }
            }

            if (!$module->professors()->exists()) {
                $profId = $module->primary_professor_id ?? $module->course?->professors()->value('users.id');
                if ($profId) {
                    $module->professors()->attach($profId, ['role' => 'professor']);
                }
            }
        });
    }
}


