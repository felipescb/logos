<?php

namespace App\Notifications;

use App\Models\Announcement;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AnnouncementCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Announcement $announcement
    ) {
        $this->locale = config('app.locale', 'pt_BR');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $course = $this->announcement->course;
        $author = $this->announcement->user;

        $message = (new MailMessage)
            ->subject(__('notifications.announcement_created_subject', [
                'course' => $course->name,
            ]))
            ->greeting(__('notifications.hello', ['name' => $notifiable->name]))
            ->line(__('notifications.announcement_created_intro', [
                'course' => $course->name,
                'author' => $author->name,
            ]))
            ->line(__('notifications.announcement_title', [
                'title' => $this->announcement->title,
            ]))
            ->line($this->announcement->content);

        if ($this->announcement->expires_at) {
            $message->line(__('notifications.announcement_expires', [
                'date' => $this->announcement->expires_at->format('d/m/Y'),
            ]));
        }

        return $message
            ->action(__('notifications.view_course'), route('student.course.view', $course))
            ->line(__('notifications.thank_you'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'announcement_created',
            'announcement_id' => $this->announcement->id,
            'announcement_title' => $this->announcement->title,
            'course_id' => $this->announcement->course->id,
            'course_name' => $this->announcement->course->name,
            'author_id' => $this->announcement->user->id,
            'author_name' => $this->announcement->user->name,
            'type_label' => $this->announcement->type,
            'priority' => $this->announcement->priority,
            'expires_at' => $this->announcement->expires_at?->toIso8601String(),
        ];
    }
}

