<div>
    @if(isset($error))
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 text-red-800">
            <h3 class="text-lg font-medium">{{ __('student.dashboard_error') }}</h3>
            <p class="mt-1">{{ $error }}</p>
        </div>
    @elseif(!isset($courses) || $courses->isEmpty())
        <div class="text-center py-12">
            <p class="text-white/70 text-lg">{{ __('student.no_courses_enrolled_yet') }}</p>
        </div>
    @else
        <div class="space-y-6">
            {{-- Course Card --}}
            @foreach($courses as $course)
                @php
                    $courseProgress = $this->getCourseProgress($course->id);
                    $totalModules = $course->lessons_count ?? 0;
                    $completedModules = round(($courseProgress / 100) * $totalModules);
                @endphp
                
                <a href="{{ route('student.course.view', $course) }}" class="block rounded-lg shadow-xl overflow-hidden border border-[#f0552a] bg-[#f0552a] transition-opacity hover:opacity-95 active:opacity-90 md:hover:opacity-100">
                    {{-- Progress Bar Section (White Background) --}}
                    <div class="bg-white px-8 pt-6 pb-4 border-b-2 border-[#f0552a]">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-[#2a2320] font-semibold text-lg">{{ $courseProgress }}%</span>
                            <span class="text-[#2a2320] font-semibold text-lg">{{ $completedModules }}/{{ $totalModules }} módulos</span>
                        </div>
                        <div class="w-full bg-[#f0552a]/20 rounded-full h-3 border border-[#f0552a]/30">
                            <div class="bg-[#f0552a] h-3 rounded-full transition-all duration-300" style="width: {{ $courseProgress }}%"></div>
                        </div>
                    </div>

                    {{-- Course Info Section (Orange Background) --}}
                    <div class="px-8 py-6">
                        <div class="mb-4">
                            <p class="text-white/90 text-sm uppercase tracking-wide mb-2 font-semibold">curso</p>
                            <h3 class="text-2xl font-bold text-white leading-tight uppercase">
                                {{ $course->name }}
                            </h3>
                        </div>

                        {{-- CTA Button (desktop only) --}}
                        <span class="hidden md:inline-flex items-center rounded-full bg-[#f8c34f] px-6 py-3 text-sm font-semibold uppercase tracking-wide text-[#2a2320] shadow-lg">
                            Vamos lá!
                        </span>
                    </div>
                </a>
            @endforeach

            {{-- Pagination --}}
            @if($courses->hasPages())
                <div class="flex justify-center mt-8">
                    {{ $courses->links() }}
                </div>
            @endif
        </div>
    @endif
</div>