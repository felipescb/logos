<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;

class CoursesList extends Component
{
    use WithPagination;

    public string $layout = 'default';
    public $search = '';

    protected $listeners = [
        'courseCreated' => '$refresh',
        'courseUpdated' => '$refresh'
    ];

    /**
     * Show create course modal
     */
    public function showCreate()
    {
        $this->dispatch('showCreateModal');
    }

    /**
     * Show edit course modal
     */
    public function showEdit($courseId)
    {
        $this->dispatch('showEditModal', $courseId);
    }

    /**
     * Delete a course
     */
    public function deleteCourse($courseId)
    {
        $course = Course::findOrFail($courseId);
        
        // Delete associated image if it exists
        if ($course->image && \Storage::disk('public')->exists($course->image)) {
            \Storage::disk('public')->delete($course->image);
        }
        
        $course->delete();
        
        session()->flash('message', 'Course deleted successfully!');
    }

    public function render()
    {
        $courses = Course::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->withCount(['professors', 'students', 'lessons'])
            ->orderBy('name')
            ->paginate(10);

        $view = $this->layout === 'new'
            ? 'livewire.admin.courses-list-new'
            : 'livewire.admin.courses-list';

        return view($view, [
            'courses' => $courses,
        ]);
    }
}
