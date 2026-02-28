<!-- Teachers grading history — By course, grades and dates -->
<div class="space-y-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('admin.teachers_grading_history') }}</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ __('admin.teachers_grading_history_description') }}</p>
        </div>
        @if($historyByCourse->isNotEmpty())
        <span class="inline-flex items-center gap-1.5 bg-indigo-50 text-indigo-800 text-sm font-medium px-3 py-1.5 rounded-full border border-indigo-200">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/></svg>
            {{ $historyByCourse->sum('total') }} {{ __('admin.grades_recorded') }}
        </span>
        @endif
    </div>

    @if($historyByCourse->isNotEmpty())
    <div class="space-y-8">
        @foreach($historyByCourse as $group)
        @php $course = $group['course']; $rows = $group['rows']; @endphp
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Course header: small image + title -->
            <div class="flex items-center gap-4 p-4 border-b border-gray-200 bg-gray-50/50">
                <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100 border border-gray-200">
                    <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="w-full h-full object-cover" />
                </div>
                <div class="flex-1 min-w-0 flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-semibold text-gray-900">{{ $course->name }}</h2>
                    <a href="{{ route('admin.course.management', $course) }}" 
                       class="text-sm text-blue-600 hover:text-blue-800 font-medium hover:underline">
                        {{ __('admin.manage_course') }}
                    </a>
                    <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        {{ $group['total'] }} {{ __('admin.grades') }}
                    </span>
                </div>
            </div>

            <!-- Table: Teacher | Student | Assignment | Grade | Graded at | View -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                {{ __('admin.teacher') }}
                            </th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                {{ __('admin.student') }}
                            </th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                {{ __('admin.assignment') }}
                            </th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                {{ __('admin.grade') }}
                            </th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                {{ __('admin.graded_at') }}
                            </th>
                            <th scope="col" class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                {{ __('admin.actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($rows as $row)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($row['teacher'])
                                <div class="flex items-center gap-3">
                                    <x-avatar :user="$row['teacher']" size="xs" class="flex-shrink-0" />
                                    <span class="text-sm font-medium text-gray-900">{{ $row['teacher']->name }}</span>
                                </div>
                                @else
                                <span class="text-sm text-gray-400">—</span>
                                @endif
                            </td>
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
                                    {{ __('admin.due_date') }}: {{ $row['assignment']->due_date->locale(app()->getLocale())->translatedFormat('d M Y') }}
                                </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-900">{{ $row['submission']->grade }}/{{ $row['assignment']->max_grade }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                {{ $row['submission']->graded_at?->locale(app()->getLocale())->translatedFormat('d M Y H:i') ?? '—' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <a href="{{ route('admin.course.management', $course) }}?tab=assignments&assignment_id={{ $row['assignment']->id }}" 
                                   class="inline-flex items-center gap-1 border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                                    {{ __('admin.view') }}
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
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">{{ __('admin.no_grading_history') }}</h3>
        <p class="mt-2 text-sm text-gray-500">{{ __('admin.no_grading_history_description') }}</p>
        <a href="{{ route('admin.dashboard') }}" class="mt-4 inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800" wire:navigate>
            {{ __('admin.back_to_dashboard') }}
        </a>
    </div>
    @endif
</div>
