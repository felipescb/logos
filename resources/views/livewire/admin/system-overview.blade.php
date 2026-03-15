<div class="space-y-8">
    <style>
        .system-overview-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .system-overview-scrollbar::-webkit-scrollbar-track { background: #1f2937; border-radius: 3px; }
        .system-overview-scrollbar::-webkit-scrollbar-thumb { background: #fff; border-radius: 3px; }
        .system-overview-scrollbar::-webkit-scrollbar-thumb:hover { background: #f3f4f6; }
    </style>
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

        {{-- Recent Activity & Submissions: full width, one below other, transparent + white border --}}
        <div class="space-y-6 w-full">
            {{-- Table 1: Recent Enrollments --}}
            <div class="w-full rounded-xl border-2 border-white overflow-hidden" style="background: transparent !important;">
                <div class="flex justify-between items-center gap-3 p-4 border-b border-white/30">
                    <div>
                        <h3 class="text-xl font-bold text-white">{{ __('admin.recent_activity') }}</h3>
                        <p class="text-sm text-white/80 mt-1">{{ __('admin.recent_enrollments') }}</p>
                    </div>
                    <a href="{{ route('admin.courses') }}" class="rounded-full bg-[#ffcc00] px-4 py-2 text-sm font-bold uppercase text-gray-900 hover:bg-[#e6b800] transition-colors whitespace-nowrap">
                        {{ __('admin.view_all') }}
                    </a>
                </div>
                @if(count($recentActivity['recent_enrollments'] ?? []) > 0)
                    <div class="overflow-x-auto overflow-y-auto max-h-64 system-overview-scrollbar">
                        <table class="w-full min-w-full">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white uppercase">{{ __('admin.student') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white uppercase">{{ __('admin.course') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white uppercase">{{ __('admin.date') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivity['recent_enrollments'] ?? [] as $enrollment)
                                    <tr class="hover:bg-white/10">
                                        <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ $enrollment->user_name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $enrollment->course_name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ \Carbon\Carbon::parse($enrollment->created_at)->locale('pt_BR')->translatedFormat('d/m/Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-white/80 text-sm text-center py-8">{{ __('admin.no_recent_enrollments') }}</p>
                @endif
            </div>

            {{-- Table 2: Recent Submissions --}}
            <div class="w-full rounded-xl border-2 border-white overflow-hidden" style="background: transparent !important;">
                <div class="flex justify-between items-center gap-3 p-4 border-b border-white/30">
                    <div>
                        <h3 class="text-xl font-bold text-white">{{ __('admin.recent_submissions') }}</h3>
                    </div>
                    <a href="{{ route('admin.teachers-grading-history') }}" class="rounded-full bg-[#ffcc00] px-4 py-2 text-sm font-bold uppercase text-gray-900 hover:bg-[#e6b800] transition-colors whitespace-nowrap">
                        {{ __('admin.view_all') }}
                    </a>
                </div>
                @if(count($recentActivity['recent_submissions'] ?? []) > 0)
                    <div class="overflow-x-auto overflow-y-auto max-h-64 system-overview-scrollbar">
                        <table class="w-full min-w-full">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white uppercase">{{ __('admin.student') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white uppercase">{{ __('admin.assignment') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-white uppercase">{{ __('admin.date') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivity['recent_submissions'] ?? [] as $submission)
                                    <tr class="hover:bg-white/10">
                                        <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ $submission->student->name ?? 'Unknown' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $submission->assignment->title ?? 'Unknown' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ $submission->created_at->locale('pt_BR')->translatedFormat('d/m/Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-white/80 text-sm text-center py-8">{{ __('admin.no_recent_submissions') }}</p>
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
