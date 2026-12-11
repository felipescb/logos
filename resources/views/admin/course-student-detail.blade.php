<x-layouts.admin-dashboard :title="__('admin.student_detail') . ' - ' . $course->name . ' - ' . $student->name">
    <div class="mx-auto max-w-7xl px-4 py-8 md:px-8">
        @livewire('professor.student-detail', ['course' => $course, 'student' => $student])
    </div>
</x-layouts.admin-dashboard>
