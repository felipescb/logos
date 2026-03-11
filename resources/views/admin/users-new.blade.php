<x-layouts.admin-dashboard :title="__('admin.user_management')">
    <div class="mx-auto max-w-7xl px-4 py-8 md:px-8">
        @livewire('admin.user-table-page', ['layout' => 'new'])
    </div>
</x-layouts.admin-dashboard>
