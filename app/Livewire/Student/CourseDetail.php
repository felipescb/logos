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
    public $selectedModule = null;
    public bool $isPreview = false;

    public function mount($courseId, bool $isPreview = false)
    {
        $this->isPreview = $isPreview;
        $this->user = auth()->user();

        if (! $this->user) {
            abort(401, 'User not authenticated');
        }

        $this->course = Course::with([
            'lessons' => function ($query) {
                $query->orderBy('order');
            },
            'modules.lessons' => function ($query) {
                $query->orderBy('order');
            },
            'modules.primaryProfessor',
            'modules.materials',
            'assignments.lesson.module',
            'professors',
            'materials',
        ])->findOrFail($courseId);

        if ($this->isPreview) {
            abort_unless($this->course->hasAdminAccess($this->user), 403);
        } elseif (! $this->user->enrolledCourses()->where('courses.id', $courseId)->exists()) {
            abort(403, 'You are not enrolled in this course');
        }

        // Set active tab based on query parameter
        if (request()->has('tab')) {
            $tab = request()->get('tab');
            if (in_array($tab, ['lessons', 'assignments', 'discussion'])) {
                $this->activeTab = $tab;
            }
        }
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function selectModule($moduleId)
    {
        $this->selectedModule = $this->course->modules->find($moduleId);
        $this->activeTab = 'lessons'; // Keep on lessons tab, view will show module content
    }

    public function backToModules()
    {
        $this->selectedModule = null;
        $this->activeTab = 'lessons';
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
        $totalAssignments = $this->course->assignments->count();
        $totalItems = $totalLessons + $totalAssignments;

        if ($totalItems === 0) return 100;

        $completedLessons = LessonProgress::where('user_id', $this->user->id)
            ->whereHas('lesson', function ($query) {
                $query->where('course_id', $this->course->id);
            })
            ->where('is_completed', true)
            ->count();

        $completedAssignments = Submission::where('user_id', $this->user->id)
            ->whereHas('assignment', function ($query) {
                $query->where('course_id', $this->course->id)
                    ->where(function ($q) {
                        $q->whereHas('lesson', function ($lessonQuery) {
                            $lessonQuery->where('course_id', $this->course->id);
                        })->orWhereNull('lesson_id');
                    });
            })
            ->count();

        $completedItems = $completedLessons + $completedAssignments;

        return round(($completedItems / $totalItems) * 100, 1);
    }

    public function getAssignmentCompletion()
    {
        $totalAssignments = $this->course->assignments->count();
        if ($totalAssignments === 0) return 100;

        $completedAssignments = Submission::where('user_id', $this->user->id)
            ->whereHas('assignment', function ($query) {
                $query->where('course_id', $this->course->id)
                    ->where(function ($q) {
                        $q->whereHas('lesson', function ($lessonQuery) {
                            $lessonQuery->where('course_id', $this->course->id);
                        })->orWhereNull('lesson_id');
                    });
            })
            ->count();

        return round(($completedAssignments / $totalAssignments) * 100, 1);
    }



    public function render()
    {
        // Check if we should use the old course view
        $viewName = request()->routeIs('student.course.view.old') 
            ? 'livewire.student.course-detail' 
            : 'livewire.student.course-detail-new';
        
        return view($viewName, [
            'course' => $this->course,
            'user' => $this->user,
            'activeTab' => $this->activeTab,
            'selectedModule' => $this->selectedModule,
            'courseProgress' => $this->getCourseProgress(),
            'assignmentCompletion' => $this->getAssignmentCompletion(),
            'isPreview' => $this->isPreview,
        ]);
    }
}
