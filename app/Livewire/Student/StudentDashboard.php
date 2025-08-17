<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\Submission;
use App\Models\LessonProgress;
use App\Models\Assignment;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class StudentDashboard extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedCourse = null;
    public $user;
    public $activeTab = 'overview';

    public function mount()
    {
        $this->user = auth()->user();
        
        if (!$this->user) {
            abort(401, 'User not authenticated');
        }
        
        // Check if a course is specified in the URL
        if (request()->has('course')) {
            $courseId = request()->get('course');
            $this->selectCourse($courseId);
        }
    }

    public function selectCourse($courseId)
    {
        $this->selectedCourse = Course::with(['lessons', 'assignments', 'professors'])->findOrFail($courseId);
        $this->resetPage();
    }

    public function backToCourses()
    {
        $this->selectedCourse = null;
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    /**
     * Get student's overall progress across all courses
     */
    public function getOverallProgress()
    {
        try {
            // Safety check for user
            if (!$this->user || !$this->user->id) {
                \Log::warning('getOverallProgress: No user available');
                return [
                    'total_courses' => 0,
                    'completed_courses' => 0,
                    'overall_progress' => 0,
                    'total_lessons' => 0,
                    'completed_lessons' => 0,
                    'total_assignments' => 0,
                    'completed_assignments' => 0,
                    'average_grade' => 0
                ];
            }
            
            \Log::info('getOverallProgress called', ['user_id' => $this->user->id]);
            
            $enrolledCourses = $this->user->enrolledCourses()->with(['lessons', 'assignments'])->get();
            
            \Log::info('Enrolled courses count', ['count' => $enrolledCourses->count()]);
            
            if ($enrolledCourses->isEmpty()) {
                return [
                    'total_courses' => 0,
                    'completed_courses' => 0,
                    'overall_progress' => 0,
                    'total_lessons' => 0,
                    'completed_lessons' => 0,
                    'total_assignments' => 0,
                    'completed_assignments' => 0,
                    'average_grade' => 0
                ];
            }

        $totalLessons = 0;
        $completedLessons = 0;
        $totalAssignments = 0;
        $completedAssignments = 0;
        $totalGrade = 0;
        $gradedSubmissions = 0;

        foreach ($enrolledCourses as $course) {
            $totalLessons += $course->lessons->count();
            $totalAssignments += $course->assignments->count();
            
            // Count completed lessons
            $completedLessons += LessonProgress::where('user_id', $this->user->id)
                ->whereHas('lesson', function ($query) use ($course) {
                    $query->where('course_id', $course->id);
                })
                ->where('is_completed', true)
                ->count();
            
            // Count completed assignments
            $completedAssignments += Submission::where('user_id', $this->user->id)
                ->whereHas('assignment.lesson', function ($query) use ($course) {
                    $query->where('course_id', $course->id);
                })
                ->count();
            
            // Calculate grades
            $submissions = Submission::where('user_id', $this->user->id)
                ->whereHas('assignment.lesson', function ($query) use ($course) {
                    $query->where('course_id', $course->id);
                })
                ->whereNotNull('grade')
                ->get();
            
            foreach ($submissions as $submission) {
                if ($submission->grade !== null) {
                    $totalGrade += ($submission->grade / $submission->assignment->max_grade) * 100;
                    $gradedSubmissions++;
                }
            }
        }

        $overallProgress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100, 1) : 0;
        $averageGrade = $gradedSubmissions > 0 ? round($totalGrade / $gradedSubmissions, 1) : 0;

        return [
            'total_courses' => $enrolledCourses->count(),
            'completed_courses' => 0, // Could implement course completion logic
            'overall_progress' => $overallProgress,
            'total_lessons' => $totalLessons,
            'completed_lessons' => $completedLessons,
            'total_assignments' => $totalAssignments,
            'completed_assignments' => $completedAssignments,
            'average_grade' => $averageGrade
        ];
        } catch (\Exception $e) {
            \Log::error('getOverallProgress error: ' . $e->getMessage());
            return [
                'total_courses' => 0,
                'completed_courses' => 0,
                'overall_progress' => 0,
                'total_lessons' => 0,
                'completed_lessons' => 0,
                'total_assignments' => 0,
                'completed_assignments' => 0,
                'average_grade' => 0
            ];
        }
    }

    /**
     * Get upcoming assignments with deadlines
     */
    public function getUpcomingAssignments()
    {
        return Assignment::whereHas('lesson.course', function ($query) {
                $query->whereIn('id', $this->user->enrolledCourses()->pluck('courses.id'));
            })
            ->where('due_date', '>', now())
            ->where('due_date', '<=', now()->addDays(7))
            ->with(['lesson.course'])
            ->orderBy('due_date')
            ->limit(5)
            ->get();
    }

    /**
     * Get recent submissions and grades
     */
    public function getRecentActivity()
    {
        return Submission::where('user_id', $this->user->id)
            ->with(['assignment.lesson.course'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get overdue assignments
     */
    public function getOverdueAssignments()
    {
        return Assignment::whereHas('lesson.course', function ($query) {
                $query->whereIn('id', $this->user->enrolledCourses()->pluck('courses.id'));
            })
            ->where('due_date', '<', now())
            ->whereDoesntHave('submissions', function ($query) {
                $query->where('user_id', $this->user->id);
            })
            ->with(['lesson.course'])
            ->orderBy('due_date')
            ->limit(5)
            ->get();
    }

    /**
     * Get student's achievements and badges
     */
    public function getStudentAchievements()
    {
        $achievements = [];
        
        // Course completion achievements
        $enrolledCourses = $this->user->enrolledCourses()->count();
        if ($enrolledCourses >= 1) $achievements[] = ['name' => 'First Course', 'icon' => '🎓', 'description' => 'Enrolled in your first course'];
        if ($enrolledCourses >= 3) $achievements[] = ['name' => 'Course Explorer', 'icon' => '🗺️', 'description' => 'Enrolled in 3+ courses'];
        if ($enrolledCourses >= 5) $achievements[] = ['name' => 'Course Master', 'icon' => '👑', 'description' => 'Enrolled in 5+ courses'];
        
        // Assignment achievements
        $totalSubmissions = $this->user->submissions()->count();
        if ($totalSubmissions >= 1) $achievements[] = ['name' => 'First Submission', 'icon' => '📝', 'description' => 'Submitted your first assignment'];
        if ($totalSubmissions >= 10) $achievements[] = ['name' => 'Dedicated Student', 'icon' => '💪', 'description' => 'Submitted 10+ assignments'];
        if ($totalSubmissions >= 25) $achievements[] = ['name' => 'Assignment Champion', 'icon' => '🏆', 'description' => 'Submitted 25+ assignments'];
        
        // Grade achievements
        $highGrades = $this->user->submissions()->whereNotNull('grade')->whereRaw('grade >= (max_grade * 0.9)')->count();
        if ($highGrades >= 1) $achievements[] = ['name' => 'High Achiever', 'icon' => '⭐', 'description' => 'Got 90%+ on an assignment'];
        if ($highGrades >= 5) $achievements[] = ['name' => 'Excellence', 'icon' => '🌟', 'description' => 'Got 90%+ on 5+ assignments'];
        
        return $achievements;
    }

    /**
     * Get student's learning streak
     */
    public function getLearningStreak()
    {
        // This would typically be calculated from login activity or lesson completion
        // For now, we'll return a placeholder
        return [
            'current_streak' => 3,
            'longest_streak' => 7,
            'last_activity' => now()->subDays(1)
        ];
    }

    /**
     * Get recommended next actions
     */
    public function getRecommendedActions()
    {
        $recommendations = [];
        
        // Check for overdue assignments
        if ($this->getOverdueAssignments()->count() > 0) {
            $recommendations[] = [
                'type' => 'urgent',
                'message' => 'You have overdue assignments that need attention',
                'action' => 'View overdue assignments',
                'icon' => '⚠️'
            ];
        }
        
        // Check for upcoming deadlines
        $upcoming = $this->getUpcomingAssignments();
        if ($upcoming->count() > 0) {
            $recommendations[] = [
                'type' => 'info',
                'message' => 'You have assignments due soon',
                'action' => 'Review upcoming deadlines',
                'icon' => '📅'
            ];
        }
        
        // Check for low progress courses
        $lowProgressCourses = $this->user->enrolledCourses()->get()->filter(function ($course) {
            $progress = $this->getCourseProgress($course->id);
            return $progress < 30;
        });
        
        if ($lowProgressCourses->count() > 0) {
            $recommendations[] = [
                'type' => 'suggestion',
                'message' => 'Some courses have low progress',
                'action' => 'Continue learning',
                'icon' => '📚'
            ];
        }
        
        return $recommendations;
    }

    /**
     * Get course progress for a specific course
     */
    public function getCourseProgress($courseId)
    {
        $course = Course::with(['lessons', 'assignments'])->find($courseId);
        if (!$course) return 0;

        $totalLessons = $course->lessons->count();
        if ($totalLessons === 0) return 100;

        $completedLessons = LessonProgress::where('user_id', $this->user->id)
            ->whereHas('lesson', function ($query) use ($course) {
                $query->where('course_id', $course->id);
            })
            ->where('is_completed', true)
            ->count();

        return round(($completedLessons / $totalLessons) * 100, 1);
    }

    /**
     * Get assignment completion for a specific course
     */
    public function getAssignmentCompletion($courseId)
    {
        $course = Course::with(['assignments'])->find($courseId);
        if (!$course) return 0;

        $totalAssignments = $course->assignments->count();
        if ($totalAssignments === 0) return 100;

        $completedAssignments = Submission::where('user_id', $this->user->id)
            ->whereHas('assignment.lesson', function ($query) use ($course) {
                $query->where('course_id', $course->id);
            })
            ->count();

        return round(($completedAssignments / $totalAssignments) * 100, 1);
    }

    public function render()
    {
        // Initialize default values to prevent undefined variable errors
        $defaultData = [
            'overallProgress' => ['total_courses' => 0, 'overall_progress' => 0, 'completed_assignments' => 0, 'total_assignments' => 0, 'average_grade' => 0],
            'upcomingAssignments' => collect(),
            'recentActivity' => collect(),
            'overdueAssignments' => collect(),
            'achievements' => [],
            'learningStreak' => ['current_streak' => 0, 'longest_streak' => 0, 'last_activity' => now()],
            'recommendations' => [],
        ];

        try {
            // Always get these variables as they might be needed in both views
            $overallProgress = $this->getOverallProgress();
            $upcomingAssignments = $this->getUpcomingAssignments();
            $recentActivity = $this->getRecentActivity();
            $overdueAssignments = $this->getOverdueAssignments();
            $achievements = $this->getStudentAchievements();
            $learningStreak = $this->getLearningStreak();
            $recommendations = $this->getRecommendedActions();

            // Debug: Check what's happening
            \Log::info('StudentDashboard render', [
                'selectedCourse' => $this->selectedCourse ? $this->selectedCourse->id : null,
                'overallProgress' => $overallProgress,
                'user_id' => $this->user->id ?? null
            ]);
        } catch (\Exception $e) {
            \Log::error('StudentDashboard render error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            // Use default values on error
            $overallProgress = $defaultData['overallProgress'];
            $upcomingAssignments = $defaultData['upcomingAssignments'];
            $recentActivity = $defaultData['recentActivity'];
            $overdueAssignments = $defaultData['overdueAssignments'];
            $achievements = $defaultData['achievements'];
            $learningStreak = $defaultData['learningStreak'];
            $recommendations = $defaultData['recommendations'];
        }

        if ($this->selectedCourse) {
            // Course detail view
            return view('livewire.student.dashboard', [
                'user' => $this->user ?? auth()->user(),
                'selectedCourse' => $this->selectedCourse,
                'courseProgress' => $this->getCourseProgress($this->selectedCourse->id),
                'assignmentCompletion' => $this->getAssignmentCompletion($this->selectedCourse->id),
                'overallProgress' => $overallProgress,
                'upcomingAssignments' => $upcomingAssignments,
                'recentActivity' => $recentActivity,
                'overdueAssignments' => $overdueAssignments,
                'achievements' => $achievements,
                'learningStreak' => $learningStreak,
                'recommendations' => $recommendations,
                'activeTab' => $this->activeTab,
            ]);
        }

        // Main dashboard view
        try {
            $courses = $this->user->enrolledCourses()
                ->when($this->search, function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('description', 'like', '%' . $this->search . '%');
                })
                ->withCount(['lessons', 'assignments'])
                ->orderBy('name')
                ->paginate(12);
        } catch (\Exception $e) {
            \Log::error('Error loading courses: ' . $e->getMessage());
            $courses = collect()->paginate(12);
        }

        return view('livewire.student.dashboard', [
            'user' => $this->user ?? auth()->user(),
            'courses' => $courses,
            'overallProgress' => $overallProgress,
            'upcomingAssignments' => $upcomingAssignments,
            'recentActivity' => $recentActivity,
            'overdueAssignments' => $overdueAssignments,
            'achievements' => $achievements,
            'learningStreak' => $learningStreak,
            'recommendations' => $recommendations,
            'activeTab' => $this->activeTab,
        ]);
    }
}
