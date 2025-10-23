<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Course;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class UserTablePage extends Component
{
    // Role filtering
    public $roleFilter = null;

    // Modal states
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showBulkCreateModal = false;
    public $editingUserId = null;

    // Create form properties
    public $name = '';
    public $email = '';
    public $role = 'student';
    public $password = '';
    public $password_confirmation = '';

    // Edit form properties
    public $editName = '';
    public $editEmail = '';
    public $editRole = '';
    public $editPassword = '';
    public $editPasswordConfirmation = '';

    // Bulk create properties
    public $bulkInput = '';
    public $bulkDefaultRole = 'student';
    public $bulkParsed = [];
    public $bulkErrors = [];
    public $bulkCourseId = null;

    // Loading states
    public $isCreatingUser = false;
    public $isUpdatingUser = false;
    public $isParsingBulk = false;
    public $isCreatingBulk = false;

    protected $listeners = [
        'showEdit' => 'showEdit',
        'pg:eventRefresh-UserTable' => '$refresh',
    ];

    public function mount()
    {
        $this->roleFilter = request()->get('role');
    }

    public function showCreate()
    {
        $this->resetForm();
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function showBulkCreate()
    {
        $this->bulkInput = '';
        $this->bulkDefaultRole = 'student';
        $this->bulkParsed = [];
        $this->bulkErrors = [];
        $this->bulkCourseId = null;
        $this->showBulkCreateModal = true;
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
        $this->isCreatingUser = true;
        
        try {
            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'role' => 'required|in:admin,professor,student',
                'password' => 'required|min:8',
                'password_confirmation' => 'required|same:password',
            ]);

            User::create([
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'password' => Hash::make($this->password),
            ]);

            session()->flash('message', 'User created successfully!');
            $this->showCreateModal = false;
            $this->resetForm();
            $this->dispatch('pg:eventRefresh-UserTable');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while creating the user: ' . $e->getMessage());
        } finally {
            $this->isCreatingUser = false;
        }
    }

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
            $this->dispatch('pg:eventRefresh-UserTable');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while updating the user: ' . $e->getMessage());
        } finally {
            $this->isUpdatingUser = false;
        }
    }

    public function closeModal()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showBulkCreateModal = false;
        $this->resetForm();
        $this->resetEditForm();
        $this->resetValidation();
    }

    private function resetForm()
    {
        $this->reset(['name', 'email', 'role', 'password', 'password_confirmation']);
    }

    private function resetEditForm()
    {
        $this->reset(['editName', 'editEmail', 'editRole', 'editPassword', 'editPasswordConfirmation']);
    }

    // Bulk create methods (simplified version)
    public function parseBulk()
    {
        $this->isParsingBulk = true;
        $this->bulkErrors = [];
        $this->bulkParsed = [];

        try {
            $lines = preg_split("/\r\n|\r|\n/", trim((string) $this->bulkInput));
            if (!$lines || count($lines) === 0) {
                $this->bulkErrors[] = 'No input provided.';
                return;
            }

            $hasHeader = preg_match('/name\s*,\s*email/i', $lines[0]);
            if ($hasHeader) {
                array_shift($lines);
            }

            $rowNumber = $hasHeader ? 2 : 1;

            foreach ($lines as $line) {
                if (trim($line) === '') { 
                    $rowNumber++; 
                    continue; 
                }

                $parts = str_getcsv($line);
                $parts = array_map(fn($v) => trim((string) $v), $parts);

                $name = $parts[0] ?? '';
                $email = $parts[1] ?? '';
                $role = $parts[2] ?? $this->bulkDefaultRole;
                $password = $parts[3] ?? \Str::password(12);

                $rowErrors = [];
                if ($name === '') $rowErrors[] = 'Name is required';
                if ($email === '') $rowErrors[] = 'Email is required';
                elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $rowErrors[] = 'Invalid email';
                
                if (!in_array($role, ['admin','professor','student'], true)) {
                    $rowErrors[] = 'Role must be admin, professor, or student';
                }

                if (User::where('email', $email)->exists()) {
                    $rowErrors[] = 'Email already exists';
                }

                $this->bulkParsed[] = [
                    'row' => $rowNumber,
                    'name' => $name,
                    'email' => $email,
                    'role' => $role,
                    'password' => $password,
                    'errors' => $rowErrors,
                ];

                $rowNumber++;
            }
        } finally {
            $this->isParsingBulk = false;
        }
    }

    public function createBulk()
    {
        if (empty($this->bulkParsed)) {
            session()->flash('error', 'Nothing to create. Parse input first.');
            return;
        }

        $invalid = array_filter($this->bulkParsed, fn($r) => !empty($r['errors']));
        if (!empty($invalid)) {
            session()->flash('error', 'Fix validation errors before creating users.');
            return;
        }

        $this->isCreatingBulk = true;

        try {
            foreach ($this->bulkParsed as $row) {
                if (User::where('email', $row['email'])->exists()) {
                    continue;
                }
                
                User::create([
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'role' => $row['role'],
                    'password' => Hash::make($row['password']),
                ]);
            }

            session()->flash('message', 'Users created successfully!');
            $this->showBulkCreateModal = false;
            $this->bulkInput = '';
            $this->bulkParsed = [];
            $this->bulkErrors = [];
            $this->dispatch('pg:eventRefresh-UserTable');
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while creating users.');
        } finally {
            $this->isCreatingBulk = false;
        }
    }

    public function getBulkHasErrorsProperty(): bool
    {
        foreach ($this->bulkParsed as $row) {
            if (!empty($row['errors'])) {
                return true;
            }
        }
        return false;
    }

    public function render()
    {
        return view('livewire.admin.user-table-page', [
            'courses' => Course::orderBy('name')->get(['id','name']),
            'roleFilter' => $this->roleFilter,
        ]);
    }
}
