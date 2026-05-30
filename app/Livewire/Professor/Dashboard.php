<?php

namespace App\Livewire\Professor;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Dashboard extends Component
{
    use WithPagination;

    public $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Render the component
     */
    public function render()
    {
        $user = auth()->user();

        $manageableCourseRoles = $user->courseRelationships()
            ->whereIn('role', ['professor', 'tutor'])
            ->pluck('role', 'course_id');

        $manageableCourseIds = $manageableCourseRoles->keys();

        $courses = Course::query()
            ->whereIn('id', $manageableCourseIds)
            ->when($this->search, function ($query) {
                $query->where(function ($courseQuery) {
                    $courseQuery
                        ->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->withCount(['lessons', 'assignments', 'students'])
            ->with('professors')
            ->orderBy('name')
            ->paginate(12)
            ->through(function (Course $course) use ($manageableCourseRoles, $user) {
                $courseRole = $manageableCourseRoles->get($course->id);
                $isCoreProfessor = $course->isCoreProfessor($user);
                $course->dashboard_role = $courseRole;
                $course->is_core_professor = $isCoreProfessor;
                $course->can_track_students = $courseRole === 'professor' || $isCoreProfessor;

                return $course;
            });

        // Dashboard widgets data (without statistics)
        $widgets = $this->getDashboardWidgets($user);

        $view = request()->routeIs('professor.dashboard.old')
            ? 'livewire.professor.dashboard-old'
            : 'livewire.professor.dashboard';

        return view($view, [
            'user' => $user,
            'courses' => $courses,
            'widgets' => $widgets,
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
}
