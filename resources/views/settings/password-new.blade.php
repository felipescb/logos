@if(auth()->user()->isAdmin())
<x-layouts.admin-dashboard :title="__('settings.update_password')">
    <div class="mx-auto max-w-2xl px-4 py-8 md:px-8">
        <livewire:settings.password />
    </div>
</x-layouts.admin-dashboard>
@elseif(auth()->user()->isProfessor())
<x-layouts.professor-dashboard :title="__('settings.update_password')">
    <div class="mx-auto max-w-2xl px-4 py-8 md:px-8">
        <livewire:settings.password />
    </div>
</x-layouts.professor-dashboard>
@else
<x-layouts.student-dashboard :title="__('settings.update_password')">
    <div class="mx-auto max-w-2xl px-4 py-8 md:px-8">
        <livewire:settings.password />
    </div>
</x-layouts.student-dashboard>
@endif
