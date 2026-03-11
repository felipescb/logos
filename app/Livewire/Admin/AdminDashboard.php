<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Course;
use App\Models\Submission;
use Livewire\Component;
use Carbon\Carbon;

class AdminDashboard extends Component
{
    public string $layout = 'default';
    public $systemStats = [];
    public $recentActivity = [];
    public $userStats = [];

    public function mount()
    {
        $this->loadSystemStats();
        $this->loadRecentActivity();
        $this->loadUserStats();
    }

    public function loadSystemStats()
    {
        $this->systemStats = [
            'total_users' => User::count(),
            'total_courses' => Course::count(),
            'total_submissions' => Submission::count(),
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


    public function loadUserStats()
    {
        $this->userStats = [
            'user_growth' => $this->getUserGrowth(),
            'role_distribution' => $this->getRoleDistribution(),
            'active_users' => $this->getActiveUsers(),
        ];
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
                'message' => __('admin.assignments_overdue', ['count' => $overdueAssignments]),
                'icon' => '⚠️'
            ];
        }
        
        // Check for courses without professors
        $coursesWithoutProfessors = Course::whereDoesntHave('professors')->count();
        if ($coursesWithoutProfessors > 0) {
            $alerts[] = [
                'type' => 'error',
                'message' => __('admin.courses_no_professors', ['count' => $coursesWithoutProfessors]),
                'icon' => '🚨'
            ];
        }
        
        // Check for inactive users
        $inactiveUsers = User::where('last_login_at', '<', now()->subDays(30))->count();
        if ($inactiveUsers > 0) {
            $alerts[] = [
                'type' => 'info',
                'message' => __('admin.users_inactive', ['count' => $inactiveUsers]),
                'icon' => 'ℹ️'
            ];
        }
        
        return $alerts;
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
        $view = $this->layout === 'new'
            ? 'livewire.admin.system-overview'
            : 'livewire.admin.admin-dashboard';

        return view($view);
    }
}
