<?php

namespace App\Listeners;

use App\Events\AnnouncementCreated;
use App\Notifications\AnnouncementCreatedNotification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class SendAnnouncementCreatedNotifications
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
    public function handle(AnnouncementCreated $event): void
    {
        $announcement = $event->announcement;
        $course = $announcement->course;

        // Get all students and professors enrolled in the course
        $users = $course->users()->get();

        foreach ($users as $user) {
            // Skip the author of the announcement
            if ($user->id === $announcement->user_id) {
                continue;
            }

            // Check if user has this notification type enabled
            if ($this->notificationService->shouldSendNotification(
                $user,
                'announcement_created',
                'email'
            )) {
                try {
                    $user->notify(new AnnouncementCreatedNotification($announcement));
                } catch (\Exception $e) {
                    Log::error('Failed to send announcement created notification', [
                        'user_id' => $user->id,
                        'announcement_id' => $announcement->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }
}

