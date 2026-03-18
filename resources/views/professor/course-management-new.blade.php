<x-layouts.professor-dashboard :title="__('professor.course_management') . ' - ' . $course->name">
    <div class="mx-auto max-w-7xl px-4 py-8 md:px-8">
        <div class="w-full">
            @livewire('professor.course-management', ['course' => $course])
        </div>
    </div>
</x-layouts.professor-dashboard>

