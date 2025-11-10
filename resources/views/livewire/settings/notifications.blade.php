<?php

use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public array $preferences = [];
    public bool $saving = false;

    public function mount(): void
    {
        $service = app(NotificationService::class);
        $this->preferences = $service->getUserPreferences(Auth::user());
    }

    public function updatePreference(string $notificationType, string $channel, bool $enabled): void
    {
        $service = app(NotificationService::class);
        $service->updatePreference(
            Auth::user(),
            $notificationType,
            $channel,
            $enabled
        );

        // Update local state
        $this->preferences[$notificationType][$channel]['enabled'] = $enabled;

        $this->dispatch('notification-preference-updated', type: $notificationType, channel: $channel, enabled: $enabled);

        // Flash success message
        session()->flash('notification-preference-saved', __('settings.notification_preference_saved'));
    }

    public function enableAll(): void
    {
        $service = app(NotificationService::class);
        $user = Auth::user();

        foreach ($this->preferences as $type => $channels) {
            foreach ($channels as $channel => $pref) {
                $service->updatePreference($user, $type, $channel, true);
                $this->preferences[$type][$channel]['enabled'] = true;
                $this->dispatch('notification-preference-updated', type: $type, channel: $channel, enabled: true);
            }
        }

        session()->flash('notification-preference-saved', __('settings.all_notifications_enabled'));
    }

    public function disableAll(): void
    {
        $service = app(NotificationService::class);
        $user = Auth::user();

        foreach ($this->preferences as $type => $channels) {
            foreach ($channels as $channel => $pref) {
                $service->updatePreference($user, $type, $channel, false);
                $this->preferences[$type][$channel]['enabled'] = false;
                $this->dispatch('notification-preference-updated', type: $type, channel: $channel, enabled: false);
            }
        }

        session()->flash('notification-preference-saved', __('settings.all_notifications_disabled'));
    }
}; ?>

