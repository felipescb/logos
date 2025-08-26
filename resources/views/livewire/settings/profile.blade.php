<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;

new class extends Component {
    public string $name = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user->fill($validated);

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('settings.profile_information')" :subheading="__('settings.profile_information_description')" maxWidth="max-w-7xl">
        <div class="space-y-8">
            <!-- Avatar Section -->
            <div class="bg-white shadow-lg sm:rounded-xl border border-gray-100">
                <div class="px-6 py-8 sm:p-8">
                    @livewire('settings.avatar-upload')
                </div>
            </div>

            <!-- Profile Information Section -->
            <div class="bg-white shadow-lg sm:rounded-xl border border-gray-100">
                <div class="px-6 py-8 sm:p-8">
                    <form wire:submit="updateProfileInformation" class="space-y-6">
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div class="space-y-2">
                                <label for="name" class="block text-sm font-semibold text-gray-900">{{ __('settings.name') }}</label>
                                <input 
                                    wire:model="name"
                                    id="name"
                                    type="text" 
                                    required 
                                    autofocus 
                                    autocomplete="name"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                />
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-900">{{ __('settings.email') }}</label>
                                <input 
                                    type="email" 
                                    disabled
                                    value="{{ auth()->user()->email }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 bg-gray-50 cursor-not-allowed focus:outline-none"
                                />
                                <p class="text-sm text-gray-600 mt-1">{{ __('settings.email_change_disabled') }}</p>
                            </div>
                        </div>

                        @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-5">
                                <div class="flex">
                                    <svg class="w-6 h-6 text-yellow-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                    <div class="text-yellow-800">
                                        <p class="text-base font-medium mb-2">{{ __('settings.email_address_unverified') }}</p>
                                        <flux:link class="text-base cursor-pointer font-semibold underline hover:no-underline text-yellow-700 hover:text-yellow-800" wire:click.prevent="resendVerificationNotification">
                                            {{ __('settings.click_here_resend_verification') }}
                                        </flux:link>
                                    </div>
                                </div>

                                @if (session('status') === 'verification-link-sent')
                                    <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-md">
                                        <flux:text class="text-base font-semibold text-green-700">
                                            {{ __('settings.new_verification_link_sent') }}
                                        </flux:text>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="flex items-center justify-center pt-6 border-t border-gray-200">
                            <flux:button variant="primary" type="submit" class="px-10 py-3 text-base font-semibold bg-blue-600 hover:bg-blue-700 focus:ring-blue-500">
                                {{ __('settings.save') }}
                            </flux:button>
                        </div>

                        <div class="text-center">
                            <x-action-message class="text-green-700 font-semibold text-base" on="profile-updated">
                                {{ __('settings.saved') }}
                            </x-action-message>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Danger Zone Section -->
            <div class="bg-white shadow-lg sm:rounded-xl border border-red-200">
                <div class="px-6 py-8 sm:p-8">
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold leading-7 text-red-900 mb-3 tracking-tight">{{ __('settings.danger_zone') }}</h3>
                        <p class="text-base text-red-700 leading-relaxed font-medium">{{ __('settings.danger_zone_description') }}</p>
                    </div>

                    <div class="bg-red-100 border border-red-300 rounded-lg p-6">
                        <livewire:settings.delete-user-form />
                    </div>
                </div>
            </div>
        </div>
    </x-settings.layout>
</section>
