<?php

namespace App\Livewire\Professor;

use App\Models\Assignment;
use Livewire\Component;

class SubmissionHistory extends Component
{
    public string $variant = 'new';

    public function mount(string $variant = 'new'): void
    {
        $this->variant = $variant === 'old' ? 'old' : 'new';
    }

    /**
     * Graded submissions (history) grouped by course, table indexed by student.
     */
    public function render()
    {
        $user = auth()->user();
        $historyByCourse = $this->getGradedSubmissionsByCourse($user);

        $view = $this->variant === 'old'
            ? 'livewire.professor.submission-history-old'
            : 'livewire.professor.submission-history';

        return view($view, [
            'historyByCourse' => $historyByCourse,
        ]);
    }

    /**
     * Build per-course data: flat table rows of graded submissions, indexed by student.
     */
    private function getGradedSubmissionsByCourse($user)
    {
        $teachingCourseIds = $user->teachingCourses()->pluck('courses.id');

        $assignmentsWithGraded = Assignment::whereIn('course_id', $teachingCourseIds)
            ->whereHas('submissions', function ($query) {
                $query->whereNotNull('grade');
            })
            ->with(['course', 'submissions' => function ($query) {
                $query->whereNotNull('grade')->with('student');
            }])
            ->get()
            ->filter(function ($assignment) use ($user) {
                return $assignment->isAuthorizedToGrade($user);
            });

        $byCourse = $assignmentsWithGraded->groupBy('course_id')->map(function ($assignments, $courseId) {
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
            $rows = $rows->sortBy([
                fn ($row) => $row['student']->name,
                fn ($row) => $row['assignment']->title,
            ])->values();

            return [
                'course' => $course,
                'rows' => $rows,
                'total_graded' => $rows->count(),
            ];
        })->sortByDesc(fn ($group) => $group['total_graded'])->values();

        return $byCourse;
    }
}
