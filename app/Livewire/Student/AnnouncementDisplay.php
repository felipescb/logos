<?php

namespace App\Livewire\Student;

use App\Models\Announcement;
use App\Models\Course;
use Livewire\Component;

class AnnouncementDisplay extends Component
{
    public ?Course $course = null;
    public $limit = 5;

    public function mount(?Course $course = null, $limit = 5)
    {
        $this->course = $course;
        $this->limit = $limit;
    }

    public function render()
    {
        $user = auth()->user();
        
        if ($this->course && $this->course->id) {
            // Show announcements for a specific course
            $announcements = $this->course->announcements()
                ->active()
                ->with('user')
                ->orderBy('priority', 'desc')
                ->orderBy('created_at', 'desc')
                ->limit($this->limit)
                ->get();
        } else {
            // Show announcements for all courses the student is enrolled in
            $enrolledCourseIds = $user->enrolledCourses()->pluck('courses.id');
            
            $announcements = Announcement::active()
                ->whereIn('course_id', $enrolledCourseIds)
                ->with(['course', 'user'])
                ->orderBy('priority', 'desc')
                ->orderBy('created_at', 'desc')
                ->limit($this->limit)
                ->get();
        }

        return view('livewire.student.announcement-display', [
            'announcements' => $announcements,
        ]);
    }
}
