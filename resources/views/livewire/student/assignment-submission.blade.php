<div class="border-t border-gray-200 pt-4">
    <!-- Flash Messages -->
    @if (session()->has('message'))
        <flux:callout variant="success" icon="check-circle">
            <flux:callout.heading>{{ __('admin.success') ?? __('ui.success') ?? 'Success' }}</flux:callout.heading>
            <flux:callout.text>{{ session('message') }}</flux:callout.text>
        </flux:callout>
    @endif
    
    @if (session()->has('error'))
        <flux:callout variant="danger" icon="x-circle">
            <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
            <flux:callout.text>{{ session('error') }}</flux:callout.text>
        </flux:callout>
    @endif

    @if($submission)
        <!-- Existing Submission -->
        <div class="mb-4">
            <h6 class="font-medium text-gray-900 mb-2">Your Submission</h6>
            <div class="bg-gray-50 rounded-lg p-3 mb-3">
                <div class="prose max-w-none text-sm text-gray-700">
                    {!! nl2br(e($submission->content)) !!}
                </div>
            </div>
            
            <!-- Display attached files if any -->
            @if($submission->fileAttachments->count() > 0)
                <div class="mt-3">
                    <h6 class="font-medium text-gray-900 mb-2">Attached Files</h6>
                    <div class="space-y-2">
                        @foreach($submission->fileAttachments as $attachment)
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
            
            @if($submission->isGraded())
                <!-- Grade Display -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="font-medium text-green-900">Grade: {{ $submission->grade }}/{{ $assignment->max_grade }}</span>
                            <span class="text-green-600 ml-2">({{ $submission->grade_percentage }}% - {{ $submission->grade_letter }})</span>
                        </div>
                        <button wire:click="showSubmission" class="text-green-600 hover:text-green-800 text-sm cursor-pointer">
                            View Details
                        </button>
                    </div>
                    @if($submission->feedback)
                        <div class="mt-2 text-sm text-green-700">
                            <strong>Feedback:</strong> {{ $submission->feedback }}
                        </div>
                    @endif
                </div>
            @else
                <!-- Submitted but not graded -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-yellow-800">Submitted and waiting for grading</span>
                        <button wire:click="showSubmission" class="text-yellow-600 hover:text-yellow-800 text-sm cursor-pointer">
                            View Details
                        </button>
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Update Submission Form -->
        @if($this->canSubmit())
            <div class="border-t border-gray-200 pt-4">
                <h6 class="font-medium text-gray-900 mb-2">Update Submission</h6>
                <div class="space-y-3">
                    <div>
                        <x-flux::textarea wire:model="content" rows="4" placeholder="Update your answer..." />
                        @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-end">
                        <x-loading-button 
                            wire:click="submitAssignment" 
                            :loading="$isSubmitting"
                            loading-text="Updating..."
                            variant="primary"
                        >
                            Update Submission
                        </x-loading-button>
                    </div>
                    
                    <!-- File Upload Section for Updates -->
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <h6 class="font-medium text-gray-900 mb-2">{{ __('student.manage_attached_files') ?? 'Manage Attached Files' }}</h6>
                        <p class="text-sm text-gray-600 mb-3">You can add, remove, or replace files attached to your submission.</p>
                        <livewire:components.file-upload 
                            :attachable-type="'App\Models\Submission'" 
                            :attachable-id="$submission->id" 
                            :uploaded-by="auth()->id()" />
                    </div>
                </div>
            </div>
        @endif
    @else
        <!-- New Submission Form -->
        <div>
            <h6 class="font-medium text-gray-900 mb-2">Submit Your Answer</h6>
            <div class="space-y-4">
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Your Answer</label>
                    <textarea 
                        wire:model="content" 
                        rows="4" 
                        placeholder="Write your answer here..." 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        @if($isSubmitting) disabled @endif
                    ></textarea>
                    @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div class="flex justify-end">
                    <x-loading-button 
                        wire:click="submitAssignment" 
                        :loading="$isSubmitting"
                        loading-text="Submitting..."
                        variant="success"
                    >
                        Submit Assignment
                    </x-loading-button>
                </div>
                
                <!-- File Upload Section -->
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <h6 class="font-medium text-gray-900 mb-2">Attach Files (Optional)</h6>
                    <p class="text-sm text-gray-600 mb-3">You can attach PDF files, images, or other documents to support your answer.</p>
                    <livewire:components.file-upload 
                        :attachable-type="'App\Models\Submission'" 
                        :attachable-id="$submission ? $submission->id : 0" 
                        :uploaded-by="auth()->id()" />
                </div>
            </div>
        </div>
    @endif

    <!-- Submission Details Modal -->
    <x-flux::modal wire:model="showSubmissionModal">
        <x-slot name="title">{{ __('student.submission_details') ?? 'Submission Details' }}</x-slot>
        
        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Your Answer</h4>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <div class="prose max-w-none text-sm text-gray-700">
                            {!! nl2br(e($submission?->content)) !!}
                        </div>
                    </div>
                </div>
                
                @if($submission?->isGraded())
                    <div>
                        <h4 class="font-medium text-gray-900 mb-2">Grade & Feedback</h4>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                            <div class="text-green-900">
                                <p><strong>Grade:</strong> {{ $submission->grade }}/{{ $assignment->max_grade }} ({{ $submission->grade_percentage }}%)</p>
                                <p><strong>Letter Grade:</strong> {{ $submission->grade_letter }}</p>
                                @if($submission->feedback)
                                    <p class="mt-2"><strong>Feedback:</strong></p>
                                    <p class="mt-1">{{ $submission->feedback }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
                
                <div class="text-sm text-gray-500">
                    <p><strong>Submitted:</strong> {{ $submission?->submitted_at?->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') ?: 'Not submitted' }}</p>
                    @if($submission?->graded_at)
                        <p><strong>Graded:</strong> {{ $submission->graded_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') }}</p>
                    @endif
                </div>
            </div>
        </x-slot>
        
        <x-slot name="footer">
            <x-flux::button wire:click="showSubmissionModal = false" variant="outline">Close</x-flux::button>
        </x-slot>
    </x-flux::modal>
</div>
