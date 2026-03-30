<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\ThrottlesActions;
use App\Models\Course;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;

class CourseUserAssignment extends Component
{
    use ThrottlesActions;

    public Course $course;
    public $showModal = false;
    
    // User selection arrays
    public $selectedProfessors = [];
    public $selectedStudents = [];
    
    // Available users
    public $availableProfessors = [];
    public $availableStudents = [];
    
    // Current course users
    public $currentProfessors = [];
    public $currentStudents = [];
    
    // Search functionality
    public $professorSearch = '';
    public $studentSearch = '';
    
    // Filtered users
    public $filteredProfessors = [];
    public $filteredStudents = [];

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
        
        // Initialize selection arrays with current values
        $this->selectedProfessors = $this->currentProfessors;
        $this->selectedStudents = $this->currentStudents;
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
            
        $this->filterUsers();
    }
    
    public function filterUsers()
    {
        // Filter professors
        $this->filteredProfessors = $this->availableProfessors->filter(function($professor) {
            if (empty($this->professorSearch)) {
                return true;
            }
            return str_contains(strtolower($professor->name), strtolower($this->professorSearch)) ||
                   str_contains(strtolower($professor->email), strtolower($this->professorSearch));
        });
        
        // Filter students
        $this->filteredStudents = $this->availableStudents->filter(function($student) {
            if (empty($this->studentSearch)) {
                return true;
            }
            return str_contains(strtolower($student->name), strtolower($this->studentSearch)) ||
                   str_contains(strtolower($student->email), strtolower($this->studentSearch));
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

            \DB::transaction(function () use ($syncData) {
                $this->course->users()->sync($syncData);
            });

            $newStudentIds = array_map('intval', $this->selectedStudents);
            $enrolledIds = array_diff($newStudentIds, $previousStudentIds);
            foreach ($enrolledIds as $studentId) {
                $student = \App\Models\User::find($studentId);
                if ($student) {
                    event(new \App\Events\CourseEnrollment($this->course, $student, 'student'));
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
            session()->flash('error', __('admin.error_assigning_users'));
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['selectedProfessors', 'selectedStudents', 'professorSearch', 'studentSearch']);
    }

    public function render()
    {
        return view('livewire.admin.course-user-assignment');
    }
}
