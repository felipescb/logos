<x-layouts.app :title="__('student.course_details')">
    @push('head')
        @php $courseModel = \App\Models\Course::find($courseId); @endphp
        @if($courseModel)
            <link rel="canonical" href="{{ route('student.course.view', $courseModel) }}" />
            <meta property="og:url" content="{{ route('student.course.view', $courseModel) }}" />
            <meta property="og:type" content="website" />
            <meta property="og:title" content="{{ $courseModel->name }}" />
            <meta property="og:description" content="{{ $courseModel->description ?? '' }}" />
        @endif
    @endpush
    <livewire:student.course-detail :courseId="$courseId" />
</x-layouts.app>
