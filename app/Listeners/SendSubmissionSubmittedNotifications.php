<?php

namespace App\Listeners;

use App\Events\SubmissionSubmitted;
use App\Notifications\SubmissionSubmittedNotification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class SendSubmissionSubmittedNotifications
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
    public function handle(SubmissionSubmitted $event): void
    {
        $submission = $event->submission;
        $assignment = $submission->assignment;
        $course = $assignment->course;

        // Get all professors teaching this course
        $professors = $course->professors()->get();

        foreach ($professors as $professor) {
            // Check if user has this notification type enabled
            if ($this->notificationService->shouldSendNotification(
                $professor,
                'submission_submitted',
                'email'
            )) {
                try {
                    $professor->notify(new SubmissionSubmittedNotification($submission));
                } catch (\Exception $e) {
                    Log::error('Failed to send submission submitted notification', [
                        'professor_id' => $professor->id,
                        'submission_id' => $submission->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }
}

