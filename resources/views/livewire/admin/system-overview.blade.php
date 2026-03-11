<div class="space-y-8">
    {{-- Title --}}
    <div>
        <h1 class="text-3xl md:text-4xl font-bold uppercase text-white">{{ __('admin.system_overview') }}</h1>
        <p class="text-white/70 mt-2 text-sm md:text-base">{{ __('admin.system_overview_description') }}</p>
    </div>

    {{-- Orange card wrapping stats + alerts + tables + quick actions --}}
    <div class="rounded-2xl bg-[#f0552a] p-6 md:p-10 space-y-6">

        {{-- System Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="flex items-center gap-3 rounded-xl bg-white px-5 py-4 shadow">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#f8c34f]">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase text-gray-500">{{ __('admin.total_users') }}</p>
                    <p class="text-xl font-bold text-[#2a2320]">{{ $systemStats['total_users'] ?? 0 }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-white px-5 py-4 shadow">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#f8c34f]">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase text-gray-500">{{ __('admin.total_courses') }}</p>
                    <p class="text-xl font-bold text-[#2a2320]">{{ $systemStats['total_courses'] ?? 0 }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-white px-5 py-4 shadow">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#f8c34f]">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase text-gray-500">{{ __('admin.submissions') }}</p>
                    <p class="text-xl font-bold text-[#2a2320]">{{ $systemStats['total_submissions'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        {{-- System Alerts (yellow card) --}}
        @if(count($recentActivity['system_alerts'] ?? []) > 0)
            <div class="rounded-xl bg-[#f8c34f] p-5">
                <h3 class="text-base font-bold text-[#2a2320] mb-3">{{ __('admin.system_alerts') }}</h3>
                <div class="space-y-2">
                    @foreach($recentActivity['system_alerts'] ?? [] as $alert)
                        <div class="flex items-center gap-3 rounded-lg bg-white/80 px-4 py-3 text-sm text-[#2a2320]">
                            <span class="text-lg">{{ $alert['icon'] ?? '⚠️' }}</span>
                            <span class="font-medium">{{ $alert['message'] ?? 'Alert' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Recent Activity (white card) --}}
        <div class="rounded-xl bg-white p-5 md:p-6 shadow">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-[#2a2320]">{{ __('admin.recent_activity') }}</h3>
            </div>

            {{-- Recent Enrollments --}}
            <div class="mb-6">
                <div class="flex justify-between items-center mb-3">
                    <h4 class="text-sm font-semibold text-gray-700">{{ __('admin.recent_enrollments') }}</h4>
                    <span class="text-xs text-gray-400">{{ count($recentActivity['recent_enrollments'] ?? []) }} {{ __('admin.entries') }}</span>
                </div>
                @if(count($recentActivity['recent_enrollments'] ?? []) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('admin.student') }}</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('admin.course') }}</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('admin.date') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($recentActivity['recent_enrollments'] ?? [] as $enrollment)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-2 text-sm font-medium text-gray-900">{{ $enrollment->user_name }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-600">{{ $enrollment->course_name }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-500">{{ \Carbon\Carbon::parse($enrollment->created_at)->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-400 text-sm text-center py-4">{{ __('admin.no_recent_enrollments') }}</p>
                @endif
            </div>

            {{-- Recent Submissions --}}
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h4 class="text-sm font-semibold text-gray-700">{{ __('admin.recent_submissions') }}</h4>
                    <span class="text-xs text-gray-400">{{ count($recentActivity['recent_submissions'] ?? []) }} {{ __('admin.entries') }}</span>
                </div>
                @if(count($recentActivity['recent_submissions'] ?? []) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('admin.student') }}</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('admin.assignment') }}</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('admin.date') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($recentActivity['recent_submissions'] ?? [] as $submission)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-2 text-sm font-medium text-gray-900">{{ $submission->student->name ?? 'Unknown' }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-600">{{ $submission->assignment->title ?? 'Unknown' }}</td>
                                        <td class="px-3 py-2 text-sm text-gray-500">{{ $submission->created_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-400 text-sm text-center py-4">{{ __('admin.no_recent_submissions') }}</p>
                @endif
            </div>
        </div>

        {{-- Quick Actions --}}
        <div>
            <h3 class="text-base font-bold text-white mb-4">{{ __('admin.quick_actions') }}</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('admin.users') }}" class="flex items-center justify-center rounded-xl bg-white px-4 py-5 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:scale-[1.03]">
                    <span class="text-xs md:text-sm leading-tight">{{ __('admin.manage_users') }}</span>
                </a>
                <a href="{{ route('admin.courses') }}" class="flex items-center justify-center rounded-xl bg-white px-4 py-5 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:scale-[1.03]">
                    <span class="text-xs md:text-sm leading-tight">{{ __('admin.manage_courses') }}</span>
                </a>
                <a href="{{ route('admin.teachers-grading-history') }}" class="flex items-center justify-center rounded-xl bg-white px-4 py-5 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:scale-[1.03]">
                    <span class="text-xs md:text-sm leading-tight">{{ __('admin.view_reports') }}</span>
                </a>
                <a href="{{ route('settings.profile') }}" class="flex items-center justify-center rounded-xl bg-white px-4 py-5 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:scale-[1.03]">
                    <span class="text-xs md:text-sm leading-tight">{{ __('admin.system_settings') }}</span>
                </a>
            </div>
        </div>
    </div>
</div>
