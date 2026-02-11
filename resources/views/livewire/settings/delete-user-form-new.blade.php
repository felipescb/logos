<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div>
    <button 
        type="button"
        x-data="" 
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center px-6 py-3 bg-[#FD4047] hover:bg-[#FD4047]/90 text-white font-bold uppercase tracking-wide rounded-lg transition-colors duration-200 shadow-lg"
    >
        Excluir Conta
    </button>

    <flux:modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable class="max-w-lg">
    <form wire:submit="deleteUser" class="space-y-6 bg-[#3a3330] p-6 rounded-lg">
        <div>
            <h3 class="text-lg font-semibold text-white mb-2">{{ __('settings.delete_account_confirmation') }}</h3>
            <p class="text-sm text-white/80">{{ __('settings.delete_account_warning') }}</p>
        </div>

        <div class="space-y-2">
            <label for="delete-password" class="block text-sm font-medium text-white">{{ __('settings.password_required_delete') }}</label>
            <input 
                wire:model="password" 
                id="delete-password"
                type="password" 
                class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]"
            />
            @error('password') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-end space-x-2 rtl:space-x-reverse">
            <flux:modal.close>
                <button type="button" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold rounded-lg transition-colors duration-200">
                    {{ __('Cancel') }}
                </button>
            </flux:modal.close>

            <button type="submit" class="px-6 py-2 bg-[#FD4047] hover:bg-[#FD4047]/90 text-white font-bold uppercase tracking-wide rounded-lg transition-colors duration-200">
                {{ __('settings.delete_account_final') }}
            </button>
        </div>
    </form>
    </flux:modal>
</div>
