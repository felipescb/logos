# Notification System Documentation

This document describes the notification system implemented for the LMS application.

## Overview

The notification system is designed to be:
- **Extensible**: Easy to add new notification types and channels
- **User-friendly**: Users can control their notification preferences
- **Scalable**: Uses queues for asynchronous processing
- **Multi-channel ready**: Currently supports email, with infrastructure for SMS, push notifications, etc.

## Architecture

### Components

1. **Events** (`app/Events/`): Trigger notifications when specific actions occur
   - `AssignmentCreated`: Fired when a new assignment is created
   - `SubmissionSubmitted`: Fired when a student submits an assignment
   - `SubmissionGraded`: Fired when a professor grades a submission
   - `AnnouncementCreated`: Fired when a new announcement is posted
   - `CourseEnrollment`: Fired when a student is enrolled in a course

2. **Notifications** (`app/Notifications/`): Define the content and delivery method
   - `AssignmentCreatedNotification`
   - `SubmissionSubmittedNotification`
   - `SubmissionGradedNotification`
   - `AnnouncementCreatedNotification`
   - `CourseEnrollmentNotification`

3. **Listeners** (`app/Listeners/`): Handle events and send notifications
   - `SendAssignmentCreatedNotifications`
   - `SendSubmissionSubmittedNotifications`
   - `SendSubmissionGradedNotifications`
   - `SendAnnouncementCreatedNotifications`
   - `SendCourseEnrollmentNotifications`
    
4. **Notification Service** (`app/Services/NotificationService.php`): Manages user preferences

5. **Models**:
   - `NotificationPreference`: Stores user notification preferences

### Database Schema

#### `notifications` table
- Stores all notifications sent to users (Laravel's built-in table)
- Used for in-app notifications and email tracking

#### `notification_preferences` table
- `user_id`: The user
- `notification_type`: Type of notification (e.g., 'assignment_created')
- `channel`: Delivery channel (e.g., 'email', 'sms', 'push')
- `enabled`: Whether this notification type/channel is enabled for the user

## Notification Types

1. **Assignment Created**: Sent to all students in a course when a new assignment is created
2. **Submission Submitted**: Sent to professors when a student submits an assignment
3. **Submission Graded**: Sent to students when their assignment is graded
4. **Announcement Created**: Sent to all course participants when a new announcement is posted
5. **Course Enrollment**: Sent to students when they are enrolled in a course

## Channels

Currently implemented:
- **Email**: Sends notifications via email
- **Database**: Stores notifications in the database (for in-app notifications)

Future channels can be easily added:
- SMS
- Push notifications
- Slack
- Discord
- etc.

## User Preferences

Users can control which notifications they receive. By default, all notifications are enabled (opt-out model). Users can disable specific notification types per channel.

### Managing Preferences

The `NotificationService` provides methods to manage preferences:

```php
// Check if notification should be sent
$service->shouldSendNotification($user, 'assignment_created', 'email');

// Update a preference
$service->updatePreference($user, 'assignment_created', 'email', false);

// Get all preferences for a user
$preferences = $service->getUserPreferences($user);
```

## Adding New Notification Types

### Step 1: Create Event

```php
// app/Events/NewEvent.php
use Illuminate\Foundation\Events\Dispatchable;

class NewEvent
{
    use Dispatchable;
    
    public function __construct(
        public YourModel $model
    ) {}
}
```

### Step 2: Create Notification

```php
// app/Notifications/NewNotification.php
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewNotification extends Notification implements ShouldQueue
{
    public function __construct(public YourModel $model) {}
    
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }
    
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Subject')
            ->line('Your message');
    }
    
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_type',
            'data' => $this->model->toArray(),
        ];
    }
}
```

### Step 3: Create Listener

```php
// app/Listeners/SendNewNotifications.php
class SendNewNotifications
{
    public function __construct(
        public NotificationService $notificationService
    ) {}
    
    public function handle(NewEvent $event): void
    {
        $users = /* get users to notify */;
        
        foreach ($users as $user) {
            if ($this->notificationService->shouldSendNotification(
                $user,
                'new_type',
                'email'
            )) {
                $user->notify(new NewNotification($event->model));
            }
        }
    }
}
```

### Step 4: Register Event and Listener

Add to `app/Providers/AppServiceProvider.php`:

```php
Event::listen(NewEvent::class, SendNewNotifications::class);
```

### Step 5: Add to NotificationService

Update `NotificationService::NOTIFICATION_TYPES`:

```php
public const NOTIFICATION_TYPES = [
    // ... existing types
    'new_type' => 'New Notification Type',
];
```

### Step 6: Fire Event

In your component/controller:

```php
event(new NewEvent($model));
```

## Configuration

### Email Configuration

Configure email settings in `.env`:

```
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="LMS Notifications"
```

### Queue Configuration

Notifications use queues by default (implement `ShouldQueue`). Configure queues in `.env`:

```
QUEUE_CONNECTION=database
```

Run queue worker:

```bash
php artisan queue:work
```

## Usage Examples

### Sending Notifications Manually

```php
$user = User::find(1);
$assignment = Assignment::find(1);

$user->notify(new AssignmentCreatedNotification($assignment));
```

### Checking Preferences

```php
$service = app(NotificationService::class);

if ($service->shouldSendNotification($user, 'assignment_created', 'email')) {
    // Send notification
}
```

### Bulk Update Preferences

```php
$preferences = [
    'assignment_created' => [
        'email' => true,
        'database' => true,
    ],
    'submission_graded' => [
        'email' => false,
        'database' => true,
    ],
];

$service->bulkUpdatePreferences($user, $preferences);
```

## Future Enhancements

1. **Notification Preferences UI**: Add a settings page where users can manage their preferences
2. **Notification Templates**: Allow customization of email templates
3. **Notification Scheduling**: Schedule notifications (e.g., reminder before due date)
4. **SMS Integration**: Add SMS as a notification channel
5. **Push Notifications**: Add browser/mobile push notifications
6. **Notification Digest**: Group notifications into daily/weekly digests
7. **Notification Analytics**: Track notification open rates and engagement

## Testing

To test notifications:

1. Ensure queue is running: `php artisan queue:work`
2. Configure email to use `log` driver for testing (in `.env`):
   ```
   MAIL_MAILER=log
   ```
3. Trigger events and check `storage/logs/laravel.log` for email content

## Troubleshooting

### Notifications Not Sending

1. Check queue is running: `php artisan queue:work`
2. Check logs: `storage/logs/laravel.log`
3. Verify email configuration in `.env`
4. Check user preferences are not disabled

### Email Not Delivering

1. Verify SMTP credentials
2. Check spam folder
3. Test with `MAIL_MAILER=log` to see email content
4. Verify `MAIL_FROM_ADDRESS` is valid

