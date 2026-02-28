<!-- Submissions to Correct — Table indexed by student -->
<div class="space-y-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('professor.submissions_to_correct') }}</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ __('professor.submissions_to_correct_description') }}</p>
        </div>
        @if($submissionsToCorrectByCourse->isNotEmpty())
        <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 text-sm font-medium px-3 py-1.5 rounded-full border border-amber-200">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            {{ $submissionsToCorrectByCourse->sum('total_pending') }} {{ __('professor.pending_grades') }}
        </span>
        @endif
    </div>

    @if($submissionsToCorrectByCourse->isNotEmpty())
    <div class="space-y-8">
        @foreach($submissionsToCorrectByCourse as $group)
        @php $course = $group['course']; $rows = $group['rows']; @endphp
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Course header: small image + title -->
            <div class="flex items-center gap-4 p-4 border-b border-gray-200 bg-gray-50/50">
                <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100 border border-gray-200">
                    <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="w-full h-full object-cover" />
                </div>
                <div class="flex-1 min-w-0 flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h2>
                    <a href="{{ route('professor.course.management', $course) }}" 
                       class="text-sm text-blue-600 hover:text-blue-800 font-medium hover:underline">
                        {{ __('professor.manage_course') }}
                    </a>
                    <span class="bg-amber-100 text-amber-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        {{ $group['total_pending'] }} {{ __('professor.submissions') }} {{ __('professor.needs_grading') }}
                    </span>
                </div>
            </div>

            <!-- Table: indexed by student, then exercise info -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                {{ __('professor.student') }}
                            </th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                {{ __('professor.assignment') }}
                            </th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                {{ __('professor.submitted_at') }}
                            </th>
                            <th scope="col" class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                {{ __('professor.actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($rows as $row)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <x-avatar :user="$row['student']" size="xs" class="flex-shrink-0" />
                                    <span class="text-sm font-medium text-gray-900">{{ $row['student']->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-900 font-medium">{{ $row['assignment']->title }}</div>
                                @if($row['assignment']->due_date)
                                <div class="text-xs text-gray-500 mt-0.5">
                                    {{ __('professor.due_date') }}: {{ $row['assignment']->due_date->locale(app()->getLocale())->translatedFormat('d M Y') }}
                                    @if($row['assignment']->isOverdue())
                                    <span class="text-red-600 font-medium">({{ __('professor.overdue') }})</span>
                                    @endif
                                </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                {{ ($row['submission']->submitted_at ?? $row['submission']->created_at)->diffForHumans() }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <a href="{{ route('professor.course.management', $course) }}?tab=assignments&assignment_id={{ $row['assignment']->id }}" 
                                   class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                                    {{ __('professor.grade') }}
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">{{ __('professor.no_submissions_to_correct') }}</h3>
        <p class="mt-2 text-sm text-gray-500">{{ __('professor.no_submissions_to_correct_description') }}</p>
        <a href="{{ route('professor.dashboard') }}" class="mt-4 inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800" wire:navigate>
            {{ __('professor.back') }} {{ __('professor.dashboard') }}
        </a>
    </div>
    @endif
</div>
