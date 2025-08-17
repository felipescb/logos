<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Rule;

class CourseManagement extends Component
{
    use WithPagination;

    public function mount()
    {
        \Log::info('CourseManagement component mounted');
        \Log::info('Component ID: ' . $this->getId());
    }

    // Component properties
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showAssignModal = false;
    public $editingCourseId = null;
    public $search = '';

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

    // Assignment properties
    public $selectedCourseId = null;
    public $selectedProfessors = [];
    public $selectedStudents = [];
    public $availableProfessors = [];
    public $availableStudents = [];
    public $currentProfessors = [];
    public $currentStudents = [];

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
     * Test modal functionality
     */
    public function testModal()
    {
        $this->showCreateModal = true;
        $this->dispatch('showModal');
        \Log::info('Test modal called - showCreateModal: ' . ($this->showCreateModal ? 'true' : 'false'));
    }
    
    /**
     * Simple test method
     */
    public function testSimple()
    {
        \Log::info('Test simple method called');
        $this->dispatch('test-simple');
    }

    /**
     * Show create course modal
     */
    public function showCreate()
    {
        \Log::info('showCreate method called');
        $this->resetForm();
        $this->showCreateModal = true;
        $this->dispatch('showModal');
        \Log::info('showCreateModal set to: ' . ($this->showCreateModal ? 'true' : 'false'));
    }

    /**
     * Show edit course modal
     */
    public function showEdit($courseId)
    {
        \Log::info('showEdit called with courseId: ' . $courseId);
        
        $course = Course::findOrFail($courseId);
        $this->editingCourseId = $courseId;
        $this->editName = $course->name;
        $this->editDescription = $course->description;
        $this->showEditModal = true;
        $this->dispatch('showModal');
        
        \Log::info('Modal state set - showEditModal: ' . ($this->showEditModal ? 'true' : 'false'));
        \Log::info('Editing course: ' . $course->name);
    }

    /**
     * Show assign users modal
     */
    public function showAssign($courseId)
    {
        \Log::info('showAssign called with courseId: ' . $courseId);
        
        $course = Course::findOrFail($courseId);
        $this->selectedCourseId = $courseId;
        
        // Get current assignments
        $this->currentProfessors = $course->professors->pluck('id')->toArray();
        $this->currentStudents = $course->students->pluck('id')->toArray();
        
        // Get available users
        $this->availableProfessors = User::where('role', 'professor')->get();
        $this->availableStudents = User::where('role', 'student')->get();
        
        $this->showAssignModal = true;
        $this->dispatch('showModal');
        
        \Log::info('Modal state set - showAssignModal: ' . ($this->showAssignModal ? 'true' : 'false'));
        \Log::info('Assigning users for course: ' . $course->name);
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
        $this->dispatch('closeModal');
        $this->dispatch('course-created');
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
        $this->dispatch('closeModal');
        $this->dispatch('course-updated');
    }

    /**
     * Assign users to course
     */
    public function assignUsers()
    {
        $course = Course::findOrFail($this->selectedCourseId);
        
        // Sync professors
        $course->professors()->sync($this->currentProfessors);
        
        // Sync students
        $course->students()->sync($this->currentStudents);
        
        $this->showAssignModal = false;
        $this->dispatch('closeModal');
        $this->dispatch('users-assigned');
    }

    /**
     * Delete a course
     */
    public function deleteCourse($courseId)
    {
        $course = Course::findOrFail($courseId);
        $course->delete();
        $this->dispatch('course-deleted');
    }

    /**
     * Close modals
     */
    public function closeModal()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showAssignModal = false;
        $this->resetForm();
        $this->resetEditForm();
        $this->dispatch('closeModal');
    }

    /**
     * Render the component
     */
    public function render()
    {
        \Log::info('CourseManagement render method called');
        
        $courses = Course::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->withCount(['professors', 'students', 'lessons'])
            ->orderBy('name')
            ->paginate(10);

        \Log::info('Found ' . $courses->count() . ' courses');

        return view('livewire.admin.course-management', [
            'courses' => $courses,
        ]);
    }
}
