<?php

namespace App\Observers;

use App\Models\LessonProgress;
use App\Models\StudentActivity;

class LessonProgressObserver
{
    public function updated(LessonProgress $progress): void
    {
        $progress->loadMissing('lesson');
        if (! $progress->lesson) {
            return;
        }
        $courseId = $progress->lesson->course_id;
        $title = $progress->lesson->title;

        if ($progress->is_completed && $progress->completed_at) {
            StudentActivity::logLessonCompleted(
                $progress->user_id,
                $courseId,
                $title,
                $progress->completed_at
            );
        }

        $accessed = $progress->last_accessed_at ?? $progress->started_at;
        if ($accessed) {
            StudentActivity::logLessonViewed(
                $progress->user_id,
                $courseId,
                $title,
                $accessed
            );
        }
    }

    public function created(LessonProgress $progress): void
    {
        $this->updated($progress);
    }
}
