<?php

namespace App\Livewire\Student;

use App\Models\Assignment;
use App\Models\Submission;
use Livewire\Component;
use Livewire\Attributes\Rule;

class AssignmentDetail extends Component
{
    public $assignment;
    public $submission = null;
    public $showSubmissionModal = false;
    public $user;

    // Submission form properties
    #[Rule('required|string|min:10')]
    public $content = '';

    public function mount(Assignment $assignment)
    {
        $this->assignment = $assignment;
        $this->user = auth()->user();
        
        // Verify user is enrolled in this course
        if (!$this->assignment->course->isEnrolled($this->user)) {
            abort(403, 'You do not have access to this assignment.');
        }

        // Check if user already has a submission
        $this->submission = Submission::where([
            'user_id' => $this->user->id,
            'assignment_id' => $this->assignment->id
        ])->first();
        
        if ($this->submission) {
            $this->content = $this->submission->content;
        }
    }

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
                'user_id' => $this->user->id,
                'content' => $this->content,
                'submitted_at' => now(),
            ]);
        }

        $this->dispatch('assignment-submitted');
        session()->flash('message', __('student.assignment_submitted_successfully'));
    }

    public function showSubmission()
    {
        $this->showSubmissionModal = true;
    }

    public function getAssignmentStatus()
    {
        if (!$this->submission) {
            return 'not_started';
        }

        if ($this->submission->grade !== null) {
            return 'graded';
        }

        return 'submitted';
    }

    public function canSubmit()
    {
        if ($this->submission && $this->submission->grade !== null) {
            return false; // Already graded, cannot resubmit
        }
        
        return true;
    }

    public function render()
    {
        return view('livewire.student.assignment-detail');
    }
}
