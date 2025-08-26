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

<section class="mt-6 space-y-6">
    <div class="relative mb-5">
        <h4 class="text-lg font-semibold text-red-900 mb-2">{{ __('settings.delete_account') }}</h4>
        <p class="text-sm text-red-800 leading-relaxed">{{ __('settings.delete_account_description') }}</p>
    </div>

    <div>
        <button 
            type="button"
            x-data="" 
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
        >
            {{ __('settings.delete_account_button') }}
        </button>
    </div>

    <flux:modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable class="max-w-lg">
        <form method="POST" wire:submit="deleteUser" class="space-y-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('settings.delete_account_confirmation') }}</h3>
                <p class="text-sm text-gray-600">{{ __('settings.delete_account_warning') }}</p>
            </div>

            <div class="space-y-2">
                <label for="delete-password" class="block text-sm font-medium text-gray-700">{{ __('settings.password_required_delete') }}</label>
                <input 
                    wire:model="password" 
                    id="delete-password"
                    type="password" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                />
            </div>

            <div class="flex justify-end space-x-2 rtl:space-x-reverse">
                <flux:modal.close>
                    <flux:button variant="filled">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>

                <flux:button variant="danger" type="submit">{{ __('settings.delete_account_final') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</section>
