<?php

namespace App\Livewire\Admin;

use App\Events\AnnouncementCreated;
use App\Livewire\Concerns\ThrottlesActions;
use App\Models\Announcement;
use App\Models\Course;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class AnnouncementManagement extends Component
{
    use ThrottlesActions;
    use WithPagination;

    public Course $course;

    public $showCreateModal = false;

    public $showEditModal = false;

    public $editingAnnouncement = null;

    // Form properties
    #[Rule('required|string|max:255')]
    public $title = '';

    #[Rule('required|string')]
    public $content = '';

    #[Rule('required|in:info,warning,success,urgent')]
    public $type = 'info';

    #[Rule('required|in:low,normal,high')]
    public $priority = 'normal';

    #[Rule('nullable|date|after:now')]
    public $expires_at = '';

    public $is_active = true;

    public function mount(Course $course)
    {
        $this->course = $course;
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal(Announcement $announcement)
    {
        abort_unless($announcement->course_id === $this->course->id, 403);

        $this->editingAnnouncement = $announcement;
        $this->title = $announcement->title;
        $this->content = $announcement->content;
        $this->type = $announcement->type;
        $this->priority = $announcement->priority;
        $this->expires_at = $announcement->expires_at?->format('Y-m-d\TH:i');
        $this->is_active = $announcement->is_active;
        $this->showEditModal = true;
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->editingAnnouncement = null;
        $this->resetForm();
    }

    public function createAnnouncement()
    {
        $this->throttle(10, 60);
        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:info,warning,success,urgent',
            'priority' => 'required|in:low,normal,high',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $announcement = Announcement::create([
            'course_id' => $this->course->id,
            'user_id' => auth()->id(),
            'title' => $this->title,
            'content' => $this->content,
            'type' => $this->type,
            'priority' => $this->priority,
            'expires_at' => $this->expires_at ?: null,
            'is_active' => $this->is_active,
        ]);

        // Fire event for notifications
        event(new AnnouncementCreated($announcement));

        $this->closeModals();
        session()->flash('message', __('admin.announcement_created_successfully'));
    }

    public function updateAnnouncement()
    {
        abort_unless(
            $this->editingAnnouncement && $this->editingAnnouncement->course_id === $this->course->id,
            403
        );

        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:info,warning,success,urgent',
            'priority' => 'required|in:low,normal,high',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $this->editingAnnouncement->update([
            'title' => $this->title,
            'content' => $this->content,
            'type' => $this->type,
            'priority' => $this->priority,
            'expires_at' => $this->expires_at ?: null,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', __('admin.announcement_updated_successfully'));
    }

    public function deleteAnnouncement(Announcement $announcement)
    {
        abort_unless($announcement->course_id === $this->course->id, 403);

        $announcement->delete();
        session()->flash('message', __('admin.announcement_deleted_successfully'));
    }

    public function toggleActive(Announcement $announcement)
    {
        abort_unless($announcement->course_id === $this->course->id, 403);

        $announcement->update(['is_active' => ! $announcement->is_active]);
        session()->flash('message', __('admin.announcement_status_updated'));
    }

    private function resetForm()
    {
        $this->title = '';
        $this->content = '';
        $this->type = 'info';
        $this->priority = 'normal';
        $this->expires_at = '';
        $this->is_active = true;
    }

    public function render()
    {
        $announcements = $this->course->announcements()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.announcement-management', [
            'announcements' => $announcements,
        ]);
    }
}
