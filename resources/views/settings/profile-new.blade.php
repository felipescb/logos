@if(auth()->user()->isAdmin())
<x-layouts.admin-dashboard>
    <livewire:settings.profile-new />
</x-layouts.admin-dashboard>
@else
<x-layouts.student-dashboard>
    <livewire:settings.profile-new />
</x-layouts.student-dashboard>
@endif
