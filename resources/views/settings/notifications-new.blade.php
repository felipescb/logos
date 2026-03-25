@if(auth()->user()->isAdmin())
<x-layouts.admin-dashboard :title="__('settings.notifications')">
    <div class="mx-auto max-w-5xl px-4 py-8 md:px-8">
        <livewire:settings.notifications />
    </div>
</x-layouts.admin-dashboard>
@elseif(auth()->user()->isProfessor())
<x-layouts.professor-dashboard :title="__('settings.notifications')">
    <div class="mx-auto max-w-5xl px-4 py-8 md:px-8">
        <livewire:settings.notifications />
    </div>
</x-layouts.professor-dashboard>
@else
<x-layouts.student-dashboard :title="__('settings.notifications')">
    <div class="mx-auto max-w-5xl px-4 py-8 md:px-8">
        <livewire:settings.notifications />
    </div>
</x-layouts.student-dashboard>
@endif
