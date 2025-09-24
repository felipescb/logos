@if($showModuleModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModal">
        <div class="relative top-20 mx-auto p-6 border w-[700px] max-w-[90vw] shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop="">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ $editingModuleId ? __('admin.edit_module') ?? 'Edit Module' : __('admin.create_new_module') ?? 'Create New Module' }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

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
                    <label for="module_image" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.module_image') ?? 'Module Image' }}</label>
                    <input wire:model="moduleImage" id="module_image" type="file" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900" />
                    @error('moduleImage') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    @if($editingModuleId)
                        @php $editingModule = $course->modules->firstWhere('id', $editingModuleId); @endphp
                        @if($editingModule && $editingModule->image_url)
                            <div class="mt-2">
                                <img src="{{ $editingModule->image_url }}" alt="{{ $editingModule->title }}" class="w-40 h-28 object-cover rounded border" />
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-8">
                <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ __('admin.cancel') ?? 'Cancel' }}</button>
                <button wire:click="saveModule" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-150">{{ $editingModuleId ? __('admin.update_module') ?? 'Update Module' : __('admin.create_module') ?? 'Create Module' }}</button>
            </div>
        </div>
    </div>
@endif