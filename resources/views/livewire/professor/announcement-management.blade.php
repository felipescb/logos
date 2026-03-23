<div class="space-y-6">
    @php
        $isCourseManagementOld = request()->routeIs('professor.course.management.old');
    @endphp
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold {{ $isCourseManagementOld ? 'text-gray-900' : 'text-white' }}">{{ __('professor.announcements') }}</h2>
            <p class="mt-1 {{ $isCourseManagementOld ? 'text-gray-600' : 'text-white/70' }}">{{ __('professor.manage_announcements_for') }} {{ $course->name }}</p>
        </div>
        <button 
            wire:click="openCreateModal" 
            class="px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 flex items-center"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            {{ __('professor.create_announcement') }}
        </button>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <flux:callout variant="success" icon="check-circle">
            <flux:callout.heading>{{ __('professor.success') ?? __('admin.success') ?? __('ui.success') ?? 'Success' }}</flux:callout.heading>
            <flux:callout.text>{{ session('message') }}</flux:callout.text>
        </flux:callout>
    @endif

    @if (session()->has('error'))
        <flux:callout variant="danger" icon="x-circle">
            <flux:callout.heading>{{ __('professor.error') ?? __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
            <flux:callout.text>{{ session('error') }}</flux:callout.text>
        </flux:callout>
    @endif

    <!-- Announcements List -->
    <div class="bg-white rounded-lg shadow">
        @if($announcements->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($announcements as $announcement)
                    <div class="p-4">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-1">
                                    <flux:icon name="{{ $announcement->type_icon }}" class="w-4 h-4 {{ $announcement->type === 'info' ? 'text-blue-600' : ($announcement->type === 'warning' ? 'text-yellow-600' : ($announcement->type === 'success' ? 'text-green-600' : ($announcement->type === 'urgent' ? 'text-red-600' : 'text-gray-600'))) }}" />
                                    <h3 class="text-base font-semibold text-gray-900">{{ $announcement->title }}</h3>
                                    <span class="px-2 py-0.5 text-xs font-medium rounded-full {{ $announcement->priority_class }}">
                                        {{ __('professor.announcement_priorities.' . $announcement->priority) }}
                                    </span>
                                    @if($announcement->is_active)
                                        <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                            {{ __('professor.active') }}
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                            {{ __('professor.inactive') }}
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="mb-2">
                                    <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $announcement->content }}</p>
                                </div>
                                
                                <div class="flex items-center text-xs text-gray-500 space-x-3">
                                    <span>{{ __('professor.by') }} {{ $announcement->user?->name ?? __('professor.unknown_user') }}</span>
                                    <span>{{ $announcement->created_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') }}</span>
                                    @if($announcement->expires_at)
                                        <span>{{ __('professor.expires') }}: {{ $announcement->expires_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') }}</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-1 ml-3">
                                <!-- Edit Button -->
                                <button 
                                    wire:click="openEditModal({{ $announcement->id }})" 
                                    class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-md transition-colors duration-150"
                                    title="{{ __('professor.edit') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #2563eb !important;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                
                                <!-- Toggle Active Button -->
                                <button 
                                    wire:click="toggleActive({{ $announcement->id }})" 
                                    class="p-2 {{ $announcement->is_active ? 'text-yellow-600 hover:text-yellow-800 hover:bg-yellow-50' : 'text-green-600 hover:text-green-800 hover:bg-green-50' }} rounded-md transition-colors duration-150"
                                    title="{{ $announcement->is_active ? __('professor.deactivate') : __('professor.activate') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="{{ $announcement->is_active ? 'color: #d97706 !important;' : 'color: #16a34a !important;' }}">
                                        @if($announcement->is_active)
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L8.464 8.464M14.12 14.12l1.415 1.415M14.12 14.12L9.878 9.878m4.242 4.242L9.878 9.878"></path>
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        @endif
                                    </svg>
                                </button>
                                
                                <!-- Delete Button -->
                                <button 
                                    wire:click="deleteAnnouncement({{ $announcement->id }})" 
                                    wire:confirm="{{ __('professor.confirm_delete_announcement') }}"
                                    class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-md transition-colors duration-150"
                                    title="{{ __('professor.delete') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #dc2626 !important;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="px-4 py-3">
                {{ $announcements->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <flux:icon name="megaphone" class="w-12 h-12 text-gray-400 mx-auto mb-4" />
                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('professor.no_announcements_yet') }}</h3>
                <p class="text-gray-500 mb-4">{{ __('professor.create_first_announcement') }}</p>
                <button 
                    wire:click="openCreateModal" 
                    class="px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 flex items-center"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ __('professor.create_announcement') }}
                </button>
            </div>
        @endif
    </div>

    <!-- Create Announcement Modal -->
    @if($showCreateModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModals">
            <div class="relative top-20 mx-auto p-6 border w-[800px] max-w-[90vw] shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900" style="color: #3B82F6 !important;">{{ __('professor.create_announcement') }}</h3>
                    <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit="createAnnouncement">
                    <div class="space-y-6">
                        <div>
                            <label for="prof_announcement_title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('professor.announcement_title') }}</label>
                            <input 
                                wire:model="title" 
                                id="prof_announcement_title" 
                                type="text" 
                                placeholder="{{ __('professor.enter_announcement_title') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            />
                            @error('title') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="prof_announcement_content" class="block text-sm font-medium text-gray-700 mb-2">{{ __('professor.announcement_content') }}</label>
                            <textarea 
                                wire:model="content" 
                                id="prof_announcement_content" 
                                rows="4" 
                                placeholder="{{ __('professor.enter_announcement_content') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            ></textarea>
                            @error('content') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="prof_announcement_type" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('professor.announcement_type') }}
                                    @if($type)
                                        <span class="inline-flex items-center ml-2 px-2 py-1 rounded-full text-xs font-medium
                                            @if($type === 'info') bg-blue-100 text-blue-800
                                            @elseif($type === 'warning') bg-yellow-100 text-yellow-800
                                            @elseif($type === 'success') bg-green-100 text-green-800
                                            @elseif($type === 'urgent') bg-red-100 text-red-800
                                            @endif
                                        ">
                                            <span class="w-2 h-2 rounded-full mr-1
                                                @if($type === 'info') bg-blue-600
                                                @elseif($type === 'warning') bg-yellow-600
                                                @elseif($type === 'success') bg-green-600
                                                @elseif($type === 'urgent') bg-red-600
                                                @endif
                                            "></span>
                                            {{ __('professor.announcement_types.' . $type) }}
                                        </span>
                                    @endif
                                </label>
                                <select 
                                    wire:model.live="type" 
                                    id="prof_announcement_type"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                                >
                                    @foreach(__('professor.announcement_types') as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if($type)
                                    <p class="mt-2 text-sm text-gray-600 flex items-start">
                                        <svg class="w-4 h-4 mr-1.5 mt-0.5 flex-shrink-0
                                            @if($type === 'info') text-blue-500
                                            @elseif($type === 'warning') text-yellow-500
                                            @elseif($type === 'success') text-green-500
                                            @elseif($type === 'urgent') text-red-500
                                            @endif
                                        " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ __('professor.announcement_type_descriptions.' . $type) }}
                                    </p>
                                @endif
                                @error('type') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="prof_announcement_priority" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('professor.announcement_priority') }}
                                    @if($priority)
                                        <span class="inline-flex items-center ml-2 px-2 py-1 rounded-full text-xs font-medium
                                            @if($priority === 'low') bg-gray-100 text-gray-800
                                            @elseif($priority === 'normal') bg-blue-100 text-blue-800
                                            @elseif($priority === 'high') bg-orange-100 text-orange-800
                                            @endif
                                        ">
                                            <span class="w-2 h-2 rounded-full mr-1
                                                @if($priority === 'low') bg-gray-600
                                                @elseif($priority === 'normal') bg-blue-600
                                                @elseif($priority === 'high') bg-orange-600
                                                @endif
                                            "></span>
                                            {{ __('professor.announcement_priorities.' . $priority) }}
                                        </span>
                                    @endif
                                </label>
                                <select 
                                    wire:model.live="priority" 
                                    id="prof_announcement_priority"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                                >
                                    @foreach(__('professor.announcement_priorities') as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if($priority)
                                    <p class="mt-2 text-sm text-gray-600 flex items-start">
                                        <svg class="w-4 h-4 mr-1.5 mt-0.5 flex-shrink-0
                                            @if($priority === 'low') text-gray-500
                                            @elseif($priority === 'normal') text-blue-500
                                            @elseif($priority === 'high') text-orange-500
                                            @endif
                                        " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ __('professor.announcement_priority_descriptions.' . $priority) }}
                                    </p>
                                @endif
                                @error('priority') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Reference Guide for Types and Priorities -->
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Guia de Referência</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs font-medium text-gray-600 mb-2">Tipos de Anúncio:</p>
                                    <div class="space-y-2">
                                        @foreach(__('professor.announcement_types') as $key => $label)
                                            <div class="flex items-start">
                                                <span class="w-3 h-3 rounded-full mt-1 mr-2 flex-shrink-0
                                                    @if($key === 'info') bg-blue-600
                                                    @elseif($key === 'warning') bg-yellow-600
                                                    @elseif($key === 'success') bg-green-600
                                                    @elseif($key === 'urgent') bg-red-600
                                                    @endif
                                                "></span>
                                                <div>
                                                    <span class="text-xs font-medium text-gray-800">{{ $label }}</span>
                                                    <p class="text-xs text-gray-600">{{ __('professor.announcement_type_descriptions.' . $key) }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-gray-600 mb-2">Níveis de Prioridade:</p>
                                    <div class="space-y-2">
                                        @foreach(__('professor.announcement_priorities') as $key => $label)
                                            <div class="flex items-start">
                                                <span class="w-3 h-3 rounded-full mt-1 mr-2 flex-shrink-0
                                                    @if($key === 'low') bg-gray-600
                                                    @elseif($key === 'normal') bg-blue-600
                                                    @elseif($key === 'high') bg-orange-600
                                                    @endif
                                                "></span>
                                                <div>
                                                    <span class="text-xs font-medium text-gray-800">{{ $label }}</span>
                                                    <p class="text-xs text-gray-600">{{ __('professor.announcement_priority_descriptions.' . $key) }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="prof_announcement_expires_at" class="block text-sm font-medium text-gray-700 mb-2">{{ __('professor.announcement_expires_at') }}</label>
                            <input 
                                wire:model="expires_at" 
                                id="prof_announcement_expires_at" 
                                type="datetime-local" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            />
                            @error('expires_at') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="flex items-center">
                                <input 
                                    wire:model="is_active" 
                                    type="checkbox" 
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                />
                                <span class="ml-2 text-sm font-medium text-gray-700">{{ __('professor.announcement_is_active') }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button 
                            type="button" 
                            wire:click="closeModals"
                            class="px-6 py-3 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
                        >
                            {{ __('professor.cancel') }}
                        </button>
                        <button 
                            type="submit"
                            class="px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
                        >
                            {{ __('professor.create_announcement') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Edit Announcement Modal -->
    @if($showEditModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModals">
            <div class="relative top-20 mx-auto p-6 border w-[800px] max-w-[90vw] shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900" style="color: #3B82F6 !important;">{{ __('professor.edit_announcement') }}</h3>
                    <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form wire:submit="updateAnnouncement">
                    <div class="space-y-6">
                        <div>
                            <label for="edit_prof_announcement_title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('professor.announcement_title') }}</label>
                            <input 
                                wire:model="title" 
                                id="edit_prof_announcement_title" 
                                type="text" 
                                placeholder="{{ __('professor.enter_announcement_title') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            />
                            @error('title') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="edit_prof_announcement_content" class="block text-sm font-medium text-gray-700 mb-2">{{ __('professor.announcement_content') }}</label>
                            <textarea 
                                wire:model="content" 
                                id="edit_prof_announcement_content" 
                                rows="4" 
                                placeholder="{{ __('professor.enter_announcement_content') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            ></textarea>
                            @error('content') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="edit_prof_announcement_type" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('professor.announcement_type') }}
                                    @if($type)
                                        <span class="inline-flex items-center ml-2 px-2 py-1 rounded-full text-xs font-medium
                                            @if($type === 'info') bg-blue-100 text-blue-800
                                            @elseif($type === 'warning') bg-yellow-100 text-yellow-800
                                            @elseif($type === 'success') bg-green-100 text-green-800
                                            @elseif($type === 'urgent') bg-red-100 text-red-800
                                            @endif
                                        ">
                                            <span class="w-2 h-2 rounded-full mr-1
                                                @if($type === 'info') bg-blue-600
                                                @elseif($type === 'warning') bg-yellow-600
                                                @elseif($type === 'success') bg-green-600
                                                @elseif($type === 'urgent') bg-red-600
                                                @endif
                                            "></span>
                                            {{ __('professor.announcement_types.' . $type) }}
                                        </span>
                                    @endif
                                </label>
                                <select 
                                    wire:model.live="type" 
                                    id="edit_prof_announcement_type"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                                >
                                    @foreach(__('professor.announcement_types') as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if($type)
                                    <p class="mt-2 text-sm text-gray-600 flex items-start">
                                        <svg class="w-4 h-4 mr-1.5 mt-0.5 flex-shrink-0
                                            @if($type === 'info') text-blue-500
                                            @elseif($type === 'warning') text-yellow-500
                                            @elseif($type === 'success') text-green-500
                                            @elseif($type === 'urgent') text-red-500
                                            @endif
                                        " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ __('professor.announcement_type_descriptions.' . $type) }}
                                    </p>
                                @endif
                                @error('type') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="edit_prof_announcement_priority" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('professor.announcement_priority') }}
                                    @if($priority)
                                        <span class="inline-flex items-center ml-2 px-2 py-1 rounded-full text-xs font-medium
                                            @if($priority === 'low') bg-gray-100 text-gray-800
                                            @elseif($priority === 'normal') bg-blue-100 text-blue-800
                                            @elseif($priority === 'high') bg-orange-100 text-orange-800
                                            @endif
                                        ">
                                            <span class="w-2 h-2 rounded-full mr-1
                                                @if($priority === 'low') bg-gray-600
                                                @elseif($priority === 'normal') bg-blue-600
                                                @elseif($priority === 'high') bg-orange-600
                                                @endif
                                            "></span>
                                            {{ __('professor.announcement_priorities.' . $priority) }}
                                        </span>
                                    @endif
                                </label>
                                <select 
                                    wire:model.live="priority" 
                                    id="edit_prof_announcement_priority"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                                >
                                    @foreach(__('professor.announcement_priorities') as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if($priority)
                                    <p class="mt-2 text-sm text-gray-600 flex items-start">
                                        <svg class="w-4 h-4 mr-1.5 mt-0.5 flex-shrink-0
                                            @if($priority === 'low') text-gray-500
                                            @elseif($priority === 'normal') text-blue-500
                                            @elseif($priority === 'high') text-orange-500
                                            @endif
                                        " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ __('professor.announcement_priority_descriptions.' . $priority) }}
                                    </p>
                                @endif
                                @error('priority') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Reference Guide for Types and Priorities -->
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Guia de Referência</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs font-medium text-gray-600 mb-2">Tipos de Anúncio:</p>
                                    <div class="space-y-2">
                                        @foreach(__('professor.announcement_types') as $key => $label)
                                            <div class="flex items-start">
                                                <span class="w-3 h-3 rounded-full mt-1 mr-2 flex-shrink-0
                                                    @if($key === 'info') bg-blue-600
                                                    @elseif($key === 'warning') bg-yellow-600
                                                    @elseif($key === 'success') bg-green-600
                                                    @elseif($key === 'urgent') bg-red-600
                                                    @endif
                                                "></span>
                                                <div>
                                                    <span class="text-xs font-medium text-gray-800">{{ $label }}</span>
                                                    <p class="text-xs text-gray-600">{{ __('professor.announcement_type_descriptions.' . $key) }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-gray-600 mb-2">Níveis de Prioridade:</p>
                                    <div class="space-y-2">
                                        @foreach(__('professor.announcement_priorities') as $key => $label)
                                            <div class="flex items-start">
                                                <span class="w-3 h-3 rounded-full mt-1 mr-2 flex-shrink-0
                                                    @if($key === 'low') bg-gray-600
                                                    @elseif($key === 'normal') bg-blue-600
                                                    @elseif($key === 'high') bg-orange-600
                                                    @endif
                                                "></span>
                                                <div>
                                                    <span class="text-xs font-medium text-gray-800">{{ $label }}</span>
                                                    <p class="text-xs text-gray-600">{{ __('professor.announcement_priority_descriptions.' . $key) }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="edit_prof_announcement_expires_at" class="block text-sm font-medium text-gray-700 mb-2">{{ __('professor.announcement_expires_at') }}</label>
                            <input 
                                wire:model="expires_at" 
                                id="edit_prof_announcement_expires_at" 
                                type="datetime-local" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            />
                            @error('expires_at') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="flex items-center">
                                <input 
                                    wire:model="is_active" 
                                    type="checkbox" 
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                />
                                <span class="ml-2 text-sm font-medium text-gray-700">{{ __('professor.announcement_is_active') }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button 
                            type="button" 
                            wire:click="closeModals"
                            class="px-6 py-3 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
                        >
                            {{ __('professor.cancel') }}
                        </button>
                        <button 
                            type="submit"
                            class="px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
                        >
                            {{ __('professor.edit_announcement') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
