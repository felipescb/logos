<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserManagement extends Component
{
    use WithPagination;

    // Component properties
    public $showCreateModal = false;
    public $showEditModal = false;
    public $editingUserId = null;
    public $search = '';

    // Form properties
    #[Rule('required|string|max:255')]
    public $name = '';

    #[Rule('required|email|unique:users,email')]
    public $email = '';

    #[Rule('required|in:admin,professor,student')]
    public $role = 'student';

    #[Rule('required|min:8')]
    public $password = '';

    #[Rule('required|same:password')]
    public $password_confirmation = '';

    // Edit form properties
    #[Rule('required|string|max:255')]
    public $editName = '';

    #[Rule('required|email')]
    public $editEmail = '';

    #[Rule('required|in:admin,professor,student')]
    public $editRole = '';

    public $editPassword = '';
    public $editPasswordConfirmation = '';

    /**
     * Reset form properties
     */
    public function resetForm()
    {
        $this->reset(['name', 'email', 'role', 'password', 'password_confirmation']);
        $this->resetValidation();
    }

    /**
     * Reset edit form properties
     */
    public function resetEditForm()
    {
        $this->reset(['editName', 'editEmail', 'editRole', 'editPassword', 'editPasswordConfirmation']);
        $this->resetValidation();
    }

    /**
     * Show create user modal
     */
    public function showCreate()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    /**
     * Show edit user modal
     */
    public function showEdit($userId)
    {
        \Log::info('showEdit called with userId: ' . $userId);
        
        $user = User::findOrFail($userId);
        $this->editingUserId = $userId;
        $this->editName = $user->name;
        $this->editEmail = $user->email;
        $this->editRole = $user->role;
        $this->showEditModal = true;
        
        \Log::info('Modal state set - showEditModal: ' . ($this->showEditModal ? 'true' : 'false'));
        \Log::info('Editing user: ' . $user->name);
    }

    /**
     * Create a new user
     */
    public function createUser()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'password' => Hash::make($this->password),
        ]);

        $this->showCreateModal = false;
        $this->resetForm();
        $this->dispatch('user-created');
    }

    /**
     * Update an existing user
     */
    public function updateUser()
    {
        $this->validate([
            'editName' => 'required|string|max:255',
            'editEmail' => 'required|email|unique:users,email,' . $this->editingUserId,
            'editRole' => 'required|in:admin,professor,student',
        ]);

        $user = User::findOrFail($this->editingUserId);
        $user->update([
            'name' => $this->editName,
            'email' => $this->editEmail,
            'role' => $this->editRole,
        ]);

        // Update password if provided
        if ($this->editPassword) {
            $this->validate([
                'editPassword' => 'required|min:8',
                'editPasswordConfirmation' => 'required|same:editPassword',
            ]);

            $user->update([
                'password' => Hash::make($this->editPassword),
            ]);
        }

        $this->showEditModal = false;
        $this->resetEditForm();
        $this->dispatch('user-updated');
    }

    /**
     * Delete a user
     */
    public function deleteUser($userId)
    {
        $user = User::findOrFail($userId);
        
        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            $this->dispatch('error', 'You cannot delete your own account.');
            return;
        }

        $user->delete();
        $this->dispatch('user-deleted');
    }

    /**
     * Close modals
     */
    public function closeModal()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->resetForm();
        $this->resetEditForm();
    }

    /**
     * Render the component
     */
    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.admin.user-management', [
            'users' => $users,
        ]);
    }
}
