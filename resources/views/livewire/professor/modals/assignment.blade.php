<div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="assignmentModal" wire:ignore>
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <!-- Loading Overlay -->
        @if($isSavingAssignment)
            <div class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-10 rounded-md">
                <div class="text-center">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-3"></div>
                    <p class="text-gray-600">{{ $editingAssignmentId ? __('professor.updating') ?? 'Updating...' : __('professor.creating') ?? 'Creating...' }}</p>
                </div>
            </div>
        @endif

        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">{{ $editingAssignmentId ? __('professor.edit_assignment') : __('professor.create_new_assignment') }}</h3>
                <button 
                    wire:click="closeModal" 
                    class="text-gray-400 hover:text-gray-600 cursor-pointer disabled:opacity-50"
                    @if($isSavingAssignment) disabled @endif
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Success/Error Messages -->
            @if($successMessage)
                <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded text-green-800 text-sm">
                    {{ $successMessage }}
                </div>
            @endif
            @if($errorMessage)
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-red-800 text-sm">
                    {{ $errorMessage }}
                </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label for="assignment_title" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.assignment_title') }}</label>
                    <input 
                        wire:model="assignmentTitle" 
                        id="assignment_title" 
                        type="text" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        @if($isSavingAssignment) disabled @endif
                    />
                    @error('assignmentTitle') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="assignment_description" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.assignment_description') }}</label>
                    <textarea 
                        wire:model="assignmentDescription" 
                        id="assignment_description" 
                        rows="4" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        @if($isSavingAssignment) disabled @endif
                    ></textarea>
                    @error('assignmentDescription') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="assignment_due_date" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.assignment_due_date') }} ({{ __('professor.optional') }})</label>
                        <input 
                            wire:model="assignmentDueDate" 
                            type="date" 
                            id="assignment_due_date" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isSavingAssignment) disabled @endif
                        />
                        @error('assignmentDueDate') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="assignment_max_grade" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.max_grade') }}</label>
                        <input 
                            wire:model="assignmentMaxGrade" 
                            type="number" 
                            id="assignment_max_grade" 
                            min="1" 
                            max="1000" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isSavingAssignment) disabled @endif
                        />
                        @error('assignmentMaxGrade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label for="selected_lesson_id" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.lesson') ?? 'Lesson' }}</label>
                    <select 
                        wire:model="selectedLessonId" 
                        id="selected_lesson_id" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        @if($isSavingAssignment) disabled @endif
                    >
                        <option value="">{{ __('professor.select_lesson') ?? 'Select a lesson' }}</option>
                        @foreach($course->lessons as $lesson)
                            <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                        @endforeach
                    </select>
                    @error('selectedLessonId') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <button 
                    wire:click="closeModal" 
                    class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer disabled:opacity-50"
                    @if($isSavingAssignment) disabled @endif
                >
                    {{ __('professor.cancel') }}
                </button>
                
                <button 
                    wire:click="saveAssignment"
                    @if($isSavingAssignment) disabled @endif
                    class="px-4 py-2 bg-blue-600 text-white rounded-md shadow-sm text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    @if($isSavingAssignment)
                        <div class="flex items-center">
                            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                            {{ $editingAssignmentId ? __('professor.updating') ?? 'Updating...' : __('professor.creating') ?? 'Creating...' }}
                        </div>
                    @else
                        {{ $editingAssignmentId ? __('professor.update_assignment') ?? 'Update Assignment' : __('professor.create_assignment') ?? 'Create Assignment' }}
                    @endif
                </button>
            </div>
        </div>
    </div>
</div>

