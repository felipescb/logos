@if($showCreateModal)
<x-modal :title="__('admin.add_user')" close="closeModal">
    <div class="space-y-4">
        <!-- Flash Messages within Modal -->
        @if(session()->has('error'))
            <flux:callout variant="danger" icon="x-circle">
                <flux:callout.heading>Error</flux:callout.heading>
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
                wire:model="role" 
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
