<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Course;
use App\Models\Submission;
use App\Models\LessonProgress;
use Livewire\Component;
use Carbon\Carbon;

class AdminDashboard extends Component
{
    public $systemStats = [];
    public $recentActivity = [];
    public $courseStats = [];
    public $userStats = [];

    public function mount()
    {
        $this->loadSystemStats();
        $this->loadRecentActivity();
        $this->loadCourseStats();
        $this->loadUserStats();
    }

    public function loadSystemStats()
    {
        $this->systemStats = [
            'total_users' => User::count(),
            'total_courses' => Course::count(),
            'total_submissions' => Submission::count(),
            'active_sessions' => $this->getActiveSessions(),
            'system_health' => $this->getSystemHealth(),
        ];
    }

    public function loadRecentActivity()
    {
        $this->recentActivity = [
            'recent_enrollments' => $this->getRecentEnrollments(),
            'recent_submissions' => $this->getRecentSubmissions(),
            'recent_grades' => $this->getRecentGrades(),
            'system_alerts' => $this->getSystemAlerts(),
        ];
    }

    public function loadCourseStats()
    {
        $this->courseStats = [
            'completion_rates' => $this->getCourseCompletionRates(),
            'popular_courses' => $this->getPopularCourses(),
            'course_engagement' => $this->getCourseEngagement(),
        ];
    }

    public function loadUserStats()
    {
        $this->userStats = [
            'user_growth' => $this->getUserGrowth(),
            'role_distribution' => $this->getRoleDistribution(),
            'active_users' => $this->getActiveUsers(),
        ];
    }

    public function getActiveSessions()
    {
        // For now, return a placeholder. In production, you'd track actual sessions
        return rand(15, 45);
    }

    public function getSystemHealth()
    {
        // Check various system health indicators
        $health = 100;
        
        // Check if there are any courses without lessons
        $coursesWithoutLessons = Course::whereDoesntHave('lessons')->count();
        if ($coursesWithoutLessons > 0) $health -= 10;
        
        // Check if there are any users without roles
        $usersWithoutRoles = User::whereNull('role')->count();
        if ($usersWithoutRoles > 0) $health -= 15;
        
        return max(0, $health);
    }

    public function getRecentEnrollments()
    {
        return \DB::table('course_user')
            ->join('users', 'course_user.user_id', '=', 'users.id')
            ->join('courses', 'course_user.course_id', '=', 'courses.id')
            ->select('users.name as user_name', 'courses.name as course_name', 'course_user.created_at')
            ->orderBy('course_user.created_at', 'desc')
            ->limit(5)
            ->get();
    }

    public function getRecentSubmissions()
    {
        return Submission::with(['student', 'assignment.lesson.course'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    public function getRecentGrades()
    {
        return Submission::with(['student', 'assignment.lesson.course'])
            ->whereNotNull('grade')
            ->orderBy('graded_at', 'desc')
            ->limit(5)
            ->get();
    }

    public function getSystemAlerts()
    {
        $alerts = [];
        
        // Check for overdue assignments
        $overdueAssignments = \App\Models\Assignment::where('due_date', '<', now())
            ->whereDoesntHave('submissions')
            ->count();
        
        if ($overdueAssignments > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "{$overdueAssignments} assignments are overdue",
                'icon' => '⚠️'
            ];
        }
        
        // Check for courses without professors
        $coursesWithoutProfessors = Course::whereDoesntHave('professors')->count();
        if ($coursesWithoutProfessors > 0) {
            $alerts[] = [
                'type' => 'error',
                'message' => "{$coursesWithoutProfessors} courses have no professors assigned",
                'icon' => '🚨'
            ];
        }
        
        // Check for inactive users
        $inactiveUsers = User::where('last_login_at', '<', now()->subDays(30))->count();
        if ($inactiveUsers > 0) {
            $alerts[] = [
                'type' => 'info',
                'message' => "{$inactiveUsers} users haven't logged in for 30+ days",
                'icon' => 'ℹ️'
            ];
        }
        
        return $alerts;
    }

    public function getCourseCompletionRates()
    {
        $courses = Course::withCount(['students', 'lessons'])->get();
        
        return $courses->map(function ($course) {
            $completedLessons = LessonProgress::whereHas('lesson', function ($query) use ($course) {
                $query->where('course_id', $course->id);
            })->where('is_completed', true)->count();
            
            $totalLessons = $course->lessons->count();
            $completionRate = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100, 1) : 0;
            
            return [
                'course_name' => $course->name,
                'completion_rate' => $completionRate,
                'total_students' => $course->students_count,
            ];
        })->sortByDesc('completion_rate')->take(5);
    }

    public function getPopularCourses()
    {
        return Course::withCount('students')
            ->orderBy('students_count', 'desc')
            ->limit(5)
            ->get();
    }

    public function getCourseEngagement()
    {
        $totalSubmissions = Submission::count();
        $totalUsers = User::where('role', 'student')->count();
        
        return [
            'avg_submissions_per_student' => $totalUsers > 0 ? round($totalSubmissions / $totalUsers, 1) : 0,
            'total_course_interactions' => LessonProgress::count() + Submission::count(),
        ];
    }

    public function getUserGrowth()
    {
        $lastMonth = User::where('created_at', '>=', now()->subMonth())->count();
        $previousMonth = User::whereBetween('created_at', [now()->subMonths(2), now()->subMonth()])->count();
        
        $growthRate = $previousMonth > 0 ? round((($lastMonth - $previousMonth) / $previousMonth) * 100, 1) : 0;
        
        return [
            'new_users_this_month' => $lastMonth,
            'growth_rate' => $growthRate,
        ];
    }

    public function getRoleDistribution()
    {
        return [
            'students' => User::where('role', 'student')->count(),
            'professors' => User::where('role', 'professor')->count(),
            'admins' => User::where('role', 'admin')->count(),
        ];
    }

    public function getActiveUsers()
    {
        // For now, return users who have logged in recently
        // In production, you'd track actual activity
        return User::where('last_login_at', '>=', now()->subDays(7))->count();
    }

    public function render()
    {
        return view('livewire.admin.admin-dashboard');
    }
}
