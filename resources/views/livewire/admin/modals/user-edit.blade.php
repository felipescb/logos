@if($showEditModal)
<x-modal :title="__('admin.edit_user')" close="closeModal">
    <div class="space-y-4">
        <!-- Flash Messages within Modal -->
        @if(session()->has('error'))
            <flux:callout variant="danger" icon="x-circle">
                <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
                <flux:callout.text>{{ session('error') }}</flux:callout.text>
            </flux:callout>
        @endif
        <div>
            <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.name') }}</label>
            <input 
                wire:model="editName" 
                id="edit_name" 
                type="text" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isUpdatingUser"
            />
            @error('editName') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="edit_email" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.email') }}</label>
            <input 
                wire:model="editEmail" 
                type="email" 
                id="edit_email" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isUpdatingUser"
            />
            @error('editEmail') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="edit_role" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.role') }}</label>
            <select 
                wire:model="editRole" 
                id="edit_role" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isUpdatingUser"
            >
                <option value="student">{{ __('admin.roles.student') }}</option>
                <option value="professor">{{ __('admin.roles.professor') }}</option>
                <option value="admin">{{ __('admin.roles.admin') }}</option>
            </select>
            @error('editRole') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="edit_password" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.password_label') }} ({{ __('ui.messages.no_changes') }})</label>
            <input 
                wire:model="editPassword" 
                type="password" 
                id="edit_password" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isUpdatingUser"
            />
            @error('editPassword') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="edit_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.confirm_password') }}</label>
            <input 
                wire:model="editPasswordConfirmation" 
                type="password" 
                id="edit_password_confirmation" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isUpdatingUser"
            />
            @error('editPasswordConfirmation') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
        </div>
    </div>

    <x-slot:footer>
        <div class="flex justify-end space-x-3">
            <button 
                wire:click="closeModal" 
                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 disabled:opacity-50"
                :disabled="$wire.isUpdatingUser"
            >
                {{ __('ui.common.cancel') }}
            </button>
            
            <x-loading-button 
                wire:click="updateUser"
                :loading="$isUpdatingUser"
                loading-text="Updating..."
                variant="primary"
            >
                {{ __('admin.edit_user') }}
            </x-loading-button>
        </div>
    </x-slot:footer>
</x-modal>
@endif
