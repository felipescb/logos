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

    <!-- Data Table -->
    <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-white/10">
        <table class="min-w-full divide-y divide-zinc-200 dark:divide-white/10">
            <thead class="bg-zinc-50 dark:bg-white/5">
                <tr>
                    @php
                        $columns = [
                            'name' => __('admin.name'),
                            'email' => __('admin.email'),
                            'role' => __('admin.role'),
                            'created_at' => __('admin.created'),
                        ];
                    @endphp
                    @foreach($columns as $col => $label)
                        <th
                            wire:click="sortBy('{{ $col }}')"
                            class="px-4 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider cursor-pointer select-none hover:text-zinc-700 dark:hover:text-zinc-200 transition-colors"
                        >
                            <span class="inline-flex items-center gap-1">
                                {{ $label }}
                                @if($sortBy === $col)
                                    <svg class="size-3.5 text-zinc-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        @if($sortDir === 'asc')
                                            <path fill-rule="evenodd" d="M10 17a.75.75 0 01-.75-.75V5.612L5.29 9.77a.75.75 0 01-1.08-1.04l5.25-5.5a.75.75 0 011.08 0l5.25 5.5a.75.75 0 11-1.08 1.04l-3.96-4.158V16.25A.75.75 0 0110 17z" clip-rule="evenodd" />
                                        @else
                                            <path fill-rule="evenodd" d="M10 3a.75.75 0 01.75.75v10.638l3.96-4.158a.75.75 0 111.08 1.04l-5.25 5.5a.75.75 0 01-1.08 0l-5.25-5.5a.75.75 0 111.08-1.04l3.96 4.158V3.75A.75.75 0 0110 3z" clip-rule="evenodd" />
                                        @endif
                                    </svg>
                                @else
                                    <svg class="size-3.5 text-zinc-300 dark:text-zinc-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 3a.75.75 0 01.55.24l3.25 3.5a.75.75 0 11-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 01-1.1-1.02l3.25-3.5A.75.75 0 0110 3zm-3.76 9.2a.75.75 0 011.06.04l2.7 2.908 2.7-2.908a.75.75 0 111.1 1.02l-3.25 3.5a.75.75 0 01-1.1 0l-3.25-3.5a.75.75 0 01.04-1.06z" clip-rule="evenodd" />
                                    </svg>
                                @endif
                            </span>
                        </th>
                    @endforeach
                    <th class="px-4 py-3 text-left text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">
                        {{ __('admin.actions') }}
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-zinc-800 divide-y divide-zinc-200 dark:divide-white/10">
                @forelse($users as $user)
                    <tr wire:key="user-{{ $user->id }}" class="hover:bg-zinc-50 dark:hover:bg-white/5 transition-colors">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center">
                                <x-admin-avatar :user="$user" size="sm" class="mr-3" />
                                <div>
                                    <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ $user->name }}</div>
                                    <div class="text-sm text-zinc-500 dark:text-zinc-400">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap text-sm text-zinc-700 dark:text-zinc-300">
                            {{ $user->email }}
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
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
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <time class="text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $user->created_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}
                            </time>
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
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
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-zinc-500 dark:text-zinc-400">
                            <div class="flex flex-col items-center">
                                <flux:icon.users class="size-12 text-zinc-300 dark:text-zinc-600 mb-2" />
                                <p>{{ __('ui.messages.no_results') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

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
