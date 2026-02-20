<?php

namespace App\Notifications;

use App\Models\Assignment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AssignmentCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Assignment $assignment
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
        $course = $this->assignment->course;
        $dueDate = $this->assignment->due_date 
            ? $this->assignment->due_date->format('d/m/Y') 
            : __('notifications.no_due_date');

        return (new MailMessage)
            ->subject(__('notifications.assignment_created_subject', [
                'course' => $course->name,
            ]))
            ->greeting(__('notifications.hello', ['name' => $notifiable->name]))
            ->line(__('notifications.assignment_created_intro', [
                'course' => $course->name,
            ]))
            ->line(__('notifications.assignment_title', [
                'title' => $this->assignment->title,
            ]))
            ->when($this->assignment->description, function ($mail) {
                return $mail->line($this->assignment->description);
            })
            ->line(__('notifications.assignment_due_date', [
                'date' => $dueDate,
            ]))
            ->action(__('notifications.view_assignment'), route('student.assignment.view', $this->assignment))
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
            'type' => 'assignment_created',
            'assignment_id' => $this->assignment->id,
            'assignment_title' => $this->assignment->title,
            'course_id' => $this->assignment->course->id,
            'course_name' => $this->assignment->course->name,
            'due_date' => $this->assignment->due_date?->toIso8601String(),
        ];
    }
}

