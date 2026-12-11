<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'locale',
        'avatar',
        // Personal Information
        'full_name',
        'social_name',
        'cpf',
        'birth_date',
        'rg_number',
        'phone',
        // Address Information
        'cep',
        'state',
        'city',
        'neighborhood',
        'street',
        'street_number',
        'complement',
        'identity_territory',
        // University Information
        'university',
        'course',
        'university_function',
        'education_level',
        // Socioeconomic Information
        'gender',
        'race_ethnicity',
        'has_disability',
        'disability_type',
        'other_disability_type',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'has_disability' => 'boolean',
        ];
    }

    /**
     * Normalize an email for lookup and comparison.
     */
    public static function normalizeEmail(string $email): string
    {
        return Str::lower(trim($email));
    }

    /**
     * Find a user by email, ignoring case and surrounding whitespace.
     */
    public static function findByNormalizedEmail(string $email, bool $withTrashed = false): ?self
    {
        $query = $withTrashed ? static::withTrashed() : static::query();

        return $query
            ->whereRaw('LOWER(TRIM(email)) = ?', [static::normalizeEmail($email)])
            ->first();
    }

    /**
     * Whether the account is allowed to sign in.
     */
    public function isActive(): bool
    {
        return ! $this->trashed();
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    /**
     * Get the user's avatar URL
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/'.$this->avatar);
        }

        // Return a default placeholder image
        return asset('images/default-avatar.svg');
    }

    /**
     * Check if user has an avatar
     */
    public function hasAvatar(): bool
    {
        return ! empty($this->avatar);
    }

    /**
     * Get avatar display element (either image or initials)
     */
    public function getAvatarDisplayAttribute(): array
    {
        if ($this->hasAvatar()) {
            return [
                'type' => 'image',
                'url' => $this->avatar_url,
                'alt' => $this->name.' avatar',
            ];
        }

        return [
            'type' => 'initials',
            'text' => $this->initials(),
            'background' => $this->getAvatarBackgroundColor(),
        ];
    }

    /**
     * Get a consistent background color for user initials
     */
    public function getAvatarBackgroundColor(): string
    {
        $colors = [
            'bg-blue-500', 'bg-green-500', 'bg-purple-500', 'bg-pink-500',
            'bg-indigo-500', 'bg-yellow-500', 'bg-red-500', 'bg-teal-500',
        ];

        // Use user ID to consistently assign the same color
        $index = $this->id % count($colors);

        return $colors[$index];
    }

    /**
     * Check if user is an admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check whether this admin can impersonate users.
     */
    public function canImpersonateUsers(): bool
    {
        return $this->isAdmin();
    }

    /**
     * Check if user is a professor
     */
    public function isProfessor(): bool
    {
        return $this->role === 'professor';
    }

    /**
     * Check if user is a student
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * Get courses where user is a professor
     */
    public function teachingCourses()
    {
        return $this->belongsToMany(Course::class, 'course_user')
            ->wherePivot('role', 'professor')
            ->withTimestamps();
    }

    /**
     * Get modules where user is a professor
     */
    public function teachingModules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'module_user')
            ->wherePivot('role', 'professor')
            ->withTimestamps();
    }

    /**
     * Get courses where user is a student
     */
    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'course_user')
            ->wherePivot('role', 'student')
            ->withTimestamps();
    }

    /**
     * Get courses where user is a tutor
     */
    public function tutoringCourses()
    {
        return $this->belongsToMany(Course::class, 'course_user')
            ->wherePivot('role', 'tutor')
            ->withTimestamps();
    }

    /**
     * Check if the user is a tutor in at least one course
     */
    public function isTutorInAnyCourse(): bool
    {
        return $this->courseRelationships()->where('role', 'tutor')->exists();
    }

    /**
     * Get all course relationships
     */
    public function courseRelationships()
    {
        return $this->hasMany(CourseUser::class);
    }

    /**
     * Get student submissions
     */
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Get lesson progress for this user
     */
    public function lessonProgress()
    {
        return $this->hasMany(LessonProgress::class);
    }

    /**
     * Get notification preferences for this user
     */
    public function notificationPreferences()
    {
        return $this->hasMany(NotificationPreference::class);
    }

    /**
     * Get progress for a specific lesson
     */
    public function getLessonProgress($lessonId)
    {
        return $this->lessonProgress()->where('lesson_id', $lessonId)->first();
    }

    /**
     * Get overall course progress (lessons + assignments)
     */
    public function getCourseProgress($courseId)
    {
        $course = Course::with(['lessons', 'assignments'])->find($courseId);
        if (! $course) {
            return 0;
        }

        $totalLessons = $course->lessons->count();
        $totalAssignments = $course->assignments->count();
        $totalItems = $totalLessons + $totalAssignments;

        if ($totalItems === 0) {
            return 100;
        }

        $completedLessons = $this->lessonProgress()
            ->whereHas('lesson', function ($query) use ($courseId) {
                $query->where('course_id', $courseId);
            })
            ->where('is_completed', true)
            ->count();

        $completedAssignments = Submission::where('user_id', $this->id)
            ->whereHas('assignment', function ($query) use ($course) {
                $query->where('course_id', $course->id)
                    ->where(function ($q) use ($course) {
                        $q->whereHas('lesson', function ($lessonQuery) use ($course) {
                            $lessonQuery->where('course_id', $course->id);
                        })->orWhereNull('lesson_id');
                    });
            })
            ->count();

        $completedItems = $completedLessons + $completedAssignments;

        return round(($completedItems / $totalItems) * 100, 1);
    }
}
