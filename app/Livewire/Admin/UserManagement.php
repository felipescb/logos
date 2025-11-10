<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class UserManagement extends Component
{
    use WithPagination;

    // Component properties
    public $showCreateModal = false;
    public $showEditModal = false;
    public $editingUserId = null;
    public $search = '';

    // Form properties
    public $name = '';
    public $email = '';
    public $role = 'student';
    public $avatar = '';
    public $password = '';
    public $password_confirmation = '';
    public bool $assignToCourse = false;
    public ?int $courseId = null;

    // Edit form properties
    public $editName = '';
    public $editEmail = '';
    public $editRole = '';
    public $editAvatar = '';
    public $editPassword = '';
    public $editPasswordConfirmation = '';

    // Loading states
    public $isCreatingUser = false;
    public $isUpdatingUser = false;
    public $isDeletingUser = false;
    public $isSearching = false;
    public $deletingUserId = null;

    // Bulk create state
    public $showBulkCreateModal = false;
    public $bulkInput = '';
    public $bulkDefaultRole = 'student';
    public $bulkParsed = [];
    public $bulkErrors = [];
    public $isParsingBulk = false;
    public $isCreatingBulk = false;
    public $bulkCourseId = null;

    /**
     * Reset form properties
     */
    public function resetForm()
    {
        $this->reset(['name', 'email', 'role', 'avatar', 'password', 'password_confirmation', 'assignToCourse', 'courseId']);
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
        $this->resetValidation();
        // Explicitly initialize course assignment properties
        $this->assignToCourse = false;
        $this->courseId = null;
        $this->showCreateModal = true;
    }

    public function updatedRole(string $value): void
    {
        if ($value === 'admin') {
            $this->assignToCourse = false;
            $this->courseId = null;
        }
    }

    public function updatedAssignToCourse($value): void
    {
        if (! $value) {
            $this->courseId = null;
        }
    }

    /**
     * Show bulk create modal
     */
    public function showBulkCreate()
    {
        $this->bulkInput = '';
        $this->bulkDefaultRole = 'student';
        $this->bulkParsed = [];
        $this->bulkErrors = [];
        $this->bulkCourseId = null;
        $this->showBulkCreateModal = true;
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
        $this->resetValidation();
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
            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'role' => 'required|in:admin,professor,student',
                'password' => 'required|min:8',
                'password_confirmation' => 'required|same:password',
            ]);

            if ($this->assignToCourse && $this->role !== 'admin') {
                $this->validate([
                    'courseId' => 'required|exists:courses,id',
                ]);
            }

            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'password' => Hash::make($this->password),
            ]);

            if ($this->assignToCourse && $this->role !== 'admin' && $this->courseId) {
                $course = Course::find($this->courseId);

                if ($course) {
                    $course->users()->syncWithoutDetaching([
                        $user->id => ['role' => $this->role],
                    ]);
                }
            }

            session()->flash('message', 'User created successfully!');
            $this->showCreateModal = false;
            $this->resetForm();
            $this->dispatch('user-created');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Re-throw validation exceptions so they show field-specific errors
            throw $e;
        } catch (\Exception $e) {
            \Log::error('User creation failed: ' . $e->getMessage(), [
                'exception' => $e,
                'data' => [
                    'name' => $this->name,
                    'email' => $this->email,
                    'role' => $this->role,
                ]
            ]);
            session()->flash('error', 'An error occurred while creating the user: ' . $e->getMessage());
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
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Re-throw validation exceptions so they show field-specific errors
            throw $e;
        } catch (\Exception $e) {
            \Log::error('User update failed: ' . $e->getMessage(), [
                'exception' => $e,
                'user_id' => $this->editingUserId,
                'data' => [
                    'name' => $this->editName,
                    'email' => $this->editEmail,
                    'role' => $this->editRole,
                ]
            ]);
            session()->flash('error', 'An error occurred while updating the user: ' . $e->getMessage());
        } finally {
            $this->isUpdatingUser = false;
        }
    }

    /**
     * Delete a user
     */
    public function deleteUser($userId)
    {
        \Log::info('deleteUser called with userId: ' . $userId);
        
        $this->isDeletingUser = true;
        $this->deletingUserId = $userId;
        
        try {
            $user = User::findOrFail($userId);
            \Log::info('User found: ' . $user->name . ' (ID: ' . $user->id . ')');
            
            // Prevent admin from deleting themselves
            if ($user->id === auth()->id()) {
                \Log::warning('Admin attempted to delete their own account');
                session()->flash('error', 'You cannot delete your own account.');
                return;
            }

            $user->delete();
            \Log::info('User deleted successfully: ' . $user->name);
            session()->flash('message', 'User deleted successfully!');
            $this->dispatch('user-deleted');
            
        } catch (\Exception $e) {
            \Log::error('User deletion failed: ' . $e->getMessage(), [
                'exception' => $e,
                'user_id' => $userId,
                'auth_user_id' => auth()->id()
            ]);
            session()->flash('error', 'An error occurred while deleting the user. Please try again.');
        } finally {
            $this->isDeletingUser = false;
            $this->deletingUserId = null;
            \Log::info('Delete operation completed, loading states reset');
        }
    }

    /**
     * Close modals
     */
    public function closeModal()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showBulkCreateModal = false;
        $this->resetForm();
        $this->resetEditForm();
        $this->bulkInput = '';
        $this->bulkParsed = [];
        $this->bulkErrors = [];
        $this->bulkCourseId = null;
        
        // Reset all loading states
        $this->isCreatingUser = false;
        $this->isUpdatingUser = false;
        $this->isDeletingUser = false;
        $this->isParsingBulk = false;
        $this->isCreatingBulk = false;
        $this->deletingUserId = null;
    }

    /**
     * Parse bulk input. Accepts CSV with headers or simple lines with all user metadata fields:
     * name,email[,role][,password][,metadata_fields...]
     */
    public function parseBulk()
    {
        $this->isParsingBulk = true;
        $this->bulkErrors = [];
        $this->bulkParsed = [];

        try {
            $lines = preg_split("/\r\n|\r|\n/", trim((string) $this->bulkInput));
            if (!$lines || count($lines) === 0 || (count($lines) === 1 && trim($lines[0]) === '')) {
                $this->bulkErrors[] = 'No input provided.';
                return;
            }

            $hasHeader = false;
            $first = $lines[0];
            if (preg_match('/name\s*,\s*email/i', $first)) {
                $hasHeader = true;
                array_shift($lines);
            }

            $rowNumber = $hasHeader ? 2 : 1;
            $emails = [];

            // Define all possible metadata fields in order
            $metadataFields = [
                'full_name', 'social_name', 'cpf', 'birth_date', 'rg_number', 'phone',
                'cep', 'state', 'city', 'neighborhood', 'street', 'street_number', 'complement', 'identity_territory',
                'university', 'course', 'university_function', 'education_level',
                'gender', 'race_ethnicity', 'has_disability', 'disability_type', 'other_disability_type'
            ];

            foreach ($lines as $line) {
                if (trim($line) === '') { $rowNumber++; continue; }

                // Split CSV respecting simple quotes
                $parts = str_getcsv($line);
                $parts = array_map(fn($v) => trim((string) $v), $parts);

                // Extract basic fields
                $name = $parts[0] ?? '';
                $email = $parts[1] ?? '';
                $role = $parts[2] ?? $this->bulkDefaultRole;
                $password = $parts[3] ?? '';

                // Extract metadata fields (starting from index 4)
                $metadata = [];
                foreach ($metadataFields as $index => $field) {
                    $metadata[$field] = $parts[4 + $index] ?? '';
                }

                $rowErrors = [];
                
                // Validate required fields
                if ($name === '') { $rowErrors[] = 'Name is required'; }
                if ($email === '') { $rowErrors[] = 'Email is required'; }
                elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $rowErrors[] = 'Invalid email'; }

                // Validate role
                if ($role === '') { $role = $this->bulkDefaultRole; }
                if (!in_array($role, ['admin','professor','student'], true)) {
                    $rowErrors[] = 'Role must be admin, professor, or student';
                }

                // Default password
                if ($password === '') { $password = \Str::password(12); }
                if (strlen($password) < 8 && $password !== '') { $rowErrors[] = 'Password must be at least 8 characters'; }

                // Validate metadata fields
                $this->validateMetadata($metadata, $rowErrors);

                // Check duplicate in input
                if (isset($emails[strtolower($email)])) {
                    $rowErrors[] = 'Duplicate email in input';
                }

                // Check duplicate in DB
                if (User::where('email', $email)->exists()) {
                    $rowErrors[] = 'Email already exists';
                }

                $emails[strtolower($email)] = true;

                $this->bulkParsed[] = [
                    'row' => $rowNumber,
                    'name' => $name,
                    'email' => $email,
                    'role' => $role,
                    'password' => $password,
                    'metadata' => $metadata,
                    'errors' => $rowErrors,
                ];

                $rowNumber++;
            }
        } finally {
            $this->isParsingBulk = false;
        }
    }

    /**
     * Validate metadata fields
     */
    private function validateMetadata(array $metadata, array &$rowErrors): void
    {
        // Validate CPF if provided
        if (!empty($metadata['cpf']) && !$this->isValidCpf($metadata['cpf'])) {
            $rowErrors[] = 'Invalid CPF format';
        }

        // Validate birth date if provided
        if (!empty($metadata['birth_date'])) {
            $date = \DateTime::createFromFormat('Y-m-d', $metadata['birth_date']);
            if (!$date || $date->format('Y-m-d') !== $metadata['birth_date']) {
                $rowErrors[] = 'Invalid birth date format (use YYYY-MM-DD)';
            } elseif ($date > new \DateTime()) {
                $rowErrors[] = 'Birth date cannot be in the future';
            }
        }

        // Validate CEP if provided
        if (!empty($metadata['cep']) && !preg_match('/^\d{5}-?\d{3}$/', $metadata['cep'])) {
            $rowErrors[] = 'Invalid CEP format';
        }

        // Validate state if provided
        if (!empty($metadata['state']) && !in_array(strtoupper($metadata['state']), array_keys(\App\Constants\UserMetadata::STATES))) {
            $rowErrors[] = 'Invalid state code';
        }

        // Validate university function if provided
        if (!empty($metadata['university_function']) && !in_array($metadata['university_function'], array_keys(\App\Constants\UserMetadata::UNIVERSITY_FUNCTIONS))) {
            $rowErrors[] = 'Invalid university function';
        }

        // Validate education level if provided
        if (!empty($metadata['education_level']) && !in_array($metadata['education_level'], array_keys(\App\Constants\UserMetadata::EDUCATION_LEVELS))) {
            $rowErrors[] = 'Invalid education level';
        }

        // Validate gender if provided
        if (!empty($metadata['gender']) && !in_array($metadata['gender'], array_keys(\App\Constants\UserMetadata::GENDERS))) {
            $rowErrors[] = 'Invalid gender';
        }

        // Validate race/ethnicity if provided
        if (!empty($metadata['race_ethnicity']) && !in_array($metadata['race_ethnicity'], array_keys(\App\Constants\UserMetadata::RACE_ETHNICITIES))) {
            $rowErrors[] = 'Invalid race/ethnicity';
        }

        // Validate disability type if provided
        if (!empty($metadata['disability_type']) && !in_array($metadata['disability_type'], array_keys(\App\Constants\UserMetadata::DISABILITY_TYPES))) {
            $rowErrors[] = 'Invalid disability type';
        }

        // Validate identity territory if provided
        if (!empty($metadata['identity_territory']) && !in_array($metadata['identity_territory'], array_keys(\App\Constants\UserMetadata::IDENTITY_TERRITORIES))) {
            $rowErrors[] = 'Invalid identity territory';
        }

        // Validate has_disability boolean
        if (!empty($metadata['has_disability']) && !in_array(strtolower($metadata['has_disability']), ['true', 'false', '1', '0'])) {
            $rowErrors[] = 'has_disability must be true/false or 1/0';
        }
    }

    /**
     * Simple CPF validation
     */
    private function isValidCpf(string $cpf): bool
    {
        $cpf = preg_replace('/[^0-9]/', '', $cpf);
        
        if (strlen($cpf) !== 11) {
            return false;
        }
        
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }
        
        for ($t = 9; $t < 11; $t++) {
            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Create users from parsed data
     */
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
            $course = $this->bulkCourseId ? Course::find($this->bulkCourseId) : null;
            foreach ($this->bulkParsed as $row) {
                // Guard against race with concurrent creations
                if (User::where('email', $row['email'])->exists()) {
                    continue;
                }

                // Prepare user data with metadata
                $userData = [
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'role' => $row['role'],
                    'password' => \Hash::make($row['password']),
                ];

                // Add metadata fields (filter out empty values)
                $metadata = array_filter($row['metadata'], fn($value) => $value !== '');
                
                // Convert boolean values
                if (isset($metadata['has_disability'])) {
                    $metadata['has_disability'] = in_array(strtolower($metadata['has_disability']), ['true', '1']);
                }

                // Merge metadata into user data
                $userData = array_merge($userData, $metadata);

                $user = User::create($userData);

                if ($course && in_array($row['role'], ['professor','student'], true)) {
                    $course->users()->syncWithoutDetaching([
                        $user->id => ['role' => $row['role']],
                    ]);
                }
            }

            session()->flash('message', 'Users created successfully!');
            $this->showBulkCreateModal = false;
            $this->bulkInput = '';
            $this->bulkParsed = [];
            $this->bulkErrors = [];
            $this->dispatch('user-created');
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while creating users.');
        } finally {
            $this->isCreatingBulk = false;
        }
    }

    /**
     * Computed: whether parsed bulk rows contain any errors
     */
    public function getBulkHasErrorsProperty(): bool
    {
        foreach ($this->bulkParsed as $row) {
            if (!empty($row['errors'])) {
                return true;
            }
        }
        return false;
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
            'courses' => Course::orderBy('name')->get(['id','name']),
            'assignToCourse' => $this->assignToCourse ?? false,
            'courseId' => $this->courseId ?? null,
        ]);
    }
}
