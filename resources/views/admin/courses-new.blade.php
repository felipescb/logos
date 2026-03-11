<x-layouts.admin-dashboard :title="__('admin.course_management')">
    <div class="mx-auto max-w-7xl px-4 py-8 md:px-8">
        @livewire('admin.courses-list', ['layout' => 'new'])
    </div>
</x-layouts.admin-dashboard>
