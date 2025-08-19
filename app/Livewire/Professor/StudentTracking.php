<?php

namespace App\Livewire\Professor;

use App\Models\Course;
use App\Models\User;
use App\Models\Submission;
use App\Models\LessonProgress;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Rule;

class StudentTracking extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedCourse = null;
    public $selectedStudent = null;
    public $showStudentDetail = false;
    public $showGradingModal = false;
    public $selectedSubmission = null;

    // Grading properties
    #[Rule('required|integer|min:0')]
    public $grade = '';

    #[Rule('nullable|string')]
    public $feedback = '';

    // Loading states
    public $isGrading = false;
    public $isLoadingStudent = false;
    public $isLoadingCourse = false;
    public $isSearching = false;

    /**
     * Mount the component
     */
    public function mount()
    {
        // Check if a course is specified in the URL
        if (request()->has('course')) {
            $courseId = request()->get('course');
            $this->selectCourse($courseId);
        }
    }

    /**
     * Select a course to view students
     */
    public function selectCourse($courseId)
    {
        $this->isLoadingCourse = true;
        
        try {
            $this->selectedCourse = Course::with(['students', 'lessons', 'assignments'])->findOrFail($courseId);
            $this->selectedStudent = null;
            $this->showStudentDetail = false;
            $this->resetPage();
        } catch (\Exception $e) {
            session()->flash('error', 'Course not found or access denied.');
        } finally {
            $this->isLoadingCourse = false;
        }
    }

    /**
     * Select a student to view details
     */
    public function selectStudent($studentId)
    {
        $this->isLoadingStudent = true;
        
        try {
            $this->selectedStudent = User::with([
                'submissions' => function ($query) {
                    $query->whereHas('assignment.lesson', function ($q) {
                        $q->where('course_id', $this->selectedCourse->id);
                    });
                },
                'lessonProgress' => function ($query) {
                    $query->whereHas('lesson', function ($q) {
                        $q->where('course_id', $this->selectedCourse->id);
                    });
                }
            ])->findOrFail($studentId);
            
            $this->showStudentDetail = true;
        } catch (\Exception $e) {
            session()->flash('error', 'Student not found or access denied.');
        } finally {
            $this->isLoadingStudent = false;
        }
    }

    /**
     * Go back to course list
     */
    public function backToCourses()
    {
        $this->selectedCourse = null;
        $this->selectedStudent = null;
        $this->showStudentDetail = false;
    }

    /**
     * Go back to student list
     */
    public function backToStudents()
    {
        $this->selectedStudent = null;
        $this->showStudentDetail = false;
    }

    /**
     * Show grading modal for a submission
     */
    public function showGrading($submissionId)
    {
        $this->selectedSubmission = Submission::with(['assignment', 'student'])->findOrFail($submissionId);
        
        // Verify user is teaching this course or is an admin
        if (!$this->selectedCourse->isTeaching(auth()->user()) && !$this->selectedCourse->hasAdminAccess(auth()->user())) {
            abort(403, 'You do not have access to grade this submission.');
        }

        // Set current grade and feedback if already graded
        $this->grade = $this->selectedSubmission->grade ?? '';
        $this->feedback = $this->selectedSubmission->feedback ?? '';
        
        $this->showGradingModal = true;
    }

    /**
     * Save grade and feedback
     */
    public function saveGrade()
    {
        $this->isGrading = true;
        
        try {
            $this->validate();

            // Verify grade doesn't exceed max grade
            if ($this->grade > $this->selectedSubmission->assignment->max_grade) {
                $this->addError('grade', 'Grade cannot exceed maximum grade of ' . $this->selectedSubmission->assignment->max_grade);
                return;
            }

            $this->selectedSubmission->update([
                'grade' => $this->grade,
                'feedback' => $this->feedback,
                'graded_at' => now(),
            ]);

            session()->flash('message', 'Grade and feedback saved successfully!');
            $this->showGradingModal = false;
            $this->selectedSubmission = null;
            $this->dispatch('submission-graded');
            
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while saving the grade. Please try again.');
        } finally {
            $this->isGrading = false;
        }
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
        $this->isGrading = false;
    }

    /**
     * Get student's course progress
     */
    public function getStudentCourseProgress($studentId)
    {
        if (!$this->selectedCourse) return 0;

        $totalLessons = $this->selectedCourse->lessons()->count();
        if ($totalLessons === 0) return 100;

        $completedLessons = LessonProgress::where('user_id', $studentId)
            ->whereHas('lesson', function ($query) {
                $query->where('course_id', $this->selectedCourse->id);
            })
            ->where('is_completed', true)
            ->count();

        return round(($completedLessons / $totalLessons) * 100, 1);
    }

    /**
     * Get student's assignment completion rate
     */
    public function getStudentAssignmentCompletion($studentId)
    {
        if (!$this->selectedCourse) return 0;

        $totalAssignments = $this->selectedCourse->assignments()->count();
        if ($totalAssignments === 0) return 100;

        $completedAssignments = Submission::where('user_id', $studentId)
            ->whereHas('assignment.lesson', function ($query) {
                $query->where('course_id', $this->selectedCourse->id);
            })
            ->count();

        return round(($completedAssignments / $totalAssignments) * 100, 1);
    }

    /**
     * Get student's average grade
     */
    public function getStudentAverageGrade($studentId)
    {
        if (!$this->selectedCourse) return null;

        $submissions = Submission::where('user_id', $studentId)
            ->whereHas('assignment.lesson', function ($query) {
                $query->where('course_id', $this->selectedCourse->id);
            })
            ->whereNotNull('grade')
            ->get();

        if ($submissions->isEmpty()) return null;

        $totalGrade = $submissions->sum('grade');
        $totalMaxGrade = $submissions->sum(function ($submission) {
            return $submission->assignment->max_grade;
        });

        if ($totalMaxGrade === 0) return null;

        return round(($totalGrade / $totalMaxGrade) * 100, 1);
    }

    /**
     * Get course statistics for all students
     */
    public function getCourseStatistics()
    {
        if (!$this->selectedCourse) return [];

        $students = $this->selectedCourse->students;
        $totalStudents = $students->count();
        
        if ($totalStudents === 0) return [];

        $stats = [
            'total_students' => $totalStudents,
            'active_students' => 0,
            'completed_assignments' => 0,
            'total_assignments' => $this->selectedCourse->assignments->count(),
            'average_progress' => 0,
            'average_grade' => 0,
        ];

        $totalProgress = 0;
        $totalGrade = 0;
        $gradedSubmissions = 0;

        foreach ($students as $student) {
            $progress = $this->getStudentCourseProgress($student->id);
            $totalProgress += $progress;
            
            if ($progress > 0) {
                $stats['active_students']++;
            }

            $grade = $this->getStudentAverageGrade($student->id);
            if ($grade !== null) {
                $totalGrade += $grade;
                $gradedSubmissions++;
            }
        }

        if ($totalStudents > 0) {
            $stats['average_progress'] = round($totalProgress / $totalStudents, 1);
        }

        if ($gradedSubmissions > 0) {
            $stats['average_grade'] = round($totalGrade / $gradedSubmissions, 1);
        }

        return $stats;
    }

    /**
     * Render the component
     */
    public function render()
    {
        $user = auth()->user();
        
        if ($this->showStudentDetail && $this->selectedStudent && $this->selectedCourse) {
            // Student detail view
            return view('livewire.professor.student-tracking', [
                'user' => $user,
                'selectedCourse' => $this->selectedCourse,
                'selectedStudent' => $this->selectedStudent,
                'showStudentDetail' => true,
            ]);
        }

        if ($this->selectedCourse) {
            // Course students view
            $students = $this->selectedCourse->students()
                ->when($this->search, function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('email', 'like', '%' . $this->search . '%');
                })
                ->withCount(['submissions' => function ($query) {
                    $query->whereHas('assignment.lesson', function ($q) {
                        $q->where('course_id', $this->selectedCourse->id);
                    });
                }])
                ->orderBy('name')
                ->paginate(20);

            return view('livewire.professor.student-tracking', [
                'user' => $user,
                'selectedCourse' => $this->selectedCourse,
                'students' => $students,
                'showStudentDetail' => false,
            ]);
        }

        // Course selection view
        $courses = $user->teachingCourses()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->withCount(['lessons', 'assignments', 'students'])
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.professor.student-tracking', [
            'user' => $user,
            'courses' => $courses,
            'showStudentDetail' => false,
        ]);
    }
}
