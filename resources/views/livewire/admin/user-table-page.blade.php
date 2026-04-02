<div class="space-y-6 px-6 py-6 lg:px-8">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('admin.user_management') }}</h2>
            <p class="text-gray-600">{{ __('admin.manage_users_and_roles') }}</p>
        </div>
        <div class="flex items-center space-x-2">
            <button 
                wire:click="showBulkCreate"
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"></path>
                </svg>
                {{ __('admin.bulk_create') }}
            </button>
            
            <button 
                wire:click="showCreate"
                class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm bg-blue-600 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                {{ __('admin.add_user') }}
            </button>
        </div>
    </div>

    <!-- Page alerts (Livewire state; survives PowerGrid refresh — dismiss manually) -->
    @if($pageMessage)
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <flux:callout variant="success" icon="check-circle" class="min-w-0 flex-1">
                <flux:callout.heading>{{ __('admin.success') }}</flux:callout.heading>
                <flux:callout.text>{{ $pageMessage }}</flux:callout.text>
            </flux:callout>
            <flux:button type="button" wire:click="dismissPageAlert" variant="ghost" size="sm" class="shrink-0 self-start">
                {{ __('ui.common.close') }}
            </flux:button>
        </div>
    @elseif($pageError)
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <flux:callout variant="danger" icon="x-circle" class="min-w-0 flex-1">
                <flux:callout.heading>{{ __('admin.error') }}</flux:callout.heading>
                <flux:callout.text>{{ $pageError }}</flux:callout.text>
            </flux:callout>
            <flux:button type="button" wire:click="dismissPageAlert" variant="ghost" size="sm" class="shrink-0 self-start">
                {{ __('ui.common.close') }}
            </flux:button>
        </div>
    @endif

    <!-- PowerGrid Table -->
    <div class="bg-white rounded-lg">
        <div class="overflow-x-auto">
            <livewire:admin.user-table />
        </div>
    </div>

    <!-- Bulk Create Modal -->
    @include('livewire.admin.modals.user-bulk-create')

    <!-- Create User Modal -->
    @include('livewire.admin.modals.user-create')

    <!-- Edit User Modal -->
    @include('livewire.admin.modals.user-edit')
</div>
