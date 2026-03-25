@if(auth()->user()->isAdmin())
<x-layouts.admin-dashboard>
    <livewire:settings.profile-new />
</x-layouts.admin-dashboard>
@elseif(auth()->user()->isProfessor())
<x-layouts.professor-dashboard>
    <livewire:settings.profile-new />
</x-layouts.professor-dashboard>
@else
<x-layouts.student-dashboard>
    <livewire:settings.profile-new />
</x-layouts.student-dashboard>
@endif
