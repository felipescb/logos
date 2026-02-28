<?php

namespace App\Livewire\Professor;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Assignment;
use App\Models\Submission;
use Carbon\Carbon;

class Dashboard extends Component
{
    use WithPagination;

    public $search = '';

    /**
     * Render the component
     */
    public function render()
    {
        $user = auth()->user();
        
        // Get teaching courses
        $courses = $user->teachingCourses()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->withCount(['lessons', 'assignments', 'students'])
            ->with('professors')
            ->orderBy('name')
            ->paginate(12);

        // Dashboard widgets data (without statistics)
        $widgets = $this->getDashboardWidgets($user);

        // Submissions to correct grouped by course (for the overview section)
        $submissionsToCorrectByCourse = $this->getSubmissionsToCorrectByCourse($user);

        return view('livewire.professor.dashboard', [
            'user' => $user,
            'courses' => $courses,
            'widgets' => $widgets,
            'submissionsToCorrectByCourse' => $submissionsToCorrectByCourse,
        ]);
    }

    /**
     * Get dashboard widgets data (without statistics)
     */
    private function getDashboardWidgets($user)
    {
        $teachingCourseIds = $user->teachingCourses()->pluck('courses.id');

        // Pending assignments to grade - Only show assignments the professor is authorized to grade
        $pendingAssignments = Assignment::whereIn('course_id', $teachingCourseIds)
            ->whereHas('submissions', function ($query) {
                $query->whereNull('grade');
            })
            ->with(['course', 'submissions' => function ($query) {
                $query->whereNull('grade');
            }])
            ->get()
            ->filter(function ($assignment) use ($user) {
                // Filter to only include assignments the professor is authorized to grade
                return $assignment->isAuthorizedToGrade($user);
            })
            ->map(function ($assignment) {
                return [
                    'id' => $assignment->id,
                    'title' => $assignment->title,
                    'course_name' => $assignment->course->name,
                    'course_id' => $assignment->course->id,
                    'pending_count' => $assignment->submissions->count(),
                    'due_date' => $assignment->due_date,
                ];
            })
            ->sortBy('due_date')
            ->take(5);

        // Recent submissions (last 7 days) - Only show submissions for assignments the professor can grade
        $recentSubmissions = Submission::whereIn('assignment_id', function ($query) use ($teachingCourseIds) {
                $query->select('id')
                      ->from('assignments')
                      ->whereIn('course_id', $teachingCourseIds);
            })
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->with(['assignment.course', 'assignment.responsibleTeacher', 'student'])
            ->get()
            ->filter(function ($submission) use ($user) {
                // Filter to only include submissions for assignments the professor is authorized to grade
                return $submission->assignment->isAuthorizedToGrade($user);
            })
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        // Upcoming deadlines (next 7 days) - Only show assignments the professor is authorized to grade
        $upcomingDeadlines = Assignment::whereIn('course_id', $teachingCourseIds)
            ->whereNotNull('due_date')
            ->where('due_date', '>=', Carbon::now())
            ->where('due_date', '<=', Carbon::now()->addDays(7))
            ->with('course')
            ->get()
            ->filter(function ($assignment) use ($user) {
                // Filter to only include assignments the professor is authorized to grade
                return $assignment->isAuthorizedToGrade($user);
            })
            ->sortBy('due_date')
            ->take(5)
            ->values();

        return [
            'pending_assignments' => $pendingAssignments,
            'recent_submissions' => $recentSubmissions,
            'upcoming_deadlines' => $upcomingDeadlines,
        ];
    }

    /**
     * Get all submissions to correct grouped by course (only assignments the professor is authorized to grade).
     * Returns a collection of [ 'course' => Course, 'assignments' => [ [ 'assignment' => Assignment, 'submissions' => Collection ], ... ] ].
     */
    private function getSubmissionsToCorrectByCourse($user)
    {
        $teachingCourseIds = $user->teachingCourses()->pluck('courses.id');

        $assignmentsWithPending = Assignment::whereIn('course_id', $teachingCourseIds)
            ->whereHas('submissions', function ($query) {
                $query->whereNull('grade');
            })
            ->with(['course', 'submissions' => function ($query) {
                $query->whereNull('grade')->with('student');
            }])
            ->get()
            ->filter(function ($assignment) use ($user) {
                return $assignment->isAuthorizedToGrade($user);
            });

        $byCourse = $assignmentsWithPending->groupBy('course_id')->map(function ($assignments, $courseId) {
            $course = $assignments->first()->course;
            $items = $assignments->map(function ($assignment) {
                return [
                    'assignment' => $assignment,
                    'submissions' => $assignment->submissions->sortByDesc('submitted_at')->values(),
                    'pending_count' => $assignment->submissions->count(),
                ];
            })->values();
            return [
                'course' => $course,
                'assignments' => $items,
                'total_pending' => $items->sum('pending_count'),
            ];
        })->sortByDesc(fn ($group) => $group['total_pending'])->values();

        return $byCourse;
    }

}
