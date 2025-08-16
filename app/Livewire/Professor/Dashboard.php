<?php

namespace App\Livewire\Professor;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;

class Dashboard extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedCourse = null;

    /**
     * Select a course to view
     */
    public function selectCourse($courseId)
    {
        $this->selectedCourse = Course::with(['lessons.assignments.submissions.student', 'students'])
            ->findOrFail($courseId);
    }

    /**
     * Go back to course list
     */
    public function backToCourses()
    {
        $this->selectedCourse = null;
    }

    /**
     * Render the component
     */
    public function render()
    {
        $user = auth()->user();
        
        if ($this->selectedCourse) {
            // Verify user is teaching this course
            if (!$this->selectedCourse->isTeaching($user)) {
                abort(403, 'You do not have access to this course.');
            }
            
            return view('livewire.professor.dashboard', [
                'user' => $user,
                'selectedCourse' => $this->selectedCourse,
            ]);
        }

        // Get teaching courses
        $courses = $user->teachingCourses()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->withCount(['lessons', 'assignments', 'students'])
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.professor.dashboard', [
            'user' => $user,
            'courses' => $courses,
        ]);
    }
}
