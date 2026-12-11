<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\Submission;
use Livewire\Component;

class TeachersGradingHistory extends Component
{
    public string $layout = 'default';

    public function render()
    {
        $historyByCourse = $this->getGradingHistoryByCourse();

        $view = $this->layout === 'new'
            ? 'livewire.admin.teachers-grading-history-new'
            : 'livewire.admin.teachers-grading-history';

        return view($view, [
            'historyByCourse' => $historyByCourse,
        ]);
    }

    private function getGradingHistoryByCourse()
    {
        $submissions = Submission::query()
            ->whereNotNull('grade')
            ->with([
                'student',
                'assignment' => [
                    'course',
                    'responsibleTeacher',
                    'lesson.module.primaryProfessor',
                ],
            ])
            ->orderByDesc('graded_at')
            ->get();

        $byCourse = $submissions->groupBy(fn ($s) => $s->assignment->course_id)->map(function ($items, $courseId) {
            $course = Course::find($courseId);
            if (! $course) {
                return null;
            }
            $rows = $items->map(function ($submission) {
                $assignment = $submission->assignment;
                $teacher = $assignment->responsible_teacher;

                return [
                    'submission' => $submission,
                    'student' => $submission->student,
                    'assignment' => $assignment,
                    'teacher' => $teacher,
                    'course' => $assignment->course,
                ];
            })->sortByDesc(fn ($row) => $row['submission']->graded_at)->values();

            return [
                'course' => $course,
                'rows' => $rows,
                'total' => $rows->count(),
            ];
        })->filter()->sortByDesc(fn ($group) => $group['total'])->values();

        return $byCourse;
    }
}
