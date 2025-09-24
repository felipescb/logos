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
        <x-flash-message type="success">
            {{ session('message') }}
        </x-flash-message>
    @endif

    @if(session()->has('error'))
        <x-flash-message type="error">
            {{ session('error') }}
        </x-flash-message>
    @endif

    <!-- Bulk Create Modal -->
    @if($showBulkCreateModal)
    <x-modal :title="__('admin.bulk_create')" close="closeModal">
        <div class="space-y-4">
            <div class="text-sm text-gray-600">
                {{ __('ui.messages.paste_csv_with_headers_or_lines') }}
            </div>

            <div>
                <label for="bulk_role" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.default_role') }}</label>
                <select 
                    wire:model="bulkDefaultRole" 
                    id="bulk_role" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                    :disabled="$isParsingBulk || $isCreatingBulk"
                >
                    <option value="student">{{ __('admin.roles.student') }}</option>
                    <option value="professor">{{ __('admin.roles.professor') }}</option>
                    <option value="admin">{{ __('admin.roles.admin') }}</option>
                </select>
            </div>

            <div>
                <label for="bulk_course" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.default_course') }}</label>
                <select 
                    wire:model="bulkCourseId" 
                    id="bulk_course" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                    :disabled="$isParsingBulk || $isCreatingBulk"
                >
                    <option value="">{{ __('admin.none') }}</option>
                    @foreach(($courses ?? []) as $course)
                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="bulk_input" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.csv') ?? 'CSV' }}</label>
                <textarea
                    wire:model="bulkInput"
                    id="bulk_input"
                    rows="8"
                    placeholder="name,email,role,password\nJane Doe,jane@example.com,student,secret123\nJohn Smith,john@example.com,professor,"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                    :disabled="$isParsingBulk || $isCreatingBulk"
                ></textarea>
                @if(!empty($bulkErrors))
                    <ul class="mt-2 text-sm text-red-600 space-y-1">
                        @foreach($bulkErrors as $err)
                            <li>• {{ $err }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="flex justify-end">
                <x-loading-button 
                    wire:click="parseBulk"
                    :loading="$isParsingBulk"
                    loading-text="{{ __('admin.parsing') }}"
                    variant="secondary"
                >
                    {{ __('admin.preview') }}
                </x-loading-button>
            </div>

            @if(!empty($bulkParsed))
                <div class="overflow-x-auto border rounded">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.name') }}</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.email') }}</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.role') }}</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('auth.password') }}</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.status') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($bulkParsed as $r)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $r['row'] }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $r['name'] }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $r['email'] }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $r['role'] }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">••••••••</td>
                                    <td class="px-4 py-2 text-sm">
                                        @if(!empty($r['errors']))
                                            <ul class="text-red-600 space-y-1">
                                                @foreach($r['errors'] as $e)
                                                    <li>• {{ $e }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('admin.valid') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end">
                    <x-loading-button 
                        wire:click="createBulk"
                        :loading="$isCreatingBulk"
                        loading-text="{{ __('admin.creating') }}"
                        variant="primary"
                        :disabled="$this->bulkHasErrors"
                    >
                        {{ __('admin.create_users') }}
                    </x-loading-button>
                </div>
            @endif
        </div>

        <x-slot:footer>
            <div class="flex justify-end space-x-3">
                <button 
                    wire:click="closeModal" 
                    class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 disabled:opacity-50"
                    :disabled="$isParsingBulk || $isCreatingBulk"
                >
                    {{ __('ui.common.close') }}
                </button>
            </div>
        </x-slot:footer>
    </x-modal>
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
                                    :disabled="$isDeletingUser && $deletingUserId === $user->id"
                                >
                                    {{ __('admin.edit') }}
                                </button>
                                @if($user->id !== auth()->id())
                                    <button 
                                        wire:click="deleteUser({{ $user->id }})" 
                                        class="text-red-600 hover:text-red-900 transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer" 
                                        onclick="return confirm('{{ __('admin.delete_confirmation') }}')"
                                        :disabled="$isDeletingUser && $deletingUserId === $user->id"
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
    <x-modal :title="__('admin.add_user')" close="closeModal">
        <div class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.name') }}</label>
                <input 
                    wire:model="name" 
                    id="name" 
                    type="text" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                    :disabled="$isCreatingUser"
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
                    :disabled="$isCreatingUser"
                />
                @error('email') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.role') }}</label>
                <select 
                    wire:model="role" 
                    id="role" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                    :disabled="$isCreatingUser"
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
                    :disabled="$isCreatingUser"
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
                    :disabled="$isCreatingUser"
                />
                @error('password_confirmation') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <x-slot:footer>
            <div class="flex justify-end space-x-3">
                <button 
                    wire:click="closeModal" 
                    class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 disabled:opacity-50"
                    :disabled="$isCreatingUser"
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

    <!-- Edit User Modal -->
    @if($showEditModal)
    <x-modal :title="__('admin.edit_user')" close="closeModal">
        <div class="space-y-4">
            <div>
                <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.name') }}</label>
                <input 
                    wire:model="editName" 
                    id="edit_name" 
                    type="text" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                    :disabled="$isUpdatingUser"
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
                    :disabled="$isUpdatingUser"
                />
                @error('editEmail') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="edit_role" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.role') }}</label>
                <select 
                    wire:model="editRole" 
                    id="edit_role" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                    :disabled="$isUpdatingUser"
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
                    :disabled="$isUpdatingUser"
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
                    :disabled="$isUpdatingUser"
                />
                @error('editPasswordConfirmation') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <x-slot:footer>
            <div class="flex justify-end space-x-3">
                <button 
                    wire:click="closeModal" 
                    class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 disabled:opacity-50"
                    :disabled="$isUpdatingUser"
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
</div>
