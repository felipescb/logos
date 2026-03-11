<div class="space-y-8">
    {{-- Title --}}
    <div>
        <h1 class="text-3xl md:text-4xl font-bold uppercase text-white">{{ __('admin.notification_log') }}</h1>
        <p class="text-white/70 mt-2 text-sm md:text-base">{{ __('admin.notification_log_description') }}</p>
    </div>

    {{-- Orange card --}}
    <div class="rounded-2xl bg-[#f0552a] p-6 md:p-10 space-y-6">

        {{-- Filters --}}
        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label for="type_filter" class="block text-xs font-bold text-white/80 mb-1 uppercase">{{ __('admin.type') }}</label>
                <input
                    id="type_filter"
                    type="text"
                    wire:model.live.debounce.300ms="typeFilter"
                    placeholder="{{ __('admin.filter_by_type') }}"
                    class="rounded-lg border-0 bg-white py-2.5 px-4 text-sm text-[#2a2320] shadow focus:outline-none focus:ring-2 focus:ring-[#f8c34f] w-48"
                />
            </div>
            <div>
                <label for="date_filter" class="block text-xs font-bold text-white/80 mb-1 uppercase">{{ __('admin.date') }}</label>
                <input
                    id="date_filter"
                    type="date"
                    wire:model.live="dateFilter"
                    class="rounded-lg border-0 bg-white py-2.5 px-4 text-sm text-[#2a2320] shadow focus:outline-none focus:ring-2 focus:ring-[#f8c34f]"
                />
            </div>
            <div>
                <label for="user_id_filter" class="block text-xs font-bold text-white/80 mb-1 uppercase">{{ __('admin.user_id') }}</label>
                <input
                    id="user_id_filter"
                    type="number"
                    wire:model.live.debounce.300ms="userId"
                    placeholder="ID"
                    class="rounded-lg border-0 bg-white py-2.5 px-4 text-sm text-[#2a2320] shadow focus:outline-none focus:ring-2 focus:ring-[#f8c34f] w-24"
                />
            </div>
            <button
                type="button"
                wire:click="clearFilters"
                class="rounded-lg bg-white px-4 py-2.5 text-sm font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:scale-[1.02]"
            >
                {{ __('admin.clear_filters') }}
            </button>
        </div>

        @if($notifications->isNotEmpty())
            {{-- Table (white card) --}}
            <div class="rounded-xl bg-white shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.date') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.recipient') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.type') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.detail') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('admin.read_at') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($notifications as $notification)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                        {{ $notification->created_at->locale(app()->getLocale())->translatedFormat('d M Y H:i:s') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if($notification->notifiable)
                                            <a href="{{ route('admin.user.profile', $notification->notifiable) }}" class="text-sm font-medium text-[#f0552a] hover:text-[#d43e20] hover:underline">
                                                {{ $notification->notifiable->name ?? '#' . $notification->notifiable_id }}
                                            </a>
                                            <span class="text-xs text-gray-400 block">{{ $notification->notifiable->email ?? '' }}</span>
                                        @else
                                            <span class="text-sm text-gray-400">{{ $notification->notifiable_type }} #{{ $notification->notifiable_id }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-[#f8c34f]/30 text-[#2a2320]">
                                            {{ $notification->type_label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 max-w-md">
                                        <details class="text-sm text-gray-600">
                                            <summary class="cursor-pointer hover:text-gray-900 font-medium">{{ __('admin.view_data') }}</summary>
                                            <pre class="mt-1 p-2 bg-gray-50 rounded text-xs overflow-x-auto">{{ json_encode($notification->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        </details>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                        {{ $notification->read_at?->locale(app()->getLocale())->translatedFormat('d M Y H:i') ?? '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3 border-t border-gray-100 bg-gray-50 sm:px-6">
                    {{ $notifications->links() }}
                </div>
            </div>
        @else
            <div class="rounded-xl bg-white px-5 py-12 text-center">
                <p class="text-gray-500">{{ __('admin.no_notifications_in_log') }}</p>
                <button type="button" wire:click="clearFilters" class="mt-2 text-sm font-bold text-[#f0552a] hover:text-[#d43e20]">
                    {{ __('admin.clear_filters') }}
                </button>
            </div>
        @endif
    </div>
</div>
