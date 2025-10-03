<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\Assignment;
use App\Models\Submission;
use Livewire\Component;
use Livewire\WithPagination;

class CourseAssignments extends Component
{
    use WithPagination;

    public Course $course;
    public $user;
    public $selectedAssignment = null;

    public function mount(Course $course)
    {
        $this->user = auth()->user();
        
        if (!$this->user) {
            abort(401, 'User not authenticated');
        }

        $this->course = $course->load([
            'assignments.lesson',
            'professors'
        ]);

        // Check if user is enrolled in this course
        if (!$this->user->enrolledCourses()->where('courses.id', $course->id)->exists()) {
            abort(403, 'You are not enrolled in this course');
        }
    }

    public function selectAssignment($assignmentId)
    {
        $this->selectedAssignment = $this->course->assignments->find($assignmentId);
    }

    public function getAssignmentStatus($assignmentId)
    {
        $submission = Submission::where([
            'user_id' => $this->user->id,
            'assignment_id' => $assignmentId
        ])->first();

        if (!$submission) {
            return 'not_started';
        }

        if ($submission->grade !== null) {
            return 'graded';
        }

        return 'submitted';
    }

    public function getAssignmentGrade($assignmentId)
    {
        $submission = Submission::where([
            'user_id' => $this->user->id,
            'assignment_id' => $assignmentId
        ])->first();

        return $submission ? $submission->grade : null;
    }

    public function getAssignmentMaxGrade($assignmentId)
    {
        $assignment = $this->course->assignments->find($assignmentId);
        return $assignment ? $assignment->max_grade : null;
    }

    public function getSubmissionDate($assignmentId)
    {
        $submission = Submission::where([
            'user_id' => $this->user->id,
            'assignment_id' => $assignmentId
        ])->first();

        return $submission ? $submission->created_at : null;
    }

    public function render()
    {
        return view('livewire.student.course-assignments');
    }
}
