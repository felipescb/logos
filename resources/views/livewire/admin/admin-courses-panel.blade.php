<div class="rounded-2xl bg-white p-6 md:p-10">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
        <h2 class="text-2xl md:text-3xl font-bold uppercase text-[#2a2320]">{{ __('admin.course_management') }}</h2>

        <a href="{{ route('admin.courses') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-[#2a9d8f] px-5 py-2.5 text-sm font-bold uppercase text-white shadow transition-all hover:bg-[#21867a] hover:shadow-lg">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            {{ __('admin.add_course') }}
        </a>
    </div>

    <div class="relative mb-6">
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
        </div>
        <input
            wire:model.live.debounce.300ms="search"
            type="text"
            placeholder="{{ __('admin.search_courses') }}"
            class="w-full rounded-lg border border-[#2a2320]/20 bg-white py-3 pl-12 pr-4 text-sm text-[#2a2320] placeholder-gray-400 shadow-sm transition-colors focus:border-[#e54a2a] focus:outline-none focus:ring-2 focus:ring-[#e54a2a]/20"
        />
    </div>

    <div class="space-y-3">
        @forelse($courses as $course)
            <a href="{{ route('admin.course.management', $course) }}"
               class="flex items-center justify-between rounded-lg bg-gray-50 px-5 py-4 text-[#2a2320] transition-all hover:bg-gray-100 hover:shadow-md group">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="font-bold uppercase text-sm md:text-base truncate">{{ $course->name }}</span>
                    <span class="hidden sm:inline-flex text-xs text-gray-500">-</span>
                    <span class="hidden sm:inline-flex text-xs text-gray-500">
                        {{ $course->students()->count() }} {{ __('admin.students') }}
                        &middot;
                        {{ $course->lessons()->count() }} {{ __('admin.lessons') }}
                    </span>
                </div>
                <svg class="h-5 w-5 text-gray-400 transition-transform group-hover:translate-x-1 group-hover:text-[#e54a2a] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </a>
        @empty
            <div class="rounded-lg bg-gray-50 px-5 py-8 text-center">
                <p class="text-[#2a2320]/60 text-sm">
                    @if($search)
                        {{ __('admin.no_courses_found') }}
                    @else
                        {{ __('admin.no_courses_yet') }}
                    @endif
                </p>
            </div>
        @endforelse
    </div>
</div>
