@if($showLessonModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModal">
        <div class="relative top-20 mx-auto p-6 border w-[1200px] max-w-[90vw] shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop>
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ $editingLessonId ? __('admin.edit_lesson') : __('admin.create_new_lesson') }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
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
            
            <div class="space-y-4">
                <div>
                    <label for="lesson_title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.lesson_title') }}</label>
                    <input wire:model="lessonTitle" id="lesson_title" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    @error('lessonTitle') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="lesson_image" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.lesson_image') ?? 'Lesson Image (Optional)' }}</label>
                    <input 
                        wire:model="lessonImage" 
                        id="lesson_image" 
                        type="file" 
                        accept="image/*" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                    />
                    <p class="text-xs text-gray-500 mt-1">{{ __('admin.image_upload_info') ?? 'Supports JPG, PNG, GIF. Max size: 2MB' }}</p>
                    @error('lessonImage') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="lesson_content" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.lesson_content') }}</label>
                    <textarea wire:model="lessonContent" id="lesson_content" rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"></textarea>
                    @error('lessonContent') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($course->isModular())
                    <div>
                        <label for="lesson_module" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.module') ?? 'Module' }}</label>
                        <select wire:model="lessonModuleId" id="lesson_module" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900">
                            <option value="">{{ __('admin.select_a_module') ?? 'Select a module' }}</option>
                            @foreach($course->modules as $m)
                                <option value="{{ $m->id }}">{{ $m->title }}</option>
                            @endforeach
                        </select>
                        @error('lessonModuleId') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    @endif
                    <div>
                        <label for="lesson_video_url" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.video_url_optional') }}</label>
                        <input wire:model.live="lessonVideoUrl" id="lesson_video_url" type="url" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                        <p class="text-xs text-gray-500 mt-1">{{ __('admin.lesson_video_preview_help') }}</p>
                        @error('lessonVideoUrl') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror

                        @if($lessonVideoUrl)
                            <div class="mt-4" wire:key="lesson-video-preview-{{ md5($lessonVideoUrl) }}">
                                <p class="text-sm font-medium text-gray-700 mb-2">{{ __('admin.video_preview') }}</p>
                                <x-lesson-video-player
                                    :video-url="$lessonVideoUrl"
                                    iframe-id="lesson-modal-video-preview"
                                    class="max-h-64"
                                />
                            </div>
                        @endif
                    </div>
                    
                </div>
                
                <div>
                    <label for="lesson_order" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.lesson_order') }}</label>
                    <input wire:model="lessonOrder" id="lesson_order" type="number" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    @error('lessonOrder') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
            </div>
            
            <div class="flex justify-end space-x-3 mt-8">
                <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ __('admin.cancel') }}</button>
                <button wire:click="saveLesson" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ $editingLessonId ? __('admin.update_lesson') : __('admin.create_lesson') }}</button>
            </div>
        </div>
    </div>
@endif


