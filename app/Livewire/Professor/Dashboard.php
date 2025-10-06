<?php

namespace App\Livewire\Professor;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Assignment;
use App\Models\Submission;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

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

        // Dashboard widgets data
        $widgets = $this->getDashboardWidgets($user);

        return view('livewire.professor.dashboard', [
            'user' => $user,
            'courses' => $courses,
            'widgets' => $widgets,
        ]);
    }

    /**
     * Get dashboard widgets data
     */
    private function getDashboardWidgets($user)
    {
        $teachingCourseIds = $user->teachingCourses()->pluck('courses.id');

        // Pending assignments to grade
        $pendingAssignments = Assignment::whereIn('course_id', $teachingCourseIds)
            ->whereHas('submissions', function ($query) {
                $query->whereNull('grade');
            })
            ->with(['course', 'submissions' => function ($query) {
                $query->whereNull('grade');
            }])
            ->get()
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

        // Recent submissions (last 7 days)
        $recentSubmissions = Submission::whereIn('assignment_id', function ($query) use ($teachingCourseIds) {
                $query->select('id')
                      ->from('assignments')
                      ->whereIn('course_id', $teachingCourseIds);
            })
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->with(['assignment.course', 'student'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Upcoming deadlines (next 7 days)
        $upcomingDeadlines = Assignment::whereIn('course_id', $teachingCourseIds)
            ->whereNotNull('due_date')
            ->where('due_date', '>=', Carbon::now())
            ->where('due_date', '<=', Carbon::now()->addDays(7))
            ->with('course')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // Quick stats
        $totalStudents = DB::table('course_user')
            ->whereIn('course_id', $teachingCourseIds)
            ->where('role', 'student')
            ->distinct('user_id')
            ->count();

        $totalAssignments = Assignment::whereIn('course_id', $teachingCourseIds)->count();
        $totalLessons = $user->teachingCourses()->withCount('lessons')->get()->sum('lessons_count');

        return [
            'pending_assignments' => $pendingAssignments,
            'recent_submissions' => $recentSubmissions,
            'upcoming_deadlines' => $upcomingDeadlines,
            'stats' => [
                'total_students' => $totalStudents,
                'total_assignments' => $totalAssignments,
                'total_lessons' => $totalLessons,
                'total_courses' => $user->teachingCourses()->count(),
            ],
        ];
    }
}
