<?php

namespace App\Livewire\Student;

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
        $this->selectedCourse = Course::with(['lessons.assignments', 'professors'])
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
            // Verify user has access to this course
            if (!$this->selectedCourse->isEnrolled($user)) {
                abort(403, 'You do not have access to this course.');
            }
            
            return view('livewire.student.dashboard', [
                'user' => $user,
                'selectedCourse' => $this->selectedCourse,
            ]);
        }

        // Get enrolled courses
        $courses = $user->enrolledCourses()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->withCount(['lessons', 'assignments'])
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.student.dashboard', [
            'user' => $user,
            'courses' => $courses,
        ]);
    }
}
