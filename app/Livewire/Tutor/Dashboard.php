<?php

namespace App\Livewire\Tutor;

use Livewire\Component;
use Livewire\WithPagination;

class Dashboard extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();

        $courses = $user->tutoringCourses()
            ->when($this->search, function ($query): void {
                $query->where(function ($courseQuery): void {
                    $courseQuery
                        ->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->withCount(['lessons', 'students', 'announcements'])
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.tutor.dashboard', [
            'courses' => $courses,
            'user' => $user,
        ]);
    }
}
