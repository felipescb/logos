<?php

namespace App\Notifications;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubmissionGradedNotification extends Notification implements ShouldQueue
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

        $message = (new MailMessage)
            ->subject(__('notifications.submission_graded_subject', [
                'assignment' => $assignment->title,
            ]))
            ->greeting(__('notifications.hello', ['name' => $notifiable->name]))
            ->line(__('notifications.submission_graded_intro', [
                'assignment' => $assignment->title,
            ]))
            ->line(__('notifications.course_name', [
                'course' => $course->name,
            ]))
            ->line(__('notifications.grade_received', [
                'grade' => $this->submission->grade,
                'max_grade' => $assignment->max_grade,
                'percentage' => $this->submission->grade_percentage . '%',
            ]));

        if ($this->submission->feedback) {
            $message->line(__('notifications.feedback'))
                ->line($this->submission->feedback);
        }

        return $message
            ->action(__('notifications.view_graded_assignment'), route('student.assignment.view', $assignment))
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
            'type' => 'submission_graded',
            'submission_id' => $this->submission->id,
            'assignment_id' => $this->submission->assignment->id,
            'assignment_title' => $this->submission->assignment->title,
            'course_id' => $this->submission->assignment->course->id,
            'course_name' => $this->submission->assignment->course->name,
            'grade' => $this->submission->grade,
            'max_grade' => $this->submission->assignment->max_grade,
            'grade_percentage' => $this->submission->grade_percentage,
            'has_feedback' => !empty($this->submission->feedback),
            'graded_at' => $this->submission->graded_at?->toIso8601String(),
        ];
    }
}

