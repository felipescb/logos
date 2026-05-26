<?php

namespace App\Livewire\Tutor;

use App\Livewire\Professor\CourseManagement as ProfessorCourseManagement;
use App\Models\Course;

class CourseManagement extends ProfessorCourseManagement
{
    /**
     * Tabs available for tutors.
     */
    protected array $allowedTabs = ['overview', 'modules', 'lessons', 'materials', 'announcements'];

    public function mount(Course $course)
    {
        parent::mount($course);

        if (! in_array($this->activeTab, $this->allowedTabs, true)) {
            $this->activeTab = 'lessons';
        }
    }

    public function setActiveTab($tab)
    {
        if (! in_array($tab, $this->allowedTabs, true)) {
            abort(403, 'Tutors cannot access this section.');
        }

        parent::setActiveTab($tab);
    }

    public function showCreateAssignment()
    {
        abort(403, 'Tutors cannot manage assignments.');
    }

    public function showCreateAssignmentForLesson(int $lessonId)
    {
        abort(403, 'Tutors cannot manage assignments.');
    }

    public function showEditAssignment($assignmentId)
    {
        abort(403, 'Tutors cannot manage assignments.');
    }

    public function saveAssignment()
    {
        abort(403, 'Tutors cannot manage assignments.');
    }

    public function deleteAssignment($assignmentId)
    {
        abort(403, 'Tutors cannot manage assignments.');
    }

    public function showGrading($submissionId)
    {
        abort(403, 'Tutors cannot grade assignments.');
    }

    public function saveGrade()
    {
        abort(403, 'Tutors cannot grade assignments.');
    }

    public function showBulkGrading($assignmentId)
    {
        abort(403, 'Tutors cannot grade assignments.');
    }

    public function applyBulkGrade()
    {
        abort(403, 'Tutors cannot grade assignments.');
    }

    public function exportStudentData()
    {
        abort(403, 'Tutors cannot access reports.');
    }

    public function exportCompleteStudentData()
    {
        abort(403, 'Tutors cannot access reports.');
    }
}
