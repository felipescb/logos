<?php

namespace App\Observers;

use App\Models\Submission;
use App\Models\StudentActivity;

class SubmissionObserver
{
    public function created(Submission $submission): void
    {
        $submission->loadMissing('assignment');
        if (!$submission->assignment) {
            return;
        }
        $occurredAt = $submission->submitted_at ?? $submission->created_at;
        StudentActivity::logSubmissionSubmitted(
            $submission->user_id,
            $submission->assignment->course_id,
            $submission->assignment->title,
            $occurredAt
        );
    }

    public function updated(Submission $submission): void
    {
        if (!$submission->wasChanged('grade') || $submission->grade === null || !$submission->graded_at) {
            return;
        }
        $submission->loadMissing('assignment');
        if (!$submission->assignment) {
            return;
        }
        $detail = $submission->assignment->title . ' — ' . $submission->grade . '/' . $submission->assignment->max_grade;
        StudentActivity::logSubmissionGraded(
            $submission->user_id,
            $submission->assignment->course_id,
            $detail,
            $submission->graded_at
        );
    }
}
