<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('admin.user_management') }}</h2>
            <p class="text-gray-600">{{ __('admin.manage_users_and_roles') }}</p>
        </div>
        <div class="flex items-center space-x-2">
            <flux:button wire:click="showCreate" variant="primary">
                <flux:icon.plus class="size-4" />
                {{ __('admin.add_user') }}
            </flux:button>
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

    <!-- Filters -->
    <div class="flex flex-col lg:flex-row gap-4">
        <!-- Search -->
        <div class="flex-1">
            <flux:input 
                wire:model.live.debounce.300ms="search" 
                placeholder="{{ __('admin.search_users') }}"
                icon="magnifying-glass"
            />
        </div>
        
        <!-- Role Filter -->
        <div class="w-48">
            <flux:select wire:model.live="role" placeholder="All Roles">
                <flux:select.option value="">All Roles</flux:select.option>
                <flux:select.option value="admin">{{ __('admin.roles.admin') }}</flux:select.option>
                <flux:select.option value="professor">{{ __('admin.roles.professor') }}</flux:select.option>
                <flux:select.option value="student">{{ __('admin.roles.student') }}</flux:select.option>
            </flux:select>
        </div>
    </div>

    <!-- Advanced Data Table -->
    <flux:table>
        <flux:columns>
            <flux:column sortable wire:click="sortBy('name')" :sorted="$sortBy === 'name'" :direction="$sortDir">
                {{ __('admin.name') }}
            </flux:column>
            <flux:column sortable wire:click="sortBy('email')" :sorted="$sortBy === 'email'" :direction="$sortDir">
                {{ __('admin.email') }}
            </flux:column>
            <flux:column sortable wire:click="sortBy('role')" :sorted="$sortBy === 'role'" :direction="$sortDir">
                {{ __('admin.role') }}
            </flux:column>
            <flux:column sortable wire:click="sortBy('created_at')" :sorted="$sortBy === 'created_at'" :direction="$sortDir">
                {{ __('admin.created') }}
            </flux:column>
            <flux:column>{{ __('admin.actions') }}</flux:column>
        </flux:columns>

        <flux:rows>
            @forelse($users as $user)
                <flux:row wire:key="user-{{ $user->id }}">
                    <flux:cell>
                        <div class="flex items-center">
                            <x-admin-avatar :user="$user" size="sm" class="mr-3" />
                            <div>
                                <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                            </div>
                        </div>
                    </flux:cell>
                    
                    <flux:cell>{{ $user->email }}</flux:cell>
                    
                    <flux:cell>
                        @php
                            $variant = match($user->role) {
                                'admin' => 'danger',
                                'professor' => 'primary',
                                'student' => 'success',
                                default => 'secondary',
                            };
                        @endphp
                        <flux:badge :variant="$variant" size="sm">
                            {{ __('admin.roles.' . $user->role) }}
                        </flux:badge>
                    </flux:cell>
                    
                    <flux:cell>
                        <time class="text-sm text-gray-500">
                            {{ $user->created_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}
                        </time>
                    </flux:cell>
                    
                    <flux:cell>
                        <div class="flex space-x-2">
                            <flux:button 
                                size="sm" 
                                variant="ghost" 
                                wire:click="showEdit({{ $user->id }})"
                                :disabled="$isDeletingUser && $deletingUserId === {{ $user->id }}"
                            >
                                <flux:icon.pencil class="size-4" />
                            </flux:button>
                            
                            @if($user->id !== auth()->id())
                                <flux:button 
                                    size="sm" 
                                    variant="danger" 
                                    wire:click="deleteUser({{ $user->id }})"
                                    wire:confirm="{{ __('admin.delete_confirmation') }}"
                                    :disabled="$isDeletingUser && $deletingUserId === {{ $user->id }}"
                                >
                                    @if($isDeletingUser && $deletingUserId === $user->id)
                                        <flux:icon.arrow-path class="size-4 animate-spin" />
                                    @else
                                        <flux:icon.trash class="size-4" />
                                    @endif
                                </flux:button>
                            @endif
                        </div>
                    </flux:cell>
                </flux:row>
            @empty
                <flux:row>
                    <flux:cell colspan="5" class="text-center text-gray-500 py-8">
                        <div class="flex flex-col items-center">
                            <flux:icon.users class="size-12 text-gray-300 mb-2" />
                            <p>{{ __('ui.messages.no_results') }}</p>
                        </div>
                    </flux:cell>
                </flux:row>
            @endforelse
        </flux:rows>
    </flux:table>

    <!-- Pagination -->
    <div class="flex justify-between items-center">
        <div class="text-sm text-gray-600">
            Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users
        </div>
        {{ $users->links() }}
    </div>

    <!-- Create User Modal -->
    <flux:modal wire:model="showCreateModal" class="space-y-6">
        <flux:heading size="lg">{{ __('admin.add_user') }}</flux:heading>

        <!-- Flash Messages within Modal -->
        @if(session()->has('error'))
            <flux:callout variant="danger" icon="x-circle">
                <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
                <flux:callout.text>{{ session('error') }}</flux:callout.text>
            </flux:callout>
        @endif

        <div class="space-y-4">
            <flux:field>
                <flux:label>{{ __('admin.name') }}</flux:label>
                <flux:input wire:model="name" :disabled="$isCreatingUser" />
                <flux:error name="name" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('admin.email') }}</flux:label>
                <flux:input type="email" wire:model="email" :disabled="$isCreatingUser" />
                <flux:error name="email" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('admin.role') }}</flux:label>
                <flux:select wire:model="userRole" :disabled="$isCreatingUser">
                    <flux:select.option value="student">{{ __('admin.roles.student') }}</flux:select.option>
                    <flux:select.option value="professor">{{ __('admin.roles.professor') }}</flux:select.option>
                    <flux:select.option value="admin">{{ __('admin.roles.admin') }}</flux:select.option>
                </flux:select>
                <flux:error name="userRole" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('auth.password_label') }}</flux:label>
                <flux:input type="password" wire:model="password" :disabled="$isCreatingUser" />
                <flux:error name="password" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('auth.confirm_password') }}</flux:label>
                <flux:input type="password" wire:model="password_confirmation" :disabled="$isCreatingUser" />
                <flux:error name="password_confirmation" />
            </flux:field>
        </div>

        <div class="flex justify-end space-x-3">
            <flux:button variant="ghost" wire:click="closeModal" :disabled="$isCreatingUser">
                {{ __('ui.common.cancel') }}
            </flux:button>
            
            <flux:button variant="primary" wire:click="createUser" :disabled="$isCreatingUser">
                @if($isCreatingUser)
                    <flux:icon.arrow-path class="size-4 animate-spin mr-2" />
                @endif
                {{ __('admin.add_user') }}
            </flux:button>
        </div>
    </flux:modal>

    <!-- Edit User Modal -->
    <flux:modal wire:model="showEditModal" class="space-y-6">
        <flux:heading size="lg">{{ __('admin.edit_user') }}</flux:heading>

        <!-- Flash Messages within Modal -->
        @if(session()->has('error'))
            <flux:callout variant="danger" icon="x-circle">
                <flux:callout.heading>Error</flux:callout.heading>
                <flux:callout.text>{{ session('error') }}</flux:callout.text>
            </flux:callout> 
        @endif

        <div class="space-y-4">
            <flux:field>
                <flux:label>{{ __('admin.name') }}</flux:label>
                <flux:input wire:model="editName" :disabled="$isUpdatingUser" />
                <flux:error name="editName" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('admin.email') }}</flux:label>
                <flux:input type="email" wire:model="editEmail" :disabled="$isUpdatingUser" />
                <flux:error name="editEmail" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('admin.role') }}</flux:label>
                <flux:select wire:model="editRole" :disabled="$isUpdatingUser">
                    <flux:select.option value="student">{{ __('admin.roles.student') }}</flux:select.option>
                    <flux:select.option value="professor">{{ __('admin.roles.professor') }}</flux:select.option>
                    <flux:select.option value="admin">{{ __('admin.roles.admin') }}</flux:select.option>
                </flux:select>
                <flux:error name="editRole" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('auth.password_label') }} ({{ __('ui.messages.no_changes') }})</flux:label>
                <flux:input type="password" wire:model="editPassword" :disabled="$isUpdatingUser" />
                <flux:error name="editPassword" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('auth.confirm_password') }}</flux:label>
                <flux:input type="password" wire:model="editPasswordConfirmation" :disabled="$isUpdatingUser" />
                <flux:error name="editPasswordConfirmation" />
            </flux:field>
        </div>

        <div class="flex justify-end space-x-3">
            <flux:button variant="ghost" wire:click="closeModal" :disabled="$isUpdatingUser">
                {{ __('ui.common.cancel') }}
            </flux:button>
            
            <flux:button variant="primary" wire:click="updateUser" :disabled="$isUpdatingUser">
                @if($isUpdatingUser)
                    <flux:icon.arrow-path class="size-4 animate-spin mr-2" />
                @endif
                {{ __('admin.edit_user') }}
            </flux:button>
        </div>
    </flux:modal>
</div>
