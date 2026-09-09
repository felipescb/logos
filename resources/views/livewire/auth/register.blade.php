<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.public-auth', ['title' => 'Criar conta'])] class extends Component {
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $this->email = User::normalizeEmail($this->email);

        $validated = $this->validate([
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['name'] = trim($validated['first_name'].' '.$validated['last_name']);
        $validated['password'] = Hash::make($validated['password']);
        unset($validated['first_name'], $validated['last_name']);

        $user = User::create($validated);
        $user->role = 'student';
        $user->save();

        event(new Registered($user));

        Auth::login($user);

        $this->redirectIntended(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex w-full max-w-2xl flex-col items-center gap-8 text-center">
    <div class="w-full max-w-md rounded-[32px] bg-white px-8 py-8 shadow-sm">
        <x-auth-session-status class="mb-4 text-center text-sm text-[#f0552a]" :status="session('status')" />

        <form wire:submit="register" class="flex flex-col gap-5 text-left">
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label for="first_name" class="text-sm font-semibold text-[#6b6b6b]">Nome</label>
                    <input
                        id="first_name"
                        name="first_name"
                        type="text"
                        wire:model="first_name"
                        required
                        autofocus
                        autocomplete="given-name"
                        class="w-full rounded-2xl border border-[#d6d6d6] px-4 py-3 text-sm text-[#2a2320] outline-none focus:border-[#f6a23a] focus:ring-2 focus:ring-[#f8c34f]/50"
                    >
                    @error('first_name')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="last_name" class="text-sm font-semibold text-[#6b6b6b]">Sobrenome</label>
                    <input
                        id="last_name"
                        name="last_name"
                        type="text"
                        wire:model="last_name"
                        required
                        autocomplete="family-name"
                        class="w-full rounded-2xl border border-[#d6d6d6] px-4 py-3 text-sm text-[#2a2320] outline-none focus:border-[#f6a23a] focus:ring-2 focus:ring-[#f8c34f]/50"
                    >
                    @error('last_name')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="email" class="text-sm font-semibold text-[#6b6b6b]">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    wire:model="email"
                    x-on:change="$wire.set('email', $event.target.value, false)"
                    required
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
                    wire:model="password"
                    x-on:change="$wire.set('password', $event.target.value, false)"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-2xl border border-[#d6d6d6] px-4 py-3 text-sm text-[#2a2320] outline-none focus:border-[#f6a23a] focus:ring-2 focus:ring-[#f8c34f]/50"
                >
                @error('password')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="mt-2 w-full rounded-full bg-[#f6a23a] px-6 py-3 text-base font-semibold text-[#2a2320]">
                Cadastre-se
            </button>
        </form>
    </div>
</div>
