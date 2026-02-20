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

<div class="space-y-6">
    {{-- Title Section --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">{{ __('settings.update_password') }}</h1>
        <p class="text-white/80">{{ __('settings.ensure_account_secure') }}</p>
    </div>

    {{-- Password Update Form --}}
    <div class="bg-[#2a2320]/50 rounded-lg p-6">
        <form wire:submit="updatePassword" class="space-y-6">
            {{-- Current Password --}}
            <div class="space-y-2">
                <label for="current_password" class="block text-sm font-semibold text-white">
                    {{ __('settings.current_password') }}
                </label>
                <input
                    id="current_password"
                    type="password"
                    wire:model="current_password"
                    required
                    autocomplete="current-password"
                    class="w-full px-4 py-3 border border-[#e54a2a] rounded-md bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#e54a2a] focus:border-[#e54a2a]"
                />
                @error('current_password')
                    <span class="text-red-400 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- New Password --}}
            <div class="space-y-2">
                <label for="password" class="block text-sm font-semibold text-white">
                    {{ __('settings.new_password') }}
                </label>
                <input
                    id="password"
                    type="password"
                    wire:model="password"
                    required
                    autocomplete="new-password"
                    class="w-full px-4 py-3 border border-[#e54a2a] rounded-md bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#e54a2a] focus:border-[#e54a2a]"
                />
                @error('password')
                    <span class="text-red-400 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="space-y-2">
                <label for="password_confirmation" class="block text-sm font-semibold text-white">
                    {{ __('settings.confirm_password') }}
                </label>
                <input
                    id="password_confirmation"
                    type="password"
                    wire:model="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="w-full px-4 py-3 border border-[#e54a2a] rounded-md bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#e54a2a] focus:border-[#e54a2a]"
                />
                @error('password_confirmation')
                    <span class="text-red-400 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Save Button --}}
            <div class="flex items-center justify-between pt-6 border-t border-white/10">
                <x-action-message class="text-green-400 font-semibold" on="password-updated">
                    {{ __('settings.password_updated') }}
                </x-action-message>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-6 py-3 text-base font-semibold uppercase tracking-wide text-white shadow-sm transition-all duration-200 hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-[#2a2320] focus:ring-white/50 rounded-lg"
                    style="background: linear-gradient(to right, #FD4047, #FFAF35);"
                >
                    {{ __('settings.save') }}
                </button>
            </div>
        </form>
    </div>
</div>
