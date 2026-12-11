<?php

namespace App\Livewire\Student;

use App\Events\SubmissionSubmitted;
use App\Livewire\Concerns\ThrottlesActions;
use App\Models\Assignment;
use App\Models\Submission;
use Livewire\Attributes\Rule;
use Livewire\Component;

class AssignmentSubmission extends Component
{
    use ThrottlesActions;

    // Component properties
    public $assignment;

    public $submission = null;

    public $showSubmissionModal = false;

    public $showFilesModal = false;

    // Submission form properties
    #[Rule('required|string|min:10')]
    public $content = '';

    // Loading states
    public $isSubmitting = false;

    public $isValidating = false;

    public $isLoading = false;

    /**
     * Mount the component with an assignment
     */
    public function mount(Assignment $assignment)
    {
        $this->assignment = $assignment;

        // Verify user is enrolled in this course
        if (! $this->assignment->course->isEnrolled(auth()->user())) {
            abort(403, 'You do not have access to this assignment.');
        }

        // Check if user already has a submission
        $this->submission = $this->assignment->getSubmissionForStudent(auth()->user());

        if ($this->submission) {
            $this->content = $this->submission->content;
        }
    }

    /**
     * Show submission modal
     */
    public function showSubmission()
    {
        if ($this->submission) {
            $this->showSubmissionModal = true;
        }
    }

    /**
     * Show files management modal
     */
    public function showFiles()
    {
        $this->showFilesModal = true;
    }

    /**
     * Close files modal
     */
    public function closeFiles()
    {
        $this->showFilesModal = false;
    }

    /**
     * Submit or update assignment
     */
    public function submitAssignment()
    {
        $this->throttle(5, 60);
        $this->isSubmitting = true;
        $this->isValidating = true;

        if (! $this->assignment->course->isEnrolled(auth()->user())) {
            abort(403, 'You do not have access to this assignment.');
        }

        try {
            $this->validate();

            if ($this->submission) {
                // Update existing submission
                $this->submission->update([
                    'content' => $this->content,
                    'submitted_at' => now(),
                ]);

                session()->flash('message', 'Assignment updated successfully!');
            } else {
                // Create new submission
                $this->submission = Submission::create([
                    'assignment_id' => $this->assignment->id,
                    'user_id' => auth()->id(),
                    'content' => $this->content,
                    'submitted_at' => now(),
                ]);

                // Fire event for notifications
                event(new SubmissionSubmitted($this->submission));

                session()->flash('message', 'Assignment submitted successfully!');
            }

            $this->dispatch('assignment-submitted');

        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while submitting the assignment. Please try again.');
        } finally {
            $this->isSubmitting = false;
            $this->isValidating = false;
        }
    }

    /**
     * Check if assignment is overdue
     */
    public function isOverdue(): bool
    {
        return $this->assignment->isOverdue();
    }

    /**
     * Check if assignment can be submitted
     */
    public function canSubmit(): bool
    {
        if ($this->submission && $this->submission->isGraded()) {
            return false; // Already graded, cannot resubmit
        }

        return true;
    }

    /**
     * Get grade display
     */
    public function getGradeDisplay(): string
    {
        if (! $this->submission || ! $this->submission->isGraded()) {
            return 'Not graded yet';
        }

        return $this->submission->grade.'/'.$this->assignment->max_grade.
               ' ('.$this->submission->grade_percentage.'%) - '.
               $this->submission->grade_letter;
    }

    /**
     * Render the component
     */
    public function render()
    {
        return view('livewire.student.assignment-submission');
    }
}
