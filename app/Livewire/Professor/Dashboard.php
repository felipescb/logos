<?php

namespace App\Livewire\Professor;

use Livewire\Component;
use Livewire\WithPagination;

class Dashboard extends Component
{
    use WithPagination;

    public $search = '';

    /**
     * Render the component
     */
    public function render()
    {
        $user = auth()->user();
        
        // Get teaching courses
        $courses = $user->teachingCourses()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->withCount(['lessons', 'assignments', 'students'])
            ->with('professors')
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.professor.dashboard', [
            'user' => $user,
            'courses' => $courses,
        ]);
    }
}