<section class="w-full px-3 py-6">
    {{-- @include('partials.settings-heading') --}}

    <x-settings.layout 
        :heading="__('settings.notifications')" 
        :subheading="__('settings.notifications_description')"
        maxWidth="max-w-5xl">
        
        @if (session('notification-preference-saved'))
            <div class="mb-6 rounded-xl border border-green-300 bg-green-50 px-5 py-4 text-sm shadow-sm">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-green-100 text-green-700 flex-shrink-0">
                        <flux:icon icon="check-circle" class="h-4 w-4" />
                    </span>
                    <span class="text-green-800 font-medium">{{ session('notification-preference-saved') }}</span>
                </div>
            </div>
        @endif

        <div class="space-y-6">
            <!-- Quick Actions Card -->
            <div class="rounded-xl border border-gray-200 bg-gradient-to-r from-blue-50 via-white to-blue-50/40 shadow-sm">
                <div class="px-6 py-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ __('settings.notification_quick_actions_title') }}</p>
                            <p class="text-sm text-gray-600">{{ __('settings.notification_quick_actions_description') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-full border border-blue-300 bg-blue-500/15 px-4 py-2 text-sm font-semibold text-blue-700 shadow-sm transition hover:bg-blue-500/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
                            wire:click="enableAll"
                        >
                            <flux:icon icon="bell" class="h-4 w-4" />
                            {{ __('settings.enable_all_notifications') }}
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-full border border-gray-300 bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
                            wire:click="disableAll"
                        >
                            <flux:icon icon="bell-slash" class="h-4 w-4" />
                            {{ __('settings.disable_all_notifications') }}
                        </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notification Preferences Table Card -->
            <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="px-6 py-5">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 px-4 text-left text-xs font-semibold uppercase tracking-[0.08em] text-gray-700">
                                        {{ __('settings.notification_type') }}
                                    </th>
                                    @foreach (app(\App\Services\NotificationService::class)::CHANNELS as $channel => $label)
                                        <th scope="col" class="py-3.5 px-4 text-center text-xs font-semibold uppercase tracking-[0.08em] text-gray-700">
                                            {{ $label }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach (app(\App\Services\NotificationService::class)::NOTIFICATION_TYPES as $type => $label)
                                    <tr class="transition hover:bg-blue-50/40">
                                        <td class="py-5 px-4">
                                            <div class="flex flex-col gap-1">
                                                <span class="text-sm font-semibold text-gray-900">{{ $label }}</span>
                                                <span class="text-sm text-gray-600">
                                                    {{ __('settings.notification_type_' . $type . '_description') }}
                                                </span>
                                                <span class="inline-flex w-max items-center rounded-full border border-blue-100 bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-600">
                                                    {{ \Illuminate\Support\Str::headline($type) }}
                                                </span>
                                            </div>
                                        </td>
                                        @foreach (app(\App\Services\NotificationService::class)::CHANNELS as $channel => $channelLabel)
                                            @php
                                                $currentValue = $preferences[$type][$channel]['enabled'] ?? true;
                                                $buttonId = 'notification-toggle-' . $type . '-' . $channel;
                                            @endphp
                                            <td class="py-5 px-4 text-center">
                                                <div
                                                    class="flex flex-col items-center gap-2"
                                                    x-data="{
                                                        enabled: @js($currentValue),
                                                        toggle() {
                                                            this.enabled = ! this.enabled;
                                                        },
                                                        init() {
                                                            window.addEventListener('notification-preference-updated', (event) => {
                                                                const { type, channel, enabled } = event.detail;
                                                                if (type === '{{ $type }}' && channel === '{{ $channel }}') {
                                                                    this.enabled = enabled;
                                                                }
                                                            });
                                                        }
                                                    }"
                                                >
                                                    <button
                                                        type="button"
                                                        id="{{ $buttonId }}"
                                                        wire:key="{{ $buttonId }}-{{ $currentValue ? 'on' : 'off' }}"
                                                        wire:click="updatePreference('{{ $type }}', '{{ $channel }}', {{ $currentValue ? 'false' : 'true' }})"
                                                        x-on:click.prevent="toggle()"
                                                        :aria-pressed="enabled"
                                                        class="group relative inline-flex h-8 w-16 items-center rounded-full border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 focus-visible:ring-offset-white"
                                                        :class="enabled
                                                            ? 'border-blue-300 bg-blue-500/15 shadow-[inset_0_1px_0_0_rgba(59,130,246,.25)]'
                                                            : 'border-gray-300 bg-gray-100 shadow-inner'
                                                        "
                                                        wire:loading.attr="disabled"
                                                        wire:target="updatePreference('{{ $type }}', '{{ $channel }}', {{ $currentValue ? 'false' : 'true' }})"
                                                    >
                                                        <span class="sr-only">
                                                            {{ $currentValue ? __('settings.disable_channel', ['channel' => $channelLabel]) : __('settings.enable_channel', ['channel' => $channelLabel]) }}
                                                        </span>
                                                        <span
                                                            class="inline-flex h-6 w-6 transform items-center justify-center rounded-full bg-white shadow-sm transition-all duration-200 group-hover:shadow-md"
                                                            :class="enabled ? 'translate-x-8' : 'translate-x-1'"
                                                            :style="enabled ? '' : ''"
                                                        ></span>
                                                    </button>
                                                    <p class="text-xs font-semibold"
                                                       :class="enabled ? 'text-blue-600' : 'text-gray-500'"
                                                       x-text="enabled ? '{{ __('settings.channel_enabled') }}' : '{{ __('settings.channel_disabled') }}'"
                                                    >
                                                    </p>
                                                </div>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Info Box Card -->
            <div class="rounded-xl border border-blue-100 bg-gradient-to-r from-blue-50 via-white to-blue-50/60 shadow-sm">
                <div class="px-6 py-6">
                    <div class="flex gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-500/10 text-blue-600">
                            <flux:icon icon="information-circle" class="h-5 w-5" />
                        </div>
                        <div class="flex-1">
                            <h3 class="text-base font-semibold text-gray-900">{{ __('settings.notification_info_title') }}</h3>
                            <ul class="mt-3 space-y-2 text-sm text-gray-700">
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                                    <span>{{ __('settings.notification_info_email') }}</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                                    <span>{{ __('settings.notification_info_database') }}</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="mt-1 h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                                    <span>{{ __('settings.notification_info_preferences') }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-settings.layout>
</section>

