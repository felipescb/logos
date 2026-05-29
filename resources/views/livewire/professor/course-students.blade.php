<div class="space-y-8">
    {{-- Back + title + description --}}
    <div>
        <div class="flex items-start gap-3 md:gap-4">
            <a href="{{ route('professor.course.management', $course) }}" wire:navigate
               class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#f8c34f] text-[#2a2320] shadow transition hover:bg-[#f0b82e]"
               aria-label="{{ __('professor.back_to_course') }}">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div class="min-w-0 flex-1">
                <h1 class="text-2xl font-bold leading-tight text-white md:text-3xl lg:text-4xl">{{ $course->name }}</h1>
                <p class="mt-3 max-w-4xl text-base leading-relaxed text-white/90 md:text-lg">
                    {{ $course->description ? strip_tags($course->description) : __('professor.no_description') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Stats: yellow-gold cards, dark text --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 sm:gap-4">
        <div class="rounded-xl bg-[#f8c34f] px-5 py-4 text-center shadow-md">
            <p class="text-base font-bold text-[#2a2320] sm:text-lg">
                {{ __('professor.course_students_metric_students', ['count' => $courseStats['students']]) }}
            </p>
        </div>
        <div class="rounded-xl bg-[#f8c34f] px-5 py-4 text-center shadow-md">
            <p class="text-base font-bold text-[#2a2320] sm:text-lg">
                {{ __('professor.course_students_metric_lessons', ['count' => $courseStats['lessons']]) }}
            </p>
        </div>
        <div class="rounded-xl bg-[#f8c34f] px-5 py-4 text-center shadow-md">
            <p class="text-base font-bold text-[#2a2320] sm:text-lg">
                {{ __('professor.course_students_metric_assignments', ['count' => $courseStats['assignments']]) }}
            </p>
        </div>
    </div>

    {{-- Search --}}
    <div
        class="professor-students-search max-w-3xl rounded-full border-2 border-white/90 bg-zinc-200/95 shadow-md transition-[box-shadow,border-color] focus-within:border-white focus-within:shadow-lg focus-within:ring-2 focus-within:ring-[#f8c34f]/40"
    >
        <flux:input
            wire:model.live.debounce.300ms="search"
            :placeholder="__('professor.search_students')"
            icon="magnifying-glass"
            class="professor-students-search-input"
        />
    </div>

    {{-- Student cards --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        @forelse($this->students as $student)
            <article class="flex flex-col overflow-hidden rounded-xl bg-white p-5 shadow-lg ring-1 ring-black/[0.06] md:p-6">
                <div class="flex gap-4">
                    <x-avatar :user="$student" size="lg" class="shrink-0 ring-2 ring-zinc-100" />
                    <div class="min-w-0 flex-1">
                        <h3 class="text-lg font-bold text-[#2a2320]">{{ $student->name }}</h3>
                        <p class="mt-0.5 truncate text-sm text-gray-700">{{ $student->email }}</p>
                        <p class="mt-3 text-sm font-medium text-[#2a2320]">
                            {{ __('professor.progress') }}: {{ $this->getStudentCourseProgress($student->id) }}%
                        </p>
                        <p class="mt-1 text-sm font-medium text-[#2a2320]">
                            {{ __('professor.assignments') }}: {{ $this->getStudentAssignmentCompletion($student->id) }}%
                        </p>
                    </div>
                </div>
                <flux:button
                    type="button"
                    wire:click="viewStudent({{ $student->id }})"
                    class="mt-5 w-full justify-center !rounded-lg !border-0 !bg-[#f8c34f] !py-3.5 !text-sm !font-bold !uppercase !tracking-wide !text-[#2a2320] shadow-md !transition hover:!bg-[#f0b82e]"
                >
                    {{ __('professor.view_details_cta') }}
                </flux:button>
            </article>
        @empty
            <div class="col-span-full rounded-xl border border-white/15 bg-white/5 px-8 py-16 text-center text-white/80">
                {{ __('professor.no_students_found') }}
            </div>
        @endforelse
    </div>

    @include('livewire.partials.compact-pagination', [
        'paginator' => $this->students,
        'pageName' => $this->students->getPageName(),
        'showTopBorder' => false,
        'metaTextClass' => 'text-white/80',
    ])
</div>
