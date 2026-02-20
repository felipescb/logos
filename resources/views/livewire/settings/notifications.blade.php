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

<div class="space-y-6">
    {{-- Title Section --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">{{ __('settings.notifications') }}</h1>
        <p class="text-white/80">{{ __('settings.notifications_description') }}</p>
    </div>

        @if (session('notification-preference-saved'))
            <div class="bg-green-500/20 border border-green-500/50 rounded-lg px-4 py-3 text-green-200">
                {{ session('notification-preference-saved') }}
            </div>
        @endif

        {{-- Quick Actions Card (Red) --}}
        <div class="bg-[#e54a2a] rounded-lg px-6 py-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-white font-semibold text-base mb-1">{{ __('settings.notification_quick_actions_title') }}</p>
                    <p class="text-white/90 text-sm">{{ __('settings.notification_quick_actions_description') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-lg bg-white text-[#e54a2a] px-4 py-2 text-sm font-semibold hover:bg-white/90 transition-colors"
                        wire:click="enableAll"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        {{ __('settings.enable_all_notifications') }}
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-lg bg-white text-[#e54a2a] px-4 py-2 text-sm font-semibold hover:bg-white/90 transition-colors"
                        wire:click="disableAll"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                        </svg>
                        {{ __('settings.disable_all_notifications') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- Notification Types Section --}}
        <div class="space-y-4">
            <h2 class="text-xl font-semibold text-white mb-4">{{ __('settings.notification_type') }}</h2>
            
            {{-- Table Header --}}
            <div class="grid grid-cols-3 gap-4 mb-4">
                <div class="col-span-1"></div>
                <div class="col-span-2 grid grid-cols-2 gap-4">
                    @foreach (app(\App\Services\NotificationService::class)::CHANNELS as $channel => $label)
                        <div class="text-right">
                            <span class="text-white font-semibold uppercase text-sm">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Notification Types List --}}
            <div class="space-y-4">
                @foreach (app(\App\Services\NotificationService::class)::NOTIFICATION_TYPES as $type => $label)
                    <div class="bg-[#2a2320]/50 rounded-lg p-4">
                        <div class="grid grid-cols-3 gap-4 items-center">
                            {{-- Notification Type Description --}}
                            <div class="col-span-1">
                                <p class="text-white text-sm leading-tight">
                                    {{ __('settings.notification_type_' . $type . '_description') }}
                                </p>
                            </div>
                            
                            {{-- Toggle Switches --}}
                            <div class="col-span-2 grid grid-cols-2 gap-4">
                                @foreach (app(\App\Services\NotificationService::class)::CHANNELS as $channel => $channelLabel)
                                    @php
                                        $currentValue = $preferences[$type][$channel]['enabled'] ?? true;
                                        $buttonId = 'notification-toggle-' . $type . '-' . $channel;
                                    @endphp
                                    <div class="flex justify-end">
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
                                                class="group relative inline-flex h-8 w-16 items-center rounded-full border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#e54a2a] focus-visible:ring-offset-2 focus-visible:ring-offset-[#2a2320]"
                                                :class="enabled
                                                    ? 'border-[#e54a2a] bg-[#e54a2a]'
                                                    : 'border-gray-500 bg-gray-600'
                                                "
                                                wire:loading.attr="disabled"
                                                wire:target="updatePreference('{{ $type }}', '{{ $channel }}', {{ $currentValue ? 'false' : 'true' }})"
                                            >
                                                <span class="sr-only">
                                                    {{ $currentValue ? __('settings.disable_channel', ['channel' => $channelLabel]) : __('settings.enable_channel', ['channel' => $channelLabel]) }}
                                                </span>
                                                <span
                                                    class="inline-flex h-6 w-6 transform items-center justify-center rounded-full bg-white shadow-sm transition-all duration-200"
                                                    :class="enabled ? 'translate-x-8' : 'translate-x-1'"
                                                ></span>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Info Box (Dark Gray) --}}
        <div class="bg-[#3a3330] rounded-lg px-6 py-6 mt-8">
            <h3 class="text-base font-semibold text-white mb-4">{{ __('settings.notification_info_title') }}</h3>
            <ul class="space-y-2 text-sm text-white/90">
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-1.5 w-1.5 rounded-full bg-white/60"></span>
                    <span>{{ __('settings.notification_info_email') }}</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-1.5 w-1.5 rounded-full bg-white/60"></span>
                    <span>{{ __('settings.notification_info_database') }}</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-1.5 w-1.5 rounded-full bg-white/60"></span>
                    <span>{{ __('settings.notification_info_preferences') }}</span>
                </li>
            </ul>
        </div>
</div>

