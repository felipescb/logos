<?php

namespace App\Notifications;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubmissionSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Submission $submission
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
        $assignment = $this->submission->assignment;
        $course = $assignment->course;
        $student = $this->submission->student;

        return (new MailMessage)
            ->subject(__('notifications.submission_submitted_subject', [
                'assignment' => $assignment->title,
            ]))
            ->greeting(__('notifications.hello', ['name' => $notifiable->name]))
            ->line(__('notifications.submission_submitted_intro', [
                'student' => $student->name,
                'assignment' => $assignment->title,
            ]))
            ->line(__('notifications.course_name', [
                'course' => $course->name,
            ]))
            ->line(__('notifications.submitted_at', [
                'date' => $this->submission->submitted_at->format('d/m/Y H:i'),
            ]))
            ->action(__('notifications.review_submission'), route('professor.course.management', $course))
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
            'type' => 'submission_submitted',
            'submission_id' => $this->submission->id,
            'assignment_id' => $this->submission->assignment->id,
            'assignment_title' => $this->submission->assignment->title,
            'student_id' => $this->submission->student->id,
            'student_name' => $this->submission->student->name,
            'course_id' => $this->submission->assignment->course->id,
            'course_name' => $this->submission->assignment->course->name,
            'submitted_at' => $this->submission->submitted_at->toIso8601String(),
        ];
    }
}

