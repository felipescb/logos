<?php

namespace App\Listeners;

use App\Events\AssignmentCreated;
use App\Models\NotificationPreference;
use App\Notifications\AssignmentCreatedNotification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class SendAssignmentCreatedNotifications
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
    public function handle(AssignmentCreated $event): void
    {
        $assignment = $event->assignment;
        $course = $assignment->course;

        // Get all students enrolled in the course
        $students = $course->students()->get();

        foreach ($students as $student) {
            // Check if user has this notification type enabled
            if ($this->notificationService->shouldSendNotification(
                $student,
                'assignment_created',
                'email'
            )) {
                try {
                    $student->notify(new AssignmentCreatedNotification($assignment));
                } catch (\Exception $e) {
                    Log::error('Failed to send assignment created notification', [
                        'student_id' => $student->id,
                        'assignment_id' => $assignment->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }
}

