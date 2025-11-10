<div class="bg-white rounded-lg shadow-sm">
    <!-- Assignment Details -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center space-x-4 text-sm text-gray-500">
            @if($assignment->due_date)
                <span>{{ __('student.due') }}: {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</span>
            @endif
            <span>{{ __('student.max_grade') }}: {{ $assignment->max_grade }}</span>
            @if($assignment->lesson)
                <span>{{ __('student.lesson') }}: {{ $assignment->lesson->title }}</span>
            @endif
        </div>
    </div>

    <!-- Assignment Content -->
    <div class="p-6">
        <!-- Assignment Description -->
        <div class="mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('student.assignment_description') }}</h3>
            <div class="prose max-w-none text-gray-900">
                @if($assignment->description && trim($assignment->description) !== '')
                    {!! nl2br(e($assignment->description)) !!}
                @else
                    <div class="text-gray-500 italic">
                        {{ __('student.no_description_provided') ?? 'No description provided for this assignment.' }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Assignment Files -->
        @if($assignment->fileAttachments->count() > 0)
            <div class="mb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('student.assignment_files') }}</h3>
                <div class="space-y-3">
                    @foreach($assignment->fileAttachments as $attachment)
                        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3 border">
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
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"></path>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                @endif
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $attachment->original_filename }}</p>
                                    <p class="text-xs text-gray-500">{{ $attachment->formatted_file_size }} • {{ __('student.uploaded_by') }} {{ $attachment->uploader->name }}</p>
                                </div>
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

        <!-- Status Display -->
        @php $status = $this->getAssignmentStatus() @endphp
        @if($status === 'not_started')
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3.586l.707.707a1 1 0 001.414-1.414l-2-2a1 1 0 00-1.414 0l-2 2a1 1 0 001.414 1.414L9 10.586V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">{{ __('student.assignment_not_started') }}</h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <p>{{ __('student.assignment_not_started_message') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @elseif($status === 'submitted')
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">{{ __('student.assignment_submitted') }}</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <p>{{ __('student.assignment_submitted_message') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @elseif($status === 'graded')
            <div class="bg-green-50 border border-green-300 rounded-lg p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-semibold text-green-900">{{ __('student.assignment_graded') }}</h3>
                        <div class="mt-2 text-sm text-green-800">
                            <p>{{ __('student.assignment_graded_message') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Submission Section -->
        @if($submission)
            <!-- Existing Submission -->
            <div class="mb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('student.your_submission') }}</h3>
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <div class="prose max-w-none text-sm text-gray-700">
                        {!! nl2br(e($submission->content)) !!}
                    </div>
                </div>
                
                @if($submission->grade !== null)
                    <!-- Grade Display -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-medium text-green-900">{{ __('student.grade') }}: {{ $submission->grade }}/{{ $assignment->max_grade }}</span>
                                <span class="text-green-600 ml-2">({{ round(($submission->grade / $assignment->max_grade) * 100, 1) }}%)</span>
                            </div>
                            <button wire:click="showSubmission" class="text-green-600 hover:text-green-800 text-sm cursor-pointer">
                                {{ __('student.view_details') }}
                            </button>
                        </div>
                        @if($submission->feedback)
                            <div class="mt-2 text-sm text-green-700">
                                <strong>{{ __('student.feedback') }}:</strong> {{ $submission->feedback }}
                            </div>
                        @endif
                    </div>
                @else
                    <!-- Submitted but not graded -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-yellow-800">{{ __('student.submitted_waiting_grading') }}</span>
                            <button wire:click="showSubmission" class="text-yellow-600 hover:text-yellow-800 text-sm cursor-pointer">
                                {{ __('student.view_details') }}
                            </button>
                        </div>
                    </div>
                @endif
            </div>
            
            <!-- Update Submission Form -->
            @if($this->canSubmit())
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('student.update_submission') }}</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">{{ __('student.your_answer') }}</label>
                            <textarea wire:model="content" rows="6" placeholder="{{ __('student.update_answer_placeholder') }}" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-500"></textarea>
                            @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- File Upload Section for Updates -->
                        <div class="border-t border-gray-200 pt-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-sm font-medium text-gray-900">{{ __('student.attach_files') }} <span class="text-gray-500">({{ __('student.optional') }})</span></h4>
                                <button type="button" wire:click="$set('showFileUpload', true)" 
                                        class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    {{ __('student.upload_files') }}
                                </button>
                            </div>
                            
                            <!-- File Upload Modal -->
                            @if($showFileUpload)
                                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                    <div class="flex items-center justify-between mb-3">
                                        <h5 class="text-sm font-medium text-gray-900">{{ __('student.select_files') }}</h5>
                                        <button type="button" wire:click="$set('showFileUpload', false)" 
                                                class="inline-flex items-center px-2 py-1 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            {{ __('student.close') }}
                                        </button>
                                    </div>
                                    
                                    <input type="file" wire:model="files" multiple 
                                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    
                                    @error('files.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    
                                    <div class="mt-2 text-xs text-gray-500">
                                        {{ __('student.file_upload_info') }}
                                    </div>
                                    
                                    @if(!empty($files))
                                        <div class="mt-3">
                                            <div class="text-sm font-medium text-gray-900 mb-2">{{ __('student.selected_files') }}:</div>
                                            <ul class="space-y-1">
                                                @foreach($files as $file)
                                                    <li class="text-sm text-gray-600">{{ $file->getClientOriginalName() }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            @endif
                            
                            <!-- Display uploaded files -->
                            @if($submission && $submission->fileAttachments->count() > 0)
                                <div class="space-y-2">
                                    @foreach($submission->fileAttachments as $attachment)
                                        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-2 border">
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
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ $attachment->file_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                </a>
                                                @if($this->canSubmit())
                                                    <button wire:click="removeFile({{ $attachment->id }})" 
                                                            class="text-red-600 hover:text-red-800 text-sm">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="flex justify-end">
                            <button wire:click="submitAssignment" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors duration-150 cursor-pointer">
                                {{ __('student.update_submission') }}
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        @else
            <!-- New Submission Form -->
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('student.submit_your_answer') }}</h3>
                <div class="space-y-4">
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">{{ __('student.your_answer') }}</label>
                        <textarea wire:model="content" rows="6" placeholder="{{ __('student.write_answer_placeholder') }}" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-gray-900 placeholder-gray-500"></textarea>
                        @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                        <!-- File Upload Section -->
                        <div class="border-t border-gray-200 pt-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-sm font-medium text-gray-900">{{ __('student.attach_files') }} <span class="text-gray-500">({{ __('student.optional') }})</span></h4>
                                <button type="button" wire:click="$set('showFileUpload', true)" 
                                        class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    {{ __('student.upload_files') }}
                                </button>
                            </div>
                        
                        <!-- File Upload Modal -->
                        @if($showFileUpload)
                            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                <div class="flex items-center justify-between mb-3">
                                    <h5 class="text-sm font-medium text-gray-900">{{ __('student.select_files') }}</h5>
                                    <button type="button" wire:click="$set('showFileUpload', false)" 
                                            class="inline-flex items-center px-2 py-1 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        {{ __('student.close') }}
                                    </button>
                                </div>
                                
                                <input type="file" wire:model="files" multiple 
                                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                
                                @error('files.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                
                                <div class="mt-2 text-xs text-gray-500">
                                    {{ __('student.file_upload_info') }}
                                </div>
                                
                                @if(!empty($files))
                                    <div class="mt-3">
                                        <div class="text-sm font-medium text-gray-900 mb-2">{{ __('student.selected_files') }}:</div>
                                        <ul class="space-y-1">
                                            @foreach($files as $file)
                                                <li class="text-sm text-gray-600">{{ $file->getClientOriginalName() }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        @endif
                        
                        <!-- Display uploaded files -->
                        @if($submission && $submission->fileAttachments->count() > 0)
                            <div class="space-y-2">
                                @foreach($submission->fileAttachments as $attachment)
                                    <div class="flex items-center justify-between bg-gray-50 rounded-lg p-2 border">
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
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ $attachment->file_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>
                                            @if($this->canSubmit())
                                                <button wire:click="removeFile({{ $attachment->id }})" 
                                                        class="text-red-600 hover:text-red-800 text-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    
                    <div class="flex justify-end">
                        <button wire:click="submitAssignment" 
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md transition-colors duration-150 cursor-pointer">
                            {{ __('student.submit_assignment') }}
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Success Message -->
        @if(session()->has('message'))
            <flux:callout variant="success" icon="check-circle">
                <flux:callout.heading>{{ __('admin.success') ?? __('ui.success') ?? 'Success' }}</flux:callout.heading>
                <flux:callout.text>{{ session('message') }}</flux:callout.text>
            </flux:callout>
        @endif
    </div>

    <!-- Submission Details Modal -->
    @if($submission)
        <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-50" 
             style="background-color: rgba(0, 0, 0, 0.5);" 
             {{ $showSubmissionModal ? '' : 'hidden' }}
             wire:click="closeSubmissionModal"
             x-data="{ open: @entangle('showSubmissionModal') }"
             x-show="open"
             x-on:keydown.escape.window="open = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white"
                 wire:click.stop
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('student.submission_details') }}</h3>
                        <button wire:click="closeSubmissionModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <h4 class="font-medium text-gray-900 mb-2">{{ __('student.your_answer') }}</h4>
                            <div class="bg-gray-50 rounded-lg p-3">
                                <div class="prose max-w-none text-sm text-gray-700">
                                    {!! nl2br(e($submission->content)) !!}
                                </div>
                            </div>
                        </div>
                        
                        <!-- Display attached files if any -->
                        @if($submission->fileAttachments->count() > 0)
                            <div>
                                <h4 class="font-medium text-gray-900 mb-2">{{ __('student.attached_files') }}</h4>
                                <div class="space-y-2">
                                    @foreach($submission->fileAttachments as $attachment)
                                        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-2 border">
                                            <div class="flex items-center space-x-2">
                                                @if($attachment->isImage())
                                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                @elseif($attachment->isPdf())
                                                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                @elseif($attachment->isExcel())
                                                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"></path>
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
                        
                        @if($submission->grade !== null)
                            <div>
                                <h4 class="font-medium text-gray-900 mb-2">{{ __('student.grade_feedback') }}</h4>
                                <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                    <div class="text-green-900">
                                        <p><strong>{{ __('student.grade') }}:</strong> {{ $submission->grade }}/{{ $assignment->max_grade }} ({{ round(($submission->grade / $assignment->max_grade) * 100, 1) }}%)</p>
                                        @if($submission->feedback)
                                            <p class="mt-2"><strong>{{ __('student.feedback') }}:</strong></p>
                                            <p class="mt-1">{{ $submission->feedback }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="text-sm text-gray-500">
                            <p><strong>{{ __('student.submitted') }}:</strong> {{ $submission->submitted_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') }}</p>
                            @if($submission->graded_at)
                                <p><strong>{{ __('student.graded') }}:</strong> {{ $submission->graded_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') }}</p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mt-6 flex justify-end">
                        <button wire:click="closeSubmissionModal" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md transition-colors duration-150">
                            {{ __('student.close') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
