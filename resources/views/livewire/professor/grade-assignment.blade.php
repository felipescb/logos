<div>
    <!-- Grading Modal -->
    @if($showModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-50" style="background-color: rgba(0, 0, 0, 0.5);" id="gradingModal" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-2xl shadow-lg rounded-md bg-white max-w-2xl">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">
                        Grade Assignment: {{ $submission?->assignment?->title }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                @if($submission)
                    <div class="space-y-6">
                        <!-- Student Info -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 mb-2">{{ __('professor.student_submission') ?? 'Student Submission' }}</h4>
                            <div class="text-sm text-gray-600">
                                <p><strong>Student:</strong> {{ $submission->student->name }}</p>
                                <p><strong>Assignment:</strong> {{ $submission->assignment->title }}</p>
                                <p><strong>Submitted:</strong> {{ $submission->submitted_at?->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') ?: 'Not submitted' }}</p>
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
                                <label for="grade" class="block text-sm font-medium text-gray-700 mb-1">Grade (0 - {{ $submission->assignment->max_grade }})</label>
                                <input wire:model="grade" type="number" id="grade" min="0" max="{{ $submission->assignment->max_grade }}" step="0.1" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                                @error('grade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="feedback" class="block text-sm font-medium text-gray-700 mb-1">Feedback (Optional)</label>
                                <textarea wire:model="feedback" id="feedback" rows="4" placeholder="Provide constructive feedback for the student..." class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                                @error('feedback') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                @endif
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Cancel</button>
                    <button wire:click="saveGrade" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Save Grade
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
