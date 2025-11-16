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
        'module_id',
        'title',
        'content',
        'image',
        'video_url',
        'duration_minutes',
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
     * Get the module that owns this lesson (optional for modular courses)
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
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
        if ($this->module_id) {
            // Within same module
            $nextInModule = $this->module->lessons()
                ->where('order', '>', $this->order)
                ->orderBy('order')
                ->first();
            if ($nextInModule) {
                return $nextInModule;
            }
            // Next module's first lesson
            $nextModule = $this->course->modules()
                ->where('order', '>', $this->module->order)
                ->orderBy('order')
                ->first();
            if ($nextModule) {
                return $nextModule->lessons()->orderBy('order')->first();
            }
            return null;
        }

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
        if ($this->module_id) {
            // Within same module
            $prevInModule = $this->module->lessons()
                ->where('order', '<', $this->order)
                ->orderBy('order', 'desc')
                ->first();
            if ($prevInModule) {
                return $prevInModule;
            }
            // Previous module's last lesson
            $prevModule = $this->course->modules()
                ->where('order', '<', $this->module->order)
                ->orderBy('order', 'desc')
                ->first();
            if ($prevModule) {
                return $prevModule->lessons()->orderBy('order', 'desc')->first();
            }
            return null;
        }

        return $this->course->lessons()
                           ->where('order', '<', $this->order)
                           ->orderBy('order', 'desc')
                           ->first();
    }

    /**
     * Get progress records for this lesson
     */
    public function progress()
    {
        return $this->hasMany(LessonProgress::class);
    }

    /**
     * Get progress for a specific user
     */
    public function getUserProgress($userId)
    {
        return $this->progress()->where('user_id', $userId)->first();
    }

    /**
     * Get completion rate for this lesson
     */
    public function getCompletionRateAttribute()
    {
        $totalStudents = $this->course->students()->count();
        if ($totalStudents === 0) return 0;

        $completedStudents = $this->progress()->where('is_completed', true)->count();
        return round(($completedStudents / $totalStudents) * 100, 1);
    }

    /**
     * Get the YouTube video ID from the video URL
     */
    public function getVideoIdAttribute()
    {
        if (!$this->video_url) {
            return null;
        }

        $url = trim($this->video_url);
        
        // Handle various YouTube URL formats
        $patterns = [
            // Standard watch URLs: youtube.com/watch?v=VIDEO_ID
            '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/i',
            // Short URLs: youtu.be/VIDEO_ID
            '/youtu\.be\/([a-zA-Z0-9_-]{11})/i',
            // Embed URLs: youtube.com/embed/VIDEO_ID
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/i',
            // Mobile URLs: m.youtube.com/watch?v=VIDEO_ID
            '/m\.youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/i',
            // Shorts URLs: youtube.com/shorts/VIDEO_ID
            '/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/i',
            // With additional parameters: youtube.com/watch?v=VIDEO_ID&feature=share
            '/youtube\.com\/.*[?&]v=([a-zA-Z0-9_-]{11})/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Get the embedded video URL (YouTube or Google Meet)
     */
    public function getEmbedUrlAttribute()
    {
        if (!$this->video_url) {
            return null;
        }

        $url = trim($this->video_url);

        // Check if already an embed URL (clean it up if it has parameters)
        if (preg_match('/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/i', $url, $matches)) {
            return "https://www.youtube.com/embed/{$matches[1]}";
        }

        // YouTube - extract video ID and convert to embed URL
        if ($videoId = $this->video_id) {
            return "https://www.youtube.com/embed/{$videoId}";
        }

        // Google Meet link formats: https://meet.google.com/abc-defg-hij or with params
        if (preg_match('/https?:\\/\\/meet\\.google\\.com\\/[a-z]{3}-[a-z]{4}-[a-z]{3}/i', $url)) {
            // For Meet, we can embed by using the original URL in an iframe
            return $url;
        }

        // Fallback: return the raw URL for iframe usage (frontend JS will handle conversion)
        return $url;
    }

    /**
     * Check if lesson has a video
     */
    public function hasVideo()
    {
        return !empty($this->video_url);
    }

    /**
     * Get formatted duration (e.g., "1h 30m" or "45m")
     */
    public function getFormattedDurationAttribute()
    {
        if (!$this->duration_minutes) {
            return null;
        }

        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}m";
        } elseif ($hours > 0) {
            return "{$hours}h";
        } else {
            return "{$minutes}m";
        }
    }

    /**
     * Get the lesson image URL
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('images/lesson-placeholder.svg');
        }

        return asset('storage/' . $this->image);
    }

    /**
     * Check if lesson has an image
     */
    public function hasImage()
    {
        return !empty($this->image);
    }

    /**
     * Get the video thumbnail URL (for YouTube videos)
     */
    public function getVideoThumbnailUrlAttribute()
    {
        if (!$this->hasVideo()) {
            return null;
        }

        // For YouTube videos, generate thumbnail URL
        if ($videoId = $this->video_id) {
            // Use hqdefault as primary (more reliable than maxresdefault)
            // maxresdefault doesn't exist for all videos
            return "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg";
        }

        // For Google Meet or other video sources, return null (no thumbnail available)
        return null;
    }

    /**
     * Check if video thumbnail is available (YouTube only)
     */
    public function hasVideoThumbnail()
    {
        return $this->video_thumbnail_url !== null;
    }
}
