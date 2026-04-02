<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\ThrottlesActions;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class UserTablePage extends Component
{
    use ThrottlesActions;

    public string $layout = 'default';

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

    public $assignToCourse = false;

    public $courseId = null;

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

    /** Persistent page alerts (flash disappears on the next Livewire request, e.g. PowerGrid refresh). */
    public ?string $pageMessage = null;

    public ?string $pageError = null;

    protected $listeners = [
        'showEdit' => 'showEdit',
        'pg:eventRefresh-UserTable' => '$refresh',
    ];

    public function mount()
    {
        $this->roleFilter = request()->get('role');
    }

    public function dismissPageAlert(): void
    {
        $this->pageMessage = null;
        $this->pageError = null;
    }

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
        } elseif ($this->assignToCourse && $this->courseId) {
            // When role changes, verify the selected course is still available for the new role
            $course = Course::find($this->courseId);

            if ($value === 'professor') {
                // For professors: course must be modular OR have no professors
                if ($course && $course->structure !== 'modular' && $course->professors()->exists()) {
                    // Course is not available for professors, clear it
                    $this->courseId = null;
                }
            }
            // For students: all courses are available, so no need to clear
        }
    }

    public function updatedAssignToCourse($value): void
    {
        if (! $value) {
            $this->courseId = null;
        }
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
        $this->throttle(10, 60);
        $this->isCreatingUser = true;

        try {
            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'role' => 'required|in:admin,professor,student',
                'password' => 'required|min:8',
                'password_confirmation' => 'required|same:password',
                'courseId' => 'nullable|exists:courses,id',
            ]);

            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
            ]);
            $user->role = $this->role;
            $user->save();

            // Assign user to course if checkbox is checked and course is selected
            if ($this->assignToCourse && $this->courseId && in_array($this->role, ['student', 'professor'], true)) {
                $course = Course::find($this->courseId);
                if ($course) {
                    $course->users()->syncWithoutDetaching([
                        $user->id => ['role' => $this->role],
                    ]);
                }
            }

            $this->pageMessage = __('admin.user_created_success');
            $this->pageError = null;
            $this->showCreateModal = false;
            $this->resetForm();
            $this->dispatch('pg:eventRefresh-UserTable');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            $ref = \App\Helpers\ErrorReference::log('User creation failed', $e);
            $this->pageError = __('errors.generic_with_ref', ['ref' => $ref]);
            $this->pageMessage = null;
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
                'editEmail' => 'required|email|unique:users,email,'.$this->editingUserId,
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
                    'password' => Hash::make($this->editPassword),
                ]);
            }

            $this->pageMessage = __('admin.user_updated_success');
            $this->pageError = null;
            $this->showEditModal = false;
            $this->resetEditForm();
            $this->dispatch('pg:eventRefresh-UserTable');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            $ref = \App\Helpers\ErrorReference::log('User update failed', $e, ['user_id' => $this->editingUserId]);
            $this->pageError = __('errors.generic_with_ref', ['ref' => $ref]);
            $this->pageMessage = null;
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
        $this->reset(['name', 'email', 'role', 'password', 'password_confirmation', 'assignToCourse', 'courseId']);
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
            if (! $lines || count($lines) === 0) {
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
                $parts = array_map(fn ($v) => trim((string) $v), $parts);

                $name = $parts[0] ?? '';
                $email = $parts[1] ?? '';
                $role = $parts[2] ?? $this->bulkDefaultRole;
                $password = $parts[3] ?? \Str::password(12);

                $rowErrors = [];
                if ($name === '') {
                    $rowErrors[] = 'Name is required';
                }
                if ($email === '') {
                    $rowErrors[] = 'Email is required';
                } elseif (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $rowErrors[] = 'Invalid email';
                }

                if (! in_array($role, ['admin', 'professor', 'student'], true)) {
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
        $this->throttle(5, 60);
        if (empty($this->bulkParsed)) {
            $this->pageError = __('admin.bulk_nothing_to_create');
            $this->pageMessage = null;

            return;
        }

        $invalid = array_filter($this->bulkParsed, fn ($r) => ! empty($r['errors']));
        if (! empty($invalid)) {
            $this->pageError = __('admin.bulk_fix_row_errors');
            $this->pageMessage = null;

            return;
        }

        $this->isCreatingBulk = true;

        try {
            foreach ($this->bulkParsed as $row) {
                if (User::where('email', $row['email'])->exists()) {
                    continue;
                }

                $user = User::create([
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'password' => Hash::make($row['password']),
                ]);
                $user->role = $row['role'];
                $user->save();
            }

            $this->pageMessage = __('admin.users_bulk_created_success');
            $this->pageError = null;
            $this->showBulkCreateModal = false;
            $this->bulkInput = '';
            $this->bulkParsed = [];
            $this->bulkErrors = [];
            $this->dispatch('pg:eventRefresh-UserTable');
        } catch (\Exception $e) {
            $this->pageError = __('admin.bulk_create_failed');
            $this->pageMessage = null;
        } finally {
            $this->isCreatingBulk = false;
        }
    }

    public function getBulkHasErrorsProperty(): bool
    {
        foreach ($this->bulkParsed as $row) {
            if (! empty($row['errors'])) {
                return true;
            }
        }

        return false;
    }

    public function render()
    {
        // Get courses based on selected role
        $coursesQuery = Course::query();

        // If role is professor, only show modular courses or courses without professors
        if ($this->role === 'professor') {
            $coursesQuery->where(function ($query) {
                $query->where('structure', 'modular')
                    ->orWhereDoesntHave('professors');
            });
        }
        // If role is student, show all courses (no filter needed)
        // If role is admin or not set, show all courses as well

        $courses = $coursesQuery->orderBy('name')->get(['id', 'name']);

        $view = $this->layout === 'new'
            ? 'livewire.admin.user-table-page-new'
            : 'livewire.admin.user-table-page';

        return view($view, [
            'courses' => $courses,
            'roleFilter' => $this->roleFilter,
            'assignToCourse' => $this->assignToCourse ?? false,
            'courseId' => $this->courseId ?? null,
        ]);
    }
}
