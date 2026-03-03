<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('components.layouts.public-auth', ['title' => __('auth.reset_password')])] class extends Component {
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;

        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        if ($status != Password::PasswordReset) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div class="flex w-full max-w-md flex-col items-center gap-8">
    <div class="w-full rounded-3xl bg-white px-8 py-8 shadow-sm">
        <h2 class="text-xl font-bold text-[#2a2320] mb-2">Recuperar senha</h2>
        <p class="text-sm text-[#6b6b6b] mb-6">Digite abaixo o código enviado para o seu e-mail.</p>

        <x-auth-session-status class="mb-4 text-center text-sm text-[#f0552a]" :status="session('status')" />

        <form wire:submit="resetPassword" class="flex flex-col gap-5 text-left">
            <!-- Email Address -->
            <div class="space-y-2">
                <label for="email" class="text-sm font-semibold text-[#2a2320]">E-mail*</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    wire:model="email"
                    required
                    autocomplete="email"
                    class="w-full rounded-2xl border border-[#d6d6d6] px-4 py-3 text-sm text-[#2a2320] outline-none focus:border-[#f6a23a] focus:ring-2 focus:ring-[#f8c34f]/50"
                >
                @error('email')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="space-y-2">
                <label for="password" class="text-sm font-semibold text-[#2a2320]">Senha</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    wire:model="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-2xl border border-[#d6d6d6] px-4 py-3 text-sm text-[#2a2320] outline-none focus:border-[#f6a23a] focus:ring-2 focus:ring-[#f8c34f]/50"
                >
                @error('password')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="space-y-2">
                <label for="password_confirmation" class="text-sm font-semibold text-[#2a2320]">Repetir senha</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    wire:model="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-2xl border border-[#d6d6d6] px-4 py-3 text-sm text-[#2a2320] outline-none focus:border-[#f6a23a] focus:ring-2 focus:ring-[#f8c34f]/50"
                >
                @error('password_confirmation')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="mt-2 w-full rounded-full bg-[#f6a23a] px-6 py-3 text-base font-semibold text-white uppercase">
                Avançar
            </button>
        </form>
    </div>
</div>
