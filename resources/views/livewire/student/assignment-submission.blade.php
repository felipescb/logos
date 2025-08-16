<div class="border-t border-gray-200 pt-4">
    @if($submission)
        <!-- Existing Submission -->
        <div class="mb-4">
            <h6 class="font-medium text-gray-900 mb-2">Your Submission</h6>
            <div class="bg-gray-50 rounded-lg p-3 mb-3">
                <div class="prose max-w-none text-sm text-gray-700">
                    {!! nl2br(e($submission->content)) !!}
                </div>
            </div>
            
            @if($submission->isGraded())
                <!-- Grade Display -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="font-medium text-green-900">Grade: {{ $submission->grade }}/{{ $assignment->max_grade }}</span>
                            <span class="text-green-600 ml-2">({{ $submission->grade_percentage }}% - {{ $submission->grade_letter }})</span>
                        </div>
                        <button wire:click="showSubmission" class="text-green-600 hover:text-green-800 text-sm">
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
                        <button wire:click="showSubmission" class="text-yellow-600 hover:text-yellow-800 text-sm">
                            View Details
                        </button>
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Update Submission Form -->
        @if($canSubmit())
            <div class="border-t border-gray-200 pt-4">
                <h6 class="font-medium text-gray-900 mb-2">Update Submission</h6>
                <div class="space-y-3">
                    <div>
                        <x-flux::textarea wire:model="content" rows="4" placeholder="Update your answer..." />
                        @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-end">
                        <x-flux::button wire:click="submitAssignment" class="bg-blue-600 hover:bg-blue-700">
                            Update Submission
                        </x-flux::button>
                    </div>
                </div>
            </div>
        @endif
    @else
        <!-- New Submission Form -->
        <div>
            <h6 class="font-medium text-gray-900 mb-2">Submit Your Answer</h6>
            <div class="space-y-3">
                <div>
                    <x-flux::textarea wire:model="content" rows="4" placeholder="Write your answer here..." />
                    @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-between items-center">
                    <div class="text-sm text-gray-500">
                        @if($isOverdue())
                            <span class="text-red-600 font-medium">This assignment is overdue</span>
                        @elseif($assignment->due_date)
                            Due: {{ $assignment->due_date->format('M d, Y') }}
                        @endif
                    </div>
                    <x-flux::button wire:click="submitAssignment" class="bg-green-600 hover:bg-green-700">
                        Submit Assignment
                    </x-flux::button>
                </div>
            </div>
        </div>
    @endif

    <!-- Submission Details Modal -->
    <x-flux::modal wire:model="showSubmissionModal">
        <x-slot name="title">Submission Details</x-slot>
        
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
                    <p><strong>Submitted:</strong> {{ $submission?->submitted_at?->format('M d, Y H:i') ?: 'Not submitted' }}</p>
                    @if($submission?->graded_at)
                        <p><strong>Graded:</strong> {{ $submission->graded_at->format('M d, Y H:i') }}</p>
                    @endif
                </div>
            </div>
        </x-slot>
        
        <x-slot name="footer">
            <x-flux::button wire:click="showSubmissionModal = false" variant="secondary">Close</x-flux::button>
        </x-slot>
    </x-flux::modal>
</div>
