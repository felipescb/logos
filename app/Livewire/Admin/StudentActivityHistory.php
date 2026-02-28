<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Course;
use App\Models\StudentActivity;

class StudentActivityHistory extends Component
{
    use WithPagination;

    /** @var int|null Selected course ID; null = all courses */
    public $courseId = null;

    /** @var int Activities per page */
    public $perPage = 50;

    protected $queryString = ['courseId' => ['except' => null]];

    public function updatedCourseId(): void
    {
        $this->resetPage();
    }

    /**
     * Activities from student_activities table: paginated and optionally filtered by course.
     */
    public function render()
    {
        $courses = Course::orderBy('name')->get(['id', 'name']);

        $query = StudentActivity::query()
            ->with(['user', 'course'])
            ->orderByDesc('occurred_at');

        if ($this->courseId) {
            $query->where('course_id', $this->courseId);
        }

        $activities = $query->paginate($this->perPage);

        $totalCount = $this->courseId
            ? StudentActivity::where('course_id', $this->courseId)->count()
            : StudentActivity::count();

        return view('livewire.admin.student-activity-history', [
            'courses' => $courses,
            'activities' => $activities,
            'totalCount' => $totalCount,
        ]);
    }
}
