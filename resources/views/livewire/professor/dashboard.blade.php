<!-- Course List -->
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ __('professor.welcome') }}, {{ $user->name }}!</h1>
            <p class="text-gray-600 mt-2">{{ __('professor.courses_teaching') }}</p>
        </div>
        <a href="{{ route('professor.student-tracking') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            {{ __('professor.track_students') }}
        </a>
    </div>

    <!-- Search -->
    <div class="max-w-md">
        <input wire:model.live="search" placeholder="{{ __('professor.search_courses') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
    </div>

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
            <a href="{{ route('professor.course.management', $course) }}" 
               class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow cursor-pointer block">
                <!-- Course Image -->
                <div class="mb-4">
                    <img src="{{ $course->image_url }}" alt="{{ $course->name }}" 
                         class="course-image-dashboard">
                </div>
                
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h3>
                    <p class="text-gray-600 text-sm mt-1">{{ $course->description ?: __('professor.no_description') }}</p>
                </div>
                
                <div class="grid grid-cols-3 gap-4 text-sm text-gray-500">
                    <div class="text-center">
                        <div class="font-semibold text-gray-900">{{ $course->lessons_count }}</div>
                        <div>{{ __('professor.lessons') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="font-semibold text-gray-900">{{ $course->assignments_count }}</div>
                        <div>{{ __('professor.assignments') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="font-semibold text-gray-900">{{ $course->students_count }}</div>
                        <div>{{ __('professor.students') }}</div>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="text-xs text-gray-500">
                        {{ __('professor.click_to_manage_course') }}
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="text-gray-500">{{ __('professor.no_courses_assigned_yet') }}</div>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($courses->hasPages())
        <div class="flex justify-center">
            {{ $courses->links() }}
        </div>
    @endif
</div>
