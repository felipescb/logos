<!-- Student activity history — Paginated from student_activities, filter by course -->
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('admin.student_activity_history') }}</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ __('admin.student_activity_history_description') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <select
                wire:model.live="courseId"
                class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm text-gray-900"
            >
                <option value="">{{ __('admin.all_courses') }}</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                @endforeach
            </select>
            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 text-sm font-medium px-3 py-1.5 rounded-full border border-emerald-200">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                {{ number_format($totalCount) }} {{ __('admin.activities') }}
            </span>
        </div>
    </div>

    @if($activities->isNotEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            {{ __('admin.student') }}
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            {{ __('admin.course') }}
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            {{ __('admin.action') }}
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            {{ __('admin.detail') }}
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            {{ __('admin.date') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($activities as $activity)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <x-avatar :user="$activity->user" size="xs" class="flex-shrink-0" />
                                <span class="text-sm font-medium text-gray-900">{{ $activity->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                            @if(!$courseId)
                                <a href="{{ route('admin.course.management', $activity->course) }}" class="text-blue-600 hover:underline">{{ $activity->course->name }}</a>
                            @else
                                {{ $activity->course->name }}
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @php
                                $actionLabel = match($activity->type) {
                                    'lesson_completed' => __('admin.activity_lesson_completed'),
                                    'lesson_viewed' => __('admin.activity_lesson_viewed'),
                                    'lesson_started' => __('admin.activity_lesson_started'),
                                    'submission_submitted' => __('admin.activity_submission_submitted'),
                                    'submission_graded' => __('admin.activity_submission_graded'),
                                    default => $activity->type,
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-xs font-medium
                                @if($activity->type === 'lesson_completed') bg-green-100 text-green-800
                                @elseif($activity->type === 'lesson_viewed' || $activity->type === 'lesson_started') bg-blue-100 text-blue-800
                                @elseif($activity->type === 'submission_submitted') bg-amber-100 text-amber-800
                                @elseif($activity->type === 'submission_graded') bg-indigo-100 text-indigo-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $actionLabel }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-sm text-gray-900">{{ Str::limit($activity->detail, 60) }}</span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                            {{ $activity->occurred_at->locale(app()->getLocale())->translatedFormat('d M Y H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50 sm:px-6">
            {{ $activities->links() }}
        </div>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">{{ __('admin.no_student_activity') }}</h3>
        <p class="mt-2 text-sm text-gray-500">{{ __('admin.no_student_activity_description') }}</p>
        <a href="{{ route('admin.dashboard') }}" class="mt-4 inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800" wire:navigate>
            {{ __('admin.back_to_dashboard') }}
        </a>
    </div>
    @endif
</div>
