<?php

namespace App\Livewire\Professor;

use App\Models\Course;
use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class CourseStudents extends Component
{
    use WithPagination;

    public Course $course;

    public $search = '';

    #[Rule('required|numeric|min:0|max:10')]
    public $grade = '';

    #[Rule('nullable|string')]
    public $feedback = '';

    public $isGrading = false;

    public $isSearching = false;

    /**
     * Mount the component
     */
    public function mount(Course $course): void
    {
        abort_unless(
            $course->isTeaching(auth()->user()) || $course->hasAdminAccess(auth()->user()),
            403
        );
        $this->course = $course;
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Get filtered students for the course
     */
    public function getStudentsProperty()
    {
        $query = $this->course->students()
            ->with(['submissions' => function ($query) {
                $query->whereHas('assignment', function ($q) {
                    $q->where('course_id', $this->course->id);
                });
            }, 'lessonProgress' => function ($query) {
                $query->whereHas('lesson', function ($q) {
                    $q->where('course_id', $this->course->id);
                });
            }]);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            });
        }

        return $query->paginate(12);
    }

    /**
     * Get student course progress percentage
     */
    public function getStudentCourseProgress($studentId)
    {
        $student = User::find($studentId);
        if (! $student) {
            return 0;
        }

        $totalLessons = $this->course->lessons()->count();
        if ($totalLessons === 0) {
            return 0;
        }

        $completedLessons = $student->lessonProgress()
            ->whereHas('lesson', function ($query) {
                $query->where('course_id', $this->course->id);
            })
            ->where('is_completed', true)
            ->count();

        return round(($completedLessons / $totalLessons) * 100);
    }

    /**
     * Get student assignment completion percentage
     */
    public function getStudentAssignmentCompletion($studentId)
    {
        $student = User::find($studentId);
        if (! $student) {
            return 0;
        }

        $totalAssignments = $this->course->assignments()->count();
        if ($totalAssignments === 0) {
            return 0;
        }

        $submittedAssignments = $student->submissions()
            ->whereHas('assignment', function ($query) {
                $query->where('course_id', $this->course->id);
            })
            ->count();

        return round(($submittedAssignments / $totalAssignments) * 100);
    }

    /**
     * Get student average grade
     */
    public function getStudentAverageGrade($studentId)
    {
        $student = User::find($studentId);
        if (! $student) {
            return null;
        }

        $grades = $student->submissions()
            ->whereHas('assignment', function ($query) {
                $query->where('course_id', $this->course->id);
            })
            ->whereNotNull('grade')
            ->pluck('grade')
            ->toArray();

        if (empty($grades)) {
            return null;
        }

        return round(array_sum($grades) / count($grades), 1);
    }

    /**
     * Navigate to individual student detail
     */
    public function viewStudent($studentId)
    {
        return redirect()->route('professor.course.student.detail', [
            'course' => $this->course, // Course model will use slug via route key binding
            'student' => $studentId,
        ]);
    }

    /**
     * Navigate back to course management
     */
    public function backToCourse()
    {
        return redirect()->route('professor.course.management', $this->course);
    }

    /**
     * Render the component
     */
    public function render()
    {
        $view = request()->routeIs('professor.course.students.old')
            ? 'livewire.professor.course-students-old'
            : 'livewire.professor.course-students';

        $courseStats = [
            'students' => $this->course->students()->count(),
            'lessons' => $this->course->orderedLessons()->count(),
            'assignments' => $this->course->assignments()->count(),
        ];

        return view($view, [
            'courseStats' => $courseStats,
        ]);
    }
}
