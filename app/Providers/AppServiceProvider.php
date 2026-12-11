<?php

namespace App\Providers;

use App\Events\AnnouncementCreated;
use App\Events\AssignmentCreated;
use App\Events\CourseEnrollment;
use App\Events\SubmissionGraded;
use App\Events\SubmissionSubmitted;
use App\Listeners\SendAnnouncementCreatedNotifications;
use App\Listeners\SendAssignmentCreatedNotifications;
use App\Listeners\SendCourseEnrollmentNotifications;
use App\Listeners\SendSubmissionGradedNotifications;
use App\Listeners\SendSubmissionSubmittedNotifications;
use App\Livewire\Admin\CourseManagement as AdminCourseManagement;
use App\Livewire\Admin\CoursesList;
use App\Livewire\Admin\NotificationLog;
use App\Livewire\Admin\StudentActivityHistory;
use App\Livewire\Admin\TeachersGradingHistory;
use App\Livewire\Admin\UserManagement;
// Notification Events
use App\Livewire\Professor\CourseManagement;
use App\Livewire\Professor\Dashboard;
use App\Livewire\Professor\GradeAssignment;
use App\Livewire\Professor\StudentTracking;
use App\Livewire\Professor\SubmissionHistory;
// Notification Listeners
use App\Livewire\Professor\SubmissionsToCorrect;
use App\Livewire\Student\AssignmentSubmission;
use App\Livewire\Student\Dashboard as StudentDashboard;
use App\Livewire\Student\NotificationBell;
use App\Mail\Transport\SendGridTransport;
use App\Models\LessonProgress;
use App\Models\Submission;
use App\Observers\LessonProgressObserver;
use App\Observers\SubmissionObserver;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register notification service as singleton
        $this->app->singleton(NotificationService::class);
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
        Livewire::component('professor.student-tracking', StudentTracking::class);
        Livewire::component('student.dashboard', StudentDashboard::class);
        Livewire::component('student.assignment-submission', AssignmentSubmission::class);
        Livewire::component('student.notification-bell', NotificationBell::class);
        Livewire::component('admin.user-management', UserManagement::class);
        Livewire::component('admin.teachers-grading-history', TeachersGradingHistory::class);
        Livewire::component('admin.student-activity-history', StudentActivityHistory::class);
        Livewire::component('admin.notification-log', NotificationLog::class);
        Livewire::component('admin.course-management', AdminCourseManagement::class);
        Livewire::component('admin.courses-list', CoursesList::class);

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
