<div class="space-y-6">
    <div class="space-y-1">
        <a href="{{ route('professor.dashboard') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-[#f3b24f] transition-colors hover:text-[#ffd08d]"
           wire:navigate>
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M15 19l-7-7 7-7" />
            </svg>
            <span>{{ __('professor.back') }}</span>
        </a>
        <h1 class="text-2xl font-semibold text-white md:text-3xl">{{ __('professor.submission_history') }}</h1>
        <p class="text-sm text-white/70">{{ __('professor.submission_history_description') }}</p>
    </div>

    @if($historyByCourse->isNotEmpty())
    <div class="space-y-4">
        @foreach($historyByCourse as $group)
        @php $course = $group['course']; $rows = $group['rows']; @endphp
        <section class="overflow-hidden rounded-2xl border border-black/10 bg-white shadow-lg shadow-black/10">
            <div class="flex flex-wrap items-center gap-3 border-b border-black/5 px-5 py-4">
                <div class="h-12 w-12 overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                    <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="h-full w-full object-cover" />
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="truncate text-base font-semibold text-[#2b2b2b] md:text-lg">{{ $course->name }}</h2>
                    <p class="text-xs text-gray-500">
                        {{ $group['total_graded'] }} {{ __('professor.graded') }}
                    </p>
                </div>
                <a href="{{ route('professor.course.management', $course) }}"
                   class="inline-flex items-center rounded-full border border-[#2b2b2b]/15 px-3 py-1.5 text-xs font-semibold text-[#2b2b2b] transition-colors hover:bg-[#f7f7f7]"
                   wire:navigate>
                    {{ __('professor.manage_course') }}
                </a>
            </div>

            <div class="divide-y divide-black/5">
                @foreach($rows as $row)
                <article class="flex flex-col gap-3 px-5 py-4 md:flex-row md:items-center md:justify-between">
                    <div class="min-w-0 space-y-1">
                        <p class="truncate text-sm font-semibold text-[#2b2b2b]">{{ $row['assignment']->title }}</p>
                        <p class="text-xs text-gray-500">
                            {{ __('professor.student') }}: {{ $row['student']->name }}
                            <span class="mx-1 text-gray-300">-</span>
                            {{ __('professor.grade') }}: {{ $row['submission']->grade }}/{{ $row['assignment']->max_grade }}
                            <span class="mx-1 text-gray-300">-</span>
                            {{ $row['submission']->graded_at?->userFormat('d/m/Y H:i') ?? '—' }}
                        </p>
                    </div>
                    <a href="{{ route('professor.course.management', $course) }}?tab=assignments&assignment_id={{ $row['assignment']->id }}"
                       class="inline-flex w-fit items-center rounded-full border border-[#2b2b2b]/20 px-3 py-1.5 text-xs font-semibold text-[#2b2b2b] transition-colors hover:bg-[#f3f3f3]"
                       wire:navigate>
                        {{ __('professor.view') }}
                    </a>
                </article>
                @endforeach
            </div>
        </section>
        @endforeach
    </div>
    @else
    <section class="mx-auto w-full max-w-4xl rounded-2xl border border-black/5 bg-[#f3f3f3] px-6 py-14 text-center shadow-lg shadow-black/10 md:py-16">
        <div class="mx-auto mb-4 flex h-10 w-10 items-center justify-center rounded-full bg-black text-white">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 7.5v4.5h3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h2 class="text-base font-semibold text-[#262626] md:text-lg">{{ __('professor.no_submission_history') }}</h2>
        <p class="mx-auto mt-2 max-w-lg text-sm text-[#4e4e4e]">
            {{ __('professor.no_submission_history_description') }}
        </p>
        <a href="{{ route('professor.dashboard') }}"
           class="mt-5 inline-flex items-center text-sm font-semibold text-[#6aa5d9] transition-colors hover:text-[#518cbc]"
           wire:navigate>
            {{ __('professor.back') }} {{ __('professor.dashboard') }}
        </a>
    </section>
    @endif
</div>
