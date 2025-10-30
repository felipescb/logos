<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use App\Livewire\Professor\Dashboard;
use App\Livewire\Professor\CourseManagement;
use App\Livewire\Professor\GradeAssignment;
use App\Livewire\Student\Dashboard as StudentDashboard;
use App\Livewire\Student\AssignmentSubmission;
use App\Livewire\Admin\UserManagement;
use App\Livewire\Admin\CourseManagement as AdminCourseManagement;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Set Carbon's default locale based on app locale
        Carbon::setLocale(config('app.locale', 'pt_BR'));
        
        // Register Livewire components
        Livewire::component('professor.dashboard', Dashboard::class);
        Livewire::component('professor.course-management', CourseManagement::class);
        Livewire::component('professor.grade-assignment', GradeAssignment::class);
        Livewire::component('professor.student-tracking', \App\Livewire\Professor\StudentTracking::class);
        Livewire::component('student.dashboard', StudentDashboard::class);
        Livewire::component('student.assignment-submission', AssignmentSubmission::class);
        Livewire::component('admin.user-management', UserManagement::class);
        Livewire::component('admin.course-management', AdminCourseManagement::class);
        Livewire::component('admin.courses-list', \App\Livewire\Admin\CoursesList::class);
    }
}
