<?php

namespace App\Livewire\Professor;

use App\Models\Course;
use App\Models\Submission;
use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\Component;

class StudentDetail extends Component
{
    public Course $course;

    public User $student;

    #[Rule('required|numeric|min:0|max:10')]
    public $grade = '';

    #[Rule('nullable|string')]
    public $feedback = '';

    public $showGradingModal = false;

    public $selectedSubmission = null;

    public $isGrading = false;

    // Professor's accessible module IDs for this course
    public $accessibleModuleIds = [];

    /**
     * Mount the component
     */
    public function mount(Course $course, User $student)
    {
        $this->course = $course;
        $this->student = $student;

        // Set accessible module IDs based on course structure and professor assignment
        if ($this->course->isModular()) {
            if (auth()->user()->isAdmin()) {
                $this->accessibleModuleIds = $this->course->modules()->pluck('id')->all();
            } else {
                $this->accessibleModuleIds = $this->course->modules()
                    ->where('primary_professor_id', auth()->id())
                    ->pluck('id')
                    ->all();
            }
        } else {
            // For single structure courses, professor has access to all content
            $this->accessibleModuleIds = [];
        }
    }

    /**
     * Get student course progress percentage
     */
    public function getStudentCourseProgress()
    {
        $totalLessons = $this->course->lessons()->count();
        if ($totalLessons === 0) {
            return 0;
        }

        $completedLessons = $this->student->lessonProgress()
            ->whereHas('lesson', function ($query) {
                $query->where('course_id', $this->course->id);
            })
            ->where('is_completed', true)
            ->count();

        return round(($completedLessons / $totalLessons) * 100);
    }

    /**
     * Get student assignment completion percentage
     */
    public function getStudentAssignmentCompletion()
    {
        // Filter assignments based on professor's access
        $assignmentsQuery = $this->course->assignments();
        if ($this->course->isModular() && ! empty($this->accessibleModuleIds)) {
            $assignmentsQuery->whereHas('lesson', function ($query) {
                $query->whereIn('module_id', $this->accessibleModuleIds);
            });
        }

        $totalAssignments = $assignmentsQuery->count();
        if ($totalAssignments === 0) {
            return 0;
        }

        $submittedAssignments = $this->student->submissions()
            ->whereHas('assignment', function ($query) {
                $query->where('course_id', $this->course->id)
                    ->where(function ($q) {
                        // Include course-wide assignments (null lesson_id)
                        $q->whereNull('lesson_id')
                            // Or include lesson-based assignments with module access
                            ->orWhereHas('lesson', function ($lessonQuery) {
                                $lessonQuery->where('course_id', $this->course->id);
                                if ($this->course->isModular() && ! empty($this->accessibleModuleIds)) {
                                    $lessonQuery->whereIn('module_id', $this->accessibleModuleIds);
                                }
                            });
                    });
            })
            ->count();

        return round(($submittedAssignments / $totalAssignments) * 100);
    }

    /**
     * Get student average grade
     */
    public function getStudentAverageGrade()
    {
        $submissionsQuery = $this->student->submissions()
            ->whereHas('assignment', function ($query) {
                $query->where('course_id', $this->course->id)
                    ->where(function ($q) {
                        // Include course-wide assignments (null lesson_id)
                        $q->whereNull('lesson_id')
                            // Or include lesson-based assignments with module access
                            ->orWhereHas('lesson', function ($lessonQuery) {
                                $lessonQuery->where('course_id', $this->course->id);
                                if ($this->course->isModular() && ! empty($this->accessibleModuleIds)) {
                                    $lessonQuery->whereIn('module_id', $this->accessibleModuleIds);
                                }
                            });
                    });
            })
            ->whereNotNull('grade');

        $submissions = $submissionsQuery->get();

        if ($submissions->isEmpty()) {
            return null;
        }

        $totalGrade = $submissions->sum('grade');
        $totalMaxGrade = $submissions->sum(function ($submission) {
            return $submission->assignment->max_grade;
        });

        if ($totalMaxGrade === 0) {
            return null;
        }

        // Return average grade on a 0-10 scale (not percentage)
        return round(($totalGrade / $totalMaxGrade) * 10, 1);
    }

    /**
     * Check if professor is authorized to grade this assignment
     */
    protected function isAuthorizedForAssignment($assignment): bool
    {
        // Admin has access to everything
        if (auth()->user()->isAdmin()) {
            return true;
        }

        // For single structure courses, professor has access to all assignments
        if (! $this->course->isModular()) {
            return true;
        }

        // For modular courses, check if assignment belongs to professor's modules
        if ($assignment->lesson && $assignment->lesson->module_id) {
            return in_array($assignment->lesson->module_id, $this->accessibleModuleIds, true);
        }

        return false;
    }

    /**
     * Show grading modal
     */
    public function showGrading($submissionId)
    {
        $this->selectedSubmission = Submission::with(['assignment.lesson', 'student'])->findOrFail($submissionId);

        // Check if professor is authorized to grade this assignment
        if (! $this->isAuthorizedForAssignment($this->selectedSubmission->assignment)) {
            abort(403, 'You do not have access to grade this submission.');
        }

        $this->grade = $this->selectedSubmission->grade ?? '';
        $this->feedback = $this->selectedSubmission->feedback ?? '';
        $this->showGradingModal = true;
    }

    /**
     * Close grading modal
     */
    public function closeGradingModal()
    {
        $this->showGradingModal = false;
        $this->selectedSubmission = null;
        $this->grade = '';
        $this->feedback = '';
    }

    /**
     * Save grade
     */
    public function saveGrade()
    {
        $this->validate();

        if (! $this->selectedSubmission) {
            return;
        }

        // Double-check authorization before saving
        if (! $this->isAuthorizedForAssignment($this->selectedSubmission->assignment)) {
            abort(403, 'You do not have access to grade this submission.');
        }

        $this->isGrading = true;

        try {
            $this->selectedSubmission->update([
                'grade' => $this->grade,
                'feedback' => $this->feedback,
                'graded_at' => now(),
            ]);

            session()->flash('message', __('professor.grade_saved_successfully'));
            $this->closeGradingModal();
        } catch (\Exception $e) {
            session()->flash('error', __('professor.error_saving_grade').': '.$e->getMessage());
        } finally {
            $this->isGrading = false;
        }
    }

    /**
     * Navigate back to course students list
     */
    public function backToStudents()
    {
        return redirect()->route('professor.course.students', $this->course);
    }

    /**
     * Render the component
     */
    public function render()
    {
        $view = request()->routeIs('professor.course.student.detail.old')
            ? 'livewire.professor.student-detail'
            : 'livewire.professor.student-detail-new';

        return view($view, [
            'accessibleModuleIds' => $this->accessibleModuleIds,
        ]);
    }
}
