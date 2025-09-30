<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Rule;

class CourseModal extends Component
{
    use WithFileUploads;

    public $showModal = false;
    public $modalType = 'create'; // 'create' or 'edit'
    public $editingCourseId = null;

    // Form properties
    #[Rule('required|string|max:255')]
    public $name = '';

    #[Rule('nullable|string')]
    public $description = '';

    #[Rule('nullable|image|max:2048')]
    public $image;

    #[Rule('required|in:single,modular')]
    public $structure = 'single';

    // Optional professor assignment on creation
    public $professorIds = [];
    public $autoCreateFirstModule = false;

    // Edit form properties
    #[Rule('required|string|max:255')]
    public $editName = '';

    #[Rule('nullable|string')]
    public $editDescription = '';

    #[Rule('nullable|image|max:2048')]
    public $editImage;

    public $editCurrentImage = '';

    #[Rule('required|in:single,modular')]
    public $editStructure = 'single';

    protected $listeners = [
        'showCreateModal' => 'showCreate',
        'showEditModal' => 'showEdit',
        'closeModal' => 'closeModal'
    ];

    /**
     * Mount the component
     */
    public function mount()
    {
        // Ensure all properties are properly initialized
        $this->resetForm();
        $this->resetEditForm();
    }

    /**
     * Show create course modal
     */
    public function showCreate()
    {
        $this->modalType = 'create';
        $this->resetForm();
        $this->resetEditForm(); // Clear edit form data and validation
        $this->showModal = true;
        
        // Debug: Log component state
        \Log::info('CourseModal showCreate called', [
            'modalType' => $this->modalType,
            'showModal' => $this->showModal,
            'name' => $this->name,
            'description' => $this->description,
            'image' => $this->image
        ]);
    }

    /**
     * Show edit course modal
     */
    public function showEdit($courseId)
    {
        $this->modalType = 'edit';
        $course = Course::findOrFail($courseId);
        $this->editingCourseId = $courseId;
        $this->editName = $course->name;
        $this->editDescription = $course->description;
        $this->editCurrentImage = $course->image;
        $this->editStructure = $course->structure ?? 'single';
        $this->resetForm(); // Clear create form data and validation
        $this->showModal = true;
    }

    /**
     * Reset form properties
     */
    public function resetForm()
    {
        $this->reset(['name', 'description', 'image', 'structure', 'professorIds', 'autoCreateFirstModule']);
        $this->structure = 'single';
        $this->resetValidation();
    }

    /**
     * Reset edit form properties
     */
    public function resetEditForm()
    {
        $this->reset(['editName', 'editDescription', 'editImage', 'editStructure']);
        $this->editCurrentImage = '';
        $this->editStructure = 'single';
        $this->resetValidation();
    }

    /**
     * Create a new course
     */
    public function createCourse()
    {
        // Debug: Log current form values
        \Log::info('Create form values:', [
            'name' => $this->name,
            'description' => $this->description,
            'image' => $this->image ? 'File selected' : 'No file'
        ]);

        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'structure' => 'required|in:single,modular',
            'professorIds' => 'nullable|array',
            'professorIds.*' => 'exists:users,id',
        ]);

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('courses', 'public');
            \Log::info('Image uploaded to: ' . $imagePath);
        }

        $courseData = [
            'name' => $this->name,
            'description' => $this->description,
            'image' => $imagePath,
            'structure' => $this->structure ?? 'single',
        ];

        \Log::info('Creating course with data:', $courseData);

        $course = Course::create($courseData);

        if ($this->structure === 'modular' && !empty($this->professorIds)) {
            $syncData = collect($this->professorIds)->mapWithKeys(fn ($id) => [$id => ['role' => 'professor']])->toArray();
            $course->professors()->syncWithoutDetaching($syncData);
        }

        if ($this->structure === 'modular' && $this->autoCreateFirstModule) {
            \App\Models\Module::create([
                'course_id' => $course->id,
                'title' => __('admin.first_module_default_title') ?? 'Module 1',
                'description' => null,
                'order' => 1,
            ]);
        }

        \Log::info('Course created with ID: ' . $course->id . ', Image: ' . $course->image);

        $this->showModal = false;
        $this->resetForm();
        
        session()->flash('message', __('admin.create_course_success') ?? 'Course created successfully!');
        
        // Emit event to refresh parent component
        $this->dispatch('courseCreated');
    }

    /**
     * Update an existing course
     */
    public function updateCourse()
    {
        // Debug: Log current form values
        \Log::info('Update form values:', [
            'editName' => $this->editName,
            'editDescription' => $this->editDescription,
            'editImage' => $this->editImage ? 'File selected' : 'No file',
            'editingCourseId' => $this->editingCourseId
        ]);

        // Validate edit form fields specifically
        $this->validate([
            'editName' => 'required|string|max:255',
            'editDescription' => 'nullable|string',
            'editImage' => 'nullable|image|max:2048',
            'editStructure' => 'required|in:single,modular',
        ]);

        $course = Course::findOrFail($this->editingCourseId);
        
        $imagePath = $course->image; // Keep existing image by default
        
        if ($this->editImage) {
            \Log::info('Updating image for course: ' . $course->id);
            // Delete old image if it exists
            if ($course->image && \Storage::disk('public')->exists($course->image)) {
                \Storage::disk('public')->delete($course->image);
                \Log::info('Old image deleted: ' . $course->image);
            }
            $imagePath = $this->editImage->store('courses', 'public');
            \Log::info('New image uploaded to: ' . $imagePath);
        }

        $updateData = [
            'name' => $this->editName,
            'description' => $this->editDescription,
            'image' => $imagePath,
            'structure' => $this->editStructure ?? 'single',
        ];

        \Log::info('Updating course with data:', $updateData);

        $course->update($updateData);

        \Log::info('Course updated, new image: ' . $course->fresh()->image);

        $this->showModal = false;
        $this->resetEditForm();
        
        session()->flash('message', 'Course updated successfully!');
        
        // Emit event to refresh parent component
        $this->dispatch('courseUpdated');
    }

    /**
     * Close modal
     */
    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
        $this->resetEditForm();
        $this->editingCourseId = null;
    }

    public function render()
    {
        $professors = \App\Models\User::where('role', 'professor')->orderBy('name')->get(['id','name','email']);
        return view('livewire.admin.course-modal', [
            'professors' => $professors,
        ]);
    }
}
