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

    #[Rule('nullable|string')]
    public $avatar = '';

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

    #[Rule('nullable|string')]
    public $editAvatar = '';

    public $editPassword = '';
    public $editPasswordConfirmation = '';

    // Loading states
    public $isCreatingUser = false;
    public $isUpdatingUser = false;
    public $isDeletingUser = false;
    public $isSearching = false;
    public $deletingUserId = null;

    /**
     * Reset form properties
     */
    public function resetForm()
    {
        $this->reset(['name', 'email', 'role', 'avatar', 'password', 'password_confirmation']);
        $this->resetValidation();
    }

    /**
     * Reset edit form properties
     */
    public function resetEditForm()
    {
        $this->reset(['editName', 'editEmail', 'editRole', 'editAvatar', 'editPassword', 'editPasswordConfirmation']);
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
        $this->editName = $user->name;
        $this->editEmail = $user->email;
        $this->editRole = $user->role;
        $this->editAvatar = $user->avatar;
        $this->editingUserId = $user->id;
        $this->showEditModal = true;
        
        \Log::info('Modal state set - showEditModal: ' . ($this->showEditModal ? 'true' : 'false'));
        \Log::info('Editing user: ' . $user->name);
    }

    /**
     * Create a new user
     */
    public function createUser()
    {
        $this->isCreatingUser = true;
        
        try {
            $this->validate();

            User::create([
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'password' => Hash::make($this->password),
            ]);

            session()->flash('message', 'User created successfully!');
            $this->showCreateModal = false;
            $this->resetForm();
            $this->dispatch('user-created');
            
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while creating the user. Please try again.');
        } finally {
            $this->isCreatingUser = false;
        }
    }

    /**
     * Update an existing user
     */
    public function updateUser()
    {
        $this->isUpdatingUser = true;
        
        try {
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

            session()->flash('message', 'User updated successfully!');
            $this->showEditModal = false;
            $this->resetEditForm();
            $this->dispatch('user-updated');
            
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while updating the user. Please try again.');
        } finally {
            $this->isUpdatingUser = false;
        }
    }

    /**
     * Delete a user
     */
    public function deleteUser($userId)
    {
        $this->isDeletingUser = true;
        $this->deletingUserId = $userId;
        
        try {
            $user = User::findOrFail($userId);
            
            // Prevent admin from deleting themselves
            if ($user->id === auth()->id()) {
                session()->flash('error', 'You cannot delete your own account.');
                return;
            }

            $user->delete();
            session()->flash('message', 'User deleted successfully!');
            $this->dispatch('user-deleted');
            
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while deleting the user. Please try again.');
        } finally {
            $this->isDeletingUser = false;
            $this->deletingUserId = null;
        }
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
        
        // Reset all loading states
        $this->isCreatingUser = false;
        $this->isUpdatingUser = false;
        $this->isDeletingUser = false;
        $this->deletingUserId = null;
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
