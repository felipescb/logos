@if($showCreateModal)
<x-modal :title="__('admin.add_user')" close="closeModal">
    <div class="space-y-4">
        <!-- Flash Messages within Modal -->
        @if(session()->has('error'))
            <flux:callout variant="danger" icon="x-circle">
                <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
                <flux:callout.text>{{ session('error') }}</flux:callout.text>
            </flux:callout>
        @endif
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.name') }}</label>
            <input 
                wire:model="name" 
                id="name" 
                type="text" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isCreatingUser"
            />
            @error('name') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.email') }}</label>
            <input 
                wire:model="email" 
                type="email" 
                id="email" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isCreatingUser"
            />
            @error('email') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="role" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.role') }}</label>
            <select 
                wire:model.live="role" 
                id="role" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isCreatingUser"
            >
                <option value="student">{{ __('admin.roles.student') }}</option>
                <option value="professor">{{ __('admin.roles.professor') }}</option>
                <option value="admin">{{ __('admin.roles.admin') }}</option>
            </select>
            @error('role') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
        </div>

        @if(in_array($role ?? 'student', ['student', 'professor'], true))
            <div class="space-y-4">
                <div class="space-y-2">
                    <label for="assign_to_course" class="flex items-center gap-2 text-sm font-medium text-gray-700 cursor-pointer">
                        <input
                            id="assign_to_course"
                            type="checkbox"
                            wire:model.live="assignToCourse"
                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        >
                        <span>{{ __('admin.assign_to_course') }}</span>
                    </label>
                    <p class="text-xs text-gray-500">{{ __('admin.assign_to_course_help') }}</p>
                </div>

                @if(isset($assignToCourse) && $assignToCourse)
                    <div class="space-y-2" wire:key="course-select-{{ $role ?? 'student' }}-{{ $assignToCourse ? '1' : '0' }}">
                        <label for="course_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.select_course') }}</label>
                        @if(isset($courses) && $courses->isNotEmpty())
                            <select
                                wire:model="courseId"
                                id="course_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                            >
                                <option value="">{{ __('ui.common.select_option') }}</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                @endforeach
                            </select>
                        @else
                            <div class="rounded-md border border-dashed border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-500">
                                {{ __('admin.no_courses_found') }}
                            </div>
                        @endif
                        @error('courseId') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>
                @endif
            </div>
        @endif

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.password_label') }}</label>
            <input 
                wire:model="password" 
                type="password" 
                id="password" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isCreatingUser"
            />
            @error('password') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.confirm_password') }}</label>
            <input 
                wire:model="password_confirmation" 
                type="password" 
                id="password_confirmation" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isCreatingUser"
            />
            @error('password_confirmation') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
        </div>
    </div>

    <x-slot:footer>
        <div class="flex justify-end space-x-3">
            <button 
                wire:click="closeModal" 
                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 disabled:opacity-50"
                :disabled="$wire.isCreatingUser"
            >
                {{ __('ui.common.cancel') }}
            </button>
            
            <x-loading-button 
                wire:click="createUser"
                :loading="$isCreatingUser"
                loading-text="Creating..."
                variant="primary"
            >
                {{ __('admin.add_user') }}
            </x-loading-button>
        </div>
    </x-slot:footer>
</x-modal>
@endif
