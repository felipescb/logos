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
        try {
            $this->user = auth()->user();
            
            if (!$this->user) {
                \Log::error('StudentDashboard: No authenticated user');
                abort(401, __('student.user_not_authenticated'));
            }
            
            \Log::info('StudentDashboard mounted', ['user_id' => $this->user->id]);
        } catch (\Exception $e) {
            \Log::error('StudentDashboard mount error: ' . $e->getMessage());
            throw $e;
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
                
                // Count completed assignments (include course-wide assignments)
                $completedAssignments += Submission::where('user_id', $this->user->id)
                    ->whereHas('assignment', function ($query) use ($course) {
                        $query->where('course_id', $course->id)
                            ->where(function ($q) use ($course) {
                                $q->whereHas('lesson', function ($lessonQuery) use ($course) {
                                    $lessonQuery->where('course_id', $course->id);
                                })->orWhereNull('lesson_id');
                            });
                    })
                    ->count();
                
                // Calculate grades (include course-wide assignments)
                $submissions = Submission::where('user_id', $this->user->id)
                    ->whereHas('assignment', function ($query) use ($course) {
                        $query->where('course_id', $course->id)
                            ->where(function ($q) use ($course) {
                                $q->whereHas('lesson', function ($lessonQuery) use ($course) {
                                    $lessonQuery->where('course_id', $course->id);
                                })->orWhereNull('lesson_id');
                            });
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

            $totalItems = $totalLessons + $totalAssignments;
            $completedItems = $completedLessons + $completedAssignments;
            $overallProgress = $totalItems > 0 ? round(($completedItems / $totalItems) * 100, 1) : 0;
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
        $totalAssignments = $course->assignments->count();
        $totalItems = $totalLessons + $totalAssignments;

        if ($totalItems === 0) return 100;

        $completedLessons = LessonProgress::where('user_id', $this->user->id)
            ->whereHas('lesson', function ($query) use ($course) {
                $query->where('course_id', $course->id);
            })
            ->where('is_completed', true)
            ->count();

        $completedAssignments = Submission::where('user_id', $this->user->id)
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
            ->whereHas('assignment', function ($query) use ($course) {
                $query->where('course_id', $course->id)
                    ->where(function ($q) use ($course) {
                        $q->whereHas('lesson', function ($lessonQuery) use ($course) {
                            $lessonQuery->where('course_id', $course->id);
                        })->orWhereNull('lesson_id');
                    });
            })
            ->count();

        return round(($completedAssignments / $totalAssignments) * 100, 1);
    }

    public function render()
    {
        \Log::info('StudentDashboard render started');
        
        // Initialize default values to prevent undefined variable errors
        $defaultData = [
            'overallProgress' => ['total_courses' => 0, 'overall_progress' => 0, 'completed_assignments' => 0, 'total_assignments' => 0, 'average_grade' => 0],
            'upcomingAssignments' => collect(),
            'recentActivity' => collect(),
            'overdueAssignments' => collect(),
            'recommendations' => [],
        ];

        try {
            // Always get these variables as they might be needed in both views
            $overallProgress = $this->getOverallProgress();
            $upcomingAssignments = $this->getUpcomingAssignments();
            $recentActivity = $this->getRecentActivity();
            $overdueAssignments = $this->getOverdueAssignments();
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
                
            \Log::info('StudentDashboard courses loaded', ['count' => $courses->count()]);
        } catch (\Exception $e) {
            \Log::error('Error loading courses: ' . $e->getMessage());
            $courses = collect()->paginate(12);
        }

        \Log::info('StudentDashboard render completed');
        
        // Check if we should use the old dashboard view
        $viewName = request()->routeIs('student.dashboard.old') 
            ? 'livewire.student.dashboard' 
            : 'livewire.student.dashboard-new';
        
        return view($viewName, [
            'user' => $this->user ?? auth()->user(),
            'courses' => $courses,
            'overallProgress' => $overallProgress,
            'upcomingAssignments' => $upcomingAssignments,
            'recentActivity' => $recentActivity,
            'overdueAssignments' => $overdueAssignments,
            'recommendations' => $recommendations,
            'activeTab' => $this->activeTab,
        ]);
    }
}
