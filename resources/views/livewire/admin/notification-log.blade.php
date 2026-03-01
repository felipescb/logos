<!-- Admin notification log — Debug last activity from notifications table -->
<div class="space-y-6">
    <div class="flex flex-col gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('admin.notification_log') }}</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ __('admin.notification_log_description') }}</p>
        </div>

        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label for="type_filter" class="block text-xs font-medium text-gray-500 mb-1">{{ __('admin.type') }}</label>
                <input
                    id="type_filter"
                    type="text"
                    wire:model.live.debounce.300ms="typeFilter"
                    placeholder="{{ __('admin.filter_by_type') }}"
                    class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm text-gray-900 w-48"
                />
            </div>
            <div>
                <label for="date_filter" class="block text-xs font-medium text-gray-500 mb-1">{{ __('admin.date') }}</label>
                <input
                    id="date_filter"
                    type="date"
                    wire:model.live="dateFilter"
                    class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm text-gray-900"
                />
            </div>
            <div>
                <label for="user_id_filter" class="block text-xs font-medium text-gray-500 mb-1">{{ __('admin.user_id') }}</label>
                <input
                    id="user_id_filter"
                    type="number"
                    wire:model.live.debounce.300ms="userId"
                    placeholder="ID"
                    class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm text-gray-900 w-24"
                />
            </div>
            <button
                type="button"
                wire:click="clearFilters"
                class="px-3 py-2 text-sm text-gray-600 hover:text-gray-900 border border-gray-300 rounded-md hover:bg-gray-50"
            >
                {{ __('admin.clear_filters') }}
            </button>
        </div>
    </div>

    @if($notifications->isNotEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            {{ __('admin.date') }}
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            {{ __('admin.recipient') }}
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            {{ __('admin.type') }}
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            {{ __('admin.detail') }}
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            {{ __('admin.read_at') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($notifications as $notification)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                            {{ $notification->created_at->locale(app()->getLocale())->translatedFormat('d M Y H:i:s') }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if($notification->notifiable)
                                <a href="{{ route('admin.user.profile', $notification->notifiable) }}" class="text-sm font-medium text-blue-600 hover:underline">
                                    {{ $notification->notifiable->name ?? '#' . $notification->notifiable_id }}
                                </a>
                                <span class="text-xs text-gray-400 block">{{ $notification->notifiable->email ?? '' }}</span>
                            @else
                                <span class="text-sm text-gray-400">{{ $notification->notifiable_type }} #{{ $notification->notifiable_id }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                {{ $notification->type_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 max-w-md">
                            <details class="text-sm text-gray-600">
                                <summary class="cursor-pointer hover:text-gray-900">{{ __('admin.view_data') }}</summary>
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

        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50 sm:px-6">
            {{ $notifications->links() }}
        </div>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <p class="text-gray-500">{{ __('admin.no_notifications_in_log') }}</p>
        <button type="button" wire:click="clearFilters" class="mt-2 text-sm text-blue-600 hover:underline">
            {{ __('admin.clear_filters') }}
        </button>
    </div>
    @endif
</div>
