<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use App\Livewire\Professor\Dashboard;
use App\Livewire\Professor\SubmissionsToCorrect;
use App\Livewire\Professor\SubmissionHistory;
use App\Livewire\Professor\CourseManagement;
use App\Livewire\Professor\GradeAssignment;
use App\Livewire\Student\Dashboard as StudentDashboard;
use App\Livewire\Student\AssignmentSubmission;
use App\Livewire\Admin\UserManagement;
use App\Livewire\Admin\CourseManagement as AdminCourseManagement;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;
use App\Mail\Transport\SendGridTransport;

// Notification Events
use App\Events\AssignmentCreated;
use App\Events\SubmissionSubmitted;
use App\Events\SubmissionGraded;
use App\Events\AnnouncementCreated;
use App\Events\CourseEnrollment;

// Notification Listeners
use App\Listeners\SendAssignmentCreatedNotifications;
use App\Listeners\SendSubmissionSubmittedNotifications;
use App\Listeners\SendSubmissionGradedNotifications;
use App\Listeners\SendAnnouncementCreatedNotifications;
use App\Listeners\SendCourseEnrollmentNotifications;
use App\Models\LessonProgress;
use App\Models\Submission;
use App\Observers\LessonProgressObserver;
use App\Observers\SubmissionObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register notification service as singleton
        $this->app->singleton(\App\Services\NotificationService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS in production so Livewire/Vite assets load correctly
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
            URL::forceRootUrl(config('app.url'));
        }

        // Set Carbon's default locale based on app locale
        Carbon::setLocale(config('app.locale', 'pt_BR'));

        // Macro to format dates in display timezone (Brazil by default; dates stored in UTC)
        Carbon::macro('userFormat', function (string $format = 'd/m/Y H:i') {
            return $this->copy()
                ->setTimezone(config('app.display_timezone', 'America/Sao_Paulo'))
                ->locale(app()->getLocale())
                ->translatedFormat($format);
        });
        
        Mail::extend('sendgrid', function (array $config = []) {
            $apiKey = $config['api_key'] ?? env('SENDGRID_KEY');

            if (empty($apiKey)) {
                throw new \InvalidArgumentException('SendGrid API key is not configured.');
            }

            return new SendGridTransport(new \SendGrid($apiKey));
        });

        // Register Livewire components
        Livewire::component('professor.dashboard', Dashboard::class);
        Livewire::component('professor.submissions-to-correct', SubmissionsToCorrect::class);
        Livewire::component('professor.submission-history', SubmissionHistory::class);
        Livewire::component('professor.course-management', CourseManagement::class);
        Livewire::component('professor.grade-assignment', GradeAssignment::class);
        Livewire::component('professor.student-tracking', \App\Livewire\Professor\StudentTracking::class);
        Livewire::component('student.dashboard', StudentDashboard::class);
        Livewire::component('student.assignment-submission', AssignmentSubmission::class);
        Livewire::component('student.notification-bell', \App\Livewire\Student\NotificationBell::class);
        Livewire::component('admin.user-management', UserManagement::class);
        Livewire::component('admin.teachers-grading-history', \App\Livewire\Admin\TeachersGradingHistory::class);
        Livewire::component('admin.student-activity-history', \App\Livewire\Admin\StudentActivityHistory::class);
        Livewire::component('admin.notification-log', \App\Livewire\Admin\NotificationLog::class);
        Livewire::component('admin.course-management', AdminCourseManagement::class);
        Livewire::component('admin.courses-list', \App\Livewire\Admin\CoursesList::class);

        // Register event listeners for notifications
        Event::listen(AssignmentCreated::class, SendAssignmentCreatedNotifications::class);
        Event::listen(SubmissionSubmitted::class, SendSubmissionSubmittedNotifications::class);
        Event::listen(SubmissionGraded::class, SendSubmissionGradedNotifications::class);
        Event::listen(AnnouncementCreated::class, SendAnnouncementCreatedNotifications::class);
        Event::listen(CourseEnrollment::class, SendCourseEnrollmentNotifications::class);

        LessonProgress::observe(LessonProgressObserver::class);
        Submission::observe(SubmissionObserver::class);
    }
}
