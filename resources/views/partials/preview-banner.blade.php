@php
    $course = $course ?? ($lesson->course ?? null);
@endphp

@if($course)
    <div class="bg-[#f8c34f] border-b border-black/10">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-2 px-4 py-2 sm:flex-row sm:items-center md:px-8">
            <p class="text-xs font-bold uppercase tracking-wide text-[#2a2320]">
                {{ __('admin.preview_mode_banner') }}
            </p>

            <a
                href="{{ route('admin.course.management', $course) }}"
                class="inline-flex items-center rounded-full bg-[#2a2320] px-4 py-1.5 text-xs font-bold uppercase tracking-wide text-white transition-colors hover:bg-black"
            >
                {{ __('admin.back_to_editing') }}
            </a>
        </div>
    </div>
@endif
