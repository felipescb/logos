<?php

namespace App\Livewire\Student;

use App\Models\Lesson;
use App\Models\LessonProgress;
use Livewire\Component;

class LessonDetailNew extends Component
{
    public $lesson;

    public $user;

    public $isCompleted = false;

    public bool $isPreview = false;

    public function mount(Lesson $lesson, bool $isPreview = false)
    {
        $this->isPreview = $isPreview;
        $this->lesson = $lesson->load(['course.professors', 'course.modules.lessons', 'course.modules.primaryProfessor']);
        $this->user = auth()->user();

        if ($this->isPreview) {
            abort_unless($this->lesson->course->hasAdminAccess($this->user), 403);
        } elseif (! $this->lesson->course->isEnrolled($this->user)) {
            abort(403, 'You do not have access to this lesson.');
        }

        // Check if lesson is already completed
        $this->isCompleted = $this->getLessonProgress();
    }

    public function markLessonComplete()
    {
        abort_unless($this->lesson->course->isEnrolled($this->user), 403);

        LessonProgress::updateOrCreate(
            [
                'user_id' => $this->user->id,
                'lesson_id' => $this->lesson->id,
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ]
        );

        $this->isCompleted = true;
        $this->dispatch('lesson-completed');
    }

    public function markLessonIncomplete()
    {
        abort_unless($this->lesson->course->isEnrolled($this->user), 403);

        LessonProgress::where([
            'user_id' => $this->user->id,
            'lesson_id' => $this->lesson->id,
        ])->update([
            'is_completed' => false,
            'completed_at' => null,
        ]);

        $this->isCompleted = false;
        $this->dispatch('lesson-incomplete');
    }

    public function getLessonProgress()
    {
        $progress = LessonProgress::where([
            'user_id' => $this->user->id,
            'lesson_id' => $this->lesson->id,
        ])->first();

        return $progress ? $progress->is_completed : false;
    }

    public function getNextLesson()
    {
        return $this->lesson->nextLesson();
    }

    public function getPreviousLesson()
    {
        return $this->lesson->previousLesson();
    }

    public function render()
    {
        return view('livewire.student.lesson-detail-new', [
            'course' => $this->lesson->course,
            'isPreview' => $this->isPreview,
        ]);
    }
}
