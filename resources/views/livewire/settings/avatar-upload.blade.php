<div class="space-y-6">
    <!-- Current Avatar Display -->
    <div class="flex items-center space-x-6">
        <div class="flex-shrink-0">
            <x-avatar :user="auth()->user()" size="2xl" />
        </div>
        
        <div class="flex-1">
            <h3 class="text-lg font-medium text-gray-900">{{ __('settings.avatar') }}</h3>
            <p class="text-sm text-gray-500">{{ __('settings.avatar_description') }}</p>
            
            @if(auth()->user()->hasAvatar())
                <div class="mt-2">
                    <button 
                        wire:click="$set('showRemoveConfirm', true)"
                        class="text-sm text-red-600 hover:text-red-800 font-medium"
                    >
                        {{ __('settings.remove_avatar') }}
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Upload Form -->
    <div class="space-y-4">
        <div>
            <label for="avatar" class="block text-sm font-medium text-gray-700 mb-2">
                {{ __('settings.upload_new_avatar') }}
            </label>
            
            <div class="flex items-center space-x-4">
                <input 
                    type="file" 
                    id="avatar" 
                    wire:model="avatar"
                    accept="image/*"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                />
                
                <button 
                    wire:click="uploadAvatar"
                    wire:loading.attr="disabled"
                    :disabled="!$avatar || $isUploading"
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span wire:loading.remove wire:target="uploadAvatar">
                        {{ __('settings.upload') }}
                    </span>
                    <span wire:loading wire:target="uploadAvatar">
                        {{ __('settings.uploading') }}...
                    </span>
                </button>
            </div>
            
            @error('avatar') 
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            
            <p class="mt-2 text-xs text-gray-500">
                {{ __('settings.avatar_requirements') }}
            </p>
        </div>
    </div>

    <!-- Remove Confirmation Modal -->
    @if($showRemoveConfirm)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" wire:ignore>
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
