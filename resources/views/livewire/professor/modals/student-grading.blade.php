@if($showGradingModal && $selectedSubmission)
    <div class="fixed inset-0 bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full" style="z-index: 999999 !important; position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; bottom: 0 !important; width: 100vw !important; height: 100vh !important;" wire:click="closeGradingModal">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-2xl rounded-md bg-white" style="z-index: 1000000 !important; background-color: white !important; position: relative !important;" wire:click.stop>
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('professor.grade_assignment') }}</h3>
                    <button wire:click="closeGradingModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Error Messages -->
                @if (session()->has('error'))
                    <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-red-800">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.student') }}</label>
                        <div class="text-sm text-gray-900">{{ $selectedSubmission->student->name }}</div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.assignment') }}</label>
                        <div class="text-sm text-gray-900">{{ $selectedSubmission->assignment->title }}</div>
                    </div>
                    
                    <div>
                        <label for="grade" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.grade') }} ({{ __('professor.max') }}: {{ $selectedSubmission->assignment->max_grade }})</label>
                        <input 
                            wire:model="grade" 
                            type="number" 
                            id="grade" 
                            min="0" 
                            max="{{ $selectedSubmission->assignment->max_grade }}" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            {{ $isGrading ? 'disabled' : '' }}
                        />
                        @error('grade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label for="feedback" class="block text-sm font-medium text-gray-700 mb-1">{{ __('professor.feedback') }} ({{ __('professor.optional') }})</label>
                        <textarea 
                            wire:model="feedback" 
                            id="feedback" 
                            rows="3" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            {{ $isGrading ? 'disabled' : '' }}
                        ></textarea>
                        @error('feedback') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button 
                        wire:click="closeGradingModal" 
                        class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
                        {{ $isGrading ? 'disabled' : '' }}
                    >
                        {{ __('professor.cancel') }}
                    </button>
                    
                    <x-loading-button 
                        wire:click="saveGrade"
                        :loading="$isGrading"
                        loading-text="{{ __('professor.saving') }}..."
                        variant="primary"
                    >
                        {{ __('professor.save_grade') }}
                    </x-loading-button>
                </div>
            </div>
        </div>
    </div>
@endif


