<div class="space-y-8 settings-page">
    <!-- Flash Messages -->
    @if(session()->has('message'))
        <flux:callout variant="success" icon="check-circle">
            <flux:callout.heading>{{ __('admin.success') ?? __('ui.success') ?? 'Success' }}</flux:callout.heading>
            <flux:callout.text>{{ session('message') }}</flux:callout.text>
        </flux:callout>
    @endif

    @if(session()->has('error'))
        <flux:callout variant="danger" icon="x-circle">
            <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
            <flux:callout.text>{{ session('error') }}</flux:callout.text>
        </flux:callout>
    @endif

    <!-- Current Avatar Display -->
    <div class="flex flex-col lg:flex-row items-start lg:items-center space-y-6 lg:space-y-0 lg:space-x-8">
        <!-- Avatar Preview -->
        <div class="flex-shrink-0">
            <div class="relative">
                <x-avatar :user="$currentUser" size="3xl" class="border-4 border-gray-200" wire:key="avatar-display-{{ $currentUser->id }}-{{ $currentUserAvatar }}-{{ $avatarUpdatedAt }}" />
                
                <!-- Upload Status Indicator -->
                @if($isUploading)
                    <div class="absolute inset-0 bg-blue-500 bg-opacity-20 rounded-full flex items-center justify-center">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Avatar Info -->
        <div class="flex-1 min-w-0">
            <h3 class="text-2xl font-bold text-gray-900 mb-3 tracking-tight">{{ __('settings.avatar') }}</h3>
            <p class="text-base text-gray-700 mb-4 leading-relaxed font-medium">{{ __('settings.avatar_description') }}</p>
            
            @if($currentUser->hasAvatar())
                <div class="inline-flex">
                    <button 
                        wire:click="$set('showRemoveConfirm', true)"
                        class="inline-flex items-center px-4 py-2 border border-red-300 rounded-md shadow-sm text-base font-semibold text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        {{ __('settings.remove_avatar') }}
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Upload Form -->
    <div 
        class="bg-gray-50 rounded-xl p-6 border-2 border-dashed border-gray-300 hover:border-blue-400 transition-colors duration-200"
        x-data="{ uploading: false, progress: 0, success: false }"
        x-on:livewire-upload-start="uploading = true; progress = 0"
        x-on:livewire-upload-finish="uploading = false"
        x-on:livewire-upload-error="uploading = false"
        x-on:livewire-upload-progress="progress = $event.detail.progress"
        x-on:avatar-updated.window="success = true; setTimeout(() => success = false, 3000)"
    >
        <div class="text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            
            <h4 class="text-xl font-semibold text-gray-900 mb-3 tracking-tight">{{ __('settings.upload_new_avatar') }}</h4>
            <p class="text-base text-gray-700 mb-6 font-medium">{{ __('settings.avatar_requirements') }}</p>
            
            <!-- File Input -->
            <div class="max-w-md mx-auto">
                <div class="flex items-center justify-center w-full">
                    <label for="avatar" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-white hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <template x-if="!uploading && !$wire.avatar">
                                <svg class="w-8 h-8 mb-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                            </template>

                            @if($avatar)
                                <div class="flex items-center gap-3">
                                    <img src="{{ $avatar->temporaryUrl() }}" alt="Preview" class="w-10 h-10 rounded-full object-cover border" />
                                    <div class="text-left">
                                        <p class="text-sm font-medium text-gray-700 truncate max-w-[220px]">{{ $avatar->getClientOriginalName() }}</p>
                                        <p class="text-xs text-gray-500">{{ number_format($avatar->getSize() / 1024, 1) }} KB</p>
                                    </div>
                                </div>
                            @else
                                <p class="mb-2 text-sm font-medium text-gray-700">
                                    <span class="font-bold">{{ __('settings.click_to_upload') }}</span> {{ __('settings.or_drag_drop') }}
                                </p>
                                <p class="text-sm text-gray-600">{{ __('settings.png_jpg_gif_max_2mb') }}</p>
                            @endif
                        </div>
                        <input 
                            id="avatar" 
                            type="file" 
                            wire:model="avatar"
                            accept="image/*"
                            class="hidden"
                        />
                    </label>
                </div>
                
                @error('avatar') 
                    <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex">
                            <svg class="w-5 h-5 text-red-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-base font-medium text-red-700">{{ $message }}</p>
                        </div>
                    </div>
                @enderror
                
                <!-- Progress / Upload Button -->
                <div class="mt-4">
                    <!-- Progress bar during file transfer -->
                    <div x-show="uploading" class="mb-3" x-cloak>
                        <div class="w-full h-2 bg-gray-200 rounded">
                            <div class="h-2 bg-blue-600 rounded" :style="`width: ${progress}%`"></div>
                        </div>
                        <div class="mt-1 text-xs text-gray-600" x-text="progress + '%'">0%</div>
                    </div>

                    <button 
                        wire:click="uploadAvatar"
                        wire:loading.attr="disabled"
                        :disabled="!$wire.avatar || $wire.isUploading"
                        class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 shadow-sm hover:shadow-md"
                    >
                        <span wire:loading.remove wire:target="uploadAvatar" class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            {{ __('settings.upload') }}
                        </span>
                        <span wire:loading wire:target="uploadAvatar" class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            {{ __('settings.uploading') }}...
                        </span>
                    </button>

                    <!-- Success message after server confirms -->
                    <div x-show="success" x-transition class="mt-3 p-3 bg-green-50 border border-green-300 rounded text-sm" x-cloak>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-green-800 font-medium">{{ __('settings.upload') }} {{ __('settings.success') ?? 'completed successfully.' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Remove Confirmation Modal -->
    @if($showRemoveConfirm)
        <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-50" style="background-color: rgba(0, 0, 0, 0.5);" wire:ignore>
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex items-center justify-center mx-auto flex-shrink-0 w-12 h-12 rounded-full bg-red-100">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    
                    <div class="mt-4 text-center">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('settings.remove_avatar_title') }}</h3>
                        <p class="mt-2 text-sm text-gray-500">{{ __('settings.remove_avatar_message') }}</p>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-6">
                        <button 
                            wire:click="cancelRemove"
                            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                        >
                            {{ __('settings.cancel') }}
                        </button>
                        
                        <button 
                            wire:click="removeAvatar"
                            class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                        >
                            {{ __('settings.remove') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
