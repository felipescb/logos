<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<section class="w-full px-3 py-6">
    <x-settings.layout :heading="__('settings.appearance')" :subheading="__('settings.update_appearance_settings')">
        <div class="bg-white shadow-sm border border-gray-200 rounded-lg appearance-settings">
            <div
                class="px-6 py-6 space-y-6"
                x-data="{
                    theme: window.Flux?.appearance || window.localStorage.getItem('flux.appearance') || 'system',
                    setTheme(value) {
                        this.theme = value;
                        console.log('Appearance theme selected:', value);
                    },
                    buttonClasses(value) {
                        if (this.theme === value) {
                            return 'bg-blue-600 text-white border-blue-600 shadow-sm ring-2 ring-blue-500';
                        }

                        return 'bg-white text-gray-900 border-gray-200 hover:bg-gray-50';
                    },
                    saveTheme() {
                        window.localStorage.setItem('flux.appearance', this.theme);

                        if (window.Flux) {
                            window.Flux.appearance = this.theme;
                            window.Flux.applyAppearance?.(this.theme);
                        }

                        console.log('Appearance theme saved:', this.theme);
                        this.$dispatch('appearance-saved', { theme: this.theme });
                    }
                }"
                x-init="console.log('Appearance controls initialized with:', theme)"
            >
                <div class="space-y-2">
                    <h2 class="text-lg font-semibold text-gray-900">{{ __('settings.appearance') }}</h2>
                    <p class="text-sm text-gray-600">{{ __('settings.update_appearance_settings') }}</p>
                </div>

                <div class="space-y-3">
                    <label class="text-sm font-semibold text-gray-900">Selecionar modo de tema</label>

                    <div class="grid gap-3 sm:grid-cols-3">
                        <button
                            type="button"
                            class="flex items-center justify-center gap-2 rounded-lg border px-4 py-3 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                            :class="buttonClasses('light')"
                            :aria-pressed="theme === 'light'"
                            @click="setTheme('light')"
                        >
                            <flux:icon icon="sun" class="h-5 w-5"></flux:icon>
                            <span>{{ __('settings.light') }}</span>
                        </button>

                        <button
                            type="button"
                            class="flex items-center justify-center gap-2 rounded-lg border px-4 py-3 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                            :class="buttonClasses('dark')"
                            :aria-pressed="theme === 'dark'"
                            @click="setTheme('dark')"
                        >
                            <flux:icon icon="moon" class="h-5 w-5"></flux:icon>
                            <span>{{ __('settings.dark') }}</span>
                        </button>

                        <button
                            type="button"
                            class="flex items-center justify-center gap-2 rounded-lg border px-4 py-3 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                            :class="buttonClasses('system')"
                            :aria-pressed="theme === 'system'"
                            @click="setTheme('system')"
                        >
                            <flux:icon icon="computer-desktop" class="h-5 w-5"></flux:icon>
                            <span>{{ __('settings.system') }}</span>
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <x-action-message class="text-green-700 font-semibold" on="appearance-saved">
                        {{ __('settings.saved') }}
                    </x-action-message>

                    <flux:button
                        variant="primary"
                        type="button"
                        class="px-6 py-3 text-base font-semibold bg-blue-600 hover:bg-blue-700 focus:ring-blue-500 text-white"
                        x-on:click="saveTheme()"
                    >
                        {{ __('settings.save') }}
                    </flux:button>
                </div>
            </div>
        </div>

        @once
            <style>
                .appearance-settings [data-flux-radio-segmented][data-checked] {
                    background-color: #2563eb !important;
                    color: #fff !important;
                    box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.35);
                    border-radius: 0.5rem;
                }

                .appearance-settings [data-flux-radio-segmented][data-checked] .flux-icon,
                .appearance-settings [data-flux-radio-segmented][data-checked] svg,
                .appearance-settings [data-flux-radio-segmented][data-checked] * {
                    color: #fff !important;
                }
            </style>
        @endonce
    </x-settings.layout>
</section>
