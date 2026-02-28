<x-layouts.app :title="__('admin.student_activity_history')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="bg-white overflow-hidden sm:rounded-lg">
            <div class="p-6 text-gray-900">
                @livewire('admin.student-activity-history')
            </div>
        </div>
    </div>
</x-layouts.app>
