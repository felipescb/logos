<?php

namespace App\Console\Commands;

use App\Models\LessonProgress;
use App\Models\StudentActivity;
use App\Models\Submission;
use Illuminate\Console\Command;

class BackfillStudentActivities extends Command
{
    protected $signature = 'student-activities:backfill';

    protected $description = 'Backfill student_activities from existing lesson_progress and submissions.';

    public function handle(): int
    {
        $this->info('Backfilling student activities (run once after migration)...');

        $count = 0;

        LessonProgress::with('lesson')
            ->whereHas('lesson')
            ->chunkById(500, function ($progressRecords) use (&$count) {
                foreach ($progressRecords as $lp) {
                    $courseId = $lp->lesson->course_id;
                    $title = $lp->lesson->title;

                    if ($lp->is_completed && $lp->completed_at) {
                        StudentActivity::logLessonCompleted(
                            $lp->user_id,
                            $courseId,
                            $title,
                            $lp->completed_at
                        );
                        $count++;
                    }

                    $accessed = $lp->last_accessed_at ?? $lp->started_at;
                    if ($accessed) {
                        StudentActivity::logLessonViewed(
                            $lp->user_id,
                            $courseId,
                            $title,
                            $accessed
                        );
                        $count++;
                    }
                }
            });

        $this->info('Lesson progress backfilled.');

        Submission::with('assignment')
            ->whereHas('assignment')
            ->chunkById(500, function ($submissions) use (&$count) {
                foreach ($submissions as $sub) {
                    $occurredAt = $sub->submitted_at ?? $sub->created_at;
                    StudentActivity::logSubmissionSubmitted(
                        $sub->user_id,
                        $sub->assignment->course_id,
                        $sub->assignment->title,
                        $occurredAt
                    );
                    $count++;

                    if ($sub->grade !== null && $sub->graded_at) {
                        $detail = $sub->assignment->title . ' — ' . $sub->grade . '/' . $sub->assignment->max_grade;
                        StudentActivity::logSubmissionGraded(
                            $sub->user_id,
                            $sub->assignment->course_id,
                            $detail,
                            $sub->graded_at
                        );
                        $count++;
                    }
                }
            });

        $this->info("Backfill complete. Total activities recorded: {$count}.");

        return self::SUCCESS;
    }
}
