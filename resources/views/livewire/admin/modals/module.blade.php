@if($showModuleModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModal">
        <div class="relative top-20 mx-auto p-6 border w-[700px] max-w-[90vw] shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop>
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ $editingModuleId ? __('admin.edit_module') ?? 'Edit Module' : __('admin.create_new_module') ?? 'Create New Module' }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            @if ($errors->any())
            <div class="mb-4 rounded-md border border-red-300 bg-red-50 p-3 text-red-800">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @error('general')
            <div class="mb-4 rounded-md border border-red-300 bg-red-50 p-3 text-red-800">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ $message }}</span>
                </div>
            </div>
            @enderror

            <div class="space-y-4">
                <div>
                    <label for="module_title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.module_title') ?? 'Module Title' }}</label>
                    <input wire:model="moduleTitle" id="module_title" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    @error('moduleTitle') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="module_description" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.module_description_optional') ?? 'Module Description (Optional)' }}</label>
                    <textarea wire:model="moduleDescription" id="module_description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"></textarea>
                    @error('moduleDescription') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="module_order" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.order') ?? 'Order' }}</label>
                    <input wire:model="moduleOrder" id="module_order" type="number" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    @error('moduleOrder') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="module_professor" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.primary_professor') ?? 'Primary Professor' }}</label>
                    <select wire:model="modulePrimaryProfessorId" id="module_professor" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900">
                        <option value="">— {{ __('admin.select_a_professor') ?? 'Select a professor' }} —</option>
                        @foreach($course->professors as $prof)
                            <option value="{{ $prof->id }}">{{ $prof->name }} ({{ $prof->email }})</option>
                        @endforeach
                    </select>
                    @error('modulePrimaryProfessorId') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="module_image" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.module_image') ?? 'Module Image' }}</label>
                    <input wire:model="moduleImage" id="module_image" type="file" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    <p class="text-xs text-gray-500 mt-1">{{ __('admin.image_upload_info') ?? 'Suporta JPG, PNG, GIF. Tamanho máximo: 4MB' }}</p>
                    @error('moduleImage') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    @if($editingModuleId)
                        @php $editingModule = $course->modules->firstWhere('id', $editingModuleId); @endphp
                        @if($editingModule && $editingModule->image_url)
                            <div class="mt-2">
                                <p class="text-xs text-gray-500 mb-1">Current image:</p>
                                <img src="{{ $editingModule->image_url }}" alt="{{ $editingModule->title }}" class="w-40 h-28 object-cover rounded border" />
                            </div>
                        @elseif($editingModule)
                            <div class="mt-2">
                                <p class="text-xs text-gray-500">No image currently set</p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-8">
                <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ __('admin.cancel') ?? 'Cancel' }}</button>
                <button wire:click="saveModule" wire:loading.attr="disabled" wire:target="saveModule" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-70 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-150">
                    <span wire:loading.remove wire:target="saveModule">{{ $editingModuleId ? __('admin.update_module') ?? 'Update Module' : __('admin.create_module') ?? 'Create Module' }}</span>
                    <span wire:loading wire:target="saveModule" class="inline-flex items-center">
                        <svg class="animate-spin -ml-0.5 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        {{ __('admin.saving') ?? 'Saving...' }}
                    </span>
                </button>
            </div>

            <div wire:loading.flex wire:target="saveModule" class="absolute inset-0 rounded-lg bg-white bg-opacity-60 backdrop-blur-sm items-center justify-center">
                <div class="flex items-center text-indigo-700">
                    <svg class="animate-spin -ml-0.5 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span class="font-medium">{{ __('admin.saving') ?? 'Saving...' }}</span>
                </div>
            </div>
        </div>
    </div>
@endif