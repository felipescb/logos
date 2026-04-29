<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserCredentialsNotification extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(
        public string $temporaryPassword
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
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('notifications.user_credentials_subject'))
            ->greeting(__('notifications.hello', ['name' => $notifiable->name]))
            ->line(__('notifications.user_credentials_intro'))
            ->line(__('notifications.user_credentials_email', ['email' => $notifiable->email]))
            ->line(__('notifications.user_credentials_password', ['password' => $this->temporaryPassword]))
            ->action(__('notifications.user_credentials_login'), route('login'))
            ->line(__('notifications.user_credentials_security_notice'));
    }
}
