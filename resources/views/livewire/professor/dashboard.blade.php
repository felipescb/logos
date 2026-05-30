@php
    $pendingTotal = $widgets['pending_assignments']->sum(fn ($a) => (int) $a['pending_count']);
    $tz = config('app.display_timezone');
    $locale = app()->getLocale();
@endphp

<div class="space-y-8">
    {{-- Welcome --}}
    <div>
        <h1 class="text-3xl font-bold text-white md:text-4xl">{{ __('professor.welcome') }}, {{ $user->name }}!</h1>
        <p class="mt-2 text-lg text-white/85">{{ __('professor.courses_teaching') }}</p>
    </div>

    {{-- Summary cards --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <a href="{{ route('professor.submissions-to-correct') }}" wire:navigate
           class="group flex flex-col rounded-xl bg-white p-5 shadow-lg ring-1 ring-black/5 transition hover:shadow-xl">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">{{ __('professor.pending_assignments') }}</h2>
            <p class="mt-2 text-4xl font-bold text-[#2a2320]">{{ $pendingTotal }}</p>
            <p class="mt-1 text-xs text-gray-500">{{ __('professor.dashboard_card_pending_hint') }}</p>
            <ul class="mt-3 max-h-24 space-y-2 overflow-hidden text-xs text-[#2a2320]/80">
                @foreach($widgets['pending_assignments']->take(3) as $assignment)
                    <li class="truncate border-l-2 border-[#f8c34f] pl-2">{{ $assignment['title'] }}</li>
                @endforeach
            </ul>
        </a>

        <div class="flex flex-col rounded-xl bg-white p-5 shadow-lg ring-1 ring-black/5">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">{{ __('professor.upcoming_deadlines') }}</h2>
            <p class="mt-2 text-4xl font-bold text-[#2a2320]">{{ $widgets['upcoming_deadlines']->count() }}</p>
            <p class="mt-1 text-xs text-gray-500">{{ __('professor.dashboard_card_deadlines_hint') }}</p>
            <ul class="mt-3 max-h-24 space-y-2 overflow-hidden text-xs text-[#2a2320]/80">
                @foreach($widgets['upcoming_deadlines']->take(3) as $assignment)
                    <li class="truncate">
                        <span class="font-semibold text-[#92400e]">{{ \Carbon\Carbon::parse($assignment->due_date)->timezone($tz)->locale($locale)->translatedFormat('d MMM') }}</span>
                        — {{ $assignment->title }}
                    </li>
                @endforeach
            </ul>
        </div>

        <a href="{{ route('professor.submission-history') }}" wire:navigate
           class="group flex flex-col rounded-xl bg-white p-5 shadow-lg ring-1 ring-black/5 transition hover:shadow-xl">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">{{ __('professor.recent_submissions') }}</h2>
            <p class="mt-2 text-4xl font-bold text-[#2a2320]">{{ $widgets['recent_submissions']->count() }}</p>
            <p class="mt-1 text-xs text-gray-500">{{ __('professor.dashboard_card_submissions_hint') }}</p>
            <ul class="mt-3 max-h-24 space-y-2 overflow-hidden text-xs text-[#2a2320]/80">
                @foreach($widgets['recent_submissions']->take(3) as $submission)
                    <li class="truncate">{{ $submission->student->name }} — {{ $submission->assignment->title }}</li>
                @endforeach
            </ul>
        </a>
    </div>

    {{-- Search: pill, white, border + shadow (reference layout) --}}
    <div
        class="professor-course-search max-w-3xl rounded-full border border-gray-200 bg-white shadow-md transition-[box-shadow,border-color] focus-within:border-amber-200 focus-within:shadow-lg focus-within:ring-2 focus-within:ring-[#f8c34f]/35"
    >
        <flux:input
            wire:model.live.debounce.300ms="search"
            :placeholder="__('professor.search_courses')"
            icon="magnifying-glass"
            class="professor-course-search-input"
        />
    </div>

    {{-- Course cards --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        @forelse($courses as $course)
            <article class="flex h-full flex-col overflow-hidden rounded-xl bg-white shadow-lg ring-1 ring-black/[0.06]">
                <div class="flex-1 px-5 py-5 md:px-6 md:py-6">
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <h3 class="line-clamp-3 text-base font-bold leading-snug text-[#2a2320] md:text-lg">{{ $course->name }}</h3>
                        <span class="inline-flex shrink-0 items-center rounded-full bg-[#f8c34f] px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-[#2a2320]">
                            @if($course->is_core_professor)
                                {{ __('professor.core_professor_badge') }}
                            @else
                                {{ $course->dashboard_role === 'tutor' ? __('admin.roles.tutor') : __('admin.roles.professor') }}
                            @endif
                        </span>
                    </div>
                    <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-gray-600">
                        {{ $course->description ? \Illuminate\Support\Str::limit(strip_tags($course->description), 160) : __('professor.no_description') }}
                    </p>
                    {{-- Metric pills: yellow-gold (#f8c34f), dark text — matches reference; buttons below stay red-orange --}}
                    <div class="mt-4 grid grid-cols-3 gap-2 sm:gap-3">
                        <div class="flex flex-col items-center justify-center rounded-full bg-[#f8c34f] px-2 py-2.5 text-center shadow-sm sm:px-3 sm:py-3">
                            <span class="text-xl font-bold tabular-nums leading-none text-[#2a2320] sm:text-2xl">{{ $course->lessons_count }}</span>
                            <span class="mt-1 text-[11px] font-semibold leading-tight text-[#2a2320] sm:text-xs">{{ __('professor.lessons') }}</span>
                        </div>
                        <div class="flex flex-col items-center justify-center rounded-full bg-[#f8c34f] px-2 py-2.5 text-center shadow-sm sm:px-3 sm:py-3">
                            <span class="text-xl font-bold tabular-nums leading-none text-[#2a2320] sm:text-2xl">{{ $course->assignments_count }}</span>
                            <span class="mt-1 text-[11px] font-semibold leading-tight text-[#2a2320] sm:text-xs">{{ __('professor.assignments') }}</span>
                        </div>
                        <div class="flex flex-col items-center justify-center rounded-full bg-[#f8c34f] px-2 py-2.5 text-center shadow-sm sm:px-3 sm:py-3">
                            <span class="text-xl font-bold tabular-nums leading-none text-[#2a2320] sm:text-2xl">{{ $course->students_count }}</span>
                            <span class="mt-1 text-[11px] font-semibold leading-tight text-[#2a2320] sm:text-xs">{{ __('professor.students') }}</span>
                        </div>
                    </div>
                </div>
                <div class="bg-[#f8c34f] px-5 py-4 md:px-6">
                    <div class="grid grid-cols-1 gap-2.5 {{ $course->can_track_students ? 'sm:grid-cols-2' : 'sm:grid-cols-1' }}">
                        @if($course->can_track_students)
                            <a href="{{ route('professor.course.students', $course) }}" wire:navigate
                               class="inline-flex w-full items-center justify-center rounded-lg bg-[#e54a2a] px-4 py-3.5 text-center text-[11px] font-bold uppercase leading-tight tracking-wide text-white shadow-md transition hover:bg-[#d43e20] sm:text-xs">
                                {{ __('professor.track_students_cta') }}
                            </a>
                        @endif
                        <a href="{{ route('professor.course.management', $course) }}" wire:navigate
                           class="inline-flex w-full items-center justify-center rounded-lg bg-[#e54a2a] px-4 py-3.5 text-center text-[11px] font-bold uppercase leading-tight tracking-wide text-white shadow-md transition hover:bg-[#d43e20] sm:text-xs">
                            {{ __('professor.manage_courses_cta') }}
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-xl border border-white/10 bg-white/5 px-8 py-16 text-center text-white/70">
                {{ __('professor.no_courses_assigned_yet') }}
            </div>
        @endforelse
    </div>

    @include('livewire.partials.compact-pagination', [
        'paginator' => $courses,
        'pageName' => $courses->getPageName(),
        'showTopBorder' => false,
        'metaTextClass' => 'text-white/80',
    ])
</div>
