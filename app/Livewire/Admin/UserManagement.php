<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\ThrottlesActions;
use App\Models\Course;
use App\Models\User;
use App\Notifications\UserCredentialsNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use ThrottlesActions;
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

    public bool $bulkSkipCredentialEmails = false;

    public $bulkHeaders = [];

    public $bulkColumnMap = [
        'name' => '',
        'email' => '',
        'phone' => '',
        'city' => '',
        'university' => '',
    ];

    public bool $bulkColumnMapManuallyAdjusted = false;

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
        $this->bulkSkipCredentialEmails = false;
        $this->bulkHeaders = [];
        $this->bulkColumnMap = $this->defaultBulkColumnMap();
        $this->bulkColumnMapManuallyAdjusted = false;
        $this->showBulkCreateModal = true;
    }

    public function updatedBulkInput(): void
    {
        $this->bulkParsed = [];
        $this->bulkErrors = [];
        $this->bulkHeaders = [];
        $this->bulkColumnMap = $this->defaultBulkColumnMap();
        $this->bulkColumnMapManuallyAdjusted = false;
    }

    public function updatedBulkColumnMap(): void
    {
        $this->bulkParsed = [];
        $this->bulkColumnMapManuallyAdjusted = true;
    }

    /**
     * Show edit user modal
     */
    public function showEdit($userId)
    {
        \Log::info('showEdit called with userId: '.$userId);

        $user = User::findOrFail($userId);
        $this->editName = $user->name;
        $this->editEmail = $user->email;
        $this->editRole = $user->role;
        $this->editAvatar = $user->avatar;
        $this->editingUserId = $user->id;
        $this->resetValidation();
        $this->showEditModal = true;

        \Log::info('Modal state set - showEditModal: '.($this->showEditModal ? 'true' : 'false'));
        \Log::info('Editing user: '.$user->name);
    }

    /**
     * Create a new user
     */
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
            ]);

            if ($this->assignToCourse && $this->role !== 'admin') {
                $this->validate([
                    'courseId' => 'required|exists:courses,id',
                ]);
            }

            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
            ]);
            $user->role = $this->role;
            $user->save();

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
            $ref = \App\Helpers\ErrorReference::log('User creation failed', $e);
            session()->flash('error', __('errors.generic_with_ref', ['ref' => $ref]));
        } finally {
            $this->isCreatingUser = false;
        }
    }

    /**
     * Update an existing user
     */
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
            $ref = \App\Helpers\ErrorReference::log('User update failed', $e, ['user_id' => $this->editingUserId]);
            session()->flash('error', __('errors.generic_with_ref', ['ref' => $ref]));
        } finally {
            $this->isUpdatingUser = false;
        }
    }

    /**
     * Delete a user
     */
    public function deleteUser($userId)
    {
        $this->throttle(10, 60);
        \Log::info('deleteUser called with userId: '.$userId);

        $this->isDeletingUser = true;
        $this->deletingUserId = $userId;

        try {
            $user = User::findOrFail($userId);
            \Log::info('User found: '.$user->name.' (ID: '.$user->id.')');

            // Prevent admin from deleting themselves
            if ($user->id === auth()->id()) {
                \Log::warning('Admin attempted to delete their own account');
                session()->flash('error', 'You cannot delete your own account.');

                return;
            }

            $user->delete();
            \Log::info('User deleted successfully: '.$user->name);
            session()->flash('message', 'User deleted successfully!');
            $this->dispatch('user-deleted');

        } catch (\Exception $e) {
            $ref = \App\Helpers\ErrorReference::log('User deletion failed', $e, ['user_id' => $userId]);
            session()->flash('error', __('errors.generic_with_ref', ['ref' => $ref]));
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
        $this->bulkSkipCredentialEmails = false;
        $this->bulkHeaders = [];
        $this->bulkColumnMap = $this->defaultBulkColumnMap();
        $this->bulkColumnMapManuallyAdjusted = false;

        // Reset all loading states
        $this->isCreatingUser = false;
        $this->isUpdatingUser = false;
        $this->isDeletingUser = false;
        $this->isParsingBulk = false;
        $this->isCreatingBulk = false;
        $this->deletingUserId = null;
    }

    /**
     * Parse bulk input from a mapped CSV header or simple CSV rows: name,email.
     */
    public function parseBulk()
    {
        $this->throttle(10, 60);
        $this->isParsingBulk = true;
        $this->bulkErrors = [];
        $this->bulkParsed = [];

        try {
            $rows = $this->readCsvRows((string) $this->bulkInput);
            if (empty($rows)) {
                $this->bulkErrors[] = __('admin.bulk_no_input');

                return;
            }

            $hasHeader = $this->csvHasHeader($rows[0]);
            $dataRows = $rows;

            $rowNumber = $hasHeader ? 2 : 1;
            $emails = [];

            if ($hasHeader) {
                $headers = $this->csvHeaders($rows[0]);

                if ($headers !== $this->bulkHeaders) {
                    $this->bulkColumnMap = $this->defaultBulkColumnMap();
                    $this->bulkColumnMapManuallyAdjusted = false;
                }

                $this->bulkHeaders = $headers;
                $this->normalizeBulkColumnMap();
                $this->autoMapBulkColumns();

                if ($this->bulkColumnMap['name'] === '' || $this->bulkColumnMap['email'] === '') {
                    $this->bulkErrors[] = __('admin.bulk_mapping_required');

                    return;
                }

                array_shift($dataRows);
            } else {
                $this->bulkHeaders = [];
                $this->bulkColumnMap = $this->defaultBulkColumnMap();
            }

            foreach ($dataRows as $parts) {
                $parts = array_map(fn ($value) => trim((string) $value), $parts);

                if ($this->csvRowIsEmpty($parts)) {
                    $rowNumber++;

                    continue;
                }

                $name = $hasHeader
                    ? $this->mappedCsvValue($parts, 'name')
                    : ($parts[0] ?? '');
                $email = $hasHeader
                    ? $this->mappedCsvValue($parts, 'email')
                    : ($parts[1] ?? '');
                $role = $this->normalizeBulkRole($this->bulkDefaultRole);

                $metadata = [
                    'full_name' => $name,
                    'phone' => $hasHeader ? $this->mappedCsvValue($parts, 'phone') : '',
                    'city' => $hasHeader ? $this->mappedCsvValue($parts, 'city') : '',
                    'university' => $hasHeader ? $this->mappedCsvValue($parts, 'university') : '',
                ];

                $rowErrors = [];

                // Validate required fields
                if ($name === '') {
                    $rowErrors[] = __('admin.bulk_error_name_required');
                }
                if ($email === '') {
                    $rowErrors[] = __('admin.bulk_error_email_required');
                } elseif (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $rowErrors[] = __('admin.bulk_error_invalid_email');
                }

                // Validate role
                if (! in_array($role, ['admin', 'professor', 'student'], true)) {
                    $rowErrors[] = __('admin.bulk_error_invalid_role');
                }

                // Check duplicate in input
                if (isset($emails[strtolower($email)])) {
                    $rowErrors[] = __('admin.bulk_error_duplicate_email_input');
                }

                // Check duplicate in DB
                if (User::where('email', $email)->exists()) {
                    $rowErrors[] = __('admin.bulk_error_email_exists');
                }

                $emails[strtolower($email)] = true;

                $this->bulkParsed[] = [
                    'row' => $rowNumber,
                    'name' => $name,
                    'email' => $email,
                    'role' => $role,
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
     * Read pasted CSV with support for quoted fields spanning multiple lines.
     *
     * @return array<int, array<int, string|null>>
     */
    private function readCsvRows(string $input): array
    {
        $input = trim($input);

        if ($input === '') {
            return [];
        }

        $delimiter = $this->detectCsvDelimiter($input);
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $input);
        rewind($stream);

        $rows = [];
        while (($row = fgetcsv($stream, null, $delimiter)) !== false) {
            $rows[] = $row;
        }

        fclose($stream);

        return $rows;
    }

    private function detectCsvDelimiter(string $input): string
    {
        $firstLine = strtok($input, "\r\n") ?: $input;
        $delimiters = [',', ';', "\t"];
        $bestDelimiter = ',';
        $bestColumnCount = 0;

        foreach ($delimiters as $delimiter) {
            $columnCount = count(str_getcsv($firstLine, $delimiter));

            if ($columnCount > $bestColumnCount) {
                $bestColumnCount = $columnCount;
                $bestDelimiter = $delimiter;
            }
        }

        return $bestDelimiter;
    }

    /**
     * @param  array<int, string|null>  $row
     */
    private function csvHasHeader(array $row): bool
    {
        $normalizedHeaders = array_map(
            fn ($header) => $this->normalizeCsvHeader((string) $header),
            $row
        );

        foreach ($this->bulkColumnAliases() as $aliases) {
            if (array_intersect($aliases, $normalizedHeaders) !== []) {
                return true;
            }
        }

        foreach ($row as $value) {
            if (filter_var(trim((string) $value), FILTER_VALIDATE_EMAIL)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  array<int, string|null>  $row
     * @return array<int, string>
     */
    private function csvHeaders(array $row): array
    {
        $headers = [];

        foreach ($row as $index => $header) {
            $label = trim((string) $header);
            $label = $index === 0 ? preg_replace('/^\xEF\xBB\xBF/', '', $label) ?? $label : $label;
            $headers[$index] = $label !== '' ? $label : __('admin.bulk_column_number', ['number' => $index + 1]);
        }

        return $headers;
    }

    private function normalizeBulkColumnMap(): void
    {
        $this->bulkColumnMap = array_merge($this->defaultBulkColumnMap(), $this->bulkColumnMap);
        $this->bulkColumnMap = array_intersect_key($this->bulkColumnMap, $this->defaultBulkColumnMap());

        foreach ($this->bulkColumnMap as $field => $index) {
            if ($index === '' || ! array_key_exists((int) $index, $this->bulkHeaders)) {
                $this->bulkColumnMap[$field] = '';
            }
        }
    }

    private function autoMapBulkColumns(): void
    {
        $aliases = $this->bulkColumnAliases();

        foreach ($aliases as $field => $fieldAliases) {
            if ($this->bulkColumnMapManuallyAdjusted && $this->bulkColumnMap[$field] !== '') {
                continue;
            }

            foreach ($this->bulkHeaders as $index => $header) {
                if (in_array($this->normalizeCsvHeader($header), $fieldAliases, true)) {
                    $this->bulkColumnMap[$field] = (string) $index;
                    break;
                }
            }
        }
    }

    /**
     * @return array<string, string>
     */
    private function defaultBulkColumnMap(): array
    {
        return [
            'name' => '',
            'email' => '',
            'phone' => '',
            'city' => '',
            'university' => '',
        ];
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function bulkColumnAliases(): array
    {
        return [
            'name' => ['nome', 'name', 'full name', 'nome completo'],
            'email' => ['e-mail', 'email', 'e mail'],
            'phone' => ['telefone', 'phone', 'celular', 'whatsapp'],
            'city' => ['em qual cidade reside atualmente?', 'cidade', 'city', 'cidade atual'],
            'university' => ['universidade', 'university', 'instituicao', 'instituição'],
        ];
    }

    private function normalizeCsvHeader(string $header): string
    {
        return preg_replace('/\s+/', ' ', trim(strtolower(Str::ascii($header)))) ?? '';
    }

    private function normalizeBulkRole(string $role): string
    {
        return match ($this->normalizeCsvHeader($role)) {
            'admin', 'administrador', 'administrator' => 'admin',
            'professor', 'teacher' => 'professor',
            'student', 'estudante', 'aluno', 'aluna' => 'student',
            default => $role,
        };
    }

    /**
     * @param  array<int, string>  $row
     */
    private function mappedCsvValue(array $row, string $field): string
    {
        $index = $this->bulkColumnMap[$field] ?? '';

        if ($index === '') {
            return '';
        }

        return trim((string) ($row[(int) $index] ?? ''));
    }

    /**
     * @param  array<int, string>  $row
     */
    private function csvRowIsEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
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
        $this->throttle(5, 60);

        if (empty($this->bulkParsed)) {
            session()->flash('error', __('admin.bulk_nothing_to_create'));

            return;
        }

        $invalid = array_filter($this->bulkParsed, fn ($r) => ! empty($r['errors']));
        if (! empty($invalid)) {
            session()->flash('error', __('admin.bulk_fix_row_errors'));

            return;
        }

        $this->isCreatingBulk = true;

        try {
            $createdUsers = [];
            $skippedCount = 0;

            DB::transaction(function () use (&$createdUsers, &$skippedCount): void {
                $course = $this->bulkCourseId ? Course::find($this->bulkCourseId) : null;

                foreach ($this->bulkParsed as $row) {
                    // Guard against race with concurrent creations.
                    if (User::where('email', $row['email'])->exists()) {
                        $skippedCount++;

                        continue;
                    }

                    $password = Str::password(12);
                    $metadata = array_filter($row['metadata'], fn ($value) => $value !== '');

                    $user = User::create(array_merge([
                        'name' => $row['name'],
                        'email' => $row['email'],
                        'password' => Hash::make($password),
                    ], $metadata));

                    $user->role = $row['role'];
                    $user->save();

                    if ($course && in_array($row['role'], ['professor', 'student'], true)) {
                        $course->users()->syncWithoutDetaching([
                            $user->id => ['role' => $row['role']],
                        ]);
                    }

                    $createdUsers[] = [$user, $password];
                }
            });

            $emailFailures = 0;

            if (! $this->bulkSkipCredentialEmails) {
                foreach ($createdUsers as [$user, $password]) {
                    try {
                        $user->notify(new UserCredentialsNotification($password));
                    } catch (\Throwable $e) {
                        $emailFailures++;
                        \Log::error('Bulk user credentials email failed', [
                            'user_id' => $user->id,
                            'email' => $user->email,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            }

            session()->flash('message', __('admin.users_bulk_created_success_count', [
                'count' => count($createdUsers),
                'skipped' => $skippedCount,
            ]));

            if ($emailFailures > 0) {
                session()->flash('error', __('admin.bulk_credentials_email_failures', [
                    'count' => $emailFailures,
                ]));
            }

            $this->showBulkCreateModal = false;
            $this->bulkInput = '';
            $this->bulkParsed = [];
            $this->bulkErrors = [];
            $this->bulkSkipCredentialEmails = false;
            $this->dispatch('user-created');
        } catch (\Exception $e) {
            $ref = \App\Helpers\ErrorReference::log('Bulk user creation failed', $e);
            session()->flash('error', __('errors.generic_with_ref', ['ref' => $ref]));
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
            if (! empty($row['errors'])) {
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
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.admin.user-management', [
            'users' => $users,
            'courses' => Course::orderBy('name')->get(['id', 'name']),
            'assignToCourse' => $this->assignToCourse ?? false,
            'courseId' => $this->courseId ?? null,
        ]);
    }
}
