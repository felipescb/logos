<div>
    <!-- Grading Modal -->
    <x-flux::modal wire:model="showModal" max-width="2xl">
        <x-slot name="title">
            Grade Assignment: {{ $submission?->assignment?->title }}
        </x-slot>
        
        <x-slot name="content">
            @if($submission)
                <div class="space-y-6">
                    <!-- Student Info -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="font-medium text-gray-900 mb-2">Student Submission</h4>
                        <div class="text-sm text-gray-600">
                            <p><strong>Student:</strong> {{ $submission->student->name }}</p>
                            <p><strong>Assignment:</strong> {{ $submission->assignment->title }}</p>
                            <p><strong>Submitted:</strong> {{ $submission->submitted_at?->format('M d, Y H:i') ?: 'Not submitted' }}</p>
                            <p><strong>Max Grade:</strong> {{ $submission->assignment->max_grade }}</p>
                        </div>
                    </div>
                    
                    <!-- Student's Answer -->
                    <div>
                        <h4 class="font-medium text-gray-900 mb-2">Student's Answer</h4>
                        <div class="bg-gray-50 rounded-lg p-4 max-h-60 overflow-y-auto">
                            <div class="prose max-w-none text-sm text-gray-700">
                                {!! nl2br(e($submission->content)) !!}
                            </div>
                        </div>
                    </div>
                    
                    <!-- Grading Form -->
                    <div class="space-y-4">
                        <div>
                            <x-flux::label for="grade">Grade (0 - {{ $submission->assignment->max_grade }})</x-flux::label>
                            <x-flux::input wire:model="grade" type="number" id="grade" min="0" max="{{ $submission->assignment->max_grade }}" />
                            @error('grade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <x-flux::label for="feedback">Feedback (Optional)</x-flux::label>
                            <x-flux::textarea wire:model="feedback" id="feedback" rows="4" placeholder="Provide constructive feedback for the student..." />
                            @error('feedback') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            @endif
        </x-slot>
        
        <x-slot name="footer">
            <x-flux::button wire:click="closeModal" variant="secondary">Cancel</x-flux::button>
            <x-flux::button wire:click="saveGrade" class="bg-green-600 hover:bg-green-700">
                Save Grade
            </x-flux::button>
        </x-slot>
    </x-flux::modal>
</div>
