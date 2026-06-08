<x-layouts.admin-dashboard :title="$lesson->title">
    @include('partials.preview-banner', ['lesson' => $lesson, 'course' => $lesson->course])

    <livewire:student.lesson-detail-new :lesson="$lesson" :is-preview="true" />
</x-layouts.admin-dashboard>
