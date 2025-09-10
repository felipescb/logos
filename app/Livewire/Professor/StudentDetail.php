<?php

namespace App\Livewire\Professor;

use App\Models\Course;
use App\Models\User;
use App\Models\Submission;
use Livewire\Component;
use Livewire\Attributes\Rule;

class StudentDetail extends Component
{
    public Course $course;
    public User $student;
    
    #[Rule('required|integer|min:0')]
    public $grade = '';

    #[Rule('nullable|string')]
    public $feedback = '';

    public $showGradingModal = false;
    public $selectedSubmission = null;
    public $isGrading = false;

    /**
     * Mount the component
     */
    public function mount(Course $course, User $student)
    {
        $this->course = $course;
        $this->student = $student;
    }

    /**
     * Get student course progress percentage
     */
    public function getStudentCourseProgress()
    {
        $totalLessons = $this->course->lessons()->count();
        if ($totalLessons === 0) return 0;

        $completedLessons = $this->student->lessonProgress()
            ->whereHas('lesson', function ($query) {
                $query->where('course_id', $this->course->id);
            })
            ->where('is_completed', true)
            ->count();

        return round(($completedLessons / $totalLessons) * 100);
    }

    /**
     * Get student assignment completion percentage
     */
    public function getStudentAssignmentCompletion()
    {
        $totalAssignments = $this->course->assignments()->count();
        if ($totalAssignments === 0) return 0;

        $submittedAssignments = $this->student->submissions()
            ->whereHas('assignment', function ($query) {
                $query->where('course_id', $this->course->id);
            })
            ->count();

        return round(($submittedAssignments / $totalAssignments) * 100);
    }

    /**
     * Get student average grade
     */
    public function getStudentAverageGrade()
    {
        $grades = $this->student->submissions()
            ->whereHas('assignment', function ($query) {
                $query->where('course_id', $this->course->id);
            })
            ->whereNotNull('grade')
            ->pluck('grade')
            ->toArray();

        if (empty($grades)) return null;

        return round(array_sum($grades) / count($grades));
    }

    /**
     * Show grading modal
     */
    public function showGrading($submissionId)
    {
        $this->selectedSubmission = Submission::with(['assignment', 'student'])->findOrFail($submissionId);
        $this->grade = $this->selectedSubmission->grade ?? '';
        $this->feedback = $this->selectedSubmission->feedback ?? '';
        $this->showGradingModal = true;
    }

    /**
     * Close grading modal
     */
    public function closeGradingModal()
    {
        $this->showGradingModal = false;
        $this->selectedSubmission = null;
        $this->grade = '';
        $this->feedback = '';
    }

    /**
     * Save grade
     */
    public function saveGrade()
    {
        $this->validate();

        if (!$this->selectedSubmission) {
            return;
        }

        $this->isGrading = true;

        try {
            $this->selectedSubmission->update([
                'grade' => $this->grade,
                'feedback' => $this->feedback,
                'graded_at' => now(),
            ]);

            session()->flash('message', __('professor.grade_saved_successfully'));
            $this->closeGradingModal();
        } catch (\Exception $e) {
            session()->flash('error', __('professor.error_saving_grade') . ': ' . $e->getMessage());
        } finally {
            $this->isGrading = false;
        }
    }

    /**
     * Navigate back to course students list
     */
    public function backToStudents()
    {
        return redirect()->route('professor.course.students', $this->course);
    }

    /**
     * Render the component
     */
    public function render()
    {
        return view('livewire.professor.student-detail');
    }
}
