<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseEnrollmentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Course $course,
        public string $role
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
        $roleLabel = $this->role === 'student' 
            ? __('notifications.enrolled_as_student')
            : __('notifications.assigned_as_professor');

        return (new MailMessage)
            ->subject(__('notifications.course_enrollment_subject', [
                'course' => $this->course->name,
            ]))
            ->greeting(__('notifications.hello', ['name' => $notifiable->name]))
            ->line(__('notifications.course_enrollment_intro', [
                'role' => $roleLabel,
            ]))
            ->line(__('notifications.course_name', [
                'course' => $this->course->name,
            ]))
            ->when($this->course->description, function ($mail) {
                return $mail->line($this->course->description);
            })
            ->action(__('notifications.view_course'), route('student.course.view', $this->course))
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
            'type' => 'course_enrollment',
            'course_id' => $this->course->id,
            'course_name' => $this->course->name,
            'role' => $this->role,
        ];
    }
}

