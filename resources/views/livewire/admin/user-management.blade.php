<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('admin.user_management') }}</h2>
            <p class="text-gray-600">{{ __('admin.manage_users_and_roles') }}</p>
        </div>
        <div class="flex items-center space-x-2">
            <x-loading-button 
                wire:click="showBulkCreate"
                :loading="$isParsingBulk"
                loading-text="{{ __('admin.loading') }}"
                variant="secondary"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"></path>
                </svg>
                {{ __('admin.bulk_create') }}
            </x-loading-button>

            <x-loading-button 
                wire:click="showCreate"
                :loading="$isCreatingUser"
                loading-text="{{ __('admin.creating') }}"
                variant="primary"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                {{ __('admin.add_user') }}
            </x-loading-button>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session()->has('message'))
        <flux:callout variant="success" icon="check-circle">
            <flux:callout.heading>{{ __('admin.success') ?? __('ui.success') ?? 'Success' }}</flux:callout.heading>
            <flux:callout.text>{{ session('message') }}</flux:callout.text>
        </flux:callout>
    @endif

    @if(session()->has('error'))
        <flux:callout variant="danger" icon="x-circle">
            <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
            <flux:callout.text>{{ session('error') }}</flux:callout.text>
        </flux:callout>
    @endif

    <!-- Bulk Create Modal -->
    @include('livewire.admin.modals.user-bulk-create')

    <!-- Search -->
    <div class="max-w-md">
        <input wire:model.live="search" placeholder="{{ __('admin.search_users') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.name') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.email') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.role') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.created') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <x-admin-avatar :user="$user" size="sm" class="mr-3" />
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $roleBadgeClass = $user->role === 'admin'
                                        ? 'bg-red-100 text-red-800'
                                        : ($user->role === 'professor'
                                            ? 'bg-blue-100 text-blue-800'
                                            : 'bg-green-100 text-green-800');
                                @endphp
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $roleBadgeClass }}">
                                    {{ __('admin.roles.' . $user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->created_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button 
                                    wire:click="showEdit({{ $user->id }})" 
                                    class="text-blue-600 hover:text-blue-900 mr-3 transition-colors duration-150 cursor-pointer"
                                    @if($isDeletingUser && $deletingUserId === $user->id) disabled @endif
                                >
                                    {{ __('admin.edit') }}
                                </button>
                                @if($user->id !== auth()->id())
                                    <button 
                                        wire:click="deleteUser({{ $user->id }})" 
                                        wire:confirm="{{ __('admin.delete_confirmation') }}"
                                        class="text-red-600 hover:text-red-900 transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer" 
                                        @if($isDeletingUser && $deletingUserId === $user->id) disabled @endif
                                    >
                                        @if($isDeletingUser && $deletingUserId === $user->id)
                                            <x-loading-spinner size="sm" color="red" />
                                        @else
                                            {{ __('admin.delete') }}
                                        @endif
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">{{ __('ui.messages.no_results') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-3 border-t border-gray-200">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Create User Modal -->
    @include('livewire.admin.modals.user-create')

    <!-- Edit User Modal -->
    @include('livewire.admin.modals.user-edit')
</div>
