<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;

class CourseUserAssignment extends Component
{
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
        try {
            // First, remove all existing user assignments for this course
            $this->course->users()->detach();
            
            // Now add the selected professors with the 'professor' role
            if (!empty($this->selectedProfessors)) {
                $professorData = [];
                foreach ($this->selectedProfessors as $professorId) {
                    $professorData[$professorId] = ['role' => 'professor'];
                }
                $this->course->users()->attach($professorData);
            }
            
            // Add the selected students with the 'student' role
            if (!empty($this->selectedStudents)) {
                $studentData = [];
                foreach ($this->selectedStudents as $studentId) {
                    $studentData[$studentId] = ['role' => 'student'];
                }
                $this->course->users()->attach($studentData);
                
                // Fire events for course enrollment notifications
                foreach ($this->selectedStudents as $studentId) {
                    $student = \App\Models\User::find($studentId);
                    if ($student) {
                        event(new \App\Events\CourseEnrollment($this->course, $student, 'student'));
                    }
                }
            }
            
            // Refresh the course to get updated counts
            $this->course->refresh();
            
            // Show success message
            session()->flash('message', 'Users assigned successfully!');
            
            // Close modal
            $this->closeModal();
            
            // Emit event to refresh parent component
            $this->dispatch('users-assigned', courseId: $this->course->id);
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error assigning users: ' . $e->getMessage());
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
