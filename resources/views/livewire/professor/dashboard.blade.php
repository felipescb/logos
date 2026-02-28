<!-- Professor Dashboard -->
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ __('professor.welcome') }}, {{ $user->name }}!</h1>
            <p class="text-gray-600 mt-2">{{ __('professor.courses_teaching') }}</p>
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
                                <a href="{{ route('professor.course.management', \App\Models\Course::find($assignment['course_id'])) }}?tab=assignments&assignment_id={{ $assignment['id'] }}" 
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
                                    {{ \Carbon\Carbon::parse($assignment->due_date)->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}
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
                                    <a href="{{ route('professor.course.management', $submission->assignment->course) }}?tab=assignments&assignment_id={{ $submission->assignment->id }}" 
                                       class="text-xs text-orange-600 hover:text-orange-800 hover:underline">
                                        {{ __('professor.needs_grading') }}
                                    </a>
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

    <!-- Submissions to Correct — Course-wide overview -->
    @if($submissionsToCorrectByCourse->isNotEmpty())
    <div class="mt-10 pt-8 border-t border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ __('professor.submissions_to_correct') }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ __('professor.submissions_to_correct_description') }}</p>
            </div>
            <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 text-sm font-medium px-3 py-1.5 rounded-full border border-amber-200">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $submissionsToCorrectByCourse->sum('total_pending') }} {{ __('professor.pending_grades') }}
            </span>
        </div>

        <div class="space-y-6">
            @foreach($submissionsToCorrectByCourse as $group)
            @php $course = $group['course']; $assignments = $group['assignments']; @endphp
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                <div class="flex flex-col sm:flex-row">
                    <!-- Course thumbnail -->
                    <div class="sm:w-48 h-32 sm:h-auto sm:min-h-[140px] bg-gray-100 flex-shrink-0">
                        <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="w-full h-full object-cover" />
                    </div>
                    <div class="flex-1 p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-2 mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h3>
                            <a href="{{ route('professor.course.management', $course) }}" 
                               class="text-sm text-blue-600 hover:text-blue-800 font-medium hover:underline">
                                {{ __('professor.manage_course') }}
                            </a>
                            <span class="bg-amber-100 text-amber-800 text-xs font-medium px-2 py-0.5 rounded-full">
                                {{ $group['total_pending'] }} {{ __('professor.submissions') }} {{ __('professor.needs_grading') }}
                            </span>
                        </div>

                        <div class="space-y-4">
                            @foreach($assignments as $item)
                            @php $assignment = $item['assignment']; $submissions = $item['submissions']; @endphp
                            <div class="rounded-lg border border-gray-100 bg-gray-50/50 overflow-hidden">
                                <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 bg-white/80 border-b border-gray-100">
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-gray-900">{{ $assignment->title }}</p>
                                        @if($assignment->due_date)
                                        <p class="text-xs text-gray-500 mt-0.5">
                                            {{ __('professor.due_date') }}: {{ $assignment->due_date->locale(app()->getLocale())->translatedFormat('d M Y') }}
                                            @if($assignment->isOverdue())
                                            <span class="text-red-600 font-medium">({{ __('professor.overdue') }})</span>
                                            @endif
                                        </p>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <span class="text-xs text-gray-500">{{ $item['pending_count'] }} {{ __('professor.ungraded') }}</span>
                                        <a href="{{ route('professor.course.management', $course) }}?tab=assignments&assignment_id={{ $assignment->id }}" 
                                           class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                                            {{ __('professor.grade') }}
                                        </a>
                                    </div>
                                </div>
                                <ul class="divide-y divide-gray-100">
                                    @foreach($submissions->take(8) as $submission)
                                    <li class="flex items-center justify-between gap-3 px-4 py-2.5 hover:bg-white/50 transition-colors">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <x-avatar :user="$submission->student" size="xs" class="flex-shrink-0" />
                                            <div class="min-w-0">
                                                <p class="text-sm font-medium text-gray-900 truncate">{{ $submission->student->name }}</p>
                                                <p class="text-xs text-gray-500">
                                                    {{ ($submission->submitted_at ?? $submission->created_at)->diffForHumans() }}
                                                </p>
                                            </div>
                                        </div>
                                        <a href="{{ route('professor.course.management', $course) }}?tab=assignments&assignment_id={{ $assignment->id }}" 
                                           class="text-xs text-blue-600 hover:text-blue-800 font-medium whitespace-nowrap">
                                            {{ __('professor.grade') }}
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                                @if($submissions->count() > 8)
                                <div class="px-4 py-2 bg-gray-50 border-t border-gray-100">
                                    <a href="{{ route('professor.course.management', $course) }}?tab=assignments&assignment_id={{ $assignment->id }}" 
                                       class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                        + {{ $submissions->count() - 8 }} {{ __('professor.more_submissions') }}
                                    </a>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
