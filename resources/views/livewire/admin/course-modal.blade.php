<div>
    @if($showModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModal">
            <div class="relative top-20 mx-auto p-6 border w-96 shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ $modalType === 'create' ? __('admin.create_course') : __('admin.edit_course') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                @if($modalType === 'create')
                    <!-- Create Course Form -->
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.course_name') }}</label>
                            <input wire:model.live="name" id="name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150" />
                            @error('name') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.description') }}</label>
                            <textarea wire:model.live="description" id="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"></textarea>
                            @error('description') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="structure" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.course_structure') ?? 'Course Structure' }}</label>
                            <select wire:model.live="structure" id="structure" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150">
                                <option value="single">{{ __('admin.structure_single') }}</option>
                                <option value="modular">{{ __('admin.structure_modular') }}</option>
                            </select>
                            @error('structure') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        @if($structure === 'modular')
                            <div>
                                <label for="professors" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.course_professors_optional') ?? 'Course Professors (Optional)' }}</label>
                                <select id="professors" multiple wire:model.live="professorIds" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150">
                                    @foreach(($professors ?? []) as $prof)
                                        <option value="{{ optional($prof)->id }}">{{ optional($prof)->name }} ({{ optional($prof)->email }})</option>
                                    @endforeach
                                </select>
                                @error('professorIds') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="flex items-center gap-2">
                                <input id="auto_create_module" type="checkbox" wire:model.live="autoCreateFirstModule" class="h-4 w-4 text-blue-600 border-gray-300 rounded" />
                                <label for="auto_create_module" class="text-sm text-gray-700">{{ __('admin.auto_create_first_module') ?? 'Auto-create first module' }}</label>
                            </div>
                        @endif

                        <div class="flex justify-end space-x-2 pt-2">
                            <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ __('admin.cancel') }}</button>
                            <button wire:click="createCourse" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">
                                {{ __('ui.common.create') }}
                            </button>
                        </div>
                    </div>
                @else
                    <!-- Edit Course Form -->
                    <div class="space-y-4">
                        <div>
                            <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.course_name') }}</label>
                            <input wire:model.live="editName" id="edit_name" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150" />
                            @error('editName') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label for="edit_description" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.description') }}</label>
                            <textarea wire:model.live="editDescription" id="edit_description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"></textarea>
                            @error('editDescription') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="edit_structure" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.course_structure') ?? 'Course Structure' }}</label>
                            <select wire:model.live="editStructure" id="edit_structure" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150">
                                <option value="single">{{ __('admin.structure_single') }}</option>
                                <option value="modular">{{ __('admin.structure_modular') }}</option>
                            </select>
                            @error('editStructure') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            
                        </div>

                        <div class="flex justify-end space-x-2 pt-2">
                            <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">{{ __('admin.cancel') }}</button>
                            <button wire:click="updateCourse" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150">
                                {{ __('ui.common.update') }}
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
