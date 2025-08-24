<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('admin.user_management') }}</h2>
            <p class="text-gray-600">{{ __('admin.manage_users_and_roles') }}</p>
        </div>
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

    <!-- Flash Messages -->
    @if(session()->has('message'))
        <x-flash-message type="success">
            {{ session('message') }}
        </x-flash-message>
    @endif

    @if(session()->has('error'))
        <x-flash-message type="error">
            {{ session('error') }}
        </x-flash-message>
    @endif

    <!-- Search -->
    <div class="max-w-md">
        <input wire:model.live="search" placeholder="{{ __('admin.search_users') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:ring-blue-500" />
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
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                            <span class="text-sm font-medium text-gray-700">{{ $user->initials() }}</span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @if($user->role === 'admin') bg-red-100 text-red-800
                                    @elseif($user->role === 'professor') bg-blue-100 text-blue-800
                                    @else bg-green-100 text-green-800
                                    @endif">
                                    {{ __('admin.roles.' . $user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->created_at->format('M d, Y') }}</td>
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
                                        class="text-red-600 hover:text-red-900 transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer" 
                                        onclick="return confirm('{{ __('admin.delete_confirmation') }}')"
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
    @if($showCreateModal)
    <div class="fixed inset-0 bg-black bg-opacity-30 backdrop-blur-sm overflow-y-auto h-full w-full z-50" id="createModal">
        <div class="relative top-20 mx-auto p-6 border w-96 shadow-xl rounded-lg bg-white">
            <div class="flex items-center justify-between mb-6">
                                 <h3 class="text-lg font-semibold text-gray-900">{{ __('admin.add_user') }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                                         <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.name') }}</label>
                    <input 
                        wire:model="name" 
                        id="name" 
                        type="text" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                        @if($isCreatingUser) disabled @endif
                    />
                    @error('name') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                                         <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.email') }}</label>
                    <input 
                        wire:model="email" 
                        type="email" 
                        id="email" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                        @if($isCreatingUser) disabled @endif
                    />
                    @error('email') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                                         <label for="role" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.role') }}</label>
                    <select 
                        wire:model="role" 
                        id="role" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                        @if($isCreatingUser) disabled @endif
                    >
                        <option value="student">{{ __('admin.roles.student') }}</option>
                        <option value="professor">{{ __('admin.roles.professor') }}</option>
                        <option value="admin">{{ __('admin.roles.admin') }}</option>
                    </select>
                    @error('role') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.password') }}</label>
                    <input 
                        wire:model="password" 
                        type="password" 
                        id="password" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                        @if($isCreatingUser) disabled @endif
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
                        @if($isCreatingUser) disabled @endif
                    />
                    @error('password_confirmation') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-8">
                <button 
                    wire:click="closeModal" 
                    class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 disabled:opacity-50"
                    @if($isCreatingUser) disabled @endif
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
        </div>
    </div>
    @endif

    <!-- Edit User Modal -->
    @if($showEditModal)
    <div class="fixed inset-0 bg-black bg-opacity-30 backdrop-blur-sm overflow-y-auto h-full w-full z-50" id="editModal">
        <div class="relative top-20 mx-auto p-6 border w-96 shadow-xl rounded-lg bg-white">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('admin.edit_user') }}</h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.name') }}</label>
                    <input 
                        wire:model="editName" 
                        id="edit_name" 
                        type="text" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                        @if($isUpdatingUser) disabled @endif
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
                        @if($isUpdatingUser) disabled @endif
                    />
                    @error('editEmail') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="edit_role" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.role') }}</label>
                    <select 
                        wire:model="editRole" 
                        id="edit_role" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                        @if($isUpdatingUser) disabled @endif
                    >
                        <option value="student">{{ __('admin.roles.student') }}</option>
                        <option value="professor">{{ __('admin.roles.professor') }}</option>
                        <option value="admin">{{ __('admin.roles.admin') }}</option>
                    </select>
                    @error('editRole') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="edit_password" class="block text-sm font-medium text-gray-700 mb-2">{{ __('auth.password') }} ({{ __('ui.messages.no_changes') }})</label>
                    <input 
                        wire:model="editPassword" 
                        type="password" 
                        id="edit_password" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                        @if($isUpdatingUser) disabled @endif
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
                        @if($isUpdatingUser) disabled @endif
                    />
                    @error('editPasswordConfirmation') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 mt-8">
                <button 
                    wire:click="closeModal" 
                    class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 disabled:opacity-50"
                    @if($isUpdatingUser) disabled @endif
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
        </div>
    </div>
    @endif
</div>
