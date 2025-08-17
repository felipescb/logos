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
        $this->reset(['selectedProfessors', 'selectedStudents']);
    }

    public function render()
    {
        return view('livewire.admin.course-user-assignment');
    }
}
