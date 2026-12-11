<?php

namespace App\Livewire\Admin;

use App\Events\CourseEnrollment;
use App\Livewire\Concerns\ThrottlesActions;
use App\Models\Course;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class CourseUserAssignment extends Component
{
    use ThrottlesActions;

    public Course $course;

    public $showModal = false;

    // User selection arrays
    public $selectedProfessors = [];

    public $selectedStudents = [];

    public $selectedTutors = [];

    // Available users
    public $availableProfessors = [];

    public $availableStudents = [];

    public $availableTutors = [];

    // Current course users
    public $currentProfessors = [];

    public $currentStudents = [];

    public $currentTutors = [];

    // Search functionality
    public $professorSearch = '';

    public $studentSearch = '';

    public $tutorSearch = '';

    // Filtered users
    public $filteredProfessors = [];

    public $filteredStudents = [];

    public $filteredTutors = [];

    #[On('showUserAssignmentModal')]
    public function showUserAssignmentModal($courseId)
    {
        $this->course = Course::findOrFail($courseId);
        $this->loadCourseUsers();
        $this->loadAvailableUsers();
        $this->showModal = true;
    }

    public function loadCourseUsers()
    {
        // Get current course users
        $this->currentProfessors = $this->course->professors->pluck('id')->toArray();
        $this->currentStudents = $this->course->students->pluck('id')->toArray();
        $this->currentTutors = $this->course->tutors->pluck('id')->toArray();

        // Initialize selection arrays with current values
        $this->selectedProfessors = $this->currentProfessors;
        $this->selectedStudents = $this->currentStudents;
        $this->selectedTutors = $this->currentTutors;
    }

    public function loadAvailableUsers()
    {
        // Get all available users by role
        $this->availableProfessors = User::where('role', 'professor')
            ->orderBy('name')
            ->get();

        $this->availableStudents = User::where('role', 'student')
            ->orderBy('name')
            ->get();

        $this->availableTutors = User::whereIn('role', ['student', 'professor'])
            ->orderBy('name')
            ->get();

        $this->filterUsers();
    }

    public function filterUsers()
    {
        // Filter professors
        $this->filteredProfessors = $this->availableProfessors->filter(function ($professor) {
            if (empty($this->professorSearch)) {
                return true;
            }

            return str_contains(strtolower($professor->name), strtolower($this->professorSearch)) ||
                   str_contains(strtolower($professor->email), strtolower($this->professorSearch));
        });

        // Filter students
        $this->filteredStudents = $this->availableStudents->filter(function ($student) {
            if (empty($this->studentSearch)) {
                return true;
            }

            return str_contains(strtolower($student->name), strtolower($this->studentSearch)) ||
                   str_contains(strtolower($student->email), strtolower($this->studentSearch));
        });

        // Filter tutors
        $this->filteredTutors = $this->availableTutors->filter(function ($tutor) {
            if (empty($this->tutorSearch)) {
                return true;
            }

            return str_contains(strtolower($tutor->name), strtolower($this->tutorSearch)) ||
                str_contains(strtolower($tutor->email), strtolower($this->tutorSearch));
        });
    }

    public function updatedProfessorSearch()
    {
        $this->filterUsers();
    }

    public function updatedStudentSearch()
    {
        $this->filterUsers();
    }

    public function updatedTutorSearch()
    {
        $this->filterUsers();
    }

    public function selectAllProfessors()
    {
        $this->selectedProfessors = $this->filteredProfessors->pluck('id')->toArray();
    }

    public function selectNoneProfessors()
    {
        $this->selectedProfessors = [];
    }

    public function selectAllStudents()
    {
        $this->selectedStudents = $this->filteredStudents->pluck('id')->toArray();
    }

    public function selectNoneStudents()
    {
        $this->selectedStudents = [];
    }

    public function selectAllTutors()
    {
        $this->selectedTutors = $this->filteredTutors->pluck('id')->toArray();
    }

    public function selectNoneTutors()
    {
        $this->selectedTutors = [];
    }

    public function assignUsers()
    {
        $this->throttle(10, 60);
        try {
            $previousStudentIds = $this->course->students()->pluck('users.id')->all();

            $syncData = [];
            foreach ($this->selectedProfessors as $professorId) {
                $syncData[$professorId] = ['role' => 'professor'];
            }
            foreach ($this->selectedStudents as $studentId) {
                $syncData[$studentId] = ['role' => 'student'];
            }
            foreach ($this->selectedTutors as $tutorId) {
                $syncData[$tutorId] = ['role' => 'tutor'];
            }

            \DB::transaction(function () use ($syncData) {
                $this->course->users()->sync($syncData);
            });

            $newStudentIds = array_map('intval', $this->selectedStudents);
            $enrolledIds = array_diff($newStudentIds, $previousStudentIds);
            foreach ($enrolledIds as $studentId) {
                $student = User::find($studentId);
                if ($student) {
                    event(new CourseEnrollment($this->course, $student, 'student'));
                }
            }

            $this->course->refresh();

            session()->flash('message', 'Users assigned successfully!');

            $this->closeModal();

            $this->dispatch('users-assigned', courseId: $this->course->id);

        } catch (\Exception $e) {
            \Log::error('Error assigning users to course', [
                'course_id' => $this->course->id,
                'error' => $e->getMessage(),
            ]);
            session()->flash('error', __('messages.error_occurred'));
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset([
            'selectedProfessors',
            'selectedStudents',
            'selectedTutors',
            'professorSearch',
            'studentSearch',
            'tutorSearch',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.course-user-assignment');
    }
}
