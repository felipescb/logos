<div>
    <!-- Flash Messages -->
    @if (session()->has('message'))
        <flux:callout variant="success" icon="check-circle">
            <flux:callout.heading>{{ __('admin.success') ?? __('ui.success') ?? 'Success' }}</flux:callout.heading>
            <flux:callout.text>{{ session('message') }}</flux:callout.text>
        </flux:callout>
    @endif
    
    @if (session()->has('error'))
        <flux:callout variant="danger" icon="x-circle">
            <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
            <flux:callout.text>{{ session('error') }}</flux:callout.text>
        </flux:callout>
    @endif

    <!-- File Attachments Display -->
    @if($attachments->count() > 0)
        <div class="mb-4">
            <h6 class="font-medium text-gray-900 mb-2">{{ __('file_upload.attached_files') ?? 'Attached Files' }}</h6>
            <div class="space-y-2">
                @foreach($attachments as $attachment)
                    <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3">
                        <div class="flex items-center space-x-3">
                            <!-- File Icon -->
                            <div class="flex-shrink-0">
                                @if($attachment->isImage())
                                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                @elseif($attachment->isPdf())
                                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                @elseif($attachment->isExcel())
                                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"></path>
                                    </svg>
                                @else
                                    <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                @endif
                            </div>
                            
                            <!-- File Info -->
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $attachment->original_filename }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $attachment->formatted_file_size }} • 
                                    {{ $attachment->uploader->name }} • 
                                    {{ $attachment->created_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') }}
                                </p>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex items-center space-x-2">
                            <a href="{{ $attachment->file_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                            
                            @if($attachment->uploaded_by === auth()->id() || auth()->user()->isAdmin() || auth()->user()->hasRole('professor'))
                                <button 
                                    wire:click="deleteFile({{ $attachment->id }})" 
                                    class="text-red-600 hover:text-red-800 text-sm disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                                    @if($isDeleting && $deletingFileId === $attachment->id) disabled @endif
                                >
                                    @if($isDeleting && $deletingFileId === $attachment->id)
                                        <x-loading-spinner size="sm" color="red" />
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    @endif
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Upload Button -->
    <div class="mb-4">
        <button 
            wire:click="showUpload" 
            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
            @if($isUploading) disabled @endif
        >
            @if($isUploading)
                <x-loading-spinner size="sm" color="gray" inline="true" />
                <span class="ml-2">{{ __('file_upload.uploading') ?? 'Uploading...' }}</span>
            @else
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                </svg>
                {{ $attachments->count() > 0 ? __('file_upload.add_more_files') ?? 'Add More Files' : __('file_upload.upload_files') ?? 'Upload Files' }}
            @endif
        </button>
    </div>

    <!-- Upload Modal -->
    @if($showUploadModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[2147483647]" style="background-color: rgba(0, 0, 0, 0.5); z-index: 2147483647 !important;" wire:key="upload-modal-{{ $showUploadModal }}">
            <div class="min-h-full w-full flex items-start justify-center px-3 pt-24 pb-6 sm:px-4 sm:pt-40">
            <div
                class="relative w-full max-w-3xl border p-4 md:p-5 shadow-2xl rounded-lg bg-white z-[2147483647]"
                style="background-color: white; z-index: 2147483647 !important;"
                wire:click.stop
                x-data="{ isUploadingClient: false, progress: 0 }"
                x-on:livewire-upload-start="isUploadingClient = true"
                x-on:livewire-upload-finish="isUploadingClient = false; progress = 0"
                x-on:livewire-upload-error="isUploadingClient = false; progress = 0"
                x-on:livewire-upload-progress="progress = $event.detail.progress"
            >
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('file_upload.upload_files') ?? 'Upload Files' }}</h3>
                        <button 
                            wire:click="closeUpload" 
                            class="text-gray-400 hover:text-gray-600 disabled:opacity-50 cursor-pointer"
                            @if($isUploading) disabled @endif
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="space-y-3">
                        <!-- File Upload Area -->
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                            <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="mt-2">
                                <label for="file-upload" class="cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                    <span>{{ __('file_upload.upload_files') ?? 'Upload files' }}</span>
                                    <input 
                                        wire:model="files" 
                                        wire:key="course-materials-file-input"
                                        id="file-upload" 
                                        type="file" 
                                        class="sr-only" 
                                        multiple 
                                        accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif,.xls,.xlsx,.csv"
                                        @if($isUploading) disabled @endif
                                    >
                                </label>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ __('file_upload.supported_formats') ?? 'PDF, Word, Excel, text files, and images up to 10MB each' }}
                                </p>
                            </div>
                        </div>

                        <!-- Browser-to-server upload progress -->
                        <div x-show="isUploadingClient" x-cloak class="rounded-lg border border-blue-200 bg-blue-50 p-3">
                            <div class="mb-1 flex items-center justify-between text-xs font-medium text-blue-800">
                                <span>{{ __('file_upload.uploading_files') ?? 'Uploading files...' }}</span>
                                <span x-text="progress + '%'"></span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-blue-100">
                                <div class="h-2 rounded-full bg-blue-600 transition-all duration-200" :style="'width: ' + progress + '%'"></div>
                            </div>
                        </div>

                        <!-- Validation Loading Indicator -->
                        @if($isValidating)
                            <div class="flex items-center justify-center p-3 bg-blue-50 rounded-lg">
                                <x-loading-spinner size="sm" color="blue" :text="__('file_upload.validating_files') ?? 'Validating files...'" />
                            </div>
                        @endif

                        <!-- Upload Progress Bar -->
                        @if($isUploading && $uploadProgress > 0)
                            <x-progress-bar 
                                :progress="$uploadProgress" 
                                :label="__('file_upload.uploading_files') ?? 'Uploading files...'" 
                                color="blue"
                            />
                        @endif

                        <!-- Selected Files -->
                        @if(count($files) > 0)
                            <div class="space-y-2">
                                <h4 class="text-sm font-medium text-gray-900">{{ __('file_upload.selected_files') ?? 'Selected Files:' }}</h4>
                                <div class="max-h-36 overflow-y-auto space-y-2 pr-1">
                                    @foreach($files as $index => $file)
                                        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-2">
                                            <span class="text-sm text-gray-700 truncate pr-3">{{ $file->getClientOriginalName() }}</span>
                                            <span class="text-xs text-gray-500 whitespace-nowrap">{{ number_format($file->getSize() / 1024, 1) }} KB</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- File Upload Rules -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-2.5">
                            <h4 class="text-sm font-medium text-blue-900 mb-2">{{ __('file_upload.upload_guidelines') ?? 'Upload Guidelines:' }}</h4>
                            <ul class="text-xs text-blue-700 space-y-0.5">
                                <li>• {{ __('file_upload.max_files_per_upload', ['count' => $maxFiles]) }}</li>
                                <li>• {{ __('file_upload.max_file_size') ?? 'Maximum file size' }}: {{ number_format($maxFileSize / 1024, 1) }} MB</li>
                                <li>• {{ __('file_upload.allowed_formats') ?? 'Allowed formats' }}: {{ __('file_upload.format_list') ?? 'PDF, Word documents, Excel files, text files, and images' }}</li>
                                <li>• {{ __('file_upload.storage_info') ?? 'Files will be stored securely and can be downloaded by course participants' }}</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-4">
                        <button 
                            wire:click="closeUpload" 
                            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
                            @if($isUploading) disabled @endif
                            wire:loading.attr="disabled"
                            wire:target="files,uploadFiles"
                        >
                            {{ __('file_upload.cancel') ?? 'Cancel' }}
                        </button>
                        
                        <x-loading-button 
                            wire:click="uploadFiles"
                            :loading-text="__('file_upload.uploading') ?? 'Uploading...'"
                            :disabled="count($files) === 0"
                            variant="primary"
                            wire:loading.attr="disabled"
                            wire:target="files,uploadFiles"
                        >
                            {{ __('file_upload.upload_files') ?? 'Upload Files' }}
                        </x-loading-button>
                    </div>
                </div>
            </div>
            </div>
        </div>
    @endif
</div>
