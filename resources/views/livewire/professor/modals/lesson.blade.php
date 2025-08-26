<div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="lessonModal" wire:ignore>
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <!-- Loading Overlay -->
        @if($isSavingLesson)
            <div class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-10 rounded-md">
                <div class="text-center">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600 mx-auto mb-3"></div>
                    <p class="text-gray-600">{{ $editingLessonId ? __('professor.updating') ?? 'Updating...' : __('professor.creating') ?? 'Creating...' }}</p>
                </div>
            </div>
        @endif

        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">{{ $editingLessonId ? __('professor.edit_lesson') : __('professor.create_new_lesson') }}</h3>
                <button 
                    wire:click="closeModal" 
                    class="text-gray-400 hover:text-gray-600 cursor-pointer disabled:opacity-50"
                    @if($isSavingLesson) disabled @endif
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
                    <label for="lesson_title" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.lesson_title') ?? 'Lesson Title' }}</label>
                    <input 
                        wire:model="lessonTitle" 
                        id="lesson_title" 
                        type="text" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        @if($isSavingLesson) disabled @endif
                    />
                    @error('lessonTitle') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="lesson_video_url" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.video_url_optional') ?? 'Video URL (YouTube or Google Meet) (Optional)' }}</label>
                    <input 
                        wire:model="lessonVideoUrl" 
                        id="lesson_video_url" 
                        type="url" 
                        placeholder="https://www.youtube.com/watch?v=... | https://meet.google.com/abc-defg-hij"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        @if($isSavingLesson) disabled @endif
                    />
                    <p class="text-xs text-gray-500 mt-1">{{ __('professor.supports_youtube_meet') ?? 'Supports YouTube, youtu.be, embed URLs, and Google Meet links' }}</p>
                    @error('lessonVideoUrl') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="lesson_duration" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.duration') }}</label>
                        <input 
                            wire:model="lessonDurationMinutes" 
                            type="number" 
                            id="lesson_duration" 
                            min="1" 
                            max="480" 
                            placeholder="45" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isSavingLesson) disabled @endif
                        />
                        @error('lessonDurationMinutes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="lesson_order" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.order') ?? 'Order' }}</label>
                        <input 
                            wire:model="lessonOrder" 
                            type="number" 
                            id="lesson_order" 
                            min="1" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if($isSavingLesson) disabled @endif
                        />
                        @error('lessonOrder') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label for="lesson_content" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.content') ?? 'Content' }}</label>
                    <textarea 
                        wire:model="lessonContent" 
                        id="lesson_content" 
                        rows="6" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        @if($isSavingLesson) disabled @endif
                    ></textarea>
                    @error('lessonContent') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="lesson_objectives" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.learning_objectives') ?? 'Learning Objectives (Optional)' }}</label>
                    <textarea 
                        wire:model="lessonLearningObjectives" 
                        id="lesson_objectives" 
                        rows="3" 
                        placeholder="{{ __('professor.what_students_learn') ?? 'What will students learn from this lesson?' }}" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        @if($isSavingLesson) disabled @endif
                    ></textarea>
                    @error('lessonLearningObjectives') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <button 
                    wire:click="closeModal" 
                    class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer disabled:opacity-50"
                    @if($isSavingLesson) disabled @endif
                >
                    {{ __('professor.cancel') }}
                </button>

                <button 
                    wire:click="saveLesson"
                    @if($isSavingLesson) disabled @endif
                    class="px-4 py-2 bg-green-600 text-white rounded-md shadow-sm text-sm font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    @if($isSavingLesson)
                        <div class="flex items-center">
                            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                            {{ $editingLessonId ? __('professor.updating') ?? 'Updating...' : __('professor.creating') ?? 'Creating...' }}
                        </div>
                    @else
                        {{ $editingLessonId ? __('professor.update_lesson') ?? 'Update Lesson' : __('professor.create_lesson') ?? 'Create Lesson' }}
                    @endif
                </button>
            </div>
        </div>
    </div>
</div>

