<?php

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.public-auth', ['title' => 'Login'])] class extends Component {
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->email = User::normalizeEmail($this->email);

        $this->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $this->ensureIsNotRateLimited();

        $user = User::findByNormalizedEmail($this->email, withTrashed: true);

        if (! $user || ! Hash::check($this->password, $user->getAuthPassword())) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        if (! $user->isActive()) {
            throw ValidationException::withMessages([
                'email' => __('auth.inactive'),
            ]);
        }

        Auth::login($user, $this->remember);

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

<div class="flex w-full max-w-2xl flex-col items-center gap-8 text-center">
    <h1 class="text-3xl font-bold uppercase tracking-wide md:text-4xl">Conecte-se</h1>

    <div class="w-full max-w-md rounded-[32px] bg-white px-8 py-8 shadow-sm">
        <x-auth-session-status class="mb-4 text-center text-sm text-[#f0552a]" :status="session('status')" />

        <form
            id="login-form"
            method="post"
            action="{{ route('login') }}"
            wire:submit="login"
            x-on:submit.capture="$wire.set('email', $refs.email.value, false); $wire.set('password', $refs.password.value, false)"
            class="flex flex-col gap-5 text-left"
        >
            <div class="space-y-2">
                <label for="email" class="text-sm font-semibold text-[#6b6b6b]">E-mail</label>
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

            <div class="space-y-2">
                <label for="password" class="text-sm font-semibold text-[#6b6b6b]">Senha</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    x-ref="password"
                    wire:model="password"
                    x-on:change="$wire.set('password', $event.target.value, false)"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-2xl border border-[#d6d6d6] px-4 py-3 text-sm text-[#2a2320] outline-none focus:border-[#f6a23a] focus:ring-2 focus:ring-[#f8c34f]/50"
                >
                @error('password')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="mt-2 w-full rounded-full bg-[#f6a23a] px-6 py-3 text-base font-semibold text-[#2a2320]">
                Entre
            </button>
        </form>

        @if (Route::has('password.request'))
            <p class="mt-4 text-center text-sm text-[#f0552a]">
                Esqueceu a senha?
                <a class="font-semibold hover:underline" href="{{ route('password.request') }}">Clique Aqui.</a>
            </p>
        @endif
    </div>
</div>
