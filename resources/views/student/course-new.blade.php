<x-layouts.student-dashboard :title="$course->name">
    @push('head')
        <link rel="canonical" href="{{ route('student.course.view', $course) }}" />
        <meta property="og:url" content="{{ route('student.course.view', $course) }}" />
        <meta property="og:type" content="website" />
        <meta property="og:title" content="{{ $course->name }}" />
        <meta property="og:description" content="{{ $course->description ?? '' }}" />
    @endpush
    <livewire:student.course-detail :courseId="$course->id" />
</x-layouts.student-dashboard>
