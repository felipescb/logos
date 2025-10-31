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
            }
        }

        session()->flash('notification-preference-saved', __('settings.all_notifications_disabled'));
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout 
        :heading="__('settings.notifications')" 
        :subheading="__('settings.notifications_description')"
        maxWidth="max-w-5xl">
        
        @if (session('notification-preference-saved'))
            <flux:callout variant="success" icon="check-circle" class="mb-6">
                <flux:callout.text>{{ session('notification-preference-saved') }}</flux:callout.text>
            </flux:callout>
        @endif

        <div class="space-y-4">
            <!-- Quick Actions Card -->
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4">
                    <div class="flex flex-wrap gap-3">
                        <flux:button 
                            variant="ghost" 
                            size="sm"
                            wire:click="enableAll"
                            icon="bell">
                            {{ __('settings.enable_all_notifications') }}
                        </flux:button>
                        <flux:button 
                            variant="ghost" 
                            size="sm"
                            wire:click="disableAll"
                            icon="bell-slash">
                            {{ __('settings.disable_all_notifications') }}
                        </flux:button>
                    </div>
                </div>
            </div>

            <!-- Notification Preferences Table Card -->
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-left py-3 px-4 text-xs font-semibold text-gray-600 tracking-wider">
                                        {{ __('settings.notification_type') }}
                                    </th>
                                    @foreach (app(\App\Services\NotificationService::class)::CHANNELS as $channel => $label)
                                        <th scope="col" class="text-center py-3 px-4 text-xs font-semibold text-gray-600 tracking-wider">
                                            {{ $label }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach (app(\App\Services\NotificationService::class)::NOTIFICATION_TYPES as $type => $label)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="py-4 px-4">
                                            <div class="flex flex-col">
                                                <span class="text-sm font-semibold text-gray-900">{{ $label }}</span>
                                                <span class="text-sm text-gray-600 mt-1">
                                                    {{ __('settings.notification_type_' . $type . '_description') }}
                                                </span>
                                            </div>
                                        </td>
                                        @foreach (app(\App\Services\NotificationService::class)::CHANNELS as $channel => $channelLabel)
                                            <td class="py-4 px-4 text-center">
                                                @php
                                                    $currentValue = $preferences[$type][$channel]['enabled'] ?? true;
                                                @endphp
                                                <div class="flex justify-center">
                                                    <flux:switch
                                                        :checked="$currentValue"
                                                        wire:click="$wire.updatePreference('{{ $type }}', '{{ $channel }}', {{ $currentValue ? 'false' : 'true' }})"
                                                    />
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
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4">
                    <flux:callout variant="info" icon="information-circle">
                        <flux:callout.heading>{{ __('settings.notification_info_title') }}</flux:callout.heading>
                        <flux:callout.text>
                            <ul class="list-disc list-inside space-y-1 mt-2">
                                <li>{{ __('settings.notification_info_email') }}</li>
                                <li>{{ __('settings.notification_info_database') }}</li>
                                <li>{{ __('settings.notification_info_preferences') }}</li>
                            </ul>
                        </flux:callout.text>
                    </flux:callout>
                </div>
            </div>
        </div>
    </x-settings.layout>
</section>

