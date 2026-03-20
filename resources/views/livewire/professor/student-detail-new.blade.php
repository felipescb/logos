<div class="space-y-6">
    <!-- Header (new wireframe styling) -->
    <div class="flex items-start gap-4">
        <a href="{{ route('professor.course.students', $course) }}" wire:navigate
           class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#f8c34f] text-[#2a2320] shadow transition hover:bg-[#f0b82e]"
           aria-label="{{ __('professor.back_to_students') }}"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>

        <x-avatar :user="$student" size="xl" />

        <div class="min-w-0 flex-1">
            <h1 class="text-2xl font-bold text-white leading-tight">{{ $student->name }}</h1>
            <p class="mt-1 text-sm text-white/80">{{ $student->email }}</p>
            <p class="mt-2 text-sm text-white/60">
                {{ __('professor.course') }}: {{ $course->name }}
            </p>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session()->has('message'))
        <flux:callout variant="success" icon="check-circle">
            <flux:callout.heading>{{ __('admin.success') ?? __('ui.success') ?? 'Success' }}</flux:callout.heading>
            <flux:callout.text>{{ session('message') }}</flux:callout.text>
        </flux:callout>
    @endif

    @if(session()->has('error'))
        <flux:callout variant="danger" icon="x-circle">
            <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
            <flux:callout.text>{{ session('error') }}</flux:callout.text>
        </flux:callout>
    @endif

    <!-- Student Progress Overview (gold blocks) -->
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-xl bg-[#f8c34f] px-5 py-4 text-center shadow-md">
            <div class="text-3xl font-bold text-[#2a2320]">{{ $this->getStudentCourseProgress() }}%</div>
            <div class="mt-1 text-sm font-semibold text-[#2a2320]">{{ __('professor.course_progress') }}</div>
        </div>

        <div class="rounded-xl bg-[#f8c34f] px-5 py-4 text-center shadow-md">
            <div class="text-3xl font-bold text-[#2a2320]">{{ $this->getStudentAssignmentCompletion() }}%</div>
            <div class="mt-1 text-sm font-semibold text-[#2a2320]">{{ __('professor.assignment_completion') }}</div>
        </div>

        <div class="rounded-xl bg-[#f8c34f] px-5 py-4 text-center shadow-md">
            @if($this->getStudentAverageGrade())
                <div class="text-3xl font-bold text-[#2a2320]">{{ $this->getStudentAverageGrade() }}</div>
                <div class="mt-1 text-sm font-semibold text-[#2a2320]">{{ __('professor.average_grade') }}</div>
            @else
                <div class="text-3xl font-bold text-[#2a2320]">-</div>
                <div class="mt-1 text-sm font-semibold text-[#2a2320]">{{ __('professor.no_grades_yet') }}</div>
            @endif
        </div>
    </div>

    <!-- Lesson Progress -->
    @php
        $lessons = $course->orderedLessons()->get();
    @endphp

    <div class="mt-6">
        <h3 class="text-lg font-semibold text-white">{{ __('professor.lesson_progress') }}</h3>

        @if($lessons->count() > 0)
            <div class="mt-4 space-y-3">
                @foreach($lessons as $lesson)
                    @php
                        $progress = $student->lessonProgress()->where('lesson_id', $lesson->id)->first();
                        $isCompleted = $progress ? $progress->is_completed : false;
                        $watchTime = $progress ? $progress->watch_time_seconds : 0;
                    @endphp

                    <div class="flex items-center justify-between rounded-lg border border-white/90 bg-transparent px-4 py-3">
                        <h4 class="text-sm font-semibold text-white">{{ $lesson->title }}</h4>

                        @if($isCompleted)
                            <span class="inline-flex items-center gap-2 rounded-lg bg-[#f8c34f] px-4 py-2 text-xs font-bold text-[#2a2320] shadow-sm">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                {{ __('professor.completed') }}
                            </span>
                        @elseif($watchTime > 0)
                            <span class="inline-flex items-center gap-2 rounded-lg bg-[#f8c34f] px-4 py-2 text-xs font-bold text-[#2a2320] shadow-sm">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                </svg>
                                {{ __('professor.in_progress') }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 rounded-lg bg-[#f8c34f] px-4 py-2 text-xs font-bold text-[#2a2320] shadow-sm">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                </svg>
                                {{ __('professor.not_started') }}
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-8 text-center text-white/60">{{ __('professor.no_lessons_available') }}</div>
        @endif
    </div>

    <!-- Assignment Submissions -->
    <div class="mt-8">
        <h3 class="text-lg font-semibold text-white">{{ __('professor.assignment_submissions') }}</h3>

        <div class="mt-4">
            @if($course->assignments->count() > 0)
                <div class="space-y-4">
                    @foreach($course->assignments as $assignment)
                        @php
                            $isAuthorized = $course->isModular()
                                ? ($assignment->lesson && in_array($assignment->lesson->module_id, $accessibleModuleIds, true))
                                : true;
                            $submission = $student->submissions()->where('assignment_id', $assignment->id)->first();
                        @endphp

                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h5 class="font-medium text-gray-900">{{ $assignment->title }}</h5>
                                        @if(!$isAuthorized)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                {{ __('professor.read_only') }}
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-sm text-gray-600 mt-1">{{ $assignment->description }}</p>

                                    @if($assignment->due_date)
                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ __('professor.due') }}: {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \\d\\e M \\d\\e Y') }}
                                            @if($assignment->isOverdueInStudentContext($submission))
                                                <span class="text-red-600 font-medium">({{ __('professor.overdue') }})</span>
                                            @endif
                                        </p>
                                    @endif

                                    <p class="text-sm text-gray-500 mt-1">{{ __('professor.max_grade') }}: {{ $assignment->max_grade }}</p>
                                </div>

                                <div class="text-right">
                                    @if($submission)
                                        @if($submission->isGraded())
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                {{ $submission->grade }}/{{ $assignment->max_grade }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 rounded-full bg-[#f8c34f] px-5 py-2 text-xs font-bold text-[#2a2320] shadow-sm shrink-0">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5" />
                                                </svg>
                                                {{ __('professor.submitted') }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full bg-[#f8c34f] px-5 py-2 text-xs font-bold text-[#2a2320] shadow-sm shrink-0">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            {{ __('professor.not_submitted') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if($submission)
                                <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                                    <h6 class="font-medium text-gray-900 mb-2">{{ __('professor.student_answer') }}:</h6>
                                    <div class="prose max-w-none text-sm text-gray-700">
                                        {!! nl2br(e($submission->content)) !!}
                                    </div>

                                    <!-- File Attachments -->
                                    @if($submission->fileAttachments && $submission->fileAttachments->count() > 0)
                                        <div class="mt-4">
                                            <h6 class="font-medium text-gray-900 mb-2">{{ __('professor.attached_files') }}:</h6>
                                            <div class="space-y-2">
                                                @foreach($submission->fileAttachments as $attachment)
                                                    <div class="flex items-center justify-between bg-white rounded-lg p-3 border border-gray-200">
                                                        <div class="flex items-center space-x-3">
                                                            @if($attachment->isImage())
                                                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                                </svg>
                                                            @elseif($attachment->isPdf())
                                                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                                </svg>
                                                            @elseif($attachment->isExcel())
                                                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                                </svg>
                                                            @else
                                                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                                </svg>
                                                            @endif

                                                            <div>
                                                                <div class="text-sm font-medium text-gray-900">{{ $attachment->original_filename }}</div>
                                                                <div class="text-xs text-gray-500">{{ $attachment->formatted_file_size }}</div>
                                                            </div>
                                                        </div>

                                                        <div class="flex items-center space-x-2">
                                                            <a href="{{ $attachment->file_url }}" target="_blank"
                                                               class="inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                                </svg>
                                                                {{ __('professor.view_file') }}
                                                            </a>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <div class="mt-3 text-xs text-gray-500">
                                        {{ __('professor.submitted_at') }}: {{ $submission->submitted_at?->userFormat('d \\d\\e M \\d\\e Y H:i') }}
                                    </div>
                                </div>

                                @if($submission->isGraded())
                                    <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <span class="font-medium text-green-900">{{ __('professor.grade') }}: {{ $submission->grade }}/{{ $assignment->max_grade }}</span>
                                            </div>

                                            @if($isAuthorized)
                                                <flux:button
                                                    type="button"
                                                    wire:click="showGrading({{ $submission->id }})"
                                                    variant="ghost"
                                                    class="!text-green-600 hover:!text-green-800 !px-0"
                                                >
                                                    {{ __('professor.edit_grade') }}
                                                </flux:button>
                                            @endif
                                        </div>

                                        @if($submission->feedback)
                                            <div class="mt-2 text-sm text-green-700">
                                                <strong>{{ __('professor.feedback') }}:</strong> {{ $submission->feedback }}
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    @if($isAuthorized)
                                        <div class="mt-3">
                                            <flux:button
                                                type="button"
                                                wire:click="showGrading({{ $submission->id }})"
                                                variant="primary"
                                                class="!bg-[#e54a2a] hover:!bg-[#d43e20]"
                                            >
                                                {{ __('professor.grade_submission') }}
                                            </flux:button>
                                        </div>
                                    @else
                                        <div class="mt-3 p-3 bg-gray-50 border border-gray-200 rounded-lg">
                                            <div class="text-sm text-gray-600">
                                                {{ __('professor.submission_pending_grading') }}
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">{{ __('professor.no_assignments_available') }}</div>
            @endif
        </div>
    </div>

    <!-- Grading Modal -->
    @include('livewire.professor.modals.student-grading')
</div>

