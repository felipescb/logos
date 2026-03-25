@if($showGradingModal && $selectedSubmission)
    <div class="fixed inset-0 bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-50" id="gradingModal">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white modal-scope">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('professor.grade_assignment') }}</h3>
                    <button wire:click="closeGradingModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Submission Details -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-gray-900 mb-2">{{ __('professor.student_submission') ?? 'Student Submission' }}</h4>
                    <div class="text-sm text-gray-600 mb-3">
                        <p><strong>{{ __('professor.student') }}:</strong> {{ $selectedSubmission->student->name }}</p>
                        <p><strong>{{ __('professor.assignment') }}:</strong> {{ $selectedSubmission->assignment->title }}</p>
                        <p><strong>{{ __('professor.submitted') }}:</strong> {{ $selectedSubmission->submitted_at->userFormat('d \d\e M \d\e Y H:i') }}</p>
                        @if($selectedSubmission->grade !== null)
                            <p><strong>{{ __('professor.current_grade') ?? 'Current Grade' }}:</strong> {{ $selectedSubmission->grade }}/{{ $selectedSubmission->assignment->max_grade }} ({{ round(($selectedSubmission->grade / $selectedSubmission->assignment->max_grade) * 100, 1) }}%)</p>
                        @endif
                    </div>
                    
                    <div class="border-t border-gray-200 pt-3">
                        <h5 class="font-medium text-gray-900 mb-2">{{ __('professor.student_answer') }}:</h5>
                        <div class="bg-white rounded border p-3 text-sm text-gray-700">
                            {!! nl2br(e($selectedSubmission->content)) !!}
                        </div>
                    </div>
                    
                    <!-- Display attached files if any -->
                    @if($selectedSubmission->fileAttachments->count() > 0)
                        <div class="border-t border-gray-200 pt-3">
                            <h5 class="font-medium text-gray-900 mb-2">{{ __('professor.attached_files') }}:</h5>
                            <div class="space-y-2">
                                @foreach($selectedSubmission->fileAttachments as $attachment)
                                    <div class="flex items-center justify-between bg-white rounded-lg p-2 border">
                                        <div class="flex items-center space-x-2">
                                            @if($attachment->isImage())
                                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            @elseif($attachment->isPdf())
                                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            @endif
                                            <span class="text-sm text-gray-700">{{ $attachment->original_filename }}</span>
                                            <span class="text-xs text-gray-500">({{ $attachment->formatted_file_size }})</span>
                                        </div>
                                        <a href="{{ $attachment->file_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Assignment Statistics -->
                @php $assignmentStats = $this->getAssignmentStats($selectedSubmission->assignment->id) @endphp
                @if($assignmentStats)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-blue-900 mb-3">{{ __('professor.assignment_overview') ?? 'Assignment Overview' }}</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div class="text-center">
                            <div class="text-lg font-semibold text-blue-600">{{ $assignmentStats['submitted_count'] }}/{{ $assignmentStats['total_students'] }}</div>
                            <div class="text-blue-700">{{ __('professor.submitted') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-semibold text-green-600">{{ $assignmentStats['graded_count'] }}</div>
                            <div class="text-green-700">{{ __('professor.graded') ?? 'Graded' }}</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-semibold text-yellow-600">{{ $assignmentStats['pending_count'] }}</div>
                            <div class="text-yellow-700">{{ __('professor.pending') ?? 'Pending' }}</div>
                        </div>
                        @if($assignmentStats['average_grade'])
                        <div class="text-center">
                            <div class="text-lg font-semibold text-purple-600">{{ $assignmentStats['average_grade'] }}</div>
                            <div class="text-purple-700">{{ __('professor.avg_grade') ?? 'Avg Grade' }}</div>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Error Messages -->
                @if ($gradingErrorMessage)
                    <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm text-red-800">{{ $gradingErrorMessage }}</p>
                            </div>
                            <div class="ml-auto pl-3">
                                <div class="-mx-1.5 -my-1.5">
                                    <button wire:click="$set('gradingErrorMessage', '')" class="inline-flex bg-red-50 rounded-md p-1.5 text-red-500 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-red-50 focus:ring-red-600">
                                        <span class="sr-only">Dismiss</span>
                                        <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                
                <!-- Grading Form -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                    <div class="md:col-span-1">
                        <label for="grade" class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('professor.grade') }} ({{ __('professor.max') }}: {{ $selectedSubmission->assignment->max_grade }})
                        </label>
                        <input 
                            wire:model.live.debounce.250ms="grade" 
                            type="number" 
                            id="grade" 
                            min="0" 
                            max="{{ $selectedSubmission->assignment->max_grade }}" 
                            step="0.1"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isGrading) disabled @endif
                        />
                        <p class="mt-1 text-xs text-gray-500">{{ __('professor.grade_input_hint', ['max' => $selectedSubmission->assignment->max_grade]) }}</p>
                        @error('grade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="feedback" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.feedback') }} ({{ __('professor.optional') }})</label>
                        <textarea 
                            wire:model="feedback" 
                            id="feedback" 
                            rows="5" 
                            placeholder="{{ __('professor.feedback_placeholder') ?? 'Provide constructive feedback to help the student improve...' }}" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isGrading) disabled @endif
                        ></textarea>
                        @error('feedback') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button 
                        wire:click="closeGradingModal" 
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer disabled:opacity-50"
                        @if($isGrading) disabled @endif
                    >
                        {{ __('professor.cancel') }}
                    </button>
                    
                    <x-loading-button 
                        wire:click="saveGrade"
                        :loading="$isGrading"
                        loading-text="{{ __('professor.saving') ?? 'Saving...' }}"
                        variant="success"
                    >
                        {{ __('professor.save_grade') }}
                    </x-loading-button>
                </div>
            </div>
        </div>
    </div>
@endif


