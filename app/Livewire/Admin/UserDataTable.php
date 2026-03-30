<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\ThrottlesActions;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class UserDataTable extends Component
{
    use ThrottlesActions;
    use WithPagination;

    #[Url(as: 'q')]
    public $search = '';

    #[Url]
    public $sortBy = 'name';

    #[Url]
    public $sortDir = 'asc';

    #[Url]
    public $role = '';

    public $showCreateModal = false;
    public $showEditModal = false;
    public $editingUserId = null;

    // Create form properties
    public $name = '';
    public $email = '';
    public $userRole = 'student';
    public $password = '';
    public $password_confirmation = '';

    // Edit form properties
    public $editName = '';
    public $editEmail = '';
    public $editRole = '';
    public $editPassword = '';
    public $editPasswordConfirmation = '';

    // Loading states
    public $isCreatingUser = false;
    public $isUpdatingUser = false;
    public $isDeletingUser = false;
    public $deletingUserId = null;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedRole()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDir = 'asc';
        }
        
        $this->resetPage();
    }

    public function showCreate()
    {
        $this->resetForm();
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function showEdit($userId)
    {
        $user = User::findOrFail($userId);
        $this->editName = $user->name;
        $this->editEmail = $user->email;
        $this->editRole = $user->role;
        $this->editingUserId = $user->id;
        $this->resetValidation();
        $this->showEditModal = true;
    }

    public function createUser()
    {
        $this->throttle(10, 60);
        $this->isCreatingUser = true;
        
        try {
            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'userRole' => 'required|in:admin,professor,student',
                'password' => 'required|min:8',
                'password_confirmation' => 'required|same:password',
            ]);

            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => bcrypt($this->password),
            ]);
            $user->role = $this->userRole;
            $user->save();

            session()->flash('message', 'User created successfully!');
            $this->showCreateModal = false;
            $this->resetForm();
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            $ref = \App\Helpers\ErrorReference::log('User creation failed', $e);
            session()->flash('error', __('errors.generic_with_ref', ['ref' => $ref]));
        } finally {
            $this->isCreatingUser = false;
        }
    }

    public function updateUser()
    {
        $this->throttle(10, 60);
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
            ]);
            $user->role = $this->editRole;
            $user->save();

            if ($this->editPassword) {
                $this->validate([
                    'editPassword' => 'required|min:8',
                    'editPasswordConfirmation' => 'required|same:editPassword',
                ]);

                $user->update([
                    'password' => bcrypt($this->editPassword),
                ]);
            }

            session()->flash('message', 'User updated successfully!');
            $this->showEditModal = false;
            $this->resetEditForm();
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            $ref = \App\Helpers\ErrorReference::log('User update failed', $e, ['user_id' => $this->editingUserId]);
            session()->flash('error', __('errors.generic_with_ref', ['ref' => $ref]));
        } finally {
            $this->isUpdatingUser = false;
        }
    }

    public function deleteUser($userId)
    {
        $this->throttle(10, 60);
        $this->isDeletingUser = true;
        $this->deletingUserId = $userId;
        
        try {
            $user = User::findOrFail($userId);
            
            if ($user->id === auth()->id()) {
                session()->flash('error', 'You cannot delete your own account.');
                return;
            }

            $user->delete();
            session()->flash('message', 'User deleted successfully!');
            
        } catch (\Exception $e) {
            $ref = \App\Helpers\ErrorReference::log('User deletion failed', $e, ['user_id' => $userId]);
            session()->flash('error', __('errors.generic_with_ref', ['ref' => $ref]));
        } finally {
            $this->isDeletingUser = false;
            $this->deletingUserId = null;
        }
    }

    public function closeModal()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->resetForm();
        $this->resetEditForm();
        $this->resetValidation();
    }

    private function resetForm()
    {
        $this->reset(['name', 'email', 'userRole', 'password', 'password_confirmation']);
    }

    private function resetEditForm()
    {
        $this->reset(['editName', 'editEmail', 'editRole', 'editPassword', 'editPasswordConfirmation']);
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->when($this->role, function ($query) {
                $query->where('role', $this->role);
            })
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate(15);

        return view('livewire.admin.user-data-table', [
            'users' => $users,
        ]);
    }
}
