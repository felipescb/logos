<x-layouts.app :title="__('student.student_dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="bg-white overflow-hidden sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded">
                    <p class="text-blue-800">Dashboard is loading...</p>
                </div>
                @livewire('student.student-dashboard')
            </div>
        </div>
    </div>
</x-layouts.app>
