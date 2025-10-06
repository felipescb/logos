<!-- Professor Dashboard -->
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ __('professor.welcome') }}, {{ $user->name }}!</h1>
            <p class="text-gray-600 mt-2">{{ __('professor.courses_teaching') }}</p>
        </div>
    </div>

    <!-- Dashboard Widgets -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Quick Stats -->
        <div class="lg:col-span-4">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('professor.total_students') }}</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $widgets['stats']['total_students'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('professor.total_assignments') }}</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $widgets['stats']['total_assignments'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('professor.total_lessons') }}</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $widgets['stats']['total_lessons'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">{{ __('professor.total_courses') }}</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $widgets['stats']['total_courses'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Course Cards -->
        <div class="lg:col-span-2">
            <!-- Search -->
            <div class="mb-6">
                <input wire:model.live="search" placeholder="{{ __('professor.search_courses') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-gray-900" />
            </div>

            <!-- Compact Courses Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                @forelse($courses as $course)
                    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow">
                        <!-- Course Image -->
                        <div class="h-32 bg-gray-100">
                            <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="w-full h-full object-cover" />
                        </div>
                        
                        <div class="p-4">
                            <div class="flex items-center -space-x-2 mb-2">
                                @foreach($course->professors->take(2) as $professor)
                                    <x-avatar :user="$professor" size="xs" class="ring-2 ring-white" />
                                @endforeach
                                @if($course->professors->count() > 2)
                                    <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs text-gray-600 ring-2 ring-white">
                                        +{{ $course->professors->count() - 2 }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-1 line-clamp-2">{{ $course->name }}</h3>
                            <p class="text-gray-600 text-xs mb-3 line-clamp-2">{{ $course->description ?: __('professor.no_description') }}</p>
                            
                            <div class="grid grid-cols-3 gap-2 text-xs text-gray-500 mb-3">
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
                            
                            <div class="flex space-x-2">
                                <a href="{{ route('professor.course.students', $course) }}" 
                                   class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-2 py-1 rounded text-xs text-center transition-colors">
                                    {{ __('professor.track_students') }}
                                </a>
                                <a href="{{ route('professor.course.management', $course) }}" 
                                   class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-2 py-1 rounded text-xs text-center transition-colors">
                                    {{ __('professor.manage_course') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="text-gray-500">{{ __('professor.no_courses_assigned_yet') }}</div>
                    </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            @if($courses->hasPages())
                <div class="flex justify-center mt-6">
                    {{ $courses->links() }}
                </div>
            @endif
        </div>

        <!-- Right Column - Widgets -->
        <div class="space-y-6">
            <!-- Pending Assignments -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('professor.pending_assignments') }}</h3>
                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                        {{ $widgets['pending_assignments']->count() }}
                    </span>
                </div>
                <div class="space-y-3">
                    @forelse($widgets['pending_assignments'] as $assignment)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $assignment['title'] }}</p>
                                <p class="text-xs text-gray-500">{{ $assignment['course_name'] }}</p>
                                <p class="text-xs text-red-600">{{ $assignment['pending_count'] }} {{ __('professor.pending_grades') }}</p>
                            </div>
                            <div class="ml-2">
                                <a href="{{ route('professor.course.management', $assignment['course_id']) }}" 
                                   class="text-blue-600 hover:text-blue-800 text-xs">
                                    {{ __('professor.grade') }}
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4">{{ __('professor.no_pending_assignments') }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Upcoming Deadlines -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('professor.upcoming_deadlines') }}</h3>
                    <span class="bg-orange-100 text-orange-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                        {{ $widgets['upcoming_deadlines']->count() }}
                    </span>
                </div>
                <div class="space-y-3">
                    @forelse($widgets['upcoming_deadlines'] as $assignment)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $assignment->title }}</p>
                                <p class="text-xs text-gray-500">{{ $assignment->course->name }}</p>
                                <p class="text-xs text-orange-600">
                                    {{ \Carbon\Carbon::parse($assignment->due_date)->format('d/m/Y') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4">{{ __('professor.no_upcoming_deadlines') }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Submissions -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('professor.recent_submissions') }}</h3>
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                        {{ $widgets['recent_submissions']->count() }}
                    </span>
                </div>
                <div class="space-y-3">
                    @forelse($widgets['recent_submissions'] as $submission)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $submission->assignment->title }}</p>
                                <p class="text-xs text-gray-500">{{ $submission->student->name }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $submission->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="ml-2">
                                @if($submission->grade)
                                    <span class="text-xs text-green-600 font-medium">{{ $submission->grade }}/{{ $submission->assignment->max_grade }}</span>
                                @else
                                    <span class="text-xs text-orange-600">{{ __('professor.needs_grading') }}</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4">{{ __('professor.no_recent_submissions') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
