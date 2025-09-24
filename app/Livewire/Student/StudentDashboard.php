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
    public $user;
    public $activeTab = 'overview';

    public function mount()
    {
        $this->user = auth()->user();
        
        if (!$this->user) {
            abort(401, __('student.user_not_authenticated'));
        }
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
        if ($enrolledCourses >= 1) $achievements[] = ['name' => __('student.achievement_first_course_name'), 'icon' => '🎓', 'description' => __('student.achievement_first_course_desc')];
        if ($enrolledCourses >= 3) $achievements[] = ['name' => __('student.achievement_course_explorer_name'), 'icon' => '🗺️', 'description' => __('student.achievement_course_explorer_desc')];
        if ($enrolledCourses >= 5) $achievements[] = ['name' => __('student.achievement_course_master_name'), 'icon' => '👑', 'description' => __('student.achievement_course_master_desc')];
        
        // Assignment achievements
        $totalSubmissions = $this->user->submissions()->count();
        if ($totalSubmissions >= 1) $achievements[] = ['name' => __('student.achievement_first_submission_name'), 'icon' => '📝', 'description' => __('student.achievement_first_submission_desc')];
        if ($totalSubmissions >= 10) $achievements[] = ['name' => __('student.achievement_dedicated_student_name'), 'icon' => '💪', 'description' => __('student.achievement_dedicated_student_desc')];
        if ($totalSubmissions >= 25) $achievements[] = ['name' => __('student.achievement_assignment_champion_name'), 'icon' => '🏆', 'description' => __('student.achievement_assignment_champion_desc')];
        
        // Grade achievements
        $highGrades = $this->user->submissions()->whereNotNull('grade')->whereRaw('grade >= (max_grade * 0.9)')->count();
        if ($highGrades >= 1) $achievements[] = ['name' => __('student.achievement_high_achiever_name'), 'icon' => '⭐', 'description' => __('student.achievement_high_achiever_desc')];
        if ($highGrades >= 5) $achievements[] = ['name' => __('student.achievement_excellence_name'), 'icon' => '🌟', 'description' => __('student.achievement_excellence_desc')];
        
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
                'message' => __('student.overdue_assignments_message'),
                'action' => __('student.view_overdue_assignments'),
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

        // Main dashboard view
        try {
            $courses = $this->user->enrolledCourses()
                ->when($this->search, function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('description', 'like', '%' . $this->search . '%');
                })
                ->withCount(['lessons', 'assignments'])
                ->with('professors')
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
