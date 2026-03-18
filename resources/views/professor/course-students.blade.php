<x-layouts.professor-dashboard :title="__('professor.student_tracking') . ' — ' . $course->name">
    <div class="mx-auto max-w-7xl px-4 py-8 md:px-8">
        @livewire('professor.course-students', ['course' => $course])
    </div>
</x-layouts.professor-dashboard>
