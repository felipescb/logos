<?php

namespace App\Livewire\Professor;

use App\Models\Assignment;
use Livewire\Component;

class SubmissionsToCorrect extends Component
{
    public string $variant = 'new';

    public function mount(string $variant = 'new'): void
    {
        $this->variant = $variant === 'old' ? 'old' : 'new';
    }

    /**
     * Get all submissions to correct grouped by course (only assignments the professor is authorized to grade).
     */
    public function render()
    {
        $user = auth()->user();
        $submissionsToCorrectByCourse = $this->getSubmissionsToCorrectByCourse($user);

        $view = $this->variant === 'old'
            ? 'livewire.professor.submissions-to-correct-old'
            : 'livewire.professor.submissions-to-correct';

        return view($view, [
            'submissionsToCorrectByCourse' => $submissionsToCorrectByCourse,
        ]);
    }

    /**
     * Build per-course data: flat table rows indexed by student (sorted by student name, then assignment).
     * Each row has: submission, student, assignment, course.
     */
    private function getSubmissionsToCorrectByCourse($user)
    {
        $teachingCourseIds = $user->teachingCourses()->pluck('courses.id');

        $assignmentsWithPending = Assignment::whereIn('course_id', $teachingCourseIds)
            ->whereHas('submissions', function ($query) {
                $query->whereNull('grade');
            })
            ->with(['course', 'submissions' => function ($query) {
                $query->whereNull('grade')->with('student');
            }])
            ->get()
            ->filter(function ($assignment) use ($user) {
                return $assignment->isAuthorizedToGrade($user);
            });

        $byCourse = $assignmentsWithPending->groupBy('course_id')->map(function ($assignments, $courseId) {
            $course = $assignments->first()->course;
            $rows = collect();
            foreach ($assignments as $assignment) {
                foreach ($assignment->submissions as $submission) {
                    $rows->push([
                        'submission' => $submission,
                        'student' => $submission->student,
                        'assignment' => $assignment,
                        'course' => $course,
                    ]);
                }
            }
            // Index by student: sort by student name, then by assignment title
            $rows = $rows->sortBy([
                fn ($row) => $row['student']->name,
                fn ($row) => $row['assignment']->title,
            ])->values();

            return [
                'course' => $course,
                'rows' => $rows,
                'total_pending' => $rows->count(),
            ];
        })->sortByDesc(fn ($group) => $group['total_pending'])->values();

        return $byCourse;
    }
}
