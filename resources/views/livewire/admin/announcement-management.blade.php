<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('admin.announcements') }}</h2>
            <p class="text-gray-600 mt-1">{{ __('admin.manage_announcements_for') }} {{ $course->name }}</p>
        </div>
        <button 
            wire:click="openCreateModal" 
            class="px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 flex items-center"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            {{ __('admin.create_announcement') }}
        </button>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <flux:callout variant="success" icon="check-circle">
            <flux:callout.heading>{{ __('admin.success') ?? __('ui.success') ?? 'Success' }}</flux:callout.heading>
            <flux:callout.text>{{ session('message') }}</flux:callout.text>
        </flux:callout>
    @endif

    @if (session()->has('error'))
        <flux:callout variant="danger" icon="x-circle">
            <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
            <flux:callout.text>{{ session('error') }}</flux:callout.text>
        </flux:callout>
    @endif

    <!-- Announcements List -->
    <div>
        @if($announcements->count() > 0)
            @php
                $activeAnnouncements = $announcements->filter(fn ($announcement) => (bool) $announcement->is_active);
                $inactiveAnnouncements = $announcements->filter(fn ($announcement) => ! $announcement->is_active);
                $announcementSections = [
                    [
                        'title' => __('admin.active_announcements'),
                        'empty' => __('admin.no_active_announcements'),
                        'items' => $activeAnnouncements,
                        'header' => 'bg-emerald-50 text-emerald-900 border-emerald-200',
                    ],
                    [
                        'title' => __('admin.inactive_announcements'),
                        'empty' => __('admin.no_inactive_announcements'),
                        'items' => $inactiveAnnouncements,
                        'header' => 'bg-gray-100 text-gray-800 border-gray-200',
                    ],
                ];
            @endphp

            <div class="space-y-6 p-4 md:p-5">
                @foreach($announcementSections as $section)
                    <section class="rounded-xl shadow-sm">
                        <div class="flex items-center justify-between border-b px-4 py-3 {{ $section['header'] }}">
                            <h3 class="text-sm font-semibold uppercase tracking-wide">{{ $section['title'] }}</h3>
                            <span class="inline-flex items-center rounded-full bg-white/80 px-2.5 py-1 text-xs font-bold text-gray-900">
                                {{ $section['items']->count() }}
                            </span>
                        </div>

                        @if($section['items']->count() > 0)
                            <div class="space-y-4 p-4 md:p-5">
                                @foreach($section['items'] as $announcement)
                                    @php
                                        $typeAccent = match ($announcement->type) {
                                            'warning' => 'border-l-amber-500',
                                            'success' => 'border-l-emerald-500',
                                            'urgent' => 'border-l-red-600',
                                            default => 'border-l-blue-500',
                                        };

                                        $typeBadge = match ($announcement->type) {
                                            'warning' => 'bg-amber-100 text-amber-900 ring-amber-200',
                                            'success' => 'bg-emerald-100 text-emerald-900 ring-emerald-200',
                                            'urgent' => 'bg-red-100 text-red-900 ring-red-200',
                                            default => 'bg-blue-100 text-blue-900 ring-blue-200',
                                        };
                                    @endphp

                                    <article class="rounded-xl border border-gray-200 border-l-4 {{ $typeAccent }} bg-white p-4 md:p-5 shadow-sm">
                                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                            <div class="min-w-0 flex-1">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $typeBadge }}">
                                                        <flux:icon name="{{ $announcement->type_icon }}" class="h-3.5 w-3.5" />
                                                        {{ __('admin.announcement_types.' . $announcement->type) }}
                                                    </span>

                                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $announcement->priority_class }}">
                                                        {{ __('admin.announcement_priorities.' . $announcement->priority) }}
                                                    </span>

                                                    @if($announcement->is_active)
                                                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-900 ring-1 ring-inset ring-emerald-200">
                                                            {{ __('admin.active') }}
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-800 ring-1 ring-inset ring-gray-200">
                                                            {{ __('admin.inactive') }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <h3 class="mt-3 text-base md:text-lg font-semibold text-gray-900">{{ $announcement->title }}</h3>

                                                <div class="mt-3 inline-flex items-center gap-3 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2">
                                                    @if($announcement->user)
                                                        <x-avatar :user="$announcement->user" size="md" class="shrink-0 ring-2 ring-indigo-200" />
                                                        <div class="min-w-0">
                                                            <div class="text-[11px] font-semibold uppercase tracking-wide text-indigo-700">{{ __('admin.by') }}</div>
                                                            <div class="truncate text-sm font-semibold text-indigo-900">{{ $announcement->user->name }}</div>
                                                        </div>
                                                    @else
                                                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-200 text-indigo-700">
                                                            <flux:icon name="user" class="h-5 w-5" />
                                                        </div>
                                                        <div class="min-w-0">
                                                            <div class="text-[11px] font-semibold uppercase tracking-wide text-indigo-700">{{ __('admin.by') }}</div>
                                                            <div class="truncate text-sm font-semibold text-indigo-900">{{ __('admin.unknown_user') }}</div>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="mt-3 rounded-lg bg-gray-50 px-3 py-2.5 border border-gray-100">
                                                    <p class="text-sm leading-6 text-gray-800 whitespace-pre-wrap">{{ $announcement->content }}</p>
                                                </div>

                                                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-gray-600">
                                                    <span>{{ $announcement->created_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') }}</span>
                                                    @if($announcement->expires_at)
                                                        <span class="font-medium text-amber-800">{{ __('admin.expires') }}: {{ $announcement->expires_at->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y H:i') }}</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2 lg:ml-4 lg:justify-end">
                                                <button
                                                    wire:click="openEditModal({{ $announcement->id }})"
                                                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-blue-200 bg-blue-50 text-blue-700 transition-colors duration-150 hover:bg-blue-100 hover:text-blue-900"
                                                    title="{{ __('admin.edit') }}"
                                                    aria-label="{{ __('admin.edit') }}"
                                                >
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </button>

                                                <button
                                                    wire:click="toggleActive({{ $announcement->id }})"
                                                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border transition-colors duration-150 {{ $announcement->is_active ? 'border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100 hover:text-amber-900' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 hover:text-emerald-900' }}"
                                                    title="{{ $announcement->is_active ? __('admin.deactivate') : __('admin.activate') }}"
                                                    aria-label="{{ $announcement->is_active ? __('admin.deactivate') : __('admin.activate') }}"
                                                >
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        @if($announcement->is_active)
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L8.464 8.464M14.12 14.12l1.415 1.415M14.12 14.12L9.878 9.878m4.242 4.242L9.878 9.878"></path>
                                                        @else
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                        @endif
                                                    </svg>
                                                </button>

                                                <button
                                                    wire:click="deleteAnnouncement({{ $announcement->id }})"
                                                    wire:confirm="{{ __('admin.confirm_delete_announcement') }}"
                                                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-red-200 bg-red-50 text-red-700 transition-colors duration-150 hover:bg-red-100 hover:text-red-900"
                                                    title="{{ __('admin.delete') }}"
                                                    aria-label="{{ __('admin.delete') }}"
                                                >
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="p-5 text-sm text-gray-500">
                                {{ $section['empty'] }}
                            </div>
                        @endif
                    </section>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="px-4 py-3">
                {{ $announcements->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <flux:icon name="megaphone" class="w-12 h-12 text-gray-400 mx-auto mb-4" />
                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('admin.no_announcements_yet') }}</h3>
                <p class="text-gray-500 mb-4">{{ __('admin.create_first_announcement') }}</p>
                <button 
                    wire:click="openCreateModal" 
                    class="px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 flex items-center"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ __('admin.create_announcement') }}
                </button>
            </div>
        @endif
    </div>

    <!-- Create Announcement Modal -->
    @if($showCreateModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[9999]" style="background-color: rgba(0, 0, 0, 0.5);" wire:click="closeModals">
            <div class="relative top-20 mx-auto p-6 border w-[800px] max-w-[90vw] shadow-2xl rounded-lg bg-white z-[10000]" style="background-color: white;" wire:click.stop>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900" style="color: #3B82F6 !important;">{{ __('admin.create_announcement') }}</h3>
                    <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit="createAnnouncement">
                    <div class="space-y-6">
                        <div>
                            <label for="announcement_title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.announcement_title') }}</label>
                            <input 
                                wire:model="title" 
                                id="announcement_title" 
                                type="text" 
                                placeholder="{{ __('admin.enter_announcement_title') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            />
                            @error('title') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="announcement_content" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.announcement_content') }}</label>
                            <textarea 
                                wire:model="content" 
                                id="announcement_content" 
                                rows="4" 
                                placeholder="{{ __('admin.enter_announcement_content') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            ></textarea>
                            @error('content') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="announcement_type" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('admin.announcement_type') }}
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
                                            {{ __('admin.announcement_types.' . $type) }}
                                        </span>
                                    @endif
                                </label>
                                <select 
                                    wire:model.live="type" 
                                    id="announcement_type"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                                >
                                    @foreach(__('admin.announcement_types') as $key => $label)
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
                                        {{ __('admin.announcement_type_descriptions.' . $type) }}
                                    </p>
                                @endif
                                @error('type') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="announcement_priority" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('admin.announcement_priority') }}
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
                                            {{ __('admin.announcement_priorities.' . $priority) }}
                                        </span>
                                    @endif
                                </label>
                                <select 
                                    wire:model.live="priority" 
                                    id="announcement_priority"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                                >
                                    @foreach(__('admin.announcement_priorities') as $key => $label)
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
                                        {{ __('admin.announcement_priority_descriptions.' . $priority) }}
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
                                        @foreach(__('admin.announcement_types') as $key => $label)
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
                                                    <p class="text-xs text-gray-600">{{ __('admin.announcement_type_descriptions.' . $key) }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-gray-600 mb-2">Níveis de Prioridade:</p>
                                    <div class="space-y-2">
                                        @foreach(__('admin.announcement_priorities') as $key => $label)
                                            <div class="flex items-start">
                                                <span class="w-3 h-3 rounded-full mt-1 mr-2 flex-shrink-0
                                                    @if($key === 'low') bg-gray-600
                                                    @elseif($key === 'normal') bg-blue-600
                                                    @elseif($key === 'high') bg-orange-600
                                                    @endif
                                                "></span>
                                                <div>
                                                    <span class="text-xs font-medium text-gray-800">{{ $label }}</span>
                                                    <p class="text-xs text-gray-600">{{ __('admin.announcement_priority_descriptions.' . $key) }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="announcement_expires_at" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.announcement_expires_at') }}</label>
                            <input 
                                wire:model="expires_at" 
                                id="announcement_expires_at" 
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
                                <span class="ml-2 text-sm font-medium text-gray-700">{{ __('admin.announcement_is_active') }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button 
                            type="button" 
                            wire:click="closeModals"
                            class="px-6 py-3 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
                        >
                            {{ __('admin.cancel') }}
                        </button>
                        <button 
                            type="submit"
                            class="px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
                        >
                            {{ __('admin.create_announcement') }}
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
                    <h3 class="text-lg font-medium text-gray-900" style="color: #3B82F6 !important;">{{ __('admin.edit_announcement') }}</h3>
                    <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit="updateAnnouncement">
                    <div class="space-y-6">
                        <div>
                            <label for="edit_announcement_title" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.announcement_title') }}</label>
                            <input 
                                wire:model="title" 
                                id="edit_announcement_title" 
                                type="text" 
                                placeholder="{{ __('admin.enter_announcement_title') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            />
                            @error('title') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="edit_announcement_content" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.announcement_content') }}</label>
                            <textarea 
                                wire:model="content" 
                                id="edit_announcement_content" 
                                rows="4" 
                                placeholder="{{ __('admin.enter_announcement_content') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                            ></textarea>
                            @error('content') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="edit_announcement_type" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('admin.announcement_type') }}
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
                                            {{ __('admin.announcement_types.' . $type) }}
                                        </span>
                                    @endif
                                </label>
                                <select 
                                    wire:model.live="type" 
                                    id="edit_announcement_type"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                                >
                                    @foreach(__('admin.announcement_types') as $key => $label)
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
                                        {{ __('admin.announcement_type_descriptions.' . $type) }}
                                    </p>
                                @endif
                                @error('type') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="edit_announcement_priority" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('admin.announcement_priority') }}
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
                                            {{ __('admin.announcement_priorities.' . $priority) }}
                                        </span>
                                    @endif
                                </label>
                                <select 
                                    wire:model.live="priority" 
                                    id="edit_announcement_priority"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 text-gray-900"
                                >
                                    @foreach(__('admin.announcement_priorities') as $key => $label)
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
                                        {{ __('admin.announcement_priority_descriptions.' . $priority) }}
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
                                        @foreach(__('admin.announcement_types') as $key => $label)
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
                                                    <p class="text-xs text-gray-600">{{ __('admin.announcement_type_descriptions.' . $key) }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-gray-600 mb-2">Níveis de Prioridade:</p>
                                    <div class="space-y-2">
                                        @foreach(__('admin.announcement_priorities') as $key => $label)
                                            <div class="flex items-start">
                                                <span class="w-3 h-3 rounded-full mt-1 mr-2 flex-shrink-0
                                                    @if($key === 'low') bg-gray-600
                                                    @elseif($key === 'normal') bg-blue-600
                                                    @elseif($key === 'high') bg-orange-600
                                                    @endif
                                                "></span>
                                                <div>
                                                    <span class="text-xs font-medium text-gray-800">{{ $label }}</span>
                                                    <p class="text-xs text-gray-600">{{ __('admin.announcement_priority_descriptions.' . $key) }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="edit_announcement_expires_at" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.announcement_expires_at') }}</label>
                            <input 
                                wire:model="expires_at" 
                                id="edit_announcement_expires_at" 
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
                                <span class="ml-2 text-sm font-medium text-gray-700">{{ __('admin.announcement_is_active') }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button 
                            type="button" 
                            wire:click="closeModals"
                            class="px-6 py-3 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
                        >
                            {{ __('admin.cancel') }}
                        </button>
                        <button 
                            type="submit"
                            class="px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150"
                        >
                            {{ __('admin.edit_announcement') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
