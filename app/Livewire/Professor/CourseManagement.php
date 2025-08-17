<?php

namespace App\Livewire\Professor;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use Livewire\Component;
use Livewire\Attributes\Rule;
use Livewire\WithPagination;

class CourseManagement extends Component
{
    use WithPagination;

    // Component properties
    public Course $course;
    public $showLessonModal = false;
    public $showAssignmentModal = false;
    public $editingLessonId = null;
    public $editingAssignmentId = null;
    public $activeTab = 'overview';
    public $selectedLesson = null;
    public $selectedAssignment = null;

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

    /**
     * Mount the component with a course
     */
    public function mount(Course $course)
    {
        $this->course = $course;
        
        // Verify user is teaching this course
        if (!$this->course->isTeaching(auth()->user())) {
            abort(403, 'You do not have access to this course.');
        }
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
     * Select a lesson for detailed view
     */
    public function selectLesson($lessonId)
    {
        $this->selectedLesson = $this->course->lessons->find($lessonId);
        $this->activeTab = 'lessons';
    }

    /**
     * Select an assignment for detailed view
     */
    public function selectAssignment($assignmentId)
    {
        $this->selectedAssignment = $this->course->assignments->find($assignmentId);
        $this->activeTab = 'assignments';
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
            session()->flash('message', 'Lesson updated successfully!');
        } else {
            // Create new lesson
            Lesson::create([
                'course_id' => $this->course->id,
                'title' => $this->lessonTitle,
                'content' => $this->lessonContent,
                'video_url' => $this->lessonVideoUrl,
                'duration_minutes' => $this->lessonDurationMinutes,
                'learning_objectives' => $this->lessonLearningObjectives,
                'order' => $this->lessonOrder,
            ]);
            session()->flash('message', 'Lesson created successfully!');
        }

        $this->showLessonModal = false;
        $this->resetLessonForm();
        $this->editingLessonId = null;
        $this->course->refresh();
        $this->dispatch('lesson-saved');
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
            session()->flash('message', 'Assignment updated successfully!');
        } else {
            // Create new assignment
            Assignment::create([
                'lesson_id' => $this->selectedLessonId,
                'title' => $this->assignmentTitle,
                'description' => $this->assignmentDescription,
                'due_date' => $this->assignmentDueDate,
                'max_grade' => $this->assignmentMaxGrade,
            ]);
            session()->flash('message', 'Assignment created successfully!');
        }

        $this->showAssignmentModal = false;
        $this->resetAssignmentForm();
        $this->editingAssignmentId = null;
        $this->course->refresh();
        $this->dispatch('assignment-saved');
    }

    /**
     * Delete lesson
     */
    public function deleteLesson($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $lesson->delete();
        $this->course->refresh();
        session()->flash('message', 'Lesson deleted successfully!');
        $this->dispatch('lesson-deleted');
    }

    /**
     * Delete assignment
     */
    public function deleteAssignment($assignmentId)
    {
        $assignment = Assignment::findOrFail($assignmentId);
        $assignment->delete();
        $this->course->refresh();
        session()->flash('message', 'Assignment deleted successfully!');
        $this->dispatch('assignment-deleted');
    }

    /**
     * Close modals
     */
    public function closeModal()
    {
        $this->showLessonModal = false;
        $this->showAssignmentModal = false;
        $this->resetLessonForm();
        $this->resetAssignmentForm();
        $this->editingLessonId = null;
        $this->editingAssignmentId = null;
    }

    /**
     * Get course statistics
     */
    public function getCourseStats()
    {
        return [
            'students_count' => $this->course->students()->count(),
            'lessons_count' => $this->course->lessons()->count(),
            'assignments_count' => $this->course->assignments()->count(),
            'total_duration' => $this->course->total_duration,
            'formatted_total_duration' => $this->course->formatted_total_duration,
        ];
    }

    /**
     * Render the component
     */
    public function render()
    {
        // Ensure course is loaded with all necessary relationships
        if ($this->course && ! $this->course->relationLoaded('lessons')) {
            $this->course->load([
                'lessons.assignments.submissions.student', 
                'students',
                'lessons.progress'
            ]);
        }

        $stats = $this->getCourseStats();

        return view('livewire.professor.course-management', [
            'course' => $this->course,
            'stats' => $stats,
        ]);
    }
}
