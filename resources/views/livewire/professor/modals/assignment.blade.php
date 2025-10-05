<div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModal">
    <div class="relative top-20 mx-auto p-6 border w-[1200px] max-w-[90vw] shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop>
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
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ $editingAssignmentId ? __('professor.edit_assignment') : __('professor.create_new_assignment') }}</h3>
                <button 
                    wire:click="closeModal" 
                    class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer"
                    @if($isSavingAssignment) disabled @endif
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-red-800 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($errorMessage)
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-red-800 text-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ $errorMessage }}</span>
                    </div>
                </div>
            @endif

            @if($successMessage)
                <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded text-green-800 text-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ $successMessage }}</span>
                    </div>
                </div>
            @endif

            <div class="space-y-6">
                <div>
                    <label for="assignment_title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('professor.assignment_title') }}</label>
                    <input 
                        wire:model="assignmentTitle" 
                        id="assignment_title" 
                        type="text" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                        @if($isSavingAssignment) disabled @endif
                    />
                    @error('assignmentTitle') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="assignment_description" class="block text-sm font-medium text-gray-700 mb-2">{{ __('professor.assignment_description') }} ({{ __('professor.optional') }})</label>
                    <textarea 
                        wire:model="assignmentDescription" 
                        id="assignment_description" 
                        rows="5" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900 resize-none"
                        @if($isSavingAssignment) disabled @endif
                    ></textarea>
                    @error('assignmentDescription') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="assignment_lesson" class="block text-sm font-medium text-gray-700 mb-2">{{ __('professor.lesson') }}</label>
                        <select 
                            wire:model="selectedLessonId" 
                            id="assignment_lesson" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            @if($isSavingAssignment) disabled @endif
                        >
                            <option value="">{{ __('professor.select_lesson') }}</option>
                            @php
                                $selectableLessons = $course->isModular()
                                    ? $course->lessons->whereIn('module_id', $accessibleModuleIds ?? [])
                                    : $course->lessons;
                            @endphp
                            @foreach($selectableLessons as $lesson)
                                <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                            @endforeach
                        </select>
                        @error('selectedLessonId') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="assignment_due_date" class="block text-sm font-medium text-gray-700 mb-2">{{ __('professor.assignment_due_date') }} ({{ __('professor.optional') }})</label>
                        <input 
                            wire:model="assignmentDueDate" 
                            type="date" 
                            id="assignment_due_date" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            @if($isSavingAssignment) disabled @endif
                        />
                        @error('assignmentDueDate') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="assignment_max_grade" class="block text-sm font-medium text-gray-700 mb-2">{{ __('professor.max_grade') }}</label>
                        <input 
                            wire:model="assignmentMaxGrade" 
                            type="number" 
                            id="assignment_max_grade" 
                            min="1" 
                            max="1000" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            @if($isSavingAssignment) disabled @endif
                        />
                        @error('assignmentMaxGrade') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- File Management Section -->
            @if($editingAssignmentId)
                <div class="border-t border-gray-200 pt-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-md font-medium text-gray-900">{{ __('professor.assignment_files') ?? 'Assignment Files' }}</h4>
                        <button 
                            wire:click="showAssignmentFiles({{ $editingAssignmentId }})"
                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a2 2 0 11-2.828-2.828l6.586-6.586A6 6 0 0121.172 7z"></path>
                            </svg>
                            {{ __('professor.manage_files') ?? 'Manage Files' }}
                        </button>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">{{ __('professor.assignment_files_description') ?? 'Upload documents, PDFs, images, and other materials that students can download for this assignment.' }}</p>
                    
                    <!-- Quick file count display -->
                    @php
                        $assignment = \App\Models\Assignment::find($editingAssignmentId);
                        $fileCount = $assignment ? $assignment->fileAttachments()->count() : 0;
                    @endphp
                    <div class="bg-blue-50 border border-blue-200 rounded-md p-3">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span class="text-sm text-blue-800">
                                {{ $fileCount === 0 
                                    ? __('professor.no_files_uploaded') ?? 'No files uploaded yet' 
                                    : trans_choice('professor.files_uploaded', $fileCount, ['count' => $fileCount]) ?? $fileCount . ' file(s) uploaded' 
                                }}
                            </span>
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex justify-end space-x-4 mt-8">
                <button 
                    wire:click="closeModal" 
                    class="px-6 py-3 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
                    @if($isSavingAssignment) disabled @endif
                >
                    {{ __('professor.cancel') }}
                </button>
                
                <button 
                    wire:click="saveAssignment"
                    @if($isSavingAssignment) disabled @endif
                    class="px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 flex items-center"
                >
                    @if($isSavingAssignment)
                        <svg wire:loading wire:target="saveAssignment" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="saveAssignment">{{ $editingAssignmentId ? __('professor.update_assignment') : __('professor.create_assignment') }}</span>
                        <span wire:loading wire:target="saveAssignment">{{ $editingAssignmentId ? __('professor.updating') : __('professor.creating') }}</span>
                    @else
                        {{ $editingAssignmentId ? __('professor.update_assignment') : __('professor.create_assignment') }}
                    @endif
                </button>
            </div>
        </div>
    </div>
</div>

