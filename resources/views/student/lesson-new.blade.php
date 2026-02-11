<x-layouts.student-dashboard :title="$lesson->title">
    @php $course = $lesson->course; @endphp
    @push('head')
        <link rel="canonical" href="{{ route('student.lesson.view', $lesson) }}" />
        <meta property="og:url" content="{{ route('student.lesson.view', $lesson) }}" />
        <meta property="og:type" content="website" />
        <meta property="og:title" content="{{ $lesson->title }}" />
        <meta property="og:description" content="{{ $lesson->content ?? '' }}" />
    @endpush
    <livewire:student.lesson-detail-new :lesson="$lesson" />
</x-layouts.student-dashboard>
