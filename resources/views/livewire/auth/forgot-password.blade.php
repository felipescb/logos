<?php

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.public-auth', ['title' => 'Recuperar senha'])] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->email = User::normalizeEmail($this->email);

        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $user = User::findByNormalizedEmail($this->email);

        Password::sendResetLink([
            'email' => $user?->email ?? $this->email,
        ]);

        session()->flash('status', __('auth.reset_link_sent'));
    }
}; ?>

<div class="flex w-full max-w-md flex-col items-center gap-8">
    <div class="w-full rounded-3xl bg-white px-8 py-8 shadow-sm">
        <h2 class="text-xl font-bold text-[#2a2320] mb-2">Recuperar senha</h2>
        <p class="text-sm text-[#6b6b6b] mb-6">Para recuperar sua senha, digite o e-mail cadastrado.</p>

        <x-auth-session-status class="mb-4 text-center text-sm text-[#f0552a]" :status="session('status')" />

        <form
            id="forgot-password-form"
            method="post"
            action="{{ route('password.request') }}"
            wire:submit="sendPasswordResetLink"
            x-on:submit.capture="$wire.set('email', $refs.email.value, false)"
            class="flex flex-col gap-5 text-left"
        >
            <div class="space-y-2">
                <label for="email" class="text-sm font-semibold text-[#2a2320]">E-mail*</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    x-ref="email"
                    wire:model="email"
                    x-on:change="$wire.set('email', $event.target.value, false)"
                    required
                    autofocus
                    autocomplete="username"
                    autocapitalize="none"
                    spellcheck="false"
                    class="w-full rounded-2xl border border-[#d6d6d6] px-4 py-3 text-sm text-[#2a2320] outline-none focus:border-[#f6a23a] focus:ring-2 focus:ring-[#f8c34f]/50"
                >
                @error('email')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="mt-2 w-full rounded-full bg-[#f6a23a] px-6 py-3 text-base font-semibold text-white uppercase">
                Avançar
            </button>
        </form>
    </div>
</div>
