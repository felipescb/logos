<div class="fixed inset-0 z-[9999] h-full w-full overflow-y-auto bg-black/50 backdrop-blur-sm" wire:click="closeModal">
    <div class="relative top-10 mx-auto w-full max-w-3xl rounded-lg bg-white shadow-2xl" wire:click.stop>
        <!-- Loading Overlay -->
        @if($isSavingLesson)
            <div class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-10 rounded-md">
                <div class="text-center">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600 mx-auto mb-3"></div>
                    <p class="text-gray-600">{{ $editingLessonId ? __('professor.updating') ?? 'Updating...' : __('professor.creating') ?? 'Creating...' }}</p>
                </div>
            </div>
        @endif

        <div class="max-h-[85vh] overflow-y-auto p-5 sm:p-6">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900" style="color: #3B82F6 !important;">{{ $editingLessonId ? __('professor.edit_lesson') : __('professor.create_new_lesson') }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Success/Error Messages -->
            @if($successMessage)
                <div class="mb-4 p-3 bg-green-50 border border-green-300 rounded text-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-green-800 font-medium">{{ $successMessage }}</span>
                    </div>
                </div>
            @endif
            @if($errorMessage)
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-red-800 text-sm">
                    {{ $errorMessage }}
                </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label for="lesson_title" class="mb-2 block text-sm font-medium text-gray-700">{{ __('professor.lesson_title') ?? 'Lesson Title' }}</label>
                    <input 
                        wire:model="lessonTitle" 
                        id="lesson_title" 
                        type="text" 
                        class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-gray-900 shadow-sm transition-colors duration-150 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        @if($isSavingLesson) disabled @endif
                    />
                    @error('lessonTitle') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    @if($course->isModular())
                    <label for="lesson_module" class="mb-2 block text-sm font-medium text-gray-700">{{ __('admin.module') ?? __('professor.module') ?? 'Module' }}</label>
                    <select 
                        wire:model="lessonModuleId" 
                        id="lesson_module"
                        class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-gray-900 shadow-sm transition-colors duration-150 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        @if($isSavingLesson) disabled @endif
                    >
                        <option value="">— {{ __('professor.select_module') ?? 'Select a module' }} —</option>
                        @foreach($course->modules->whereIn('id', $accessibleModuleIds ?? []) as $m)
                            <option value="{{ $m->id }}">{{ $m->title }}</option>
                        @endforeach
                    </select>
                    @error('lessonModuleId') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    @endif
                </div>

                <div>
                    <label for="lesson_video_url" class="mb-2 block text-sm font-medium text-gray-700">{{ __('professor.video_url_optional') ?? 'Video URL (YouTube or Google Meet) (Optional)' }}</label>
                    <input 
                        wire:model="lessonVideoUrl" 
                        id="lesson_video_url" 
                        type="url" 
                        placeholder="https://www.youtube.com/watch?v=... | https://meet.google.com/abc-defg-hij"
                        class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-gray-900 shadow-sm transition-colors duration-150 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        @if($isSavingLesson) disabled @endif
                    />
                    <p class="text-xs text-gray-500 mt-1">{{ __('professor.supports_youtube_meet') ?? 'Supports YouTube, youtu.be, embed URLs, and Google Meet links' }}</p>
                    @error('lessonVideoUrl') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="lesson_order" class="mb-2 block text-sm font-medium text-gray-700">{{ __('professor.order') ?? 'Order' }}</label>
                        <input 
                            wire:model="lessonOrder" 
                            type="number" 
                            id="lesson_order" 
                            min="1" 
                            class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-gray-900 shadow-sm transition-colors duration-150 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            @if($isSavingLesson) disabled @endif
                        />
                        @error('lessonOrder') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="lesson_image" class="mb-2 block text-sm font-medium text-gray-700">{{ __('professor.lesson_image') ?? 'Lesson Image (Optional)' }}</label>
                    
                    <!-- Image Upload Input -->
                    <div class="relative">
                        <input 
                            wire:model="lessonImage" 
                            id="lesson_image" 
                            type="file" 
                            accept="image/*" 
                            class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 shadow-sm transition-colors duration-150 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            @if($isSavingLesson) disabled @endif
                        />
                        
                        <!-- Upload Progress Indicator -->
                        <div wire:loading wire:target="lessonImage" class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center rounded-md">
                            <div class="flex items-center space-x-2">
                                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                                <span class="text-sm text-gray-600">{{ __('professor.uploading_image') ?? 'Uploading image...' }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Image Preview -->
                    @if($lessonImage)
                        <div class="mt-3">
                            <div class="flex items-center space-x-3 p-3 bg-green-50 border border-green-200 rounded-md">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-green-800">{{ __('professor.image_ready') ?? 'Image ready for upload' }}</p>
                                    <p class="text-xs text-green-600">{{ $lessonImage->getClientOriginalName() }}</p>
                                </div>
                                <button 
                                    wire:click="$set('lessonImage', null)" 
                                    type="button"
                                    class="text-green-600 hover:text-green-800"
                                    @if($isSavingLesson) disabled @endif
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif
                    
                    <p class="text-xs text-gray-500 mt-1">{{ __('professor.image_upload_info') ?? 'Supports JPG, PNG, GIF. Max size: 2MB' }}</p>
                    @error('lessonImage') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label for="lesson_content" class="mb-2 block text-sm font-medium text-gray-700">{{ __('professor.content') ?? 'Content' }}</label>
                    <textarea 
                        wire:model="lessonContent" 
                        id="lesson_content" 
                        rows="4" 
                        class="w-full resize-none rounded-md border border-gray-300 px-3 py-2.5 text-gray-900 shadow-sm transition-colors duration-150 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        @if($isSavingLesson) disabled @endif
                    ></textarea>
                    @error('lessonContent') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button 
                    wire:click="closeModal" 
                    class="rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-colors duration-150 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    @if($isSavingLesson) disabled @endif
                >
                    {{ __('professor.cancel') }}
                </button>

                <button 
                    wire:click="saveLesson"
                    @if($isSavingLesson) disabled @endif
                    class="flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-colors duration-150 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    @if($isSavingLesson)
                        <svg wire:loading wire:target="saveLesson" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="saveLesson">{{ $editingLessonId ? __('professor.update_lesson') ?? 'Update Lesson' : __('professor.create_lesson') ?? 'Create Lesson' }}</span>
                        <span wire:loading wire:target="saveLesson">{{ $editingLessonId ? __('professor.updating') ?? 'Updating...' : __('professor.creating') ?? 'Creating...' }}</span>
                    @else
                        {{ $editingLessonId ? __('professor.update_lesson') ?? 'Update Lesson' : __('professor.create_lesson') ?? 'Create Lesson' }}
                    @endif
                </button>
            </div>
        </div>
    </div>
</div>

