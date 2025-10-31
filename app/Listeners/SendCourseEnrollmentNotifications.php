<?php

namespace App\Listeners;

use App\Events\CourseEnrollment;
use App\Notifications\CourseEnrollmentNotification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class SendCourseEnrollmentNotifications
{
    /**
     * Create the event listener.
     */
    public function __construct(
        public NotificationService $notificationService
    ) {
    }

    /**
     * Handle the event.
     */
    public function handle(CourseEnrollment $event): void
    {
        $user = $event->user;

        // Only send notifications to students (professors are usually assigned by admins)
        if ($event->role === 'student') {
            // Check if user has this notification type enabled
            if ($this->notificationService->shouldSendNotification(
                $user,
                'course_enrollment',
                'email'
            )) {
                try {
                    $user->notify(new CourseEnrollmentNotification($event->course, $event->role));
                } catch (\Exception $e) {
                    Log::error('Failed to send course enrollment notification', [
                        'user_id' => $user->id,
                        'course_id' => $event->course->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }
}

