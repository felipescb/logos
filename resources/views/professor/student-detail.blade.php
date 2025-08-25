<x-layouts.app :title="__('professor.student_tracking') . ' - ' . $course->name . ' - ' . $student->name">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                @livewire('professor.student-detail', ['course' => $course, 'student' => $student])
            </div>
        </div>
    </div>
</x-layouts.app>
