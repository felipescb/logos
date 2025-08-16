<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">User Management</h2>
            <p class="text-gray-600">Manage users and their roles in the system</p>
        </div>
        <x-flux::button wire:click="showCreate" class="bg-blue-600 hover:bg-blue-700">
            <x-heroicon-o-plus class="w-5 h-5 mr-2" />
            Add User
        </x-flux::button>
    </div>

    <!-- Search -->
    <div class="max-w-md">
        <x-flux::input wire:model.live="search" placeholder="Search users..." />
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($users as $user)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                            <span class="text-sm font-medium text-gray-700">{{ $user->initials }}</span>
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
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button wire:click="showEdit({{ $user->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                @if($user->id !== auth()->id())
                                    <button wire:click="deleteUser({{ $user->id }})" class="text-red-600 hover:text-red-900" 
                                            onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No users found</td>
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
    <x-flux::modal wire:model="showCreateModal">
        <x-slot name="title">Create New User</x-slot>
        
        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-flux::label for="name">Name</x-flux::label>
                    <x-flux::input wire:model="name" id="name" />
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="email">Email</x-flux::label>
                    <x-flux::input wire:model="email" type="email" id="email" />
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="role">Role</x-flux::label>
                    <x-flux::select wire:model="role" id="role">
                        <option value="student">Student</option>
                        <option value="professor">Professor</option>
                        <option value="admin">Admin</option>
                    </x-flux::select>
                    @error('role') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="password">Password</x-flux::label>
                    <x-flux::input wire:model="password" type="password" id="password" />
                    @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="password_confirmation">Confirm Password</x-flux::label>
                    <x-flux::input wire:model="password_confirmation" type="password" id="password_confirmation" />
                    @error('password_confirmation') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
        </x-slot>
        
        <x-slot name="footer">
            <x-flux::button wire:click="closeModal" variant="secondary">Cancel</x-flux::button>
            <x-flux::button wire:click="createUser" class="bg-blue-600 hover:bg-blue-700">Create User</x-flux::button>
        </x-slot>
    </x-flux::modal>

    <!-- Edit User Modal -->
    <x-flux::modal wire:model="showEditModal">
        <x-slot name="title">Edit User</x-slot>
        
        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-flux::label for="edit_name">Name</x-flux::label>
                    <x-flux::input wire:model="editName" id="edit_name" />
                    @error('editName') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="edit_email">Email</x-flux::label>
                    <x-flux::input wire:model="editEmail" type="email" id="edit_email" />
                    @error('editEmail') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="edit_role">Role</x-flux::label>
                    <x-flux::select wire:model="editRole" id="edit_role">
                        <option value="student">Student</option>
                        <option value="professor">Professor</option>
                        <option value="admin">Admin</option>
                    </x-flux::select>
                    @error('editRole') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="edit_password">New Password (leave blank to keep current)</x-flux::label>
                    <x-flux::input wire:model="editPassword" type="password" id="edit_password" />
                    @error('editPassword') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <x-flux::label for="edit_password_confirmation">Confirm New Password</x-flux::label>
                    <x-flux::input wire:model="editPasswordConfirmation" type="password" id="edit_password_confirmation" />
                    @error('editPasswordConfirmation') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
        </x-slot>
        
        <x-slot name="footer">
            <x-flux::button wire:click="closeModal" variant="secondary">Cancel</x-flux::button>
            <x-flux::button wire:click="updateUser" class="bg-blue-600 hover:bg-blue-700">Update User</x-flux::button>
        </x-slot>
    </x-flux::modal>
</div>
