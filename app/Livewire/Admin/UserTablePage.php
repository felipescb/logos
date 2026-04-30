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
        $this->bulkInput = '';
        $this->bulkParsed = [];
        $this->bulkErrors = [];
        $this->bulkCourseId = null;
        $this->bulkSkipCredentialEmails = false;
        $this->bulkHeaders = [];
        $this->bulkColumnMap = $this->defaultBulkColumnMap();
        $this->bulkColumnMapManuallyAdjusted = false;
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

    // Bulk create methods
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
                if ($name === '') {
                    $rowErrors[] = __('admin.bulk_error_name_required');
                }
                if ($email === '') {
                    $rowErrors[] = __('admin.bulk_error_email_required');
                } elseif (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $rowErrors[] = __('admin.bulk_error_invalid_email');
                }

                if (! in_array($role, ['admin', 'professor', 'student'], true)) {
                    $rowErrors[] = __('admin.bulk_error_invalid_role');
                }

                if (isset($emails[strtolower($email)])) {
                    $rowErrors[] = __('admin.bulk_error_duplicate_email_input');
                }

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
            $createdUsers = [];
            $skippedCount = 0;

            DB::transaction(function () use (&$createdUsers, &$skippedCount): void {
                $course = $this->bulkCourseId ? Course::find($this->bulkCourseId) : null;

                foreach ($this->bulkParsed as $row) {
                    if (User::where('email', $row['email'])->exists()) {
                        $skippedCount++;

                        continue;
                    }

                    $password = Str::password(12);
                    $metadata = array_filter($row['metadata'] ?? [], fn ($value) => $value !== '');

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

            $this->pageMessage = __('admin.users_bulk_created_success_count', [
                'count' => count($createdUsers),
                'skipped' => $skippedCount,
            ]);

            if ($emailFailures > 0) {
                $this->pageError = __('admin.bulk_credentials_email_failures', [
                    'count' => $emailFailures,
                ]);
            } else {
                $this->pageError = null;
            }

            $this->showBulkCreateModal = false;
            $this->bulkInput = '';
            $this->bulkParsed = [];
            $this->bulkErrors = [];
            $this->bulkSkipCredentialEmails = false;
            $this->bulkHeaders = [];
            $this->bulkColumnMap = $this->defaultBulkColumnMap();
            $this->bulkColumnMapManuallyAdjusted = false;
            $this->dispatch('pg:eventRefresh-UserTable');
        } catch (\Exception $e) {
            $ref = \App\Helpers\ErrorReference::log('Bulk user creation failed', $e);
            $this->pageError = __('errors.generic_with_ref', ['ref' => $ref]);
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
