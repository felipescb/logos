<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\StudentActivity;
use Livewire\Component;
use Livewire\WithPagination;

class StudentActivityHistory extends Component
{
    use WithPagination;

    public string $layout = 'default';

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

        $view = $this->layout === 'new'
            ? 'livewire.admin.student-activity-history-new'
            : 'livewire.admin.student-activity-history';

        return view($view, [
            'courses' => $courses,
            'activities' => $activities,
            'totalCount' => $totalCount,
        ]);
    }
}
