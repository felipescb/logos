<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use Livewire\Component;

class AdminCoursesPanel extends Component
{
    public string $search = '';

    public function render()
    {
        $courses = Course::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->get();

        return view('livewire.admin.admin-courses-panel', [
            'courses' => $courses,
        ]);
    }
}
