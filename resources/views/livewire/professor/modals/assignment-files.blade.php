@if($showAssignmentFilesModal && $editingAssignmentForFiles)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[10001]" style="background-color: rgba(0, 0, 0, 0.5);" id="assignmentFilesModal" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('professor.manage_assignment_files') ?? 'Manage Assignment Files' }}</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Assignment Details -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-gray-900 mb-2">{{ $editingAssignmentForFiles->title }}</h4>
                    <div class="text-sm text-gray-600">
                        <p><strong>{{ __('professor.lesson') }}:</strong> {{ $editingAssignmentForFiles->lesson->title ?? __('professor.no_lesson_assigned') ?? 'No lesson assigned' }}</p>
                        <p><strong>{{ __('professor.max_grade') }}:</strong> {{ $editingAssignmentForFiles->max_grade }}</p>
                        @if($editingAssignmentForFiles->due_date)
                            <p><strong>{{ __('professor.due_date') }}:</strong> {{ $editingAssignmentForFiles->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</p>
                        @endif
                    </div>
                </div>
                
                <!-- File Upload Component -->
                <livewire:components.file-upload 
                    :attachable-type="'App\Models\Assignment'" 
                    :attachable-id="$editingAssignmentForFiles->id" 
                    :uploaded-by="auth()->id()" />
            </div>
        </div>
    </div>
@endif


