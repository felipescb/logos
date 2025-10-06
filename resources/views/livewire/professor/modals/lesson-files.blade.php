@if($showLessonFilesModal && $editingLessonForFiles)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[10001]" style="background-color: rgba(0, 0, 0, 0.5);" id="lessonFilesModal" wire:ignore>
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('professor.manage_lesson_files') ?? 'Manage Lesson Files' }}</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Lesson Details -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-gray-900 mb-2">{{ $editingLessonForFiles->title }}</h4>
                    <div class="text-sm text-gray-600">
                        <p><strong>{{ __('professor.module') }}:</strong> {{ $editingLessonForFiles->module->title ?? __('professor.no_module_assigned') ?? 'No module assigned' }}</p>
                        <p><strong>{{ __('professor.order') }}:</strong> {{ $editingLessonForFiles->order }}</p>
                        @if($editingLessonForFiles->assignments->count() > 0)
                            <p><strong>{{ __('professor.assignments') }}:</strong> {{ $editingLessonForFiles->assignments->count() }}</p>
                        @endif
                    </div>
                </div>
                
                <!-- File Upload Component -->
                <livewire:components.file-upload 
                    :attachable-type="'App\Models\Lesson'" 
                    :attachable-id="$editingLessonForFiles->id" 
                    :uploaded-by="auth()->id()" />
            </div>
        </div>
    </div>
@endif
