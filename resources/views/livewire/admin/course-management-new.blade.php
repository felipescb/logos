<div class="w-full space-y-8">
    @push('head')
        <link rel="canonical" href="{{ route('student.course.view', $course) }}" />
        <meta property="og:url" content="{{ route('student.course.view', $course) }}" />
        <meta property="og:type" content="website" />
        <meta property="og:title" content="{{ $course->name }}" />
        @if($course->description)
            <meta property="og:description" content="{{ $course->description }}" />
        @endif
        @if($course->image_url)
            <meta property="og:image" content="{{ $course->image_url }}" />
        @endif
        <meta property="og:locale" content="{{ app()->getLocale() }}" />
    @endpush

    {{-- Course Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.courses') }}" class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-white/70 hover:bg-white/20 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl md:text-4xl font-bold uppercase text-white">{{ $course->name }}</h1>
                <p class="text-white/70 mt-1 text-sm md:text-base">{{ $course->description ?: __('admin.no_description_available') }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a
                href="{{ route('admin.course.preview', $course) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 rounded-full bg-[#f8c34f] px-4 py-2 text-sm font-bold uppercase text-[#2a2320] transition-colors hover:bg-[#f5b83d]"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                {{ __('admin.preview_course') }}
            </a>
            <span class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-sm font-semibold text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                {{ $course->students()->count() }} {{ __('admin.students') }}
            </span>
            <span class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-sm font-semibold text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                {{ $course->lessons()->count() }} {{ __('admin.lessons') }}
            </span>
            <span class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-sm font-semibold text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                {{ $course->assignments()->count() }} {{ __('admin.assignments') }}
            </span>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session()->has('message'))
        <div class="rounded-xl bg-green-500/20 border border-green-400/30 px-5 py-4 text-green-100 flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-sm font-medium">{{ session('message') }}</span>
        </div>
    @endif

    {{-- Main Content Card --}}
    <div class="rounded-2xl bg-[#f0552a] p-6 md:p-10 space-y-6">

        {{-- Tab Navigation --}}
        <div class="flex flex-wrap gap-2">
            <button wire:click="setActiveTab('overview')" class="rounded-lg px-4 py-2.5 text-sm font-bold uppercase transition-all {{ $activeTab === 'overview' ? 'bg-[#f8c34f] text-[#2a2320] shadow' : 'bg-white text-[#2a2320] hover:bg-[#f8c34f] hover:scale-[1.02]' }}">
                {{ __('admin.overview') }}
            </button>
            <button wire:click="setActiveTab('settings')" class="rounded-lg px-4 py-2.5 text-sm font-bold uppercase transition-all {{ $activeTab === 'settings' ? 'bg-[#f8c34f] text-[#2a2320] shadow' : 'bg-white text-[#2a2320] hover:bg-[#f8c34f] hover:scale-[1.02]' }}">
                {{ __('admin.settings') ?? 'Settings' }}
            </button>
            @if(!$course->isModular())
            <button wire:click="setActiveTab('lessons')" class="rounded-lg px-4 py-2.5 text-sm font-bold uppercase transition-all {{ $activeTab === 'lessons' ? 'bg-[#f8c34f] text-[#2a2320] shadow' : 'bg-white text-[#2a2320] hover:bg-[#f8c34f] hover:scale-[1.02]' }}">
                {{ __('admin.lessons') }}
            </button>
            @else
            <button wire:click="setActiveTab('modules')" class="rounded-lg px-4 py-2.5 text-sm font-bold uppercase transition-all {{ $activeTab === 'modules' ? 'bg-[#f8c34f] text-[#2a2320] shadow' : 'bg-white text-[#2a2320] hover:bg-[#f8c34f] hover:scale-[1.02]' }}">
                {{ __('admin.modules') ?? 'Modules' }}
            </button>
            @endif
            <button wire:click="setActiveTab('assignments')" class="rounded-lg px-4 py-2.5 text-sm font-bold uppercase transition-all {{ $activeTab === 'assignments' ? 'bg-[#f8c34f] text-[#2a2320] shadow' : 'bg-white text-[#2a2320] hover:bg-[#f8c34f] hover:scale-[1.02]' }}">
                {{ __('admin.assignments') }}
            </button>
            @if(!$course->isModular())
            <button wire:click="setActiveTab('materials')" class="rounded-lg px-4 py-2.5 text-sm font-bold uppercase transition-all {{ $activeTab === 'materials' ? 'bg-[#f8c34f] text-[#2a2320] shadow' : 'bg-white text-[#2a2320] hover:bg-[#f8c34f] hover:scale-[1.02]' }}">
                {{ __('admin.course_materials') ?? 'Materiais' }}
            </button>
            @endif
            <button wire:click="setActiveTab('users')" class="rounded-lg px-4 py-2.5 text-sm font-bold uppercase transition-all {{ $activeTab === 'users' ? 'bg-[#f8c34f] text-[#2a2320] shadow' : 'bg-white text-[#2a2320] hover:bg-[#f8c34f] hover:scale-[1.02]' }}">
                {{ __('admin.users') }}
            </button>
            <button wire:click="setActiveTab('announcements')" class="rounded-lg px-4 py-2.5 text-sm font-bold uppercase transition-all {{ $activeTab === 'announcements' ? 'bg-[#f8c34f] text-[#2a2320] shadow' : 'bg-white text-[#2a2320] hover:bg-[#f8c34f] hover:scale-[1.02]' }}">
                {{ __('admin.announcements') }}
            </button>
            <button wire:click="setActiveTab('reports')" class="rounded-lg px-4 py-2.5 text-sm font-bold uppercase transition-all {{ $activeTab === 'reports' ? 'bg-[#f8c34f] text-[#2a2320] shadow' : 'bg-white text-[#2a2320] hover:bg-[#f8c34f] hover:scale-[1.02]' }}">
                {{ __('admin.reports') }}
            </button>
        </div>

        {{-- Tab Content --}}
        <div class="rounded-xl bg-white p-5 md:p-6 shadow">
            @if($activeTab === 'overview')
                @php
                    // Course health KPIs for a quick general overview.
                    $overviewAssignments = $course->assignments;
                    $overviewSubmissions = $overviewAssignments->flatMap->submissions;
                    $studentsCount = (int) $course->students()->count();
                    $assignmentsCount = $overviewAssignments->count();
                    $expectedSubmissions = $studentsCount * $assignmentsCount;
                    $submittedCount = $overviewSubmissions->count();
                    $gradedCount = $overviewSubmissions->whereNotNull('grade')->count();
                    $pendingGradingCount = $overviewSubmissions->whereNull('grade')->count();
                    $submissionRate = $expectedSubmissions > 0 ? round(($submittedCount / $expectedSubmissions) * 100, 1) : 0;
                    $gradingRate = $submittedCount > 0 ? round(($gradedCount / $submittedCount) * 100, 1) : 0;
                    $averageGrade = $overviewSubmissions->whereNotNull('grade')->avg('grade');

                    // 7-day trend (current window vs previous window).
                    $currentWindowStart = now()->subDays(7);
                    $previousWindowStart = now()->subDays(14);

                    $recentSubmissionsCount = $overviewSubmissions->filter(function ($submission) use ($currentWindowStart) {
                        return $submission->submitted_at && $submission->submitted_at->gte($currentWindowStart);
                    })->count();
                    $previousSubmissionsCount = $overviewSubmissions->filter(function ($submission) use ($previousWindowStart, $currentWindowStart) {
                        return $submission->submitted_at
                            && $submission->submitted_at->gte($previousWindowStart)
                            && $submission->submitted_at->lt($currentWindowStart);
                    })->count();

                    $recentGradedCount = $overviewSubmissions->filter(function ($submission) use ($currentWindowStart) {
                        return $submission->graded_at && $submission->graded_at->gte($currentWindowStart);
                    })->count();
                    $previousGradedCount = $overviewSubmissions->filter(function ($submission) use ($previousWindowStart, $currentWindowStart) {
                        return $submission->graded_at
                            && $submission->graded_at->gte($previousWindowStart)
                            && $submission->graded_at->lt($currentWindowStart);
                    })->count();

                    $submissionsTrendDelta = $recentSubmissionsCount - $previousSubmissionsCount;
                    $gradingTrendDelta = $recentGradedCount - $previousGradedCount;
                @endphp
                {{-- Overview Tab --}}
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-center p-5 bg-[#f8c34f]/15 rounded-xl border border-[#f8c34f]/30">
                            <div class="text-3xl font-bold text-[#f0552a]">{{ $course->students()->count() }}</div>
                            <div class="text-sm font-medium text-[#2a2320] mt-1">{{ __('admin.total_students') }}</div>
                        </div>
                        <div class="text-center p-5 bg-[#f8c34f]/15 rounded-xl border border-[#f8c34f]/30">
                            <div class="text-3xl font-bold text-[#f0552a]">{{ $course->lessons()->count() }}</div>
                            <div class="text-sm font-medium text-[#2a2320] mt-1">{{ __('admin.total_lessons') }}</div>
                        </div>
                        <div class="text-center p-5 bg-[#f8c34f]/15 rounded-xl border border-[#f8c34f]/30">
                            <div class="text-3xl font-bold text-[#f0552a]">{{ $course->assignments()->count() }}</div>
                            <div class="text-sm font-medium text-[#2a2320] mt-1">{{ __('admin.total_assignments') }}</div>
                        </div>
                    </div>

                    <div class="rounded-lg bg-[#f8c34f] px-8 py-10">
                        <h3 class="text-base font-semibold text-[#2a2320] md:text-lg">
                            {{ __('professor.course_analytics') ?? 'Visão geral do progresso do curso' }}
                        </h3>
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                            <div class="rounded-lg border border-blue-100 bg-blue-50 p-4">
                                <div class="text-xs font-semibold uppercase tracking-wide text-blue-700">Taxa de envios</div>
                                <div class="mt-1 text-2xl font-bold text-blue-900">{{ $submissionRate }}%</div>
                                <div class="mt-1 text-xs text-blue-700">{{ $submittedCount }}/{{ $expectedSubmissions }} envios esperados</div>
                            </div>
                            <div class="rounded-lg border border-green-100 bg-green-50 p-4">
                                <div class="text-xs font-semibold uppercase tracking-wide text-green-700">Taxa de correção</div>
                                <div class="mt-1 text-2xl font-bold text-green-900">{{ $gradingRate }}%</div>
                                <div class="mt-1 text-xs text-green-700">{{ $gradedCount }}/{{ $submittedCount }} envios corrigidos</div>
                            </div>
                            <div class="rounded-lg border border-amber-100 bg-amber-50 p-4">
                                <div class="text-xs font-semibold uppercase tracking-wide text-amber-700">Pendentes de correção</div>
                                <div class="mt-1 text-2xl font-bold text-amber-900">{{ $pendingGradingCount }}</div>
                                <div class="mt-1 text-xs text-amber-700">Submissões aguardando nota</div>
                            </div>
                            <div class="rounded-lg border border-purple-100 bg-purple-50 p-4">
                                <div class="text-xs font-semibold uppercase tracking-wide text-purple-700">Média geral</div>
                                <div class="mt-1 text-2xl font-bold text-purple-900">{{ $averageGrade !== null ? number_format($averageGrade, 1) : '--' }}</div>
                                <div class="mt-1 text-xs text-purple-700">Notas já atribuídas</div>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="rounded-lg border border-gray-200 bg-white p-4">
                                <div class="text-xs font-semibold uppercase tracking-wide text-gray-600">Envios nos &uacute;ltimos 7 dias</div>
                                <div class="mt-1 flex items-end gap-3">
                                    <div class="text-2xl font-bold text-gray-900">{{ $recentSubmissionsCount }}</div>
                                    <div class="text-sm font-semibold {{ $submissionsTrendDelta >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $submissionsTrendDelta >= 0 ? '+' : '' }}{{ $submissionsTrendDelta }}
                                    </div>
                                </div>
                                <div class="mt-1 text-xs text-gray-500">Comparado aos 7 dias anteriores ({{ $previousSubmissionsCount }})</div>
                            </div>

                            <div class="rounded-lg border border-gray-200 bg-white p-4">
                                <div class="text-xs font-semibold uppercase tracking-wide text-gray-600">Corre&ccedil;&otilde;es nos &uacute;ltimos 7 dias</div>
                                <div class="mt-1 flex items-end gap-3">
                                    <div class="text-2xl font-bold text-gray-900">{{ $recentGradedCount }}</div>
                                    <div class="text-sm font-semibold {{ $gradingTrendDelta >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $gradingTrendDelta >= 0 ? '+' : '' }}{{ $gradingTrendDelta }}
                                    </div>
                                </div>
                                <div class="mt-1 text-xs text-gray-500">Comparado aos 7 dias anteriores ({{ $previousGradedCount }})</div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gray-50 p-5 rounded-xl">
                            <h4 class="font-bold text-[#2a2320] mb-3">{{ __('admin.recent_lessons') }}</h4>
                            @if($course->lessons->count() > 0)
                                <div class="space-y-2">
                                    @foreach($course->lessons->take(5) as $lesson)
                                        <div class="text-sm text-gray-600 bg-white rounded-lg px-3 py-2">{{ $lesson->title }}</div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">{{ __('admin.no_lessons_yet') }}</p>
                            @endif
                        </div>

                        <div class="bg-gray-50 p-5 rounded-xl">
                            <h4 class="font-bold text-[#2a2320] mb-3">{{ __('admin.recent_assignments') }}</h4>
                            @if($course->assignments->count() > 0)
                                <div class="space-y-2">
                                    @foreach($course->assignments->take(5) as $assignment)
                                        <div class="text-sm text-gray-600 bg-white rounded-lg px-3 py-2">{{ $assignment->title }}</div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">{{ __('admin.no_assignments_yet') }}</p>
                            @endif
                        </div>
                    </div>

                </div>

            @elseif($activeTab === 'settings')
                {{-- Settings Tab --}}
                <div class="space-y-6 max-w-3xl">
                    <div>
                        <label for="course_name" class="block text-sm font-bold text-[#2a2320] mb-2">{{ __('admin.course_name') }}</label>
                        <input wire:model="courseName" id="course_name" type="text" class="w-full px-4 py-3 border border-gray-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#f8c34f] focus:border-[#f8c34f] text-[#2a2320]" />
                        @error('courseName') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="course_description" class="block text-sm font-bold text-[#2a2320] mb-2">{{ __('admin.description') }}</label>
                        <textarea wire:model="courseDescription" id="course_description" rows="4" class="w-full px-4 py-3 border border-gray-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#f8c34f] focus:border-[#f8c34f] text-[#2a2320]"></textarea>
                        @error('courseDescription') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="course_image" class="block text-sm font-bold text-[#2a2320] mb-2">{{ __('admin.course_image') ?? 'Course Image' }}</label>
                        <input wire:model="courseImage" id="course_image" type="file" accept="image/*" class="w-full px-4 py-3 border border-gray-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#f8c34f] focus:border-[#f8c34f] text-[#2a2320]" />
                        @error('courseImage') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        @if($course->image_url)
                            <div class="mt-3">
                                <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="w-40 h-28 object-cover rounded-lg border" />
                            </div>
                        @endif
                    </div>

                    @if($course->isModular())
                        <div>
                            <label for="course_core_professor_id" class="block text-sm font-bold text-[#2a2320] mb-2">
                                {{ __('admin.core_professor_label') }}
                            </label>
                            <select wire:model="courseCoreProfessorId" id="course_core_professor_id" class="w-full px-4 py-3 border border-gray-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-[#f8c34f] focus:border-[#f8c34f] text-[#2a2320]">
                                <option value="">{{ __('admin.no_core_professor') }}</option>
                                @foreach($courseProfessorOptions as $professorOption)
                                    <option value="{{ $professorOption->id }}">{{ $professorOption->name }}</option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-xs text-gray-500">{{ __('admin.core_professor_help') }}</p>
                            @error('courseCoreProfessorId') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <div class="flex justify-end">
                        <button wire:click="saveCourseSettings" class="rounded-lg bg-[#f0552a] px-6 py-3 text-sm font-bold uppercase text-white shadow transition-all hover:bg-[#d43e20] hover:scale-[1.02]">
                            {{ __('admin.save_changes') ?? 'Save Changes' }}
                        </button>
                    </div>

                    <div class="border-t border-gray-200 pt-6 mt-8">
                        <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                    </svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <h3 class="text-sm font-bold text-red-800">{{ __('admin.danger_zone') }}</h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <p>{{ __('admin.delete_course_warning') }}</p>
                                    </div>
                                    <div class="mt-4">
                                        <button
                                            wire:click="deleteCourse({{ $course->id }})"
                                            onclick="return confirm('{{ __('admin.delete_course_confirmation') }}')"
                                            class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-lg text-white bg-red-600 hover:bg-red-700 transition-colors"
                                        >
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            {{ __('admin.delete_course') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @elseif($activeTab === 'lessons')
                {{-- Lessons Tab --}}
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-bold text-[#2a2320]">{{ __('admin.course_lessons') }}</h3>
                        <button wire:click="showCreateLesson" class="inline-flex items-center gap-2 rounded-lg bg-[#f0552a] px-4 py-2.5 text-sm font-bold uppercase text-white shadow transition-all hover:bg-[#d43e20] hover:scale-[1.02]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ __('admin.add_lesson') }}
                        </button>
                    </div>

                    @if($course->lessons->count() > 0)
                        <div class="space-y-4">
                            @if($course->isModular())
                                @foreach($course->modules->sortBy('order') as $module)
                                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="font-bold text-[#2a2320]">{{ $module->title }}</div>
                                            <span class="text-xs font-medium bg-[#f8c34f]/30 text-[#2a2320] px-2 py-1 rounded-full">Module {{ $module->order }}</span>
                                        </div>
                                        <ul class="space-y-2" id="module-lessons-{{ $module->id }}">
                                            @foreach($module->lessons->sortBy('order') as $lesson)
                                                <li class="bg-white p-3 rounded-lg border border-gray-100" draggable="true"
                                                    ondragstart="event.dataTransfer.setData('text/plain', '{{ $lesson->id }}');"
                                                    ondragover="event.preventDefault();"
                                                    ondrop="(function(e){ e.preventDefault(); const draggedId = e.dataTransfer.getData('text/plain'); const ids=[...e.currentTarget.parentElement.querySelectorAll('li')].map(li=>li.getAttribute('data-id')); const idx=ids.indexOf(draggedId); if(idx>-1){ ids.splice(idx,1);} const targetId=e.currentTarget.getAttribute('data-id'); const targetIdx=ids.indexOf(targetId); ids.splice(targetIdx,0,draggedId); Livewire.dispatch('callComponentMethod', {component: 'admin.course-management', method: 'reorderModuleLessons', params: [{{ $module->id }}, ids]}); })(event)"
                                                    data-id="{{ $lesson->id }}">
                                                    <div class="flex justify-between items-start">
                                                        <div class="flex-1">
                                                            <h4 class="font-medium text-[#2a2320]">{{ $lesson->title }}</h4>
                                                            <p class="text-sm text-gray-500 mt-1">{{ Str::limit($lesson->content, 100) }}</p>
                                                        </div>
                                                        <div class="flex space-x-2 ml-4">
                                                            @include('livewire.admin.partials.lesson-preview-link', ['lesson' => $lesson])
                                                            <button wire:click="showEditLesson({{ $lesson->id }})" class="text-[#f0552a] hover:text-[#d43e20] cursor-pointer">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                            </button>
                                                            <button wire:click="deleteLesson({{ $lesson->id }})" class="text-red-500 hover:text-red-700 cursor-pointer" onclick="return confirm('{{ __('admin.delete_confirmation_lesson') }}')">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            @else
                                @foreach($course->lessons->sortBy('order') as $lesson)
                                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100" draggable="true"
                                         ondragstart="event.dataTransfer.setData('text/plain', '{{ $lesson->id }}');"
                                         ondragover="event.preventDefault();"
                                         ondrop="(function(e){ e.preventDefault(); const draggedId = e.dataTransfer.getData('text/plain'); const ids=[...e.currentTarget.parentElement.querySelectorAll('[draggable]')].map(el=>el.getAttribute('data-id')); const idx=ids.indexOf(draggedId); if(idx>-1){ ids.splice(idx,1);} const targetId=e.currentTarget.getAttribute('data-id'); const targetIdx=ids.indexOf(targetId); ids.splice(targetIdx,0,draggedId); Livewire.dispatch('callComponentMethod', {component: 'admin.course-management', method: 'reorderLessons', params: [ids]}); })(event)"
                                         data-id="{{ $lesson->id }}">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <h4 class="font-medium text-[#2a2320]">{{ $lesson->title }}</h4>
                                                <p class="text-sm text-gray-500 mt-1">{{ Str::limit($lesson->content, 100) }}</p>
                                                @if($lesson->duration_minutes)
                                                    <p class="text-xs text-gray-400 mt-1">{{ __('admin.duration') }}: {{ $lesson->duration_minutes }} {{ __('admin.minutes') }}</p>
                                                @endif
                                            </div>
                                            <div class="flex space-x-2 ml-4">
                                                @include('livewire.admin.partials.lesson-preview-link', ['lesson' => $lesson])
                                                <button wire:click="showEditLesson({{ $lesson->id }})" class="text-[#f0552a] hover:text-[#d43e20] cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </button>
                                                <button wire:click="deleteLesson({{ $lesson->id }})" class="text-red-500 hover:text-red-700 cursor-pointer" onclick="return confirm('{{ __('admin.delete_confirmation_lesson') }}')">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <p>{{ __('admin.no_lessons_created_yet') }}</p>
                            <button wire:click="showCreateLesson" class="mt-3 text-[#f0552a] hover:text-[#d43e20] font-bold">{{ __('admin.create_first_lesson') }}</button>
                        </div>
                    @endif
                </div>

            @elseif($activeTab === 'modules' && $course->isModular())
                {{-- Modules Tab --}}
                <div class="space-y-6">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-[#2a2320]">{{ __('admin.course_modules') ?? 'Course Modules' }}</h3>
                            <div class="flex items-center gap-4 mt-2 text-sm text-gray-500">
                                <span>{{ $course->modules->count() }} {{ __('admin.modules') ?? 'Modules' }}</span>
                                <span>{{ $course->lessons->count() }} {{ __('admin.lessons') }}</span>
                                <span>{{ $course->assignments->count() }} {{ __('admin.assignments') }}</span>
                            </div>
                        </div>
                        <button wire:click="showCreateModule" class="inline-flex items-center gap-2 rounded-lg bg-[#f0552a] px-4 py-2.5 text-sm font-bold uppercase text-white shadow transition-all hover:bg-[#d43e20] hover:scale-[1.02]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ __('admin.add_module') ?? 'Add Module' }}
                        </button>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-5">
                        @forelse($course->modules->sortBy('order') as $module)
                        <div class="bg-gray-50 rounded-xl border border-gray-100 hover:shadow-md transition-shadow overflow-hidden group">
                            @if($module->image_url)
                                <div class="h-52 bg-gray-100 overflow-hidden">
                                    <img src="{{ $module->image_url }}" alt="{{ $module->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                            @endif

                            <div class="p-4 border-b border-gray-100">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            <h4 class="font-bold text-[#2a2320]">{{ $module->title }}</h4>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-[#f8c34f]/30 text-[#2a2320]">#{{ $module->order }}</span>
                                        </div>
                                        @if($module->primaryProfessor)
                                            <div class="flex items-center gap-1 mb-2">
                                                <svg class="w-4 h-4 text-[#f0552a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                <span class="text-xs text-[#f0552a] font-medium">{{ $module->primaryProfessor->name }}</span>
                                            </div>
                                        @endif
                                        @if($module->description)
                                            <p class="text-sm text-gray-500 line-clamp-2">{{ $module->description }}</p>
                                        @endif
                                    </div>
                                    <div class="flex flex-col gap-1 ml-4">
                                        <button wire:click="showCreateLessonForModule({{ $module->id }})" class="px-3 py-1.5 text-xs bg-[#f0552a] hover:bg-[#d43e20] text-white rounded-lg flex items-center gap-1 font-bold transition-colors">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                            {{ __('admin.add_lesson') }}
                                        </button>
                                        <button wire:click="showModuleMaterials({{ $module->id }})" class="px-3 py-1.5 text-xs bg-[#f8c34f] hover:bg-[#e5b23e] text-[#2a2320] rounded-lg flex items-center gap-1 font-bold transition-colors">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 008.486 8.486L20.5 13"></path></svg>
                                            {{ __('admin.materials') ?? 'Materiais' }}
                                            @if($module->materials->count() > 0)
                                                <span class="bg-[#2a2320]/10 px-1 rounded text-[10px]">{{ $module->materials->count() }}</span>
                                            @endif
                                        </button>
                                        <div class="flex gap-1">
                                            <button wire:click="showEditModule({{ $module->id }})" class="text-[#f0552a] hover:text-[#d43e20] cursor-pointer" title="{{ __('admin.edit') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </button>
                                            <button
                                                wire:click="deleteModule({{ $module->id }})"
                                                wire:confirm="{{ __('admin.delete_confirmation_module') ?? 'Are you sure you want to delete this module?' }}"
                                                class="text-red-500 hover:text-red-700 cursor-pointer"
                                                title="{{ __('admin.delete') }}"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path></svg>
                                        <span class="text-sm font-medium text-gray-600">{{ __('admin.lessons') }}</span>
                                        @if($module->lessons->isNotEmpty())
                                            <span class="text-xs font-bold bg-[#f8c34f]/30 text-[#2a2320] px-2 py-0.5 rounded-full">{{ $module->lessons->count() }}</span>
                                        @endif
                                    </div>
                                </div>

                                @if($module->lessons->isNotEmpty())
                                    <div class="space-y-1 max-h-64 overflow-y-auto">
                                        @foreach($module->lessons->sortBy('order') as $lesson)
                                            <div class="bg-white p-2 rounded-lg border border-gray-100">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex-1">
                                                        <div class="font-medium text-[#2a2320] text-xs">{{ $lesson->title }}</div>
                                                    </div>
                                                    <div class="flex items-center gap-1 ml-2">
                                                        @include('livewire.admin.partials.lesson-preview-link', ['lesson' => $lesson])
                                                        <button wire:click="showEditLesson({{ $lesson->id }})" class="text-[#f0552a] hover:text-[#d43e20] cursor-pointer" title="{{ __('admin.edit') }}">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                        </button>
                                                        <button wire:click="deleteLesson({{ $lesson->id }})" class="text-red-500 hover:text-red-700 cursor-pointer" title="{{ __('admin.delete') }}" onclick="return confirm('{{ __('admin.delete_confirmation_lesson') }}')">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-4 text-gray-400">
                                        <p class="text-sm">{{ __('admin.no_lessons_created_yet') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @empty
                            <div class="col-span-full text-center py-12 text-gray-400">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                                </svg>
                                <h3 class="text-lg font-bold text-[#2a2320] mb-2">{{ __('admin.no_modules_created_yet') ?? 'No modules created yet.' }}</h3>
                                <p class="text-gray-500 mb-4">{{ __('admin.create_your_first_module') ?? 'Start by creating your first course module.' }}</p>
                                <button wire:click="showCreateModule" class="inline-flex items-center gap-2 rounded-lg bg-[#f0552a] px-4 py-2.5 text-sm font-bold uppercase text-white shadow transition-all hover:bg-[#d43e20]">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    {{ __('admin.create_first_module') ?? 'Create first module' }}
                                </button>
                            </div>
                        @endforelse
                    </div>
                </div>

            @elseif($activeTab === 'assignments')
                {{-- Assignments Tab --}}
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-bold text-[#2a2320]">{{ __('admin.course_assignments') }}</h3>
                        <button wire:click="showCreateAssignment" class="inline-flex items-center gap-2 rounded-lg bg-[#f0552a] px-4 py-2.5 text-sm font-bold uppercase text-white shadow transition-all hover:bg-[#d43e20] hover:scale-[1.02]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ __('admin.add_assignment') }}
                        </button>
                    </div>

                    @if($course->assignments->count() > 0)
                        <div class="space-y-3">
                            @foreach($course->assignments as $assignment)
                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 hover:shadow-sm transition-shadow">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <h4 class="font-bold text-[#2a2320]">{{ $assignment->title }}</h4>
                                            <p class="text-sm text-gray-500 mt-1">{{ Str::limit($assignment->description, 100) }}</p>
                                            @php
                                                $assignmentCreator = $assignment->responsible_teacher ?? $assignment->responsibleTeacher;
                                            @endphp
                                            <div class="mt-2 inline-flex items-center gap-3 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2">
                                                @if($assignmentCreator)
                                                    <x-avatar :user="$assignmentCreator" size="md" class="shrink-0 ring-2 ring-indigo-200" />
                                                    <div class="min-w-0">
                                                        <div class="text-[11px] font-semibold uppercase tracking-wide text-indigo-700">{{ __('admin.by') }}</div>
                                                        <div class="truncate text-sm font-semibold text-indigo-900">{{ $assignmentCreator->name }}</div>
                                                    </div>
                                                @else
                                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-200 text-indigo-700">
                                                        <flux:icon name="user" class="h-5 w-5" />
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="text-[11px] font-semibold uppercase tracking-wide text-indigo-700">{{ __('admin.by') }}</div>
                                                        <div class="truncate text-sm font-semibold text-indigo-900">{{ __('admin.unknown_user') }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex items-center mt-2 space-x-4 text-xs text-gray-400">
                                                @if($assignment->due_date)
                                                    <span class="inline-flex items-center gap-1 bg-[#f8c34f]/20 text-[#2a2320] px-2 py-0.5 rounded-full font-medium">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                        {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}
                                                    </span>
                                                @endif
                                                <span class="font-medium">{{ __('admin.max_grade') }}: {{ $assignment->max_grade }}</span>
                                            </div>
                                        </div>
                                        <div class="flex space-x-2 ml-4">
                                            <button wire:click="showAssignmentFiles({{ $assignment->id }})" class="text-[#f8c34f] hover:text-[#e5b23e] cursor-pointer" title="{{ __('admin.manage_files') }}">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a2 2 0 11-2.828-2.828l6.586-6.586A6 6 0 0121.172 7z"></path></svg>
                                            </button>
                                            <button wire:click="showEditAssignment({{ $assignment->id }})" class="text-[#f0552a] hover:text-[#d43e20] cursor-pointer">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </button>
                                            <button wire:click="deleteAssignment({{ $assignment->id }})" class="text-red-500 hover:text-red-700 cursor-pointer" onclick="return confirm('{{ __('admin.delete_confirmation_assignment') }}')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <p>{{ __('admin.no_assignments_created_yet') }}</p>
                            <button wire:click="showCreateAssignment" class="mt-3 text-[#f0552a] hover:text-[#d43e20] font-bold">{{ __('admin.create_first_assignment') }}</button>
                        </div>
                    @endif
                </div>

            @elseif($activeTab === 'materials' && !$course->isModular())
                {{-- Materials Tab --}}
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-[#2a2320]">{{ __('admin.course_materials') ?? 'Materiais do Curso' }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ __('admin.course_materials_description') ?? 'Ficheiros disponíveis para os alunos do curso.' }}</p>
                        </div>
                        <button wire:click="showCourseMaterials" class="inline-flex items-center gap-2 rounded-lg bg-[#f8c34f] px-4 py-2.5 text-sm font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#e5b23e] hover:scale-[1.02]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 008.486 8.486L20.5 13"></path></svg>
                            {{ __('admin.manage_materials') ?? 'Gerenciar Materiais' }}
                        </button>
                    </div>

                    @if($course->materials->count() > 0)
                        <div class="space-y-2">
                            @foreach($course->materials as $material)
                                <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 border border-gray-100 hover:shadow-sm transition-shadow">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-shrink-0">
                                            @if($material->isImage())
                                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100">
                                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @elseif($material->isPdf())
                                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-100">
                                                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                </div>
                                            @else
                                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100">
                                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-bold text-[#2a2320] truncate">{{ $material->original_filename }}</p>
                                            <p class="text-xs text-gray-400">{{ $material->formatted_file_size }} &bull; {{ $material->created_at->locale('pt_BR')->translatedFormat('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                    <a href="{{ $material->file_url }}" target="_blank" class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#f0552a] text-white hover:bg-[#d43e20] transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 008.486 8.486L20.5 13"></path></svg>
                            <p>{{ __('admin.no_materials_yet') ?? 'Nenhum material adicionado ainda.' }}</p>
                            <button wire:click="showCourseMaterials" class="mt-3 text-[#f0552a] hover:text-[#d43e20] font-bold">{{ __('admin.add_first_material') ?? 'Adicionar primeiro material' }}</button>
                        </div>
                    @endif
                </div>

            @elseif($activeTab === 'users')
                {{-- Users Tab --}}
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-bold text-[#2a2320]">{{ __('admin.course_users') }}</h3>
                        <button wire:click="$dispatch('showUserAssignmentModal', { courseId: {{ $course->id }} })" class="inline-flex items-center gap-2 rounded-lg bg-[#f0552a] px-4 py-2.5 text-sm font-bold uppercase text-white shadow transition-all hover:bg-[#d43e20] hover:scale-[1.02]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path></svg>
                            {{ __('admin.manage_users') }}
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 p-5 rounded-xl border border-gray-100">
                            <h4 class="font-bold text-[#2a2320] mb-3">{{ __('admin.professors') }} ({{ $professors->total() }})</h4>
                            @if($professors->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                                        <thead>
                                            <tr>
                                                <th class="px-3 py-2 text-left font-bold text-[#2a2320] text-xs uppercase">{{ __('admin.professors') }}</th>
                                                <th class="px-3 py-2 text-left font-bold text-[#2a2320] text-xs uppercase">{{ __('admin.email') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach($professors as $professor)
                                                <tr class="hover:bg-white transition-colors">
                                                    <td class="px-3 py-2">
                                                        <a href="{{ route('admin.user.profile', $professor) }}" class="text-[#f0552a] hover:text-[#d43e20] font-medium hover:underline">{{ $professor->name }}</a>
                                                    </td>
                                                    <td class="px-3 py-2 text-gray-500">{{ $professor->email }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @include('livewire.admin.partials.course-users-pagination', [
                                    'paginator' => $professors,
                                    'pageName' => 'professorsPage',
                                ])
                            @else
                                <p class="text-sm text-gray-400">{{ __('admin.no_professors_assigned') }}</p>
                            @endif
                        </div>

                        <div class="bg-gray-50 p-5 rounded-xl border border-gray-100">
                            <h4 class="font-bold text-[#2a2320] mb-3">{{ __('admin.students') }} ({{ $students->total() }})</h4>
                            @if($students->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                                        <thead>
                                            <tr>
                                                <th class="px-3 py-2 text-left font-bold text-[#2a2320] text-xs uppercase">{{ __('admin.student') }}</th>
                                                <th class="px-3 py-2 text-left font-bold text-[#2a2320] text-xs uppercase">{{ __('admin.email') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach($students as $student)
                                                <tr class="hover:bg-white transition-colors">
                                                    <td class="px-3 py-2">
                                                        <a href="{{ route('admin.user.profile', $student) }}" class="text-[#f0552a] hover:text-[#d43e20] font-medium hover:underline">{{ $student->name }}</a>
                                                    </td>
                                                    <td class="px-3 py-2 text-gray-500">{{ $student->email }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @include('livewire.admin.partials.course-users-pagination', [
                                    'paginator' => $students,
                                    'pageName' => 'studentsPage',
                                ])
                            @else
                                <p class="text-sm text-gray-400">{{ __('admin.no_students_enrolled') }}</p>
                            @endif
                        </div>

                        <div class="bg-gray-50 p-5 rounded-xl border border-gray-100">
                            <h4 class="font-bold text-[#2a2320] mb-3">{{ __('admin.tutors') }} ({{ $tutors->total() }})</h4>
                            @if($tutors->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                                        <thead>
                                            <tr>
                                                <th class="px-3 py-2 text-left font-bold text-[#2a2320] text-xs uppercase">{{ __('admin.tutors') }}</th>
                                                <th class="px-3 py-2 text-left font-bold text-[#2a2320] text-xs uppercase">{{ __('admin.email') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach($tutors as $tutor)
                                                <tr class="hover:bg-white transition-colors">
                                                    <td class="px-3 py-2">
                                                        <a href="{{ route('admin.user.profile', $tutor) }}" class="text-[#f0552a] hover:text-[#d43e20] font-medium hover:underline">{{ $tutor->name }}</a>
                                                    </td>
                                                    <td class="px-3 py-2 text-gray-500">{{ $tutor->email }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @include('livewire.admin.partials.course-users-pagination', [
                                    'paginator' => $tutors,
                                    'pageName' => 'tutorsPage',
                                ])
                            @else
                                <p class="text-sm text-gray-400">{{ __('admin.no_tutors_assigned') }}</p>
                            @endif
                        </div>
                    </div>
                </div>

            @endif

            @if($activeTab === 'announcements')
                <livewire:admin.announcement-management :course="$course" />

            @elseif($activeTab === 'reports')
                {{-- Reports Tab --}}
                <div class="space-y-6">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-[#2a2320]">{{ __('admin.course_reports') }}</h3>
                            <p class="text-sm text-gray-500">{{ __('admin.reports_description') }}</p>
                        </div>
                        <div class="flex gap-3">
                            <button wire:click="exportStudentData" class="inline-flex items-center gap-2 rounded-lg bg-[#f0552a] px-4 py-2.5 text-sm font-bold uppercase text-white shadow transition-all hover:bg-[#d43e20] hover:scale-[1.02]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                {{ __('admin.export_student_data') }}
                            </button>
                            <button wire:click="exportCompleteStudentData" class="inline-flex items-center gap-2 rounded-lg bg-white border-2 border-[#f0552a] px-4 py-2.5 text-sm font-bold uppercase text-[#f0552a] shadow transition-all hover:bg-[#f0552a] hover:text-white hover:scale-[1.02]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                {{ __('admin.export_complete_data') ?? __('professor.export_complete_data') ?? 'Export Complete Data' }}
                            </button>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-xl border border-gray-100 overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-200">
                            <h3 class="text-base font-bold text-[#2a2320]">{{ __('admin.student_grades_overview') }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('admin.student_grades_description') }}</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-5 py-3 text-left text-xs font-bold text-[#2a2320] uppercase tracking-wider">{{ __('admin.student') }}</th>
                                        <th class="px-5 py-3 text-left text-xs font-bold text-[#2a2320] uppercase tracking-wider">{{ __('admin.email') }}</th>
                                        <th class="px-5 py-3 text-left text-xs font-bold text-[#2a2320] uppercase tracking-wider">{{ __('admin.enrolled_date') }}</th>
                                        <th class="px-5 py-3 text-left text-xs font-bold text-[#2a2320] uppercase tracking-wider">{{ __('admin.lessons_completed') }}</th>
                                        <th class="px-5 py-3 text-left text-xs font-bold text-[#2a2320] uppercase tracking-wider">{{ __('admin.assignments_submitted') }}</th>
                                        <th class="px-5 py-3 text-left text-xs font-bold text-[#2a2320] uppercase tracking-wider">{{ __('admin.average_grade') }}</th>
                                        <th class="px-5 py-3 text-left text-xs font-bold text-[#2a2320] uppercase tracking-wider">{{ __('admin.progress') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @forelse($course->students as $student)
                                        @php
                                            $enrollment = $student->pivot;
                                            $lessonsCompleted = $student->lessonProgress()
                                                ->whereHas('lesson', function($q) use ($course) {
                                                    $q->where('course_id', $course->id);
                                                })
                                                ->where('is_completed', true)
                                                ->count();
                                            $totalLessons = $course->lessons()->count();
                                            $assignmentsSubmitted = $student->submissions()
                                                ->whereHas('assignment', function($q) use ($course) {
                                                    $q->where('course_id', $course->id);
                                                })
                                                ->count();
                                            $totalAssignments = $course->assignments()->count();
                                            $averageGrade = $student->submissions()
                                                ->whereHas('assignment', function($q) use ($course) {
                                                    $q->where('course_id', $course->id);
                                                })
                                                ->whereNotNull('grade')
                                                ->avg('grade');
                                            $progress = $totalLessons > 0 ? round(($lessonsCompleted / $totalLessons) * 100) : 0;
                                        @endphp
                                        <tr class="hover:bg-gray-50/50 transition-colors">
                                            <td class="px-5 py-4 whitespace-nowrap">
                                                <a href="{{ route('professor.course.student.detail', ['course' => $course, 'student' => $student]) }}" class="flex items-center group">
                                                    <div class="flex-shrink-0 h-10 w-10">
                                                        <img class="h-10 w-10 rounded-full object-cover" src="{{ $student->avatar_url }}" alt="{{ $student->name }}">
                                                    </div>
                                                    <div class="ml-3">
                                                        <div class="text-sm font-bold text-[#2a2320] group-hover:text-[#f0552a]">{{ $student->name }}</div>
                                                        <div class="text-xs text-[#f0552a] group-hover:underline">{{ __('professor.view_course_profile') }}</div>
                                                    </div>
                                                </a>
                                            </td>
                                            <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->email }}</td>
                                            <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $enrollment->created_at->locale('pt_BR')->translatedFormat('d/m/Y') }}
                                            </td>
                                            <td class="px-5 py-4 whitespace-nowrap text-sm">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $lessonsCompleted === $totalLessons && $totalLessons > 0 ? 'bg-green-100 text-green-800' : 'bg-[#f8c34f]/30 text-[#2a2320]' }}">
                                                    {{ $lessonsCompleted }}/{{ $totalLessons }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-4 whitespace-nowrap text-sm">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $assignmentsSubmitted === $totalAssignments && $totalAssignments > 0 ? 'bg-green-100 text-green-800' : 'bg-[#f8c34f]/30 text-[#2a2320]' }}">
                                                    {{ $assignmentsSubmitted }}/{{ $totalAssignments }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-4 whitespace-nowrap text-sm">
                                                @if($averageGrade !== null)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $averageGrade >= 7 ? 'bg-green-100 text-green-800' : ($averageGrade >= 5 ? 'bg-[#f8c34f]/30 text-[#2a2320]' : 'bg-red-100 text-red-800') }}">
                                                        {{ number_format($averageGrade, 1) }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-400 text-xs">{{ __('admin.no_grades') }}</span>
                                                @endif
                                            </td>
                                            <td class="px-5 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                                        <div class="bg-[#f0552a] h-2 rounded-full" style="width: {{ $progress }}%"></div>
                                                    </div>
                                                    <span class="text-sm font-medium text-[#2a2320]">{{ $progress }}%</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-5 py-8 text-center text-sm text-gray-400">{{ __('admin.no_students_enrolled') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-gray-50 rounded-xl border border-gray-100 p-5">
                            <div class="flex items-center">
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#f8c34f]">
                                    <svg class="h-5 w-5 text-[#2a2320]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path></svg>
                                </div>
                                <div class="ml-4">
                                    <dt class="text-xs font-bold text-gray-500 uppercase">{{ __('admin.total_students') }}</dt>
                                    <dd class="text-xl font-bold text-[#2a2320]">{{ $course->students()->count() }}</dd>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl border border-gray-100 p-5">
                            <div class="flex items-center">
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#f8c34f]">
                                    <svg class="h-5 w-5 text-[#2a2320]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div class="ml-4">
                                    <dt class="text-xs font-bold text-gray-500 uppercase">{{ __('admin.completed_lessons') }}</dt>
                                    <dd class="text-xl font-bold text-[#2a2320]">
                                        {{ $course->students()->withCount(['lessonProgress' => function($q) use ($course) {
                                            $q->whereHas('lesson', function($q2) use ($course) {
                                                $q2->where('course_id', $course->id);
                                            })->where('is_completed', true);
                                        }])->get()->sum('lesson_progress_count') }}
                                    </dd>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl border border-gray-100 p-5">
                            <div class="flex items-center">
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#f8c34f]">
                                    <svg class="h-5 w-5 text-[#2a2320]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                </div>
                                <div class="ml-4">
                                    <dt class="text-xs font-bold text-gray-500 uppercase">{{ __('admin.submitted_assignments') }}</dt>
                                    <dd class="text-xl font-bold text-[#2a2320]">
                                        {{ $course->students()->withCount(['submissions' => function($q) use ($course) {
                                            $q->whereHas('assignment', function($q2) use ($course) {
                                                $q2->where('course_id', $course->id);
                                            });
                                        }])->get()->sum('submissions_count') }}
                                    </dd>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl border border-gray-100 p-5">
                            <div class="flex items-center">
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#f8c34f]">
                                    <svg class="h-5 w-5 text-[#2a2320]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                                </div>
                                <div class="ml-4">
                                    <dt class="text-xs font-bold text-gray-500 uppercase">{{ __('admin.average_grade') }}</dt>
                                    <dd class="text-xl font-bold text-[#2a2320]">
                                        @php
                                            $avgGrade = $course->students()
                                                ->join('submissions', 'users.id', '=', 'submissions.user_id')
                                                ->join('assignments', 'submissions.assignment_id', '=', 'assignments.id')
                                                ->where('assignments.course_id', $course->id)
                                                ->whereNotNull('submissions.grade')
                                                ->avg('submissions.grade');
                                        @endphp
                                        {{ $avgGrade ? number_format($avgGrade, 1) : __('admin.no_grades') }}
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @include('livewire.admin.modals.lesson')
    @include('livewire.admin.modals.assignment')
    @include('livewire.admin.modals.assignment-files')
    @include('livewire.admin.modals.module')
    @include('livewire.shared.modals.materials')
    <livewire:admin.course-user-assignment />
</div>
