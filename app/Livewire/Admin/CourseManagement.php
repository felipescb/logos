<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Rule;

class CourseManagement extends Component
{
    use WithPagination, WithFileUploads;

    public Course $course;

    public function mount(Course $course)
    {
        \Log::info('CourseManagement component mounted with course: ' . $course->id);
        $this->course = $course;
        $this->lessonOrder = $this->course->lessons()->count() + 1;
    }

    public $activeTab = 'overview'; // overview, lessons, assignments, users, analytics

    // Form properties
    public $showLessonModal = false;
    public $showAssignmentModal = false;
    public $editingLessonId = null;
    public $editingAssignmentId = null;

    // Lesson form properties
    #[Rule('required|string|max:255')]
    public $lessonTitle = '';

    #[Rule('required|string')]
    public $lessonContent = '';

    #[Rule('nullable|image|max:2048')]
    public $lessonImage;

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
    public $showAssignmentFilesModal = false;
    public $editingAssignmentForFiles = null;

    protected $listeners = ['users-assigned' => 'refreshCourse'];



    /**
     * Reset lesson form
     */
    public function resetLessonForm()
    {
        $this->reset(['lessonTitle', 'lessonContent', 'lessonImage', 'lessonVideoUrl', 'lessonDurationMinutes', 'lessonLearningObjectives', 'lessonOrder']);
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
    }

    /**
     * Show create lesson modal
     */
    public function showCreateLesson()
    {
        $this->resetLessonForm();
        $this->lessonOrder = $this->course->lessons()->count() + 1;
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
        $this->lessonImage = null; // Reset image for new upload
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
     * Save lesson (create or update)
     */
    public function saveLesson()
    {
        $this->validate([
            'lessonTitle' => 'required|string|max:255',
            'lessonContent' => 'required|string',
            'lessonImage' => 'nullable|image|max:2048',
            'lessonVideoUrl' => 'nullable|url',
            'lessonLearningObjectives' => 'nullable|string',
            'lessonOrder' => 'required|integer|min:1',
        ]);

        if ($this->editingLessonId) {
            // Update existing lesson
            $lesson = Lesson::findOrFail($this->editingLessonId);
            
            // Handle image upload
            $imagePath = $lesson->image; // Keep existing image by default
            if ($this->lessonImage) {
                // Delete old image if it exists
                if ($lesson->image && \Storage::disk('public')->exists($lesson->image)) {
                    \Storage::disk('public')->delete($lesson->image);
                }
                $imagePath = $this->lessonImage->store('lessons', 'public');
            }
            
            $lesson->update([
                'title' => $this->lessonTitle,
                'content' => $this->lessonContent,
                'image' => $imagePath,
                'video_url' => $this->lessonVideoUrl,
                'duration_minutes' => null,
                'learning_objectives' => $this->lessonLearningObjectives,
                'order' => $this->lessonOrder,
            ]);
        } else {
            // Create new lesson
            $imagePath = null;
            if ($this->lessonImage) {
                $imagePath = $this->lessonImage->store('lessons', 'public');
            }
            
            $this->course->lessons()->create([
                'title' => $this->lessonTitle,
                'content' => $this->lessonContent,
                'image' => $imagePath,
                'video_url' => $this->lessonVideoUrl,
                'duration_minutes' => null,
                'learning_objectives' => $this->lessonLearningObjectives,
                'order' => $this->lessonOrder,
            ]);
        }

        $this->showLessonModal = false;
        $this->resetLessonForm();
        $this->course->refresh();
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
                'course_id' => $this->course->id,
            ]);
        } else {
            // Create new assignment
            Assignment::create([
                'title' => $this->assignmentTitle,
                'description' => $this->assignmentDescription,
                'due_date' => $this->assignmentDueDate,
                'max_grade' => $this->assignmentMaxGrade,
                'lesson_id' => $this->selectedLessonId,
                'course_id' => $this->course->id,
            ]);
        }

        $this->showAssignmentModal = false;
        $this->resetAssignmentForm();
        $this->course->refresh();
    }

    /**
     * Delete lesson
     */
    public function deleteLesson($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $lesson->delete();
        $this->course->refresh();
    }

    /**
     * Delete assignment
     */
    public function deleteAssignment($assignmentId)
    {
        $assignment = Assignment::findOrFail($assignmentId);
        $assignment->delete();
        $this->course->refresh();
    }

    /**
     * Show assignment files management modal
     */
    public function showAssignmentFiles($assignmentId)
    {
        $this->editingAssignmentForFiles = Assignment::findOrFail($assignmentId);
        $this->showAssignmentFilesModal = true;
    }

    /**
     * Close modals
     */
    public function closeModal()
    {
        $this->showLessonModal = false;
        $this->showAssignmentModal = false;
        $this->showAssignmentFilesModal = false;
        $this->resetLessonForm();
        $this->resetAssignmentForm();
        $this->editingLessonId = null;
        $this->editingAssignmentId = null;
        $this->editingAssignmentForFiles = null;
    }

    /**
     * Refresh course data
     */
    public function refreshCourse()
    {
        $this->course->refresh();
    }

    /**
     * Render the component
     */
    public function render()
    {
        return view('livewire.admin.course-management');
    }
}
