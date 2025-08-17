<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Rule;

class CourseManagement extends Component
{
    use WithPagination;

    public function mount()
    {
        \Log::info('Admin CourseManagement component mounted');
        \Log::info('Component ID: ' . $this->getId());
    }

    // Component properties
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showLessonModal = false;
    public $showAssignmentModal = false;
    public $editingCourseId = null;
    public $editingLessonId = null;
    public $editingAssignmentId = null;
    public $search = '';
    public $selectedCourseId = null;
    public $activeTab = 'overview'; // overview, lessons, assignments, users, analytics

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

    // Lesson form properties
    #[Rule('required|string|max:255')]
    public $lessonTitle = '';

    #[Rule('required|string')]
    public $lessonContent = '';

    #[Rule('nullable|url')]
    public $lessonVideoUrl = '';

    #[Rule('nullable|integer|min:1|max:480')]
    public $lessonDurationMinutes = '';

    #[Rule('nullable|string')]
    public $lessonLearningObjectives = '';

    public $lessonOrder = 0;

    // Assignment form properties
    #[Rule('required|string|max:255')]
    public $assignmentTitle = '';

    #[Rule('required|string')]
    public $assignmentDescription = '';

    public $assignmentDueDate = '';
    public $assignmentMaxGrade = 100;
    public $selectedLessonId = '';

    protected $listeners = ['users-assigned' => 'refreshCourse'];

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
     * Reset lesson form
     */
    public function resetLessonForm()
    {
        $this->reset(['lessonTitle', 'lessonContent', 'lessonVideoUrl', 'lessonDurationMinutes', 'lessonLearningObjectives', 'lessonOrder']);
        $this->resetValidation();
    }

    /**
     * Reset assignment form
     */
    public function resetAssignmentForm()
    {
        $this->reset(['assignmentTitle', 'assignmentDescription', 'assignmentDueDate', 'assignmentMaxGrade', 'selectedLessonId']);
        $this->resetValidation();
    }

    /**
     * Set active tab
     */
    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    /**
     * Select a course for detailed management
     */
    public function selectCourse($courseId)
    {
        $this->selectedCourseId = $courseId;
        $this->activeTab = 'overview';
        $this->resetPage();
    }

    /**
     * Go back to course list
     */
    public function backToCourses()
    {
        $this->selectedCourseId = null;
        $this->activeTab = 'overview';
        $this->resetPage();
    }

    /**
     * Refresh course data after user assignment
     */
    public function refreshCourse($courseId)
    {
        if ($this->selectedCourseId == $courseId) {
            $this->selectedCourseId = $courseId; // This will trigger a re-render
        }
    }

    /**
     * Show create course modal
     */
    public function showCreate()
    {
        \Log::info('showCreate method called');
        $this->resetForm();
        $this->showCreateModal = true;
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
        
        \Log::info('Modal state set - showEditModal: ' . ($this->showEditModal ? 'true' : 'false'));
        \Log::info('Editing course: ' . $course->name);
    }

    /**
     * Show create lesson modal
     */
    public function showCreateLesson()
    {
        $course = Course::findOrFail($this->selectedCourseId);
        $this->resetLessonForm();
        $this->lessonOrder = $course->lessons()->count() + 1;
        $this->showLessonModal = true;
    }

    /**
     * Show edit lesson modal
     */
    public function showEditLesson($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $this->editingLessonId = $lessonId;
        $this->lessonTitle = $lesson->title;
        $this->lessonContent = $lesson->content;
        $this->lessonVideoUrl = $lesson->video_url;
        $this->lessonDurationMinutes = $lesson->duration_minutes;
        $this->lessonLearningObjectives = $lesson->learning_objectives;
        $this->lessonOrder = $lesson->order;
        $this->showLessonModal = true;
    }

    /**
     * Show create assignment modal
     */
    public function showCreateAssignment()
    {
        $this->resetAssignmentForm();
        $this->showAssignmentModal = true;
    }

