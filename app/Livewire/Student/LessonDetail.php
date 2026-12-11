<?php

namespace App\Livewire\Student;

use App\Models\Lesson;
use App\Models\LessonProgress;
use Livewire\Component;

class LessonDetail extends Component
{
    public $lesson;

    public $user;

    public $isCompleted = false;

    public function mount(Lesson $lesson)
    {
        $this->lesson = $lesson;
        $this->user = auth()->user();

        // Verify user is enrolled in this course
        if (! $this->lesson->course->isEnrolled($this->user)) {
            abort(403, 'You do not have access to this lesson.');
        }

        // Check if lesson is already completed
        $this->isCompleted = $this->getLessonProgress();
    }

    public function markLessonComplete()
    {
        $progress = LessonProgress::updateOrCreate(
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
        $currentOrder = $this->lesson->order;

        return $this->lesson->course->lessons
            ->where('order', '>', $currentOrder)
            ->sortBy('order')
            ->first();
    }

    public function getPreviousLesson()
    {
        $currentOrder = $this->lesson->order;

        return $this->lesson->course->lessons
            ->where('order', '<', $currentOrder)
            ->sortByDesc('order')
            ->first();
    }

    public function render()
    {
        return view('livewire.student.lesson-detail');
    }
}
