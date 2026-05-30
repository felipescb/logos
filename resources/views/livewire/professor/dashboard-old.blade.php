{{-- Legacy professor dashboard (also served at /professor/dashboard/old) --}}
<div class="space-y-6">
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ __('professor.welcome') }}, {{ $user->name }}!</h1>
            <p class="mt-2 text-gray-600">{{ __('professor.courses_teaching') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="mb-6">
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    :placeholder="__('professor.search_courses')"
                    icon="magnifying-glass"
                />
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse($courses as $course)
                    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow transition-shadow hover:shadow-lg">
                        <div class="h-32 bg-gray-100">
                            <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="h-full w-full object-cover" />
                        </div>

                        <div class="p-4">
                            <div class="mb-2 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-amber-800">
                                    @if($course->is_core_professor)
                                        {{ __('professor.core_professor_badge') }}
                                    @else
                                        {{ $course->dashboard_role === 'tutor' ? __('admin.roles.tutor') : __('admin.roles.professor') }}
                                    @endif
                                </span>
                            </div>
                            <div class="mb-2 flex -space-x-2 items-center">
                                @foreach($course->professors->take(2) as $professor)
                                    <x-avatar :user="$professor" size="xs" class="ring-2 ring-white" />
                                @endforeach
                                @if($course->professors->count() > 2)
                                    <div class="flex h-6 w-6 items-center justify-center rounded-full bg-gray-200 text-xs text-gray-600 ring-2 ring-white">
                                        +{{ $course->professors->count() - 2 }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="mb-1 line-clamp-2 text-sm font-semibold text-gray-900">{{ $course->name }}</h3>
                            <p class="mb-3 line-clamp-2 text-xs text-gray-600">{{ $course->description ?: __('professor.no_description') }}</p>

                            <div class="mb-3 grid grid-cols-3 gap-2 text-xs text-gray-500">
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

                            <div class="grid grid-cols-1 gap-2 {{ $course->can_track_students ? 'sm:grid-cols-2' : 'sm:grid-cols-1' }}">
                                @if($course->can_track_students)
                                    <a href="{{ route('professor.course.students', $course) }}"
                                       class="w-full rounded bg-purple-600 px-2 py-1 text-center text-xs text-white transition-colors hover:bg-purple-700">
                                        {{ __('professor.track_students') }}
                                    </a>
                                @endif
                                <a href="{{ route('professor.course.management', $course) }}"
                                   class="w-full rounded bg-blue-600 px-2 py-1 text-center text-xs text-white transition-colors hover:bg-blue-700">
                                    {{ __('professor.manage_course') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center">
                        <div class="text-gray-500">{{ __('professor.no_courses_assigned_yet') }}</div>
                    </div>
                @endforelse
            </div>

            @if($courses->hasPages())
                <div class="mt-6 flex justify-center">
                    {{ $courses->links() }}
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="rounded-lg bg-white p-6 shadow">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('professor.pending_assignments') }}</h3>
                    <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">
                        {{ $widgets['pending_assignments']->count() }}
                    </span>
                </div>
                <div class="space-y-3">
                    @forelse($widgets['pending_assignments'] as $assignment)
                        <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-gray-900">{{ $assignment['title'] }}</p>
                                <p class="text-xs text-gray-500">{{ $assignment['course_name'] }}</p>
                                <p class="text-xs text-red-600">{{ $assignment['pending_count'] }} {{ __('professor.pending_grades') }}</p>
                            </div>
                            <div class="ml-2">
                                <a href="{{ route('professor.course.management', \App\Models\Course::find($assignment['course_id'])) }}?tab=assignments&assignment_id={{ $assignment['id'] }}"
                                   class="text-xs text-blue-600 hover:text-blue-800">
                                    {{ __('professor.grade') }}
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-gray-500">{{ __('professor.no_pending_assignments') }}</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-lg bg-white p-6 shadow">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('professor.upcoming_deadlines') }}</h3>
                    <span class="rounded-full bg-orange-100 px-2.5 py-0.5 text-xs font-medium text-orange-800">
                        {{ $widgets['upcoming_deadlines']->count() }}
                    </span>
                </div>
                <div class="space-y-3">
                    @forelse($widgets['upcoming_deadlines'] as $assignment)
                        <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-gray-900">{{ $assignment->title }}</p>
                                <p class="text-xs text-gray-500">{{ $assignment->course->name }}</p>
                                <p class="text-xs text-orange-600">
                                    {{ \Carbon\Carbon::parse($assignment->due_date)->timezone(config('app.display_timezone'))->locale(app()->getLocale())->translatedFormat('d MMM Y') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-gray-500">{{ __('professor.no_upcoming_deadlines') }}</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-lg bg-white p-6 shadow">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('professor.recent_submissions') }}</h3>
                    <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                        {{ $widgets['recent_submissions']->count() }}
                    </span>
                </div>
                <div class="space-y-3">
                    @forelse($widgets['recent_submissions'] as $submission)
                        <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-gray-900">{{ $submission->assignment->title }}</p>
                                <p class="text-xs text-gray-500">{{ $submission->student->name }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $submission->created_at->timezone(config('app.display_timezone'))->diffForHumans() }}
                                </p>
                            </div>
                            <div class="ml-2">
                                @if($submission->grade)
                                    <span class="text-xs font-medium text-green-600">{{ $submission->grade }}/{{ $submission->assignment->max_grade }}</span>
                                @else
                                    <a href="{{ route('professor.course.management', $submission->assignment->course) }}?tab=assignments&assignment_id={{ $submission->assignment->id }}"
                                       class="text-xs text-orange-600 hover:text-orange-800 hover:underline">
                                        {{ __('professor.needs_grading') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-gray-500">{{ __('professor.no_recent_submissions') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
