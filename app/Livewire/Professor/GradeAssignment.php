<?php

namespace App\Livewire\Professor;

use App\Events\SubmissionGraded;
use App\Livewire\Concerns\ThrottlesActions;
use App\Models\Submission;
use Livewire\Attributes\Rule;
use Livewire\Component;

class GradeAssignment extends Component
{
    use ThrottlesActions;

    // Component properties
    public $submission;

    public $showModal = false;

    // Grading form properties
    #[Rule('required|numeric|min:0|max:10')]
    public $grade = '';

    #[Rule('nullable|string')]
    public $feedback = '';

    /**
     * Mount the component with a submission
     */
    public function mount(?Submission $submission = null)
    {
        $this->submission = $submission;
    }

    /**
     * Show grading modal
     */
    public function showGrading($submissionId)
    {
        $this->submission = Submission::with(['assignment.lesson.course', 'student'])->findOrFail($submissionId);

        // Verify user is teaching this course
        if (! $this->submission->assignment->course->isTeaching(auth()->user()) && ! $this->submission->assignment->course->hasAdminAccess(auth()->user())) {
            abort(403, 'You do not have access to grade this submission.');
        }

        // Set current grade and feedback if already graded
        $this->grade = $this->submission->grade ?? '';
        $this->feedback = $this->submission->feedback ?? '';

        $this->showModal = true;
    }

    /**
     * Save grade and feedback
     */
    public function saveGrade()
    {
        $this->throttle(30, 60);

        if (! $this->submission) {
            abort(403, 'No submission selected.');
        }

        if (! $this->submission->assignment->course->isTeaching(auth()->user()) && ! $this->submission->assignment->course->hasAdminAccess(auth()->user())) {
            abort(403, 'You do not have access to grade this submission.');
        }

        $this->validate();

        // Verify grade doesn't exceed max grade
        if ($this->grade > $this->submission->assignment->max_grade) {
            $this->addError('grade', 'Grade cannot exceed maximum grade of '.$this->submission->assignment->max_grade);

            return;
        }

        $wasGraded = $this->submission->isGraded();

        $this->submission->update([
            'grade' => $this->grade,
            'feedback' => $this->feedback,
            'graded_at' => now(),
        ]);

        // Fire event for notifications (only if newly graded)
        if (! $wasGraded) {
            event(new SubmissionGraded($this->submission->fresh()));
        }

        $this->showModal = false;
        $this->dispatch('submission-graded');
    }

    /**
     * Close modal
     */
    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['grade', 'feedback']);
        $this->resetValidation();
    }

    /**
     * Render the component
     */
    public function render()
    {
        return view('livewire.professor.grade-assignment');
    }
}
