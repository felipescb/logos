<div>
    <!-- Submission Form -->
    @if($submission)
        <!-- Update Submission Form -->
        @if($this->canSubmit())
            <div class="px-4 pb-4 min-w-0 w-full max-w-full overflow-hidden">
                <h3 class="text-lg font-semibold text-white mb-4">{{ __('student.update_submission') }}</h3>
                
                {{-- Error Messages --}}
                @if($errors->any())
                    <div class="mb-4 bg-red-600/40 border-2 border-red-500 rounded-lg p-4">
                        <div class="flex">
                            <svg class="h-5 w-5 text-red-200 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <div class="flex-1">
                                <h4 class="text-sm font-semibold text-red-100 mb-2">Erros encontrados</h4>
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li class="text-sm text-white font-medium">{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
                
                <div class="space-y-4">
                    <div>
                        <label for="content" class="block text-sm font-medium text-white/90 mb-2">{{ __('student.your_answer') }} <span class="text-white/60 text-xs">({{ __('student.optional') }})</span></label>
                        <textarea wire:model="content" rows="6" placeholder="{{ __('student.update_answer_placeholder') }}" 
                                  class="w-full min-w-0 max-w-full box-border px-3 py-2 bg-white/10 border border-white/20 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35] text-white placeholder-white/50"></textarea>
                        @error('content') <span class="text-white text-sm mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- File Upload Section for Updates -->
                    <div class="border-t border-white/20 pt-4">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-sm font-medium text-white/90">{{ __('student.attach_files') }} <span class="text-white/60">({{ __('student.optional') }})</span></h4>
                            <button type="button" wire:click="$set('showFileUpload', true)" 
                                    class="inline-flex items-center px-3 py-2 border border-white/20 shadow-sm text-sm leading-4 font-medium rounded-md text-white bg-white/10 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#FFAF35] transition-colors duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                {{ __('student.upload_files') }}
                            </button>
                        </div>
                        
                        <!-- File Upload Modal -->
                        @if($showFileUpload)
                            <div class="bg-white/10 rounded-lg p-4 mb-4 border border-white/20">
                                <div class="flex items-center justify-between mb-3">
                                    <h5 class="text-sm font-medium text-white">{{ __('student.select_files') }}</h5>
                                    <button type="button" wire:click="$set('showFileUpload', false)" 
                                            class="inline-flex items-center px-2 py-1 border border-white/20 shadow-sm text-xs font-medium rounded text-white bg-white/10 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#FFAF35]">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        {{ __('student.close') }}
                                    </button>
                                </div>
                                
                                <input type="file" wire:model="files" multiple
                                       accept=".pdf,.doc,.docx,.ppt,.pptx,.txt,.jpg,.jpeg,.png,.gif,.xls,.xlsx,.csv"
                                       class="block w-full text-sm text-white/70 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#FFAF35] file:text-white hover:file:bg-[#FFAF35]/90">
                                
                                @error('files.*') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                                
                                <div class="mt-2 text-xs text-white/60">
                                    {{ __('student.file_upload_info') }}
                                </div>
                                
                                @if(!empty($files))
                                    <div class="mt-3">
                                        <div class="text-sm font-medium text-white mb-2">{{ __('student.selected_files') }}:</div>
                                        <ul class="space-y-1">
                                            @foreach($files as $file)
                                                <li class="text-sm text-white/80">{{ $file->getClientOriginalName() }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        @endif
                        
                        <!-- Display uploaded files -->
                        @if($submission && $submission->fileAttachments->count() > 0)
                            <div class="space-y-2">
                                @foreach($submission->fileAttachments as $attachment)
                                    <div class="flex items-center justify-between gap-3 bg-white/10 rounded-lg px-3 py-2.5 border border-white/20">
                                        <div class="flex items-center space-x-2 min-w-0 flex-1">
                                            @if($attachment->isImage())
                                                <svg class="w-5 h-5 text-[#FFAF35] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            @elseif($attachment->isPdf())
                                                <svg class="w-5 h-5 text-[#FFAF35] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 text-[#FFAF35] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            @endif
                                            <div class="min-w-0">
                                                <span class="text-sm text-white/90 truncate block">{{ $attachment->original_filename }}</span>
                                                <span class="text-xs text-white/60">{{ $attachment->formatted_file_size }}</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <a href="{{ $attachment->file_url }}" target="_blank" download class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#FFAF35] hover:bg-[#FFAF35]/90 text-white text-sm font-semibold rounded-md transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                </svg>
                                                {{ __('student.download') }}
                                            </a>
                                            @if($this->canSubmit())
                                                <button wire:click="removeFile({{ $attachment->id }})" 
                                                        class="text-[#FFAF35] hover:text-[#FFAF35]/80 text-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="flex justify-end">
                        <button wire:click="submitAssignment" 
                                class="bg-[#FFAF35] hover:bg-[#FFAF35]/90 text-white px-4 py-2 rounded-md transition-colors duration-150 cursor-pointer font-semibold">
                            {{ __('student.update_submission') }}
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @else
        <!-- New Submission Form -->
        <div class="px-4 pb-4">
            <h3 class="text-lg font-semibold text-white mb-4">{{ __('student.submit_your_answer') }}</h3>
            
            {{-- Error Messages --}}
            @if($errors->any())
                <div class="mb-4 bg-red-600/40 border-2 border-red-500 rounded-lg p-4">
                    <div class="flex">
                        <svg class="h-5 w-5 text-red-200 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <h4 class="text-sm font-semibold text-red-100 mb-2">Erros encontrados</h4>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li class="text-sm text-white font-medium">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="space-y-4">
                <div>
                    <label for="content" class="block text-sm font-medium text-white/90 mb-2">{{ __('student.your_answer') }} <span class="text-white/60 text-xs">({{ __('student.optional') }})</span></label>
                    <textarea wire:model="content" rows="6" placeholder="{{ __('student.write_answer_placeholder') }}" 
                              class="w-full px-3 py-2 bg-white/10 border border-white/20 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35] text-white placeholder-white/50"></textarea>
                    {{-- @error('content') <span class="text-white text-sm mt-1 block">{{ $message }}</span> @enderror --}}
                </div>
                
                <!-- File Upload Section -->
                <div class="border-t border-white/20 pt-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-medium text-white/90">{{ __('student.attach_files') }} <span class="text-white/60">({{ __('student.optional') }})</span></h4>
                        <button type="button" wire:click="$set('showFileUpload', true)" 
                                class="inline-flex items-center px-3 py-2 border border-white/20 shadow-sm text-sm leading-4 font-medium rounded-md text-white bg-white/10 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#FFAF35] transition-colors duration-150">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            {{ __('student.upload_files') }}
                        </button>
                    </div>
                
                    <!-- File Upload Modal -->
                    @if($showFileUpload)
                        <div class="bg-white/10 rounded-lg p-4 mb-4 border border-white/20">
                            <div class="flex items-center justify-between mb-3">
                                <h5 class="text-sm font-medium text-white">{{ __('student.select_files') }}</h5>
                                <button type="button" wire:click="$set('showFileUpload', false)" 
                                        class="inline-flex items-center px-2 py-1 border border-white/20 shadow-sm text-xs font-medium rounded text-white bg-white/10 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#FFAF35]">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    {{ __('student.close') }}
                                </button>
                            </div>
                            
                            <input type="file" wire:model="files" multiple
                                   accept=".pdf,.doc,.docx,.ppt,.pptx,.txt,.jpg,.jpeg,.png,.gif,.xls,.xlsx,.csv"
                                   class="block w-full text-sm text-white/70 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#FFAF35] file:text-white hover:file:bg-[#FFAF35]/90">
                            
                            @error('files.*') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                            
                            <div class="mt-2 text-xs text-white/60">
                                {{ __('student.file_upload_info') }}
                            </div>
                            
                            @if(!empty($files))
                                <div class="mt-3">
                                    <div class="text-sm font-medium text-white mb-2">{{ __('student.selected_files') }}:</div>
                                    <ul class="space-y-1">
                                        @foreach($files as $file)
                                            <li class="text-sm text-white/80">{{ $file->getClientOriginalName() }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
                
                <div class="flex justify-end">
                    <button wire:click="submitAssignment" 
                            class="bg-[#FFAF35] hover:bg-[#FFAF35]/90 text-white px-4 py-2 rounded-md transition-colors duration-150 cursor-pointer font-semibold">
                        {{ __('student.submit_assignment') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Success Message -->
    @if(session()->has('message'))
        <div class="bg-green-500/20 border border-green-500/30 rounded-lg p-4 mt-6 px-4">
            <div class="flex">
                <svg class="h-5 w-5 text-green-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <div class="text-sm font-medium text-green-300">{{ __('admin.success') ?? __('ui.success') ?? 'Success' }}</div>
                    <div class="text-sm text-green-200 mt-1">{{ session('message') }}</div>
                </div>
            </div>
        </div>
    @endif

</div>
