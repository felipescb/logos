<div class="space-y-8">
    {{-- Title --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-bold uppercase text-white">{{ __('admin.student_activity_history') }}</h1>
            <p class="text-white/70 mt-2 text-sm md:text-base">{{ __('admin.student_activity_history_description') }}</p>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-sm font-semibold text-white">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
            {{ number_format($totalCount) }} {{ __('admin.activities') }}
        </span>
    </div>

    {{-- Orange card --}}
    <div class="rounded-2xl bg-[#f0552a] p-6 md:p-10 space-y-6">

        {{-- Course filter --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
            <select
                wire:model.live="courseId"
                class="rounded-lg border-0 bg-white py-3 px-4 text-sm text-[#2a2320] shadow focus:outline-none focus:ring-2 focus:ring-[#f8c34f] min-w-[220px]"
            >
                <option value="">{{ __('admin.all_courses') }}</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                @endforeach
            </select>
        </div>

        @if($activities->isNotEmpty())
            {{-- Table (white card) --}}
            <div class="rounded-xl bg-white shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.student') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.course') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.action') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.detail') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.date') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($activities as $activity)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <x-avatar :user="$activity->user" size="xs" class="flex-shrink-0" />
                                            <span class="text-sm font-medium text-gray-900">{{ $activity->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        @if(!$courseId)
                                            <a href="{{ route('admin.course.management', $activity->course) }}" class="text-[#f0552a] hover:text-[#d43e20] hover:underline font-medium">{{ $activity->course->name }}</a>
                                        @else
                                            <span class="text-gray-600">{{ $activity->course->name }}</span>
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
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold
                                            @if($activity->type === 'lesson_completed') bg-green-100 text-green-800
                                            @elseif($activity->type === 'lesson_viewed' || $activity->type === 'lesson_started') bg-blue-100 text-blue-800
                                            @elseif($activity->type === 'submission_submitted') bg-[#f8c34f]/30 text-[#2a2320]
                                            @elseif($activity->type === 'submission_graded') bg-[#f0552a]/10 text-[#f0552a]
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

                <div class="px-4 py-3 border-t border-gray-100 bg-gray-50 sm:px-6">
                    {{ $activities->links() }}
                </div>
            </div>
        @else
            <div class="rounded-xl bg-white px-5 py-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-4 text-lg font-bold text-[#2a2320]">{{ __('admin.no_student_activity') }}</h3>
                <p class="mt-2 text-sm text-gray-500">{{ __('admin.no_student_activity_description') }}</p>
                <a href="{{ route('admin.dashboard') }}" class="mt-4 inline-flex items-center text-sm font-bold text-[#f0552a] hover:text-[#d43e20]">
                    {{ __('admin.back_to_dashboard') }}
                </a>
            </div>
        @endif
    </div>
</div>
