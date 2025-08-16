<?php

namespace App\Livewire\Student;

use App\Models\Assignment;
use App\Models\Submission;
use Livewire\Component;
use Livewire\Attributes\Rule;

class AssignmentSubmission extends Component
{
    // Component properties
    public $assignment;
    public $submission = null;
    public $showSubmissionModal = false;

    // Submission form properties
    #[Rule('required|string|min:10')]
    public $content = '';

    /**
     * Mount the component with an assignment
     */
    public function mount(Assignment $assignment)
    {
        $this->assignment = $assignment;
        
        // Verify user is enrolled in this course
        if (!$this->assignment->course->isEnrolled(auth()->user())) {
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
     * Submit or update assignment
     */
    public function submitAssignment()
    {
        $this->validate();

        if ($this->submission) {
            // Update existing submission
            $this->submission->update([
                'content' => $this->content,
                'submitted_at' => now(),
            ]);
        } else {
            // Create new submission
            $this->submission = Submission::create([
                'assignment_id' => $this->assignment->id,
                'user_id' => auth()->id(),
                'content' => $this->content,
                'submitted_at' => now(),
            ]);
        }

        $this->dispatch('assignment-submitted');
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
        if (!$this->submission || !$this->submission->isGraded()) {
            return 'Not graded yet';
        }

        return $this->submission->grade . '/' . $this->assignment->max_grade . 
               ' (' . $this->submission->grade_percentage . '%) - ' . 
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
