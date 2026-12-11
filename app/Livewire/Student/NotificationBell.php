<?php

namespace App\Livewire\Student;

use App\Models\Course;
use Livewire\Component;

class NotificationBell extends Component
{
    public function markAllAsRead(): void
    {
        $user = auth()->user();
        $user?->unreadNotifications()->update(['read_at' => now()]);
    }

    public function openNotification(string $notificationId)
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $notification = $user->notifications()->whereKey($notificationId)->firstOrFail();
        $notification->markAsRead();

        $url = $this->notificationUrl($notification->data ?? []);
        if ($url) {
            return redirect()->to($url);
        }
    }

    private function notificationUrl(array $data): ?string
    {
        if (! empty($data['assignment_id'])) {
            return route('student.assignment.view', $data['assignment_id']);
        }

        if (! empty($data['course_id'])) {
            $course = Course::find($data['course_id']);
            if ($course) {
                return route('student.course.view', $course);
            }
        }

        return null;
    }

    public function render()
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $notifications = $user->notifications()
            ->latest()
            ->limit(10)
            ->get();

        $unreadCount = $user->unreadNotifications()->count();

        return view('livewire.student.notification-bell', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }
}
