<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Announcement extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'course_id',
        'user_id',
        'title',
        'content',
        'type',
        'priority',
        'is_active',
        'expires_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Get the course that owns this announcement
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the user who created this announcement
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get only active announcements
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    });
    }

    /**
     * Scope to get announcements for a specific course
     */
    public function scopeForCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }

    /**
     * Scope to get announcements by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to get announcements by priority
     */
    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Check if the announcement is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Get the CSS class for the announcement type
     */
    public function getTypeClassAttribute(): string
    {
        return match ($this->type) {
            'info' => 'bg-blue-50 border-blue-200 text-blue-800',
            'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-800',
            'success' => 'bg-green-50 border-green-200 text-green-800',
            'urgent' => 'bg-red-50 border-red-200 text-red-800',
            default => 'bg-gray-50 border-gray-200 text-gray-800',
        };
    }

    /**
     * Get the icon for the announcement type
     */
    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'info' => 'information-circle',
            'warning' => 'exclamation-triangle',
            'success' => 'check-circle',
            'urgent' => 'exclamation-circle',
            default => 'information-circle',
        };
    }

    /**
     * Get the priority badge class
     */
    public function getPriorityClassAttribute(): string
    {
        return match ($this->priority) {
            'low' => 'bg-gray-100 text-gray-800',
            'normal' => 'bg-blue-100 text-blue-800',
            'high' => 'bg-orange-100 text-orange-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
