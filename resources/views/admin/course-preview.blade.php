<x-layouts.admin-dashboard :title="$course->name">
    @include('partials.preview-banner', ['course' => $course])

    <livewire:student.course-detail :course-id="$course->id" :is-preview="true" />
</x-layouts.admin-dashboard>