    /**
     * Show edit assignment modal
     */
    public function showEditAssignment($assignmentId)
    {
        $assignment = Assignment::findOrFail($assignmentId);
        $this->editingAssignmentId = $assignmentId;
        $this->assignmentTitle = $assignment->title;
        $this->assignmentDescription = $assignment->description;
        $this->assignmentDueDate = optional($assignment->due_date)->format('Y-m-d');
        $this->assignmentMaxGrade = $assignment->max_grade;
        $this->selectedLessonId = $assignment->lesson_id;
        $this->showAssignmentModal = true;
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
     * Save lesson (create or update)
     */
    public function saveLesson()
    {
        $this->validate();

        if ($this->editingLessonId) {
            // Update existing lesson
            $lesson = Lesson::findOrFail($this->editingLessonId);
            $lesson->update([
                'title' => $this->lessonTitle,
                'content' => $this->lessonContent,
                'video_url' => $this->lessonVideoUrl,
                'duration_minutes' => $this->lessonDurationMinutes,
                'learning_objectives' => $this->lessonLearningObjectives,
                'order' => $this->lessonOrder,
            ]);
        } else {
            // Create new lesson
            Lesson::create([
                'course_id' => $this->selectedCourseId,
                'title' => $this->lessonTitle,
                'content' => $this->lessonContent,
                'video_url' => $this->lessonVideoUrl,
                'duration_minutes' => $this->lessonDurationMinutes,
                'learning_objectives' => $this->lessonLearningObjectives,
                'order' => $this->lessonOrder,
            ]);
        }

        $this->showLessonModal = false;
        $this->resetLessonForm();
        $this->editingLessonId = null;
    }

    /**
     * Save assignment (create or update)
     */
    public function saveAssignment()
    {
        $this->validate([
            'assignmentTitle' => 'required|string|max:255',
            'assignmentDescription' => 'required|string',
            'assignmentDueDate' => 'nullable|date',
            'assignmentMaxGrade' => 'required|integer|min:1|max:1000',
            'selectedLessonId' => 'required|exists:lessons,id',
        ]);

        if ($this->editingAssignmentId) {
            // Update existing assignment
            $assignment = Assignment::findOrFail($this->editingAssignmentId);
            $assignment->update([
                'title' => $this->assignmentTitle,
                'description' => $this->assignmentDescription,
                'due_date' => $this->assignmentDueDate,
                'max_grade' => $this->assignmentMaxGrade,
                'lesson_id' => $this->selectedLessonId,
            ]);
        } else {
            // Create new assignment
            Assignment::create([
                'lesson_id' => $this->selectedLessonId,
                'title' => $this->assignmentTitle,
                'description' => $this->assignmentDescription,
                'due_date' => $this->assignmentDueDate,
                'max_grade' => $this->assignmentMaxGrade,
            ]);
        }

        $this->showAssignmentModal = false;
        $this->resetAssignmentForm();
        $this->editingAssignmentId = null;
    }

    /**
     * Delete lesson
     */
    public function deleteLesson($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $lesson->delete();
    }

    /**
     * Delete assignment
     */
    public function deleteAssignment($assignmentId)
    {
        $assignment = Assignment::findOrFail($assignmentId);
        $assignment->delete();
    }

    /**
     * Close modals
     */
    public function closeModal()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showLessonModal = false;
        $this->showAssignmentModal = false;
        $this->resetForm();
        $this->resetEditForm();
        $this->resetLessonForm();
        $this->resetAssignmentForm();
        $this->editingLessonId = null;
        $this->editingAssignmentId = null;
    }

    /**
     * Render the component
     */
    public function render()
    {
        \Log::info('Admin CourseManagement render method called');
        
        if ($this->selectedCourseId) {
            // Detailed course view
            $course = Course::with(['lessons.assignments.submissions.student', 'students', 'professors'])
                ->findOrFail($this->selectedCourseId);
            
            return view('livewire.admin.course-management', [
                'course' => $course,
                'courses' => collect([$course]), // Single course for the detailed view
            ]);
        } else {
            // Course list view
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
                'course' => null,
            ]);
        }
    }
}
