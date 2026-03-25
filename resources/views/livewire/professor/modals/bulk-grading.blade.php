@if($showBulkGradingModal && $selectedAssignment)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-50" id="bulkGradingModal" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white modal-scope">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('professor.bulk_grade_assignment') ?? 'Bulk Grade Assignment' }}</h3>
                    <button wire:click="closeBulkGradingModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Assignment Details -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-gray-900 mb-2">{{ __('professor.assignment') ?? 'Assignment' }}: {{ $selectedAssignment->title }}</h4>
                    <div class="text-sm text-gray-600">
                        <p><strong>{{ __('professor.max_grade') }}:</strong> {{ $selectedAssignment->max_grade }}</p>
                        @php $assignmentStats = $this->getAssignmentStats($selectedAssignment->id) @endphp
                        @if($assignmentStats)
                            <p><strong>{{ __('professor.ungraded_submissions') ?? 'Ungraded Submissions' }}:</strong> {{ $assignmentStats['pending_count'] }} {{ __('professor.out_of') ?? 'out of' }} {{ $assignmentStats['submitted_count'] }}</p>
                            @if($assignmentStats['submitted_count'] == 0)
                                <div class="mt-2 p-2 bg-yellow-50 border border-yellow-200 rounded text-yellow-800 text-xs">
                                    ⚠️ {{ __('professor.no_submissions_yet') ?? 'This assignment has no submissions yet. Bulk grading will be available once students submit their work.' }}
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
                
                <!-- Bulk Grading Form -->
                @php $assignmentStats = $this->getAssignmentStats($selectedAssignment->id) @endphp
                @if($assignmentStats && $assignmentStats['submitted_count'] > 0)
                <div class="space-y-4">
                    <div>
                        <label for="bulk_grade" class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('professor.grade_to_apply', ['max' => $selectedAssignment->max_grade]) ?? 'Grade to Apply (Max: ' . $selectedAssignment->max_grade . ')' }}
                        </label>
                        <input wire:model="bulkGrade" type="number" id="bulk_grade" 
                               min="0" max="{{ $selectedAssignment->max_grade }}" step="0.1"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                        @error('bulkGrade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="bulk_feedback" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.feedback_to_apply_optional') ?? 'Feedback to Apply (Optional)' }}</label>
                        <textarea wire:model="bulkFeedback" id="bulk_feedback" rows="4" 
                                  placeholder="{{ __('professor.bulk_feedback_placeholder') ?? 'Provide feedback that will be applied to all ungraded submissions...' }}" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('bulkFeedback') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
                    <svg class="mx-auto h-8 w-8 text-yellow-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <p class="text-yellow-800 font-medium">{{ __('professor.no_submissions_for_bulk_grading') ?? 'No submissions available for bulk grading' }}</p>
                    <p class="text-yellow-600 text-sm mt-1">{{ __('professor.students_need_submit_before_bulk') ?? 'Students need to submit their assignments before you can use bulk grading.' }}</p>
                </div>
                @endif
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="closeBulkGradingModal" 
                            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer">
                        {{ __('professor.close') ?? 'Close' }}
                    </button>
                    @if($assignmentStats && $assignmentStats['submitted_count'] > 0)
                    <button wire:click="applyBulkGrade" 
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 cursor-pointer">
                        {{ __('professor.apply_bulk_grade') ?? 'Apply Bulk Grade' }}
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif


