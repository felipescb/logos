<?php

namespace App\Listeners;

use App\Events\SubmissionGraded;
use App\Notifications\SubmissionGradedNotification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class SendSubmissionGradedNotifications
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
    public function handle(SubmissionGraded $event): void
    {
        $submission = $event->submission;
        $student = $submission->student;

        // Check if user has this notification type enabled
        if ($this->notificationService->shouldSendNotification(
            $student,
            'submission_graded',
            'email'
        )) {
            try {
                $student->notify(new SubmissionGradedNotification($submission));
            } catch (\Exception $e) {
                Log::error('Failed to send submission graded notification', [
                    'student_id' => $student->id,
                    'submission_id' => $submission->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}

