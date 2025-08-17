<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\LessonProgress;
use App\Models\Submission;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class CourseDetail extends Component
{
    use WithPagination;

    public $course;
    public $user;
    public $activeTab = 'lessons';
    public $selectedLesson = null;
    public $selectedAssignment = null;
    public $showVideoModal = false;
    public $showAssignmentModal = false;

    public function mount($courseId)
    {
        $this->user = auth()->user();
        
        if (!$this->user) {
            abort(401, 'User not authenticated');
        }

        $this->course = Course::with([
            'lessons' => function ($query) {
                $query->orderBy('order');
            },
            'assignments.lesson',
            'professors'
        ])->findOrFail($courseId);

        // Check if user is enrolled in this course
        if (!$this->user->enrolledCourses()->where('courses.id', $courseId)->exists()) {
            abort(403, 'You are not enrolled in this course');
        }

        // Set first lesson as selected by default
        if ($this->course->lessons->count() > 0) {
            $this->selectedLesson = $this->course->lessons->first();
        }
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function selectLesson($lessonId)
    {
        $this->selectedLesson = $this->course->lessons->find($lessonId);
        $this->activeTab = 'lessons';
    }

    public function selectAssignment($assignmentId)
    {
        $this->selectedAssignment = $this->course->assignments->find($assignmentId);
        $this->activeTab = 'assignments';
    }

    public function markLessonComplete($lessonId)
    {
        $lesson = $this->course->lessons->find($lessonId);
        if (!$lesson) return;

        $progress = LessonProgress::updateOrCreate(
            [
                'user_id' => $this->user->id,
                'lesson_id' => $lessonId
            ],
            [
                'is_completed' => true,
                'completed_at' => now()
            ]
        );

        $this->course->refresh();
        $this->selectedLesson = $this->course->lessons->find($lessonId);
    }

    public function markLessonIncomplete($lessonId)
    {
        $lesson = $this->course->lessons->find($lessonId);
        if (!$lesson) return;

        LessonProgress::where([
            'user_id' => $this->user->id,
            'lesson_id' => $lessonId
        ])->update([
            'is_completed' => false,
            'completed_at' => null
        ]);

        $this->course->refresh();
        $this->selectedLesson = $this->course->lessons->find($lessonId);
    }

    public function getLessonProgress($lessonId)
    {
        $progress = LessonProgress::where([
            'user_id' => $this->user->id,
            'lesson_id' => $lessonId
        ])->first();

        return $progress ? $progress->is_completed : false;
    }

    public function getAssignmentStatus($assignmentId)
    {
        $submission = Submission::where([
            'user_id' => $this->user->id,
            'assignment_id' => $assignmentId
        ])->first();

        if (!$submission) {
            return 'not_started';
        }

        if ($submission->grade !== null) {
            return 'graded';
        }

        return 'submitted';
    }

    public function getCourseProgress()
    {
        $totalLessons = $this->course->lessons->count();
        if ($totalLessons === 0) return 100;

        $completedLessons = LessonProgress::where('user_id', $this->user->id)
            ->whereHas('lesson', function ($query) {
                $query->where('course_id', $this->course->id);
            })
            ->where('is_completed', true)
            ->count();

        return round(($completedLessons / $totalLessons) * 100, 1);
    }

    public function getAssignmentCompletion()
    {
        $totalAssignments = $this->course->assignments->count();
        if ($totalAssignments === 0) return 100;

        $completedAssignments = Submission::where('user_id', $this->user->id)
            ->whereHas('assignment.lesson', function ($query) {
                $query->where('course_id', $this->course->id);
            })
            ->count();

        return round(($completedAssignments / $totalAssignments) * 100, 1);
    }

    public function getNextLesson()
    {
        if (!$this->selectedLesson) return null;

        $currentOrder = $this->selectedLesson->order;
        return $this->course->lessons
            ->where('order', '>', $currentOrder)
            ->sortBy('order')
            ->first();
    }

    public function getPreviousLesson()
    {
        if (!$this->selectedLesson) return null;

        $currentOrder = $this->selectedLesson->order;
        return $this->course->lessons
            ->where('order', '<', $currentOrder)
            ->sortByDesc('order')
            ->first();
    }

    public function render()
    {
        return view('livewire.student.course-detail', [
            'course' => $this->course,
            'user' => $this->user,
            'selectedLesson' => $this->selectedLesson,
            'selectedAssignment' => $this->selectedAssignment,
            'activeTab' => $this->activeTab,
            'courseProgress' => $this->getCourseProgress(),
            'assignmentCompletion' => $this->getAssignmentCompletion(),
            'nextLesson' => $this->getNextLesson(),
            'previousLesson' => $this->getPreviousLesson(),
        ]);
    }
}
