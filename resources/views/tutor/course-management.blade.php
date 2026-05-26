<x-layouts.tutor-dashboard :title="__('tutor.course_management') . ' - ' . $course->name">
    <div class="mx-auto max-w-7xl px-4 py-8 md:px-8">
        <div class="w-full">
            @livewire('tutor.course-management', ['course' => $course])
        </div>
    </div>
</x-layouts.tutor-dashboard>
