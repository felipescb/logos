<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white md:text-4xl">{{ __('tutor.welcome') }}, {{ $user->name }}!</h1>
        <p class="mt-2 text-lg text-white/85">{{ __('tutor.courses_supporting') }}</p>
    </div>

    <div class="max-w-3xl rounded-full border border-gray-200 bg-white shadow-md transition-[box-shadow,border-color] focus-within:border-amber-200 focus-within:shadow-lg focus-within:ring-2 focus-within:ring-[#f8c34f]/35">
        <flux:input
            wire:model.live.debounce.300ms="search"
            :placeholder="__('tutor.search_courses')"
            icon="magnifying-glass"
        />
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        @forelse($courses as $course)
            <article class="overflow-hidden rounded-xl bg-white shadow-lg ring-1 ring-black/[0.06]">
                <div class="px-5 py-5 md:px-6 md:py-6">
                    <h3 class="line-clamp-3 text-base font-bold leading-snug text-[#2a2320] md:text-lg">{{ $course->name }}</h3>
                    <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-gray-600">
                        {{ $course->description ? \Illuminate\Support\Str::limit(strip_tags($course->description), 160) : __('professor.no_description') }}
                    </p>

                    <div class="mt-4 grid grid-cols-3 gap-2 sm:gap-3">
                        <div class="flex flex-col items-center justify-center rounded-full bg-[#f8c34f] px-2 py-2.5 text-center shadow-sm sm:px-3 sm:py-3">
                            <span class="text-xl font-bold tabular-nums leading-none text-[#2a2320] sm:text-2xl">{{ $course->lessons_count }}</span>
                            <span class="mt-1 text-[11px] font-semibold leading-tight text-[#2a2320] sm:text-xs">{{ __('professor.lessons') }}</span>
                        </div>
                        <div class="flex flex-col items-center justify-center rounded-full bg-[#f8c34f] px-2 py-2.5 text-center shadow-sm sm:px-3 sm:py-3">
                            <span class="text-xl font-bold tabular-nums leading-none text-[#2a2320] sm:text-2xl">{{ $course->students_count }}</span>
                            <span class="mt-1 text-[11px] font-semibold leading-tight text-[#2a2320] sm:text-xs">{{ __('professor.students') }}</span>
                        </div>
                        <div class="flex flex-col items-center justify-center rounded-full bg-[#f8c34f] px-2 py-2.5 text-center shadow-sm sm:px-3 sm:py-3">
                            <span class="text-xl font-bold tabular-nums leading-none text-[#2a2320] sm:text-2xl">{{ $course->announcements_count }}</span>
                            <span class="mt-1 text-[11px] font-semibold leading-tight text-[#2a2320] sm:text-xs">{{ __('professor.announcements') }}</span>
                        </div>
                    </div>
                </div>
                <div class="bg-[#f8c34f] px-5 py-4 md:px-6">
                    <a href="{{ route('tutor.course.management', $course) }}" wire:navigate
                       class="inline-flex w-full items-center justify-center rounded-lg bg-[#e54a2a] px-4 py-3.5 text-center text-[11px] font-bold uppercase leading-tight tracking-wide text-white shadow-md transition hover:bg-[#d43e20] sm:text-xs">
                        {{ __('tutor.manage_course') }}
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-xl border border-white/10 bg-white/5 px-8 py-16 text-center text-white/70">
                {{ __('tutor.no_courses_assigned_yet') }}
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
