<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component {
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section class="w-full px-3 py-6">
    <x-settings.layout :heading="__('settings.update_password')" :subheading="__('settings.ensure_account_secure')">
        <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
            <form wire:submit="updatePassword" class="px-6 py-6 space-y-6">
                <div class="space-y-2">
                    <label for="current_password" class="block text-sm font-semibold text-gray-900">{{ __('settings.current_password') }}</label>
                    <input
                        id="current_password"
                        type="password"
                        wire:model="current_password"
                        required
                        autocomplete="current-password"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                    />
                    @error('current_password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="password" class="block text-sm font-semibold text-gray-900">{{ __('settings.new_password') }}</label>
                    <input
                        id="password"
                        type="password"
                        wire:model="password"
                        required
                        autocomplete="new-password"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                    />
                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-900">{{ __('settings.confirm_password') }}</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        wire:model="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                    />
                    @error('password_confirmation')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <x-action-message class="text-green-700 font-semibold" on="password-updated">
                        {{ __('settings.password_updated') }}
                    </x-action-message>

                    <flux:button variant="primary" type="submit" class="px-6 py-3 text-base font-semibold bg-blue-600 hover:bg-blue-700 focus:ring-blue-500 text-white">
                        {{ __('settings.save') }}
                    </flux:button>
                </div>
            </form>
        </div>
    </x-settings.layout>
</section>
