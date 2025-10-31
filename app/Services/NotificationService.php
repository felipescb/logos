<?php

namespace App\Services;

use App\Models\NotificationPreference;
use App\Models\User;

class NotificationService
{
    /**
     * Notification types available in the system
     */
    public const NOTIFICATION_TYPES = [
        'assignment_created' => 'Assignment Created',
        'submission_submitted' => 'Submission Submitted',
        'submission_graded' => 'Submission Graded',
        'announcement_created' => 'Announcement Created',
        'course_enrollment' => 'Course Enrollment',
    ];

    /**
     * Available notification channels
     */
    public const CHANNELS = [
        'email' => 'Email',
        'database' => 'In-App',
        // Future channels can be added here:
        // 'sms' => 'SMS',
        // 'push' => 'Push Notification',
    ];

    /**
     * Check if a notification should be sent to a user
     */
    public function shouldSendNotification(
        User $user,
        string $notificationType,
        string $channel
    ): bool {
        // Get user preference for this notification type and channel
        $preference = NotificationPreference::where('user_id', $user->id)
            ->where('notification_type', $notificationType)
            ->where('channel', $channel)
            ->first();

        // If preference exists, return its enabled status
        // If no preference exists, default to enabled (opt-out model)
        return $preference ? $preference->enabled : true;
    }

    /**
     * Get or create notification preference for a user
     */
    public function getOrCreatePreference(
        User $user,
        string $notificationType,
        string $channel,
        bool $defaultEnabled = true
    ): NotificationPreference {
        return NotificationPreference::firstOrCreate(
            [
                'user_id' => $user->id,
                'notification_type' => $notificationType,
                'channel' => $channel,
            ],
            [
                'enabled' => $defaultEnabled,
            ]
        );
    }

    /**
     * Update notification preference for a user
     */
    public function updatePreference(
        User $user,
        string $notificationType,
        string $channel,
        bool $enabled
    ): NotificationPreference {
        $preference = $this->getOrCreatePreference($user, $notificationType, $channel);
        $preference->update(['enabled' => $enabled]);

        return $preference;
    }

    /**
     * Get all preferences for a user
     */
    public function getUserPreferences(User $user): array
    {
        $preferences = [];

        foreach (self::NOTIFICATION_TYPES as $type => $label) {
            foreach (self::CHANNELS as $channel => $channelLabel) {
                $preference = NotificationPreference::where('user_id', $user->id)
                    ->where('notification_type', $type)
                    ->where('channel', $channel)
                    ->first();

                $preferences[$type][$channel] = [
                    'enabled' => $preference ? $preference->enabled : true,
                    'preference_id' => $preference?->id,
                ];
            }
        }

        return $preferences;
    }

    /**
     * Bulk update preferences for a user
     */
    public function bulkUpdatePreferences(User $user, array $preferences): void
    {
        foreach ($preferences as $notificationType => $channels) {
            foreach ($channels as $channel => $enabled) {
                $this->updatePreference($user, $notificationType, $channel, $enabled);
            }
        }
    }
}

