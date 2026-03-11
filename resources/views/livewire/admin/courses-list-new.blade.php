<div class="space-y-8">
    {{-- Title --}}
    <div>
        <h1 class="text-3xl md:text-4xl font-bold uppercase text-white">{{ __('admin.course_management') }}</h1>
        <p class="text-white/70 mt-2 text-sm md:text-base">{{ __('admin.manage_courses_explanation') }}</p>
    </div>

    {{-- Orange card wrapping everything --}}
    <div class="rounded-2xl bg-[#f0552a] p-6 md:p-10 space-y-6">

        {{-- Action bar --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            {{-- Search --}}
            <div class="relative w-full sm:max-w-md">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>
                <input
                    wire:model.live.debounce.300ms="search"
                    type="text"
                    placeholder="{{ __('admin.search_courses') }}"
                    class="w-full rounded-lg border-0 bg-white py-3 pl-12 pr-4 text-sm text-[#2a2320] placeholder-gray-400 shadow transition-colors focus:outline-none focus:ring-2 focus:ring-[#f8c34f]"
                />
            </div>

            <button
                wire:click="showCreate"
                class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-2.5 text-sm font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:scale-[1.02]"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                {{ __('admin.add_course') }}
            </button>
        </div>

        {{-- Flash Messages --}}
        @if(session()->has('message'))
            <div class="rounded-xl bg-[#f8c34f] p-4">
                <div class="flex items-center gap-3 text-[#2a2320]">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-semibold text-sm">{{ session('message') }}</span>
                </div>
            </div>
        @endif

        {{-- Courses Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @forelse($courses as $course)
                <div class="rounded-xl bg-white shadow hover:shadow-lg transition-all duration-200 overflow-hidden group">
                    {{-- Course Image --}}
                    <div class="relative overflow-hidden">
                        <img src="{{ $course->image_url }}" alt="{{ $course->name }}"
                             class="w-full h-36 object-cover">
                    </div>

                    {{-- Course Content --}}
                    <div class="p-4 space-y-3">
                        <div class="flex justify-between items-start">
                            <h3 class="text-base font-bold text-[#2a2320] leading-tight line-clamp-2 flex-1 mr-2">{{ $course->name }}</h3>
                            <div class="flex space-x-1">
                                <a href="{{ route('admin.course.management', $course) }}"
                                   class="p-1.5 rounded hover:bg-[#f8c34f]/20 transition-colors text-[#f0552a] hover:text-[#d43e20]"
                                   title="{{ __('admin.manage_course') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </a>
                                <button wire:click="showEdit({{ $course->id }})"
                                        class="p-1.5 rounded hover:bg-[#f8c34f]/20 transition-colors text-[#f0552a] hover:text-[#d43e20]"
                                        title="{{ __('admin.edit_course') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <p class="text-gray-500 text-sm leading-relaxed line-clamp-2">{{ $course->description ?: __('admin.no_description_available') }}</p>

                        {{-- Stats --}}
                        <div class="grid grid-cols-3 gap-3 pt-3 border-t border-gray-100">
                            <div class="text-center">
                                <div class="text-base font-bold text-[#2a2320]">{{ $course->professors_count }}</div>
                                <div class="text-xs text-gray-400">{{ __('admin.professors') }}</div>
                            </div>
                            <div class="text-center">
                                <div class="text-base font-bold text-[#2a2320]">{{ $course->students_count }}</div>
                                <div class="text-xs text-gray-400">{{ __('admin.students') }}</div>
                            </div>
                            <div class="text-center">
                                <div class="text-base font-bold text-[#2a2320]">{{ $course->lessons_count }}</div>
                                <div class="text-xs text-gray-400">{{ __('admin.lessons') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-xl bg-white/80 px-5 py-12 text-center">
                    <p class="text-[#2a2320]/60 text-sm">{{ __('admin.no_courses_found') }}</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="flex justify-center">
            {{ $courses->links() }}
        </div>
    </div>

    {{-- Sub-components (modals) --}}
    <livewire:admin.course-user-assignment />
    <livewire:admin.course-modal />
</div>
