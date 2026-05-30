<div class="space-y-6">
    @php
        $isCourseManagementOld = request()->routeIs('professor.course.management.old');
        $isTutorView = request()->routeIs('tutor.*');
        $dashboardRoute = $isTutorView ? 'tutor.dashboard' : 'professor.dashboard';
        $showStudentTracking = ! $isTutorView;
        $tabActiveClass = $isCourseManagementOld ? 'border-blue-500 text-blue-600' : 'border-[#f8c34f] text-white';
        $tabInactiveClass = $isCourseManagementOld ? 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' : 'border-transparent text-white/70 hover:text-white hover:border-white/20';
    @endphp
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
    @if($isCourseManagementOld)
        <x-page-header
            variant="compact"
            :title="$course->name"
            :subtitle="$course->description ?: __('professor.no_description')"
            :image="$course->image_url"
            :image-alt="$course->name"
            :stats="[
                __('professor.students') . ': ' . $stats['students_count'],
                __('professor.lessons') . ': ' . $stats['lessons_count'],
                __('professor.assignments') . ': ' . $stats['assignments_count'],
                $stats['total_duration'] > 0 ? __('professor.duration') . ': ' . $stats['formatted_total_duration'] : null
            ]"
        >
            <x-slot name="actions">
                <a href="{{ route($dashboardRoute) }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    {{ __('professor.back_to_courses') }}
                </a>
            </x-slot>
        </x-page-header>
    @else
        <div class="flex flex-col gap-4 pt-2">
            <div class="flex items-start gap-4">
                <a href="{{ route($dashboardRoute) }}" wire:navigate
                   class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#f8c34f] text-[#2a2320] shadow transition hover:bg-[#f0b82e]"
                   aria-label="{{ __('professor.back_to_courses') }}"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>

                <div class="min-w-0 flex-1">
                    <h1 class="text-2xl font-bold leading-tight text-white md:text-3xl">
                        {{ $course->name }}
                    </h1>
                    <p class="mt-2 max-w-4xl text-sm leading-relaxed text-white/70">
                        {{ $course->description ?: __('professor.no_description') }}
                    </p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                @if(! $isTutorView)
                    <x-loading-button
                        wire:click="showCreateAssignment"
                        :loading="$isSavingAssignment"
                        loading-text="{{ __('professor.creating') }}..."
                        variant="ghost"
                        class="!rounded-xl !bg-[#f8c34f] !text-[#2a2320] !border-0 hover:!bg-[#f0b82e]"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        {{ __('professor.add_assignment') }}
                    </x-loading-button>
                @endif

                @if($showStudentTracking)
                    <a
                        href="{{ route('professor.course.students', $course) }}"
                        class="inline-flex items-center justify-center rounded-xl bg-[#f8c34f] px-5 py-3 text-sm font-bold text-[#2a2320] shadow transition hover:bg-[#f0b82e]"
                    >
                        <svg class="mr-2 h-4 w-6 text-[#2a2320]" viewBox="0 0 95 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M29.5723 39.8494C29.5723 30.2751 37.3337 22.5137 46.908 22.5137C56.4822 22.5137 64.2437 30.2751 64.2437 39.8494V63.7141H29.5723V39.8494Z" fill="currentColor"/>
                            <circle cx="46.9086" cy="10.1313" r="10.1313" fill="currentColor"/>
                            <path d="M0 34.7324C0 27.7318 5.67513 22.0566 12.6757 22.0566C19.6764 22.0566 25.3515 27.7318 25.3515 34.7324V52.1821H0V34.7324Z" fill="currentColor"/>
                            <circle cx="12.6755" cy="13.0026" r="7.40791" fill="currentColor"/>
                            <path d="M68.7383 34.7324C68.7383 27.7318 74.4134 22.0566 81.414 22.0566C88.4147 22.0566 94.0898 27.7318 94.0898 34.7324V52.1821H68.7383V34.7324Z" fill="currentColor"/>
                            <circle cx="81.4138" cy="13.0026" r="7.40791" fill="currentColor"/>
                        </svg>
                        {{ __('professor.track_students') }}
                    </a>
                @endif
            </div>
        </div>
    @endif

    <!-- Success Message -->
    @if($successMessage)
        <div class="bg-green-50 border border-green-300 rounded-lg p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-green-800 font-medium">{{ $successMessage }}</span>
            </div>
        </div>
    @endif

    <!-- Error Message -->
    @if($errorMessage)
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-red-800">{{ $errorMessage }}</span>
            </div>
        </div>
    @endif

    @if($isCourseManagementOld)
        <!-- Management Actions -->
        <div class="flex space-x-4">
        @if(!$course->isModular() || !empty($accessibleModuleIds))
        <x-loading-button 
            wire:click="showCreateLesson"
            :loading="$isSavingLesson"
            loading-text="{{ __('professor.creating') }}..."
            variant="success"
        >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            {{ __('professor.add_lesson') }}
        </x-loading-button>
        @endif
        
        @if(! $isTutorView)
            <x-loading-button 
                wire:click="showCreateAssignment"
                :loading="$isSavingAssignment"
                loading-text="{{ __('professor.creating') }}..."
                variant="primary"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                {{ __('professor.add_assignment') }}
            </x-loading-button>
            
            <a href="{{ route('professor.course.students', $course) }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md flex items-center transition-colors duration-150">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                {{ __('professor.track_students') }}
            </a>
        @endif
        </div>
    @endif

    <!-- Success Message -->
    @if(session()->has('message'))
        <flux:callout variant="success" icon="check-circle">
            <flux:callout.heading>{{ __('admin.success') ?? __('ui.success') ?? 'Success' }}</flux:callout.heading>
            <flux:callout.text>{{ session('message') }}</flux:callout.text>
        </flux:callout>
    @endif

    <!-- Error Message -->
    @if(session()->has('error'))
        <flux:callout variant="danger" icon="x-circle">
            <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
            <flux:callout.text>{{ session('error') }}</flux:callout.text>
        </flux:callout>
    @endif

    <!-- Navigation Tabs -->
    <div class="{{ $isCourseManagementOld ? 'bg-white rounded-lg shadow' : 'bg-transparent shadow-none' }}">
        <div class="{{ $isCourseManagementOld ? 'border-b border-gray-200' : 'border-b border-white/20' }}">
            <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                <button wire:click="setActiveTab('overview')"
                        class="py-4 px-1 border-b-2 font-medium text-sm cursor-pointer {{ $activeTab === 'overview' ? $tabActiveClass : $tabInactiveClass }}">
                    {{ __('professor.overview') }}
                </button>
                @php
                    $isAdmin = auth()->user()->isAdmin();
                    // Calculate total counts
                    $totalLessonsCount = $course->lessons()->count();
                    $totalAssignmentsCount = $course->assignments()->count();
                    $totalAnnouncementsCount = $course->announcements()->count();
                    
                    // Calculate accessible counts
                    if ($course->isModular()) {
                        // Count lessons in accessible modules
                        $accessibleLessonsCount = $course->lessons()
                            ->whereIn('module_id', $accessibleModuleIds ?? [])
                            ->count();
                        // Count assignments professor is actually authorized to manage/grade
                        $accessibleAssignmentsCount = $course->assignments
                            ->filter(function($a) use ($accessibleModuleIds) {
                                // Include course-wide assignments (null lesson_id) and assignments from accessible modules
                                $isInVisibleScope = $a->lesson_id === null || in_array(optional($a->lesson)->module_id, $accessibleModuleIds ?? [], true);
                                return $isInVisibleScope && $a->isAuthorizedToGrade(auth()->user());
                            })
                            ->count();
                    } else {
                        // For non-modular courses, keep current lesson behavior and
                        // restrict assignments to those this professor can manage.
                        $accessibleLessonsCount = $totalLessonsCount;
                        $accessibleAssignmentsCount = $course->assignments
                            ->filter(fn($a) => $a->isAuthorizedToGrade(auth()->user()))
                            ->count();
                    }

                    // Announcements: professor sees only own announcements.
                    $accessibleAnnouncementsCount = $isAdmin
                        ? $totalAnnouncementsCount
                        : $course->announcements()->where('user_id', auth()->id())->count();
                    
                    // Show only professor-scoped counts in tab labels.
                    $lessonsDisplay = $accessibleLessonsCount;
                    $assignmentsDisplay = $accessibleAssignmentsCount;
                    $announcementsDisplay = $accessibleAnnouncementsCount;
                @endphp
                @if($course->isModular())
                <button wire:click="setActiveTab('modules')"
                        class="py-4 px-1 border-b-2 font-medium text-sm cursor-pointer {{ $activeTab === 'modules' ? $tabActiveClass : $tabInactiveClass }}">
                    {{ __('professor.modules') ?? 'Modules' }}
                </button>
                @endif
                <button wire:click="setActiveTab('lessons')"
                        class="py-4 px-1 border-b-2 font-medium text-sm cursor-pointer {{ $activeTab === 'lessons' ? $tabActiveClass : $tabInactiveClass }}">
                    {{ __('professor.lessons') }} ({{ $lessonsDisplay }})
                </button>
                @if(! $isTutorView)
                    <button wire:click="setActiveTab('assignments')"
                            class="py-4 px-1 border-b-2 font-medium text-sm cursor-pointer {{ $activeTab === 'assignments' ? $tabActiveClass : $tabInactiveClass }}">
                        {{ __('professor.assignments') }} ({{ $assignmentsDisplay }})
                    </button>
                @endif
                @if(!$course->isModular())
                <button wire:click="setActiveTab('materials')"
                        class="py-4 px-1 border-b-2 font-medium text-sm cursor-pointer {{ $activeTab === 'materials' ? $tabActiveClass : $tabInactiveClass }}">
                    {{ __('professor.course_materials') ?? 'Materiais' }}
                </button>
                @endif
                <button wire:click="setActiveTab('announcements')"
                        class="py-4 px-1 border-b-2 font-medium text-sm cursor-pointer {{ $activeTab === 'announcements' ? $tabActiveClass : $tabInactiveClass }}">
                    {{ __('professor.announcements') }} ({{ $announcementsDisplay }})
                </button>
                @if(! $isTutorView)
                    <button wire:click="setActiveTab('reports')"
                            class="py-4 px-1 border-b-2 font-medium text-sm cursor-pointer {{ $activeTab === 'reports' ? $tabActiveClass : $tabInactiveClass }}">
                        {{ __('professor.reports') ?? __('admin.reports') ?? 'Reports' }}
                    </button>
                @endif
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
            @if($activeTab === 'overview')
                @php
                    // Course health KPIs for a quick general overview.
                    $overviewAssignments = $course->assignments;
                    $overviewSubmissions = $overviewAssignments->flatMap->submissions;
                    $studentsCount = (int) ($stats['students_count'] ?? 0);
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
                <!-- Overview Tab -->
                @if($isCourseManagementOld)
                <div class="space-y-6">
                    <!-- Course Progress Overview -->
                    @if($stats['students_count'] > 0)
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('professor.student_progress_overview') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600">{{ $stats['students_count'] }}</div>
                                    <div class="text-sm text-gray-600">{{ __('professor.total_students') }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-600">{{ $stats['lessons_count'] }}</div>
                                    <div class="text-sm text-gray-600">{{ __('professor.total_lessons') }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-purple-600">{{ $stats['assignments_count'] }}</div>
                                    <div class="text-sm text-gray-600">{{ __('professor.total_assignments') }}</div>
                                </div>
                            </div>
                            
                            @php
                                $overviewLessons = $course->isModular()
                                    ? $course->lessons->whereIn('module_id', $accessibleModuleIds ?? [])
                                    : $course->lessons;
                            @endphp
                            @if(($overviewLessons->count() ?? 0) > 0)
                                <div class="mt-6">
                                    <h4 class="text-md font-medium text-gray-900 mb-3">{{ __('professor.lesson_completion_rates') }}</h4>
                                    <div class="space-y-3">
                                        @foreach($overviewLessons as $lesson)
                                            <div class="flex items-center justify-between">
                                                <div class="flex-1">
                                                    <div class="text-sm font-medium text-gray-900">{{ $lesson->title }}</div>
                                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $lesson->completion_rate }}%"></div>
                                                    </div>
                                                </div>
                                                <div class="ml-4 text-sm text-gray-600">
                                                    {{ $lesson->completion_rate }}%
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Course Health Snapshot -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('professor.course_analytics') ?? 'Visão geral do progresso do curso' }}</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                            <div class="rounded-lg bg-blue-50 border border-blue-100 p-4">
                                <div class="text-xs uppercase tracking-wide text-blue-700 font-semibold">Taxa de envios</div>
                                <div class="mt-1 text-2xl font-bold text-blue-900">{{ $submissionRate }}%</div>
                                <div class="mt-1 text-xs text-blue-700">{{ $submittedCount }}/{{ $expectedSubmissions }} envios esperados</div>
                            </div>
                            <div class="rounded-lg bg-green-50 border border-green-100 p-4">
                                <div class="text-xs uppercase tracking-wide text-green-700 font-semibold">Taxa de correção</div>
                                <div class="mt-1 text-2xl font-bold text-green-900">{{ $gradingRate }}%</div>
                                <div class="mt-1 text-xs text-green-700">{{ $gradedCount }}/{{ $submittedCount }} envios corrigidos</div>
                            </div>
                            <div class="rounded-lg bg-amber-50 border border-amber-100 p-4">
                                <div class="text-xs uppercase tracking-wide text-amber-700 font-semibold">Pendentes de correção</div>
                                <div class="mt-1 text-2xl font-bold text-amber-900">{{ $pendingGradingCount }}</div>
                                <div class="mt-1 text-xs text-amber-700">Submissões aguardando nota</div>
                            </div>
                            <div class="rounded-lg bg-purple-50 border border-purple-100 p-4">
                                <div class="text-xs uppercase tracking-wide text-purple-700 font-semibold">Média geral</div>
                                <div class="mt-1 text-2xl font-bold text-purple-900">{{ $averageGrade !== null ? number_format($averageGrade, 1) : '--' }}</div>
                                <div class="mt-1 text-xs text-purple-700">Notas já atribuídas</div>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="rounded-lg bg-white border border-gray-200 p-4">
                                <div class="text-xs uppercase tracking-wide text-gray-600 font-semibold">Envios nos &uacute;ltimos 7 dias</div>
                                <div class="mt-1 flex items-end gap-3">
                                    <div class="text-2xl font-bold text-gray-900">{{ $recentSubmissionsCount }}</div>
                                    <div class="text-sm font-semibold {{ $submissionsTrendDelta >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $submissionsTrendDelta >= 0 ? '+' : '' }}{{ $submissionsTrendDelta }}
                                    </div>
                                </div>
                                <div class="mt-1 text-xs text-gray-500">Comparado aos 7 dias anteriores ({{ $previousSubmissionsCount }})</div>
                            </div>

                            <div class="rounded-lg bg-white border border-gray-200 p-4">
                                <div class="text-xs uppercase tracking-wide text-gray-600 font-semibold">Corre&ccedil;&otilde;es nos &uacute;ltimos 7 dias</div>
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

                    <!-- Professor Information -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('professor.course_professors') }}</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-x-6 gap-y-4">
                            @foreach($course->professors as $professor)
                                <div class="flex items-center gap-3 min-w-0">
                                    <x-avatar :user="$professor" size="lg" class="shrink-0" />
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-gray-900 truncate">{{ $professor->name }}</div>
                                        <div class="text-xs text-gray-500 truncate">{{ $professor->email }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    @if(!$course->isModular() || !empty($accessibleModuleIds))
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('professor.quick_actions') }}</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <button wire:click="showCreateLesson" class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-green-400 hover:bg-green-50 transition-colors duration-150 text-center cursor-pointer">
                                <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <div class="text-sm font-medium text-gray-900">{{ __('professor.create_new_lesson') }}</div>
                                <div class="text-xs text-gray-500 mt-1">{{ __('professor.add_content_videos') ?? 'Add content and videos' }}</div>
                            </button>
                            <button wire:click="showCreateAssignment" class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition-colors duration-150 text-center cursor-pointer">
                                <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div class="text-sm font-medium text-gray-900">{{ __('professor.create_new_assignment') }}</div>
                                <div class="text-xs text-gray-500 mt-1">{{ __('professor.set_tasks_due_dates') ?? 'Set tasks, due dates, and grading criteria' }}</div>
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
                @else
                <div class="w-full">
                    <!-- Dark overview header (new design) -->
                    <div class="rounded-lg px-2 pt-2">
                        <div class="rounded-lg px-4 pt-8 pb-10">
                            <h3 class="text-lg font-semibold text-white md:text-xl">
                                {{ __('professor.student_progress_overview') }}
                            </h3>

                            <div class="mt-10 grid grid-cols-1 gap-8 text-center sm:grid-cols-3">
                                <div>
                                    <div class="text-4xl font-bold text-white tabular-nums">{{ $stats['students_count'] }}</div>
                                    <div class="mt-2 text-base font-medium text-white/90">{{ __('professor.students') }}</div>
                                </div>
                                <div>
                                    <div class="text-4xl font-bold text-white tabular-nums">{{ $stats['lessons_count'] }}</div>
                                    <div class="mt-2 text-base font-medium text-white/90">{{ __('professor.lessons') }}</div>
                                </div>
                                <div>
                                    <div class="text-4xl font-bold text-white tabular-nums">{{ $stats['assignments_count'] }}</div>
                                    <div class="mt-2 text-base font-medium text-white/90">{{ __('professor.assignments') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Course health snapshot -->
                    <div class="mt-10 rounded-lg bg-[#f8c34f] px-8 py-10">
                        <h3 class="text-base font-semibold text-[#2a2320] md:text-lg">
                            Visão geral do progresso do curso
                        </h3>
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                            <div class="rounded-lg border border-blue-100 bg-blue-50 p-4">
                                <div class="text-xs uppercase tracking-wide text-blue-700 font-semibold">Taxa de envios</div>
                                <div class="mt-1 text-2xl font-bold text-blue-900">{{ $submissionRate }}%</div>
                                <div class="mt-1 text-xs text-blue-700">{{ $submittedCount }}/{{ $expectedSubmissions }} envios esperados</div>
                            </div>
                            <div class="rounded-lg border border-green-100 bg-green-50 p-4">
                                <div class="text-xs uppercase tracking-wide text-green-700 font-semibold">Taxa de correção</div>
                                <div class="mt-1 text-2xl font-bold text-green-900">{{ $gradingRate }}%</div>
                                <div class="mt-1 text-xs text-green-700">{{ $gradedCount }}/{{ $submittedCount }} envios corrigidos</div>
                            </div>
                            <div class="rounded-lg border border-amber-100 bg-amber-50 p-4">
                                <div class="text-xs uppercase tracking-wide text-amber-700 font-semibold">Pendentes de correção</div>
                                <div class="mt-1 text-2xl font-bold text-amber-900">{{ $pendingGradingCount }}</div>
                                <div class="mt-1 text-xs text-amber-700">Submissões aguardando nota</div>
                            </div>
                            <div class="rounded-lg border border-purple-100 bg-purple-50 p-4">
                                <div class="text-xs uppercase tracking-wide text-purple-700 font-semibold">Média geral</div>
                                <div class="mt-1 text-2xl font-bold text-purple-900">{{ $averageGrade !== null ? number_format($averageGrade, 1) : '--' }}</div>
                                <div class="mt-1 text-xs text-purple-700">Notas já atribuídas</div>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="rounded-lg border border-gray-200 bg-white p-4">
                                <div class="text-xs uppercase tracking-wide text-gray-600 font-semibold">Envios nos &uacute;ltimos 7 dias</div>
                                <div class="mt-1 flex items-end gap-3">
                                    <div class="text-2xl font-bold text-gray-900">{{ $recentSubmissionsCount }}</div>
                                    <div class="text-sm font-semibold {{ $submissionsTrendDelta >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $submissionsTrendDelta >= 0 ? '+' : '' }}{{ $submissionsTrendDelta }}
                                    </div>
                                </div>
                                <div class="mt-1 text-xs text-gray-500">Comparado aos 7 dias anteriores ({{ $previousSubmissionsCount }})</div>
                            </div>

                            <div class="rounded-lg border border-gray-200 bg-white p-4">
                                <div class="text-xs uppercase tracking-wide text-gray-600 font-semibold">Corre&ccedil;&otilde;es nos &uacute;ltimos 7 dias</div>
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

                    <!-- Professors panel -->
                    <div class="mt-10 rounded-lg bg-[#f8c34f] px-8 py-10">
                        <h3 class="text-base font-semibold text-[#2a2320] md:text-lg">
                            {{ __('professor.course_professors') }}
                        </h3>

                        <div class="mt-8 grid grid-cols-1 gap-y-6 md:grid-cols-3 gap-x-8">
                            @foreach($course->professors as $professor)
                                <div class="flex items-center gap-3">
                                    <x-avatar
                                        :user="$professor"
                                        size="md"
                                        class="bg-gray-200 text-transparent"
                                    />
                                    <div class="min-w-0">
                                        <div class="truncate text-sm font-semibold text-[#2a2320]">{{ $professor->name }}</div>
                                        <div class="truncate text-xs text-[#2a2320]/80">{{ $professor->email }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

            @elseif($activeTab === 'lessons')
                <!-- Lessons Tab -->
                <div class="space-y-8">
                    @php
                        $user = auth()->user();
                        $canViewPeerContent = $user->isAdmin();
                        $allLessons = $course->lessons()
                            ->with('module')
                            ->get()
                            ->sort(function ($lessonA, $lessonB) use ($course) {
                                if ($course->isModular()) {
                                    $moduleOrderA = $lessonA->module?->order ?? PHP_INT_MAX;
                                    $moduleOrderB = $lessonB->module?->order ?? PHP_INT_MAX;

                                    if ($moduleOrderA !== $moduleOrderB) {
                                        return $moduleOrderA <=> $moduleOrderB;
                                    }
                                }

                                return $lessonA->order <=> $lessonB->order;
                            })
                            ->values();
                        
                        // Separate lessons into manageable and other lessons
                        $myLessons = collect();
                        $otherLessons = collect();
                        
                        foreach ($allLessons as $lesson) {
                            if ($course->isModular()) {
                                // For modular courses, check if lesson's module is accessible
                                $canManage = in_array($lesson->module_id, $accessibleModuleIds ?? [], true);
                            } else {
                                // For non-modular courses, if professor is assigned, they can manage all lessons
                                // But we still want to show all lessons, so check if professor is assigned
                                $canManage = $course->professors()->where('users.id', $user->id)->exists();
                            }
                            
                            if ($canManage) {
                                $myLessons->push($lesson);
                            } else {
                                $otherLessons->push($lesson);
                            }
                        }

                        // Professors should only see their own lesson context.
                        if (! $canViewPeerContent) {
                            $otherLessons = collect();
                        }
                    @endphp
                    
                    <!-- My Lessons Section -->
                    @if($myLessons->count() > 0)
                        <div>
                            <div class="mb-4">
                                <h3 class="text-lg font-semibold {{ $isCourseManagementOld ? 'text-gray-900' : 'text-white' }}">
                                    {{ __('professor.my_lessons') }}
                                </h3>
                                <p class="text-sm {{ $isCourseManagementOld ? 'text-gray-600' : 'text-white/70' }}">
                                    {{ __('professor.my_lessons_description') ?? 'Lessons you can manage and edit.' }}
                                </p>
                            </div>
                            <div class="space-y-6">
                                @foreach($myLessons as $lesson)
                            <div class="bg-white border border-gray-200 rounded-lg">
                                <div class="p-6">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h3 class="text-xl font-semibold text-gray-900">{{ $lesson->title }}</h3>
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ __('professor.lesson') }} {{ $lesson->order }}
                                                </span>
                                                @if($lesson->module)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                        {{ __('professor.module') }}: {{ $lesson->module->title }}
                                                    </span>
                                                @endif
                                                @if(! $lesson->module && $course->isModular())
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-200 text-gray-700">
                                                        {{ __('professor.no_module_assigned') }}
                                                    </span>
                                                @endif
                                                @if($lesson->hasImage())
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Image
                                                    </span>
                                                @endif
                                                @if($lesson->hasVideo())
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M2 6a2 2 0 012-2h6l2 2h6a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                                        </svg>
                                                        Video
                                                    </span>
                                                @endif
                                                @if($lesson->duration_minutes)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        {{ $lesson->formatted_duration }}
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            @if($lesson->hasImage() || $lesson->hasVideoThumbnail())
                                                <div class="mb-3">
                                                    <h4 class="text-sm font-medium text-gray-700 mb-2">{{ __('professor.lesson_media') ?? 'Lesson Media:' }}</h4>
                                                    <div class="flex flex-wrap gap-4">
                                                        @if($lesson->hasImage())
                                                            <div>
                                                                <p class="text-xs text-gray-600 mb-1">{{ __('professor.lesson_image') ?? 'Lesson Image' }}</p>
                                                    <img src="{{ $lesson->image_url }}" 
                                                         alt="{{ $lesson->title }}" 
                                                                     class="w-48 h-32 object-cover rounded border">
                                                            </div>
                                                        @endif
                                                        
                                                        @if($lesson->hasVideoThumbnail())
                                                            <div>
                                                                <p class="text-xs text-gray-600 mb-1">{{ __('professor.video_thumbnail') ?? 'Video Thumbnail' }}</p>
                                                                <div class="relative inline-block group overflow-hidden rounded border">
                                                                    <img src="{{ $lesson->video_thumbnail_url }}" 
                                                                         alt="{{ $lesson->title }} - Video Thumbnail" 
                                                                         class="w-64 h-36 object-cover cursor-pointer block"
                                                                         loading="lazy"
                                                                         onerror="this.onerror=null; this.src='https://img.youtube.com/vi/{{ $lesson->video_id }}/mqdefault.jpg';">
                                                                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                                                        <div class="bg-black bg-opacity-60 rounded-full p-3 group-hover:bg-opacity-80 transition-all shadow-lg">
                                                                            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                                                <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path>
                                                                            </svg>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            @if($lesson->learning_objectives)
                                                <div class="mb-3">
                                                    <h4 class="text-sm font-medium text-gray-700 mb-1">{{ __('professor.learning_objectives') ?? 'Learning Objectives:' }}</h4>
                                                    <p class="text-sm text-gray-600">{{ $lesson->learning_objectives }}</p>
                                                </div>
                                            @endif
                                            
                                            <div class="prose max-w-none text-gray-700 text-sm">
                                                {{ Str::limit($lesson->content, 200) }}
                                            </div>
                                        </div>
                                        <div class="flex space-x-2 ml-4">
                                            <button wire:click="showEditLesson({{ $lesson->id }})" class="text-blue-600 hover:text-blue-900 p-2 rounded-md hover:bg-blue-50 transition-colors duration-150 cursor-pointer" title="{{ __('professor.edit_lesson') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>
                                            <button wire:click="deleteLesson({{ $lesson->id }})" 
                                                     onclick="return confirm('{{ __('professor.delete_lesson_confirm') ?? 'Are you sure you want to delete this lesson? This action cannot be undone.' }}')"
                                                     class="text-red-600 hover:text-red-900 p-2 rounded-md hover:bg-red-50 transition-colors duration-150 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                                     @if($isDeletingLesson && $deletingLessonId === $lesson->id) disabled @endif
                                                     title="{{ __('professor.delete_lesson') }}"
                                                >
                                                    @if($isDeletingLesson && $deletingLessonId === $lesson->id)
                                                        <x-loading-spinner size="sm" color="red" />
                                                    @else
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    @endif
                                                </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <!-- Other Lessons Section (Read-Only) -->
                    @if($canViewPeerContent && $otherLessons->count() > 0)
                        <div>
                            <div class="mb-4">
                                <h3 class="text-lg font-semibold {{ $isCourseManagementOld ? 'text-gray-900' : 'text-white' }}">
                                    {{ __('professor.other_lessons') }}
                                </h3>
                                <p class="text-sm {{ $isCourseManagementOld ? 'text-gray-600' : 'text-white/70' }}">
                                    {{ __('professor.other_lessons_description') ?? 'Lessons from other teachers in this course. You can view them but cannot edit.' }}
                                </p>
                            </div>
                            <div class="space-y-6">
                                @foreach($otherLessons as $lesson)
                                    <div class="{{ $isCourseManagementOld ? 'bg-gray-50 border border-gray-200 rounded-lg' : 'rounded-xl bg-white' }}">
                                        <div class="p-6">
                                            <div class="flex flex-wrap items-center gap-3">
                                                <h3 class="text-base font-semibold text-[#2a2320] sm:text-lg">{{ $lesson->title }}</h3>

                                                <span class="inline-flex items-center rounded-full bg-[#d9d9d9] px-3 py-1 text-[11px] font-semibold text-[#2a2320]">
                                                    {{ __('professor.lesson') }} {{ $lesson->order }}
                                                </span>
                                                @if($lesson->module)
                                                    <span class="inline-flex items-center rounded-full bg-[#e9d5ff] px-3 py-1 text-[11px] font-semibold text-[#5b21b6]">
                                                        {{ __('professor.module') }}: {{ $lesson->module->title }}
                                                    </span>
                                                @endif
                                                @if(! $lesson->module && $course->isModular())
                                                    <span class="inline-flex items-center rounded-full bg-[#d9d9d9] px-3 py-1 text-[11px] font-semibold text-[#2a2320]">
                                                        {{ __('professor.no_module_assigned') }}
                                                    </span>
                                                @endif

                                                <span class="inline-flex items-center rounded-full bg-[#7bb6ff] px-3 py-1 text-[11px] font-semibold text-[#0b1b8f]">
                                                    {{ __('professor.view_only') }}
                                                </span>

                                                @if($lesson->hasImage())
                                                    <span class="inline-flex items-center rounded-full bg-[#b9ff7b] px-3 py-1 text-[11px] font-semibold text-[#2a2320]">
                                                        {{ __('professor.image') }}
                                                    </span>
                                                @endif

                                                @if($lesson->hasVideo())
                                                    <span class="inline-flex items-center rounded-full bg-[#ff8b7b] px-3 py-1 text-[11px] font-semibold text-[#2a2320]">
                                                        {{ __('professor.video') }}
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="mt-4 grid grid-cols-1 gap-6 md:grid-cols-2">
                                                <div>
                                                    <div class="text-xs font-medium text-[#2a2320]">
                                                        {{ __('professor.lesson_image') ?? 'Imagem da Aula:' }}
                                                    </div>
                                                    <div class="mt-2 overflow-hidden rounded-md bg-[#d9d9d9]">
                                                        @if($lesson->hasImage())
                                                            <img
                                                                src="{{ $lesson->image_url }}"
                                                                alt="{{ $lesson->title }}"
                                                                class="h-32 w-full object-cover"
                                                                loading="lazy"
                                                            />
                                                        @else
                                                            <div class="h-32 w-full"></div>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div>
                                                    <div class="text-xs font-medium text-[#2a2320]">
                                                        {{ __('professor.video_thumbnail') ?? 'Miniatura do Vídeo' }}
                                                    </div>
                                                    <div class="mt-2 overflow-hidden rounded-md bg-[#d9d9d9]">
                                                        @if($lesson->hasVideoThumbnail())
                                                            <img
                                                                src="{{ $lesson->video_thumbnail_url }}"
                                                                alt="{{ $lesson->title }} - {{ __('professor.video_thumbnail') ?? 'Video Thumbnail' }}"
                                                                class="h-32 w-full object-cover"
                                                                loading="lazy"
                                                                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/{{ $lesson->video_id }}/mqdefault.jpg';"
                                                            />
                                                        @else
                                                            <div class="h-32 w-full"></div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-4 text-sm text-[#2a2320]/80">
                                                {{ Str::limit(strip_tags((string) $lesson->content), 220) }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <!-- Empty State -->
                    @if($myLessons->count() === 0 && $otherLessons->count() === 0)
                        <div class="bg-white border border-gray-200 rounded-lg p-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('professor.no_lessons_available') }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('professor.get_started_create_lesson') ?? 'Get started by creating your first lesson.' }}</p>
                            @if(!$course->isModular() || !empty($accessibleModuleIds))
                            <div class="mt-6">
                                <x-loading-button 
                                    wire:click="showCreateLesson"
                                    :loading="$isSavingLesson"
                                    loading-text="{{ __('professor.creating') ?? 'Creating...' }}"
                                    variant="success"
                                >
                                    {{ __('professor.create_first_lesson') ?? 'Create Your First Lesson' }}
                                </x-loading-button>
                            </div>
                            @endif
                        </div>
                    @endif
                </div>

            @elseif($activeTab === 'modules' && $course->isModular())
                <!-- Modules Tab: compact grid layout like admin -->
                <div class="space-y-6">
                    <!-- Header with stats and actions -->
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-medium {{ $isCourseManagementOld ? 'text-gray-900' : 'text-white' }}">{{ __('admin.course_modules') ?? 'Course Modules' }}</h3>
                            <div class="flex items-center gap-4 mt-2 text-sm {{ $isCourseManagementOld ? 'text-gray-600' : 'text-white/70' }}">
                                <span>{{ $course->modules->count() }} {{ __('admin.modules') ?? 'Modules' }}</span>
                                <span>{{ $course->lessons->count() }} {{ __('admin.lessons') }}</span>
                                <span>{{ $course->assignments->count() }} {{ __('admin.assignments') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Modules Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                        @forelse($course->modules->sortBy('order') as $module)
                            <div class="bg-white rounded-lg border border-gray-200 hover:shadow-md transition-shadow overflow-hidden">
                                <!-- Module Image Header -->
                                @if($module->image_url)
                                    <div class="h-52 bg-gray-100 overflow-hidden">
                                        <img src="{{ $module->image_url }}" alt="{{ $module->title }}" class="w-full h-full object-cover">
                                    </div>
                                @endif

                                <!-- Module Header -->
                                <div class="p-4 border-b border-gray-100">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <h4 class="font-semibold text-gray-900">{{ $module->title }}</h4>
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    #{{ $module->order }}
                                                </span>
                                            </div>
                                            @if($module->primaryProfessor)
                                                <div class="flex items-center gap-1 mb-2">
                                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                    </svg>
                                                    <span class="text-xs text-indigo-600">{{ $module->primaryProfessor->name }}</span>
                                                </div>
                                            @endif
                                            @if($module->description)
                                                <p class="text-sm text-gray-600 line-clamp-2">{{ $module->description }}</p>
                                            @endif
                                        </div>
                                        @if(in_array($module->id, $accessibleModuleIds, true))
                                            <div class="flex flex-col gap-1 ml-4">
                                                <button wire:click="showCreateLessonForModule({{ $module->id }})" class="px-3 py-1 text-xs bg-green-600 hover:bg-green-700 text-white rounded flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                    {{ __('professor.add_lesson') }}
                                                </button>
                                                <button wire:click="showModuleMaterials({{ $module->id }})" class="px-3 py-1 text-xs bg-amber-600 hover:bg-amber-700 text-white rounded flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 008.486 8.486L20.5 13"></path>
                                                    </svg>
                                                    {{ __('professor.materials') ?? 'Materiais' }}
                                                    @if($module->materials->count() > 0)
                                                        <span class="bg-white/20 text-white px-1 rounded text-[10px]">{{ $module->materials->count() }}</span>
                                                    @endif
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Lessons Section -->
                                <div class="p-4">
                                    <div class="flex items-center gap-2 mb-3">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                                        </svg>
                                        <span class="text-sm font-medium text-gray-700">{{ __('admin.lessons') }} {{ $module->lessons->count() }}</span>
                                    </div>

                                    @if($module->lessons->count() > 0)
                                        <div class="space-y-1">
                                            @foreach($module->lessons->sortBy('order') as $lesson)
                                                <div class="bg-gray-50 rounded" x-data="{ open: false }">
                                                    <div class="flex items-center justify-between p-1.5 cursor-pointer" @click="open = !open">
                                                        <div class="flex-1">
                                                            <div class="text-xs font-medium text-gray-900 truncate">{{ $lesson->title }}</div>
                                                        </div>
                                                        <div class="ml-2">
                                                            <svg class="w-3 h-3 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                            </svg>
                                                        </div>
                                                    </div>

                                                    <!-- Dropdown Menu -->
                                                    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95" class="border-t border-gray-200 bg-white rounded-b">
                                                        <div class="p-2 space-y-1">
                                                            @if(in_array($module->id, $accessibleModuleIds, true))
                                                                <button wire:click="showLessonFiles({{ $lesson->id }})" class="w-full flex items-center px-2 py-1.5 text-xs text-green-600 hover:bg-green-50 rounded transition-colors duration-150">
                                                                    <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                                                    </svg>
                                                                    {{ __('professor.manage_files') }}
                                                                </button>

                                                                <button wire:click="showEditLesson({{ $lesson->id }})" class="w-full flex items-center px-2 py-1.5 text-xs text-blue-600 hover:bg-blue-50 rounded transition-colors duration-150">
                                                                    <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                                    </svg>
                                                                    {{ __('professor.edit_lesson') }}
                                                                </button>

                                                                <button wire:click="deleteLesson({{ $lesson->id }})"
                                                                        onclick="return confirm('{{ __('admin.delete_confirmation_lesson') ?? 'Are you sure you want to delete this lesson?' }}')"
                                                                        class="w-full flex items-center px-2 py-1.5 text-xs text-red-600 hover:bg-red-50 rounded transition-colors duration-150">
                                                                    <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                                    </svg>
                                                                    {{ __('professor.delete_lesson') }}
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-4 text-gray-500">
                                            <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 5.477 5.754 5 7.5 5s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 19 17.5 19c-1.746 0-3.332-.477-4.5-1.253"></path>
                                            </svg>
                                            <p class="text-xs">{{ __('professor.no_lessons_in_module') ?? 'No lessons in this module yet.' }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12">
                                <div class="text-gray-500">{{ __('professor.no_modules_yet') ?? 'No modules created yet.' }}</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            @elseif($activeTab === 'assignments' && ! $isTutorView)
                <!-- Assignments Tab -->
                <div class="space-y-6">
                    @php
                        $currentUser = auth()->user();
                        $isCoreProfessor = $course->isCoreProfessor($currentUser);
                        $canViewPeerAssignments = $currentUser->isAdmin() || $isCoreProfessor;
                        $visibleAssignments = $course->isModular()
                            ? $course->assignments->filter(function($a) use ($accessibleModuleIds) {
                                // Include course-wide assignments (null lesson_id) and assignments from accessible modules
                                return $a->lesson_id === null || in_array(optional($a->lesson)->module_id, $accessibleModuleIds ?? [], true);
                            })
                            : $course->assignments;

                        // For core professor, keep separation by assignment ownership.
                        if ($isCoreProfessor) {
                            $authorizedAssignments = $visibleAssignments->filter(function ($assignment) use ($currentUser) {
                                return (int) ($assignment->responsible_teacher_id ?? 0) === (int) $currentUser->id;
                            });

                            $otherAssignments = $visibleAssignments->filter(function ($assignment) use ($currentUser) {
                                return (int) ($assignment->responsible_teacher_id ?? 0) !== (int) $currentUser->id;
                            });
                        } else {
                            // Default split: assignments the user can grade vs other assignments.
                            $authorizedAssignments = $visibleAssignments->filter(function($assignment) use ($currentUser) {
                                return $assignment->isAuthorizedToGrade($currentUser);
                            });

                            $otherAssignments = $visibleAssignments->filter(function($assignment) use ($currentUser) {
                                return ! $assignment->isAuthorizedToGrade($currentUser);
                            });
                        }

                        if (! $canViewPeerAssignments && ! $isCoreProfessor) {
                            $otherAssignments = collect();
                            $visibleAssignments = $authorizedAssignments;
                        }
                    @endphp
                    
                    @if(($authorizedAssignments->count() ?? 0) > 0)
                        <!-- Authorized Assignments (Full View) -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold mb-4 {{ $isCourseManagementOld ? 'text-gray-900' : 'text-white' }}">{{ __('professor.your_assignments') ?? 'Your Assignments' }} ({{ $authorizedAssignments->count() }})</h3>
                            <div class="space-y-6">
                                @foreach($authorizedAssignments as $assignment)
                            <div id="assignment-{{ $assignment->id }}" class="bg-white border border-gray-200 rounded-lg transition-all duration-300 {{ $selectedAssignment && $selectedAssignment->id === $assignment->id ? 'ring-2 ring-blue-500 shadow-lg' : '' }}">
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex-1">
                                            <h3 class="text-xl font-semibold text-gray-900">{{ $assignment->title }}</h3>
                                            @if($assignment->responsible_teacher)
                                                <p class="text-sm text-gray-700 mt-1 font-medium">
                                                    {{ __('professor.responsible_teacher') ?? 'Responsible Teacher' }}: {{ $assignment->responsible_teacher->name }}
                                                </p>
                                            @endif
                                            <p class="text-gray-600 mt-2">{{ Str::limit($assignment->description, 200) }}</p>
                                            <div class="flex items-center space-x-4 mt-3 text-sm text-gray-600">
                                                @if($assignment->due_date)
                                                    <span>{{ __('professor.due') }}: {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</span>
                                                @endif
                                                <span>{{ __('professor.max_grade') }}: {{ $assignment->max_grade }}</span>
                                                <span>{{ __('professor.submissions') }}: {{ $assignment->submissions->count() }}/{{ $stats['students_count'] }}</span>
                                            </div>
                                        </div>
                                                                                 <div class="flex space-x-2 ml-4">
                                             <button wire:click="showAssignmentFiles({{ $assignment->id }})" 
                                                     class="text-green-600 hover:text-green-900 p-2 rounded-md hover:bg-green-50 transition-colors duration-150 cursor-pointer"
                                                     title="{{ __('professor.manage_files') ?? 'Manage Files' }}">
                                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a2 2 0 11-2.828-2.828l6.586-6.586A6 6 0 0121.172 7z"></path>
                                                 </svg>
                                             </button>
                                             @if($assignment->isAuthorizedToGrade(auth()->user()))
                                                <button wire:click="showBulkGrading({{ $assignment->id }})" 
                                                     class="{{ $assignment->submissions->count() > 0 ? 'text-purple-600 hover:text-purple-900 hover:bg-purple-50' : 'text-gray-400 cursor-not-allowed' }} p-2 rounded-md transition-colors duration-150" 
                                                     title="{{ $assignment->submissions->count() > 0 ? __('professor.bulk_grade') ?? 'Bulk Grade' : __('professor.no_submissions_to_grade') ?? 'No submissions to grade' }}"
                                                     {{ $assignment->submissions->count() == 0 ? 'disabled' : '' }}>
                                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 00-2 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                                 </svg>
                                             </button>
                                             @else
                                                 <button class="text-gray-300 p-2 rounded-md cursor-not-allowed" 
                                                         title="{{ __('professor.not_authorized') ?? 'Not authorized' }}" 
                                                         disabled>
                                                     <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 00-2 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                                     </svg>
                                                 </button>
                                             @endif
                                             <button wire:click="showEditAssignment({{ $assignment->id }})" class="text-blue-600 hover:text-blue-900 p-2 rounded-md hover:bg-blue-50 transition-colors duration-150 cursor-pointer">
                                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                 </svg>
                                             </button>
                                             <button wire:click="deleteAssignment({{ $assignment->id }})" 
                                                     onclick="return confirm('{{ __('professor.delete_assignment_confirm') ?? 'Are you sure you want to delete this assignment? This action cannot be undone.' }}')"
                                                     class="text-red-600 hover:text-red-900 p-2 rounded-md hover:bg-red-50 transition-colors duration-150 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                                     @if($isDeletingAssignment && $deletingAssignmentId === $assignment->id) disabled @endif
                                                >
                                                    @if($isDeletingAssignment && $deletingAssignmentId === $assignment->id)
                                                        <x-loading-spinner size="sm" color="red" />
                                                    @else
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    @endif
                                                </button>
                                         </div>
                                    </div>
                                    
                                    <!-- Submissions Table -->
                                    @if($assignment->submissions->count() > 0)
                                        <div class="border-t border-gray-200 pt-4">
                                            <h4 class="font-medium text-gray-900 mb-3">{{ __('professor.student_submissions') ?? 'Student Submissions' }}</h4>
                                            <div class="overflow-x-auto">
                                                <table class="min-w-full divide-y divide-gray-200">
                                                    <thead class="bg-gray-100">
                                                        <tr>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">{{ __('professor.student') }}</th>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">{{ __('professor.submitted') }}</th>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">{{ __('professor.grade') }}</th>
                                                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">{{ __('professor.actions') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="bg-white divide-y divide-gray-200">
                                                        @foreach($assignment->submissions as $submission)
                                                            <tr>
                                                                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900">{{ $submission->student->name }}</td>
                                                                <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500">
                                                                    {{ $submission->submitted_at?->userFormat('d \d\e M \d\e Y H:i') ?: __('professor.not_submitted') }}
                                                                </td>
                                                                <td class="px-3 py-2 whitespace-nowrap">
                                                                    @if($submission->isGraded())
                                                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                                            {{ $submission->grade }}/{{ $assignment->max_grade }}
                                                                        </span>
                                                                    @else
                                                                        <span class="text-gray-600 text-sm font-medium">{{ __('professor.not_graded') }}</span>
                                                                    @endif
                                                                </td>
                                                                <td class="px-3 py-2 whitespace-nowrap text-sm font-medium">
                                                                    @if($assignment->isAuthorizedToGrade(auth()->user()))
                                                                        <button wire:click="showGrading({{ $submission->id }})" 
                                                                                class="text-blue-600 hover:text-blue-900 cursor-pointer">
                                                                            {{ $submission->isGraded() ? __('professor.edit_grade') : __('professor.grade') }}
                                                                        </button>
                                                                    @else
                                                                        <span class="text-gray-400 text-sm">{{ __('professor.not_authorized') ?? 'Not authorized' }}</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @else
                                        <div class="border-t border-gray-200 pt-4 text-sm text-gray-500">{{ __('professor.no_submissions_yet') ?? 'No submissions yet' }}</div>
                                    @endif
                                </div>
                            </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    @if($canViewPeerAssignments && ($otherAssignments->count() ?? 0) > 0)
                        <!-- Other Assignments (Compact View) -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold mb-4 {{ $isCourseManagementOld ? 'text-gray-900' : 'text-white' }}">{{ __('professor.other_assignments') ?? 'Other Assignments' }} ({{ $otherAssignments->count() }})</h3>
                            <p class="text-sm mb-4 {{ $isCourseManagementOld ? 'text-gray-600' : 'text-white/70' }}">{{ __('professor.other_assignments_description') ?? 'These are assignments from other teachers in this course. You can view them but cannot grade submissions.' }}</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($otherAssignments as $assignment)
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                        <div class="flex justify-between items-start mb-2">
                                            <h4 class="text-sm font-semibold text-gray-900">{{ $assignment->title }}</h4>
                                            @if($isCoreProfessor)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                                    {{ __('professor.manage_course') ?? 'Manage' }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                    {{ __('professor.view_only') ?? 'View Only' }}
                                                </span>
                                            @endif
                                        </div>
                                        
                                        @if($assignment->responsible_teacher)
                                            <p class="text-xs text-gray-700 mb-2 font-medium">
                                                {{ __('professor.responsible_teacher') ?? 'Responsible Teacher' }}: {{ $assignment->responsible_teacher->name }}
                                            </p>
                                        @endif
                                        
                                        <p class="text-xs text-gray-600 mb-3">{{ Str::limit($assignment->description, 100) }}</p>
                                        
                                        <div class="flex items-center justify-between text-xs text-gray-500">
                                            <div class="flex items-center space-x-3">
                                                @if($assignment->due_date)
                                                    <span>{{ $assignment->due_date->locale('pt_BR')->translatedFormat('d/m/Y') }}</span>
                                                @endif
                                                <span>{{ $assignment->max_grade }} pts</span>
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                </svg>
                                                {{ $assignment->submissions->count() }}/{{ $stats['students_count'] }}
                                            </div>
                                        </div>
                                        
                                        <!-- Submission Status Summary -->
                                        @if($assignment->submissions->count() > 0)
                                            <div class="mt-3 pt-3 border-t border-gray-200">
                                                <div class="flex justify-between text-xs">
                                                    <span class="text-green-600">{{ $assignment->submissions->where('grade', '!=', null)->count() }} {{ __('professor.graded') ?? 'Graded' }}</span>
                                                    <span class="text-yellow-600">{{ $assignment->submissions->where('grade', null)->count() }} {{ __('professor.pending') ?? 'Pending' }}</span>
                                                </div>
                                            </div>
                                        @endif

                                        @if($isCoreProfessor)
                                            <div class="mt-3 pt-3 border-t border-gray-200 flex items-center justify-end gap-2">
                                                <button wire:click="showAssignmentFiles({{ $assignment->id }})"
                                                        class="text-green-600 hover:text-green-900 p-1.5 rounded-md hover:bg-green-50 transition-colors duration-150 cursor-pointer"
                                                        title="{{ __('professor.manage_files') ?? 'Manage Files' }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a2 2 0 11-2.828-2.828l6.586-6.586A6 6 0 0121.172 7z"></path>
                                                    </svg>
                                                </button>
                                                <button wire:click="showEditAssignment({{ $assignment->id }})"
                                                        class="text-blue-600 hover:text-blue-900 p-1.5 rounded-md hover:bg-blue-50 transition-colors duration-150 cursor-pointer"
                                                        title="{{ __('professor.edit_assignment') ?? 'Edit Assignment' }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </button>
                                                <button wire:click="deleteAssignment({{ $assignment->id }})"
                                                        onclick="return confirm('{{ __('professor.delete_assignment_confirm') ?? 'Are you sure you want to delete this assignment? This action cannot be undone.' }}')"
                                                        class="text-red-600 hover:text-red-900 p-1.5 rounded-md hover:bg-red-50 transition-colors duration-150 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                                        @if($isDeletingAssignment && $deletingAssignmentId === $assignment->id) disabled @endif
                                                        title="{{ __('professor.delete_assignment') ?? 'Delete Assignment' }}">
                                                    @if($isDeletingAssignment && $deletingAssignmentId === $assignment->id)
                                                        <x-loading-spinner size="sm" color="red" />
                                                    @else
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    @endif
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    @if(($visibleAssignments->count() ?? 0) === 0)
                        <div class="bg-white border border-gray-200 rounded-lg p-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('professor.no_assignments_available') ?? 'No assignments available' }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('professor.get_started_create_assignment') ?? 'Get started by creating your first assignment.' }}</p>
                            <div class="mt-6">
                                <button wire:click="showCreateAssignment" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors duration-150 cursor-pointer">
                                    {{ __('professor.create_first_assignment') ?? 'Create Your First Assignment' }}
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            @elseif($activeTab === 'materials' && !$course->isModular())
                <!-- Materials Tab (non-modular courses) -->
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium {{ $isCourseManagementOld ? 'text-gray-900' : 'text-white' }}">{{ __('professor.course_materials') ?? 'Materiais do Curso' }}</h3>
                            <p class="mt-1 text-sm {{ $isCourseManagementOld ? 'text-gray-600' : 'text-white/70' }}">{{ __('professor.course_materials_description') ?? 'Ficheiros disponíveis para os alunos do curso.' }}</p>
                        </div>
                        <button wire:click="showCourseMaterials" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-md flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 008.486 8.486L20.5 13"></path>
                            </svg>
                            {{ __('professor.manage_materials') ?? 'Gerenciar Materiais' }}
                        </button>
                    </div>
                    
                    @if($course->materials->count() > 0)
                        <div class="space-y-2">
                            @foreach($course->materials as $material)
                                <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-shrink-0">
                                            @if($material->isImage())
                                                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            @elseif($material->isPdf())
                                                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            @else
                                                <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">{{ $material->original_filename }}</p>
                                            <p class="text-xs text-gray-500">{{ $material->formatted_file_size }} &bull; {{ $material->created_at->locale('pt_BR')->translatedFormat('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                    <a href="{{ $material->file_url }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 008.486 8.486L20.5 13"></path>
                            </svg>
                            <p>{{ __('professor.no_materials_yet') ?? 'Nenhum material adicionado ainda.' }}</p>
                            <button wire:click="showCourseMaterials" class="mt-2 text-amber-600 hover:text-amber-800">{{ __('professor.add_first_material') ?? 'Adicionar primeiro material' }}</button>
                        </div>
                    @endif
                </div>
            @elseif($activeTab === 'announcements')
                <livewire:professor.announcement-management :course="$course" />
            @elseif($activeTab === 'reports' && ! $isTutorView)
                <div class="space-y-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium {{ $isCourseManagementOld ? 'text-gray-900' : 'text-white' }}">{{ __('professor.course_reports') ?? __('admin.course_reports') ?? 'Course Reports' }}</h3>
                            <p class="text-sm {{ $isCourseManagementOld ? 'text-gray-600' : 'text-white/70' }}">{{ __('professor.reports_description') ?? __('admin.reports_description') ?? 'Track student performance and export course data.' }}</p>
                        </div>
                        <div class="flex space-x-3">
                            <button 
                                wire:click="exportStudentData" 
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-150"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                {{ __('professor.export_student_data') ?? __('admin.export_student_data') ?? 'Export Student Data' }}
                            </button>
                            <button 
                                wire:click="exportCompleteStudentData" 
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                {{ __('professor.export_complete_data') ?? __('admin.export_complete_data') ?? 'Export Complete Data' }}
                            </button>
                        </div>
                    </div>

                    <!-- Student Grades Table -->
                    <div class="bg-white shadow overflow-hidden sm:rounded-md">
                        <div class="px-4 py-5 sm:px-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">{{ __('professor.student_grades_overview') ?? __('admin.student_grades_overview') ?? 'Student Grades Overview' }}</h3>
                            <p class="mt-1 max-w-2xl text-sm text-gray-500">{{ __('professor.student_grades_description') ?? __('admin.student_grades_description') ?? 'Monitor lesson completion, assignment submissions, and grade averages.' }}</p>
                        </div>
                        <div class="border-t border-gray-200">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.student') ?? __('admin.student') ?? 'Student' }}</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.email') ?? __('admin.email') ?? 'Email' }}</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.enrolled_date') ?? __('admin.enrolled_date') ?? 'Enrolled' }}</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.lessons_completed') ?? __('admin.lessons_completed') ?? 'Lessons Completed' }}</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.assignments_submitted') ?? __('admin.assignments_submitted') ?? 'Assignments Submitted' }}</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.average_grade') ?? __('admin.average_grade') ?? 'Average Grade' }}</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('professor.progress') ?? __('admin.progress') ?? 'Progress' }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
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
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <a href="{{ route('professor.course.student.detail', ['course' => $course, 'student' => $student]) }}"
                                                       class="flex items-center group focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded-md -mx-2 px-2 py-1 transition-colors duration-150">
                                                        <div class="flex-shrink-0 h-10 w-10">
                                                            <img class="h-10 w-10 rounded-full object-cover" src="{{ $student->avatar_url }}" alt="{{ $student->name }}">
                                                        </div>
                                                        <div class="ml-4">
                                                            <div class="text-sm font-medium text-gray-900 group-hover:text-blue-600">{{ $student->name }}</div>
                                                            <div class="text-xs text-blue-500 group-hover:underline">{{ __('professor.view_course_profile') }}</div>
                                                        </div>
                                                    </a>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->email }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ optional($enrollment->created_at)->locale(app()->getLocale())->translatedFormat('d/m/Y') }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $lessonsCompleted === $totalLessons && $totalLessons > 0 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                        {{ $lessonsCompleted }}/{{ $totalLessons }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $assignmentsSubmitted === $totalAssignments && $totalAssignments > 0 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                        {{ $assignmentsSubmitted }}/{{ $totalAssignments }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    @if($averageGrade !== null)
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $averageGrade >= 7 ? 'bg-green-100 text-green-800' : ($averageGrade >= 5 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                            {{ number_format($averageGrade, 1) }}
                                                        </span>
                                                    @else
                                                        <span class="text-gray-400">{{ __('professor.no_grades') ?? __('admin.no_grades') ?? 'No grades' }}</span>
            @endif
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                                                        </div>
                                                        <span class="text-sm text-gray-500">{{ $progress }}%</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">{{ __('professor.no_students_enrolled') ?? __('admin.no_students_enrolled') ?? 'No students enrolled yet.' }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Course Statistics -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-white overflow-hidden shadow rounded-lg">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('professor.total_students') ?? __('admin.total_students') }}</dt>
                                            <dd class="text-lg font-medium text-gray-900">{{ $course->students()->count() }}</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow rounded-lg">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('professor.completed_lessons') ?? __('admin.completed_lessons') ?? 'Completed Lessons' }}</dt>
                                            <dd class="text-lg font-medium text-gray-900">
                                                {{ $course->students()->withCount(['lessonProgress' => function($q) use ($course) { 
                                                    $q->whereHas('lesson', function($q2) use ($course) { 
                                                        $q2->where('course_id', $course->id); 
                                                    })->where('is_completed', true); 
                                                }])->get()->sum('lesson_progress_count') }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow rounded-lg">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('professor.assignments_submitted') ?? __('admin.assignments_submitted') }}</dt>
                                            <dd class="text-lg font-medium text-gray-900">
                                                {{ $course->assignments()->withCount('submissions')->get()->sum('submissions_count') }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow rounded-lg">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 11V5a2 2 0 012-2h4a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2v-4a2 2 0 012-2h4z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('professor.average_grade') ?? __('admin.average_grade') }}</dt>
                                            <dd class="text-lg font-medium text-gray-900">
                                                @php
                                                    $courseAverage = $course->assignments()
                                                        ->with('submissions')
                                                        ->get()
                                                        ->flatMap(function ($assignment) {
                                                            return $assignment->submissions;
                                                        })
                                                        ->where('grade', '!=', null)
                                                        ->avg('grade');
                                                @endphp
                                                {{ $courseAverage ? number_format($courseAverage, 1) : __('professor.no_grades') ?? __('admin.no_grades') ?? 'N/A' }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Create/Edit Lesson Modal -->
    @if($showLessonModal)
        @include('livewire.professor.modals.lesson')
    @endif

    <!-- Create/Edit Assignment Modal -->
    @if($showAssignmentModal)
        @include('livewire.professor.modals.assignment')
    @endif
    
    <!-- Grading Modal -->
    @include('livewire.professor.modals.grading')

    <!-- Bulk Grading Modal -->
    @include('livewire.professor.modals.bulk-grading')

    <!-- Assignment Files Management Modal -->
    @include('livewire.professor.modals.assignment-files')
    @include('livewire.professor.modals.lesson-files')

    <!-- Materials Management Modal -->
    @include('livewire.shared.modals.materials')
</div>

@push('scripts')
<script>
    // Scroll to selected assignment when page loads
    document.addEventListener('DOMContentLoaded', function() {
        @if($selectedAssignment && $activeTab === 'assignments')
            setTimeout(function() {
                const assignmentElement = document.getElementById('assignment-{{ $selectedAssignment->id }}');
                if (assignmentElement) {
                    assignmentElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    // Add a temporary highlight effect
                    assignmentElement.classList.add('ring-2', 'ring-blue-500', 'shadow-lg');
                    setTimeout(function() {
                        assignmentElement.classList.remove('ring-2', 'ring-blue-500', 'shadow-lg');
                    }, 2000);
                }
            }, 500);
        @endif
    });

    // Handle Livewire updates
    document.addEventListener('livewire:load', function() {
        @if($selectedAssignment && $activeTab === 'assignments')
            setTimeout(function() {
                const assignmentElement = document.getElementById('assignment-{{ $selectedAssignment->id }}');
                if (assignmentElement) {
                    assignmentElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }, 500);
        @endif
    });
</script>
@endpush