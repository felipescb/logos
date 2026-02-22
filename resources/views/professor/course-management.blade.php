<x-layouts.app.header :title="__('professor.course_management') . ' - ' . $course->name">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="bg-white overflow-hidden sm:rounded-lg">
            <div class="p-6 text-gray-900">
                @livewire('professor.course-management', ['course' => $course])
            </div>
        </div>
    </div>
</x-layouts.app.header>
