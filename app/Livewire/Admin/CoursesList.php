<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Rule;

class CoursesList extends Component
{
    use WithPagination;

    public $search = '';
    public $showCreateModal = false;
    public $showEditModal = false;
    public $editingCourseId = null;

    // Form properties
    #[Rule('required|string|max:255')]
    public $name = '';

    #[Rule('nullable|string')]
    public $description = '';

    // Edit form properties
    #[Rule('required|string|max:255')]
    public $editName = '';

    #[Rule('nullable|string')]
    public $editDescription = '';

    /**
     * Reset form properties
     */
    public function resetForm()
    {
        $this->reset(['name', 'description']);
        $this->resetValidation();
    }

    /**
     * Reset edit form properties
     */
    public function resetEditForm()
    {
        $this->reset(['editName', 'editDescription']);
        $this->resetValidation();
    }

    /**
     * Show create course modal
     */
    public function showCreate()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    /**
     * Show edit course modal
     */
    public function showEdit($courseId)
    {
        $course = Course::findOrFail($courseId);
        $this->editingCourseId = $courseId;
        $this->editName = $course->name;
        $this->editDescription = $course->description;
        $this->showEditModal = true;
    }

    /**
     * Create a new course
     */
    public function createCourse()
    {
        $this->validate();

        Course::create([
            'name' => $this->name,
            'description' => $this->description,
        ]);

        $this->showCreateModal = false;
        $this->resetForm();
    }

    /**
     * Update an existing course
     */
    public function updateCourse()
    {
        $this->validate();

        $course = Course::findOrFail($this->editingCourseId);
        $course->update([
            'name' => $this->editName,
            'description' => $this->editDescription,
        ]);

        $this->showEditModal = false;
        $this->resetEditForm();
    }

    /**
     * Delete a course
     */
    public function deleteCourse($courseId)
    {
        $course = Course::findOrFail($courseId);
        $course->delete();
    }

    /**
     * Close modals
     */
    public function closeModal()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->resetForm();
        $this->resetEditForm();
        $this->editingCourseId = null;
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

        return view('livewire.admin.courses-list', [
            'courses' => $courses,
        ]);
    }
}
