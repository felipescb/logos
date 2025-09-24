<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start mb-4">
            <div class="flex items-center space-x-4">
                <x-avatar :user="$student" size="xl" />
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <button wire:click="backToStudents" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $student->name }}</h1>
                    </div>
                    <p class="text-gray-600">{{ $student->email }}</p>
                    <p class="text-sm text-gray-500 mt-1">{{ __('professor.course') }}: {{ $course->name }}</p>
                </div>
            </div>
            <button wire:click="backToStudents" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                {{ __('professor.back_to_students') }}
            </button>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session()->has('message'))
        <x-flash-message type="success">
            {{ session('message') }}
        </x-flash-message>
    @endif

    @if(session()->has('error'))
        <x-flash-message type="error">
            {{ session('error') }}
        </x-flash-message>
    @endif

    <!-- Student Progress Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $this->getStudentCourseProgress() }}%</div>
                <div class="text-sm text-gray-600">{{ __('professor.course_progress') }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ $this->getStudentAssignmentCompletion() }}%</div>
                <div class="text-sm text-gray-600">{{ __('professor.assignment_completion') }}</div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-center">
                @if($this->getStudentAverageGrade())
                    <div class="text-2xl font-bold text-purple-600">{{ $this->getStudentAverageGrade() }}%</div>
                    <div class="text-sm text-gray-600">{{ __('professor.average_grade') }}</div>
                @else
                    <div class="text-2xl font-bold text-gray-400">-</div>
                    <div class="text-sm text-gray-600">{{ __('professor.no_grades_yet') }}</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Lesson Progress -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">{{ __('professor.lesson_progress') }}</h3>
        </div>
        <div class="p-6">
            @if($course->lessons->count() > 0)
                <div class="space-y-4">
                    @foreach($course->lessons as $lesson)
                        @php
                            $progress = $student->lessonProgress()->where('lesson_id', $lesson->id)->first();
                            $isCompleted = $progress ? $progress->is_completed : false;
                            $watchTime = $progress ? $progress->watch_time_seconds : 0;
                        @endphp
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h4 class="font-medium text-gray-900">{{ $lesson->title }}</h4>
                                    @if($isCompleted)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ __('professor.completed') }}
                                        </span>
                                    @elseif($watchTime > 0)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ __('professor.in_progress') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ __('professor.not_started') }}
                                        </span>
                                    @endif
                                </div>
                                @if($lesson->duration_minutes)
                                    <div class="text-sm text-gray-500">
                                        {{ __('professor.duration') }}: {{ $lesson->formatted_duration }}
                                        @if($watchTime > 0)
                                            • {{ __('professor.watched') }}: {{ gmdate('H:i:s', $watchTime) }}
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <div class="text-right">
                                @if($progress && $progress->last_accessed_at)
                                    <div class="text-xs text-gray-500">
                                        {{ __('professor.last_accessed') }}: {{ $progress->last_accessed_at->diffForHumans() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">{{ __('professor.no_lessons_available') }}</div>
            @endif
        </div>
    </div>

    <!-- Assignment Submissions -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">{{ __('professor.assignment_submissions') }}</h3>
        </div>
        <div class="p-6">
            @if($course->assignments->count() > 0)
                <div class="space-y-4">
                    @foreach($course->assignments as $assignment)
                        @php
                            $submission = $student->submissions()->where('assignment_id', $assignment->id)->first();
                        @endphp
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h5 class="font-medium text-gray-900">{{ $assignment->title }}</h5>
                                    <p class="text-sm text-gray-600 mt-1">{{ $assignment->description }}</p>
                                    @if($assignment->due_date)
                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ __('professor.due') }}: {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}
                                            @if($assignment->isOverdue())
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
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                {{ __('professor.submitted') }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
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
                                                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                                </svg>
                                                            @elseif($attachment->isPdf())
                                                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                                </svg>
                                                            @elseif($attachment->isExcel())
                                                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                                </svg>
                                                            @else
                                                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                        {{ __('professor.submitted_at') }}: {{ $submission->submitted_at?->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') }}
                                    </div>
                                </div>
                                
                                @if($submission->isGraded())
                                    <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <span class="font-medium text-green-900">{{ __('professor.grade') }}: {{ $submission->grade }}/{{ $assignment->max_grade }}</span>
                                                <span class="text-green-600 ml-2">({{ $submission->grade_percentage }}% - {{ $submission->grade_letter }})</span>
                                            </div>
                                            <button wire:click="showGrading({{ $submission->id }})" class="text-green-600 hover:text-green-800 text-sm cursor-pointer">
                                                {{ __('professor.edit_grade') }}
                                            </button>
                                        </div>
                                        @if($submission->feedback)
                                            <div class="mt-2 text-sm text-green-700">
                                                <strong>{{ __('professor.feedback') }}:</strong> {{ $submission->feedback }}
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="mt-3">
                                        <button wire:click="showGrading({{ $submission->id }})" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm">
                                            {{ __('professor.grade_submission') }}
                                        </button>
                                    </div>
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
@if($showGradingModal && $selectedSubmission)
    <div class="fixed inset-0 bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full" style="z-index: 999999 !important; position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; bottom: 0 !important; width: 100vw !important; height: 100vh !important;" wire:click="closeGradingModal">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-2xl rounded-md bg-white" style="z-index: 1000000 !important; background-color: white !important; position: relative !important;" wire:click.stop="">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('professor.grade_assignment') }}</h3>
                    <button wire:click="closeGradingModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.student') }}</label>
                        <div class="text-sm text-gray-900">{{ $selectedSubmission->student->name }}</div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.assignment') }}</label>
                        <div class="text-sm text-gray-900">{{ $selectedSubmission->assignment->title }}</div>
                    </div>
                    
                    <div>
                        <label for="grade" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.grade') }} ({{ __('professor.max') }}: {{ $selectedSubmission->assignment->max_grade }})</label>
                        <input 
                            wire:model="grade" 
                            type="number" 
                            id="grade" 
                            min="0" 
                            max="{{ $selectedSubmission->assignment->max_grade }}" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            {{ $isGrading ? 'disabled' : '' }}
                        />
                        @error('grade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="feedback" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.feedback') }} ({{ __('professor.optional') }})</label>
                        <textarea 
                            wire:model="feedback" 
                            id="feedback" 
                            rows="3" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            {{ $isGrading ? 'disabled' : '' }}
                        ></textarea>
                        @error('feedback') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button 
                        wire:click="closeGradingModal" 
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
                        {{ $isGrading ? 'disabled' : '' }}
                    >
                        {{ __('professor.cancel') }}
                    </button>
                    
                    <x-loading-button 
                        wire:click="saveGrade"
                        :loading="$isGrading"
                        loading-text="{{ __('professor.saving') }}..."
                        variant="primary"
                    >
                        {{ __('professor.save_grade') }}
                    </x-loading-button>
                </div>
            </div>
        </div>
    </div>
@endif
</div>