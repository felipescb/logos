<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\Traits\WithExport;

final class UserTable extends PowerGridComponent
{
    use WithExport;
    
    public string $tableName = 'UserTable';
    
    // Store the role filter to maintain it during refreshes
    public ?string $currentRoleFilter = null;

    public function setUp(): array
    {
        $this->showCheckBox();

        return [
            PowerGrid::header()
                ->showSearchInput(),
            PowerGrid::exportable('users')
                ->type('xlsx', 'csv')
                ->striped(),
            PowerGrid::footer()
                ->showPerPage(20, [10, 20, 50, 100])
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {
        $query = User::query();
        
        // Initialize role filter if not set (first load)
        if (!$this->currentRoleFilter && request()->has('role')) {
            $this->currentRoleFilter = request()->get('role');
        }
        
        // Apply role filter if we have one stored
        if ($this->currentRoleFilter) {
            $query->where('role', $this->currentRoleFilter);
        }
        
        // Soft deletes are handled automatically by the SoftDeletes trait
        // This will exclude soft-deleted users by default
        
        return $query;
    }

    public function filters(): array
    {
        return [
            Filter::select('role', 'role')
                ->dataSource(collect([
                    ['id' => 'admin', 'name' => __('admin.roles.admin')],
                    ['id' => 'professor', 'name' => __('admin.roles.professor')],
                    ['id' => 'student', 'name' => __('admin.roles.student')],
                ]))
                ->optionValue('id')
                ->optionLabel('name'),

            Filter::inputText('name')->operators(['contains', 'startsWith']),
            Filter::inputText('email')->operators(['contains']),
        ];
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('name')
            ->add('email')
            ->add('role')
            ->add('role_label', function (User $user) {
                return __('admin.roles.' . $user->role);
            })
            ->add('created_at');
    }

    public function columns(): array
    {
        return [
            Column::make(__('admin.name'), 'name')
                ->searchable()
                ->sortable()
                ->bodyAttribute('text-gray-900 dark:text-pg-primary-200'),

            Column::make(__('admin.email'), 'email')
                ->searchable()
                ->sortable()
                ->bodyAttribute('text-gray-900 dark:text-pg-primary-200'),

            // Show localized role with badge-like styling
            Column::make(__('admin.role'), 'role_label', 'role')
                ->searchable()
                ->sortable()
                ->contentClasses([
                    __('admin.roles.admin') => 'inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800',
                    __('admin.roles.professor') => 'inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800',
                    __('admin.roles.student') => 'inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800',
                ])
                ->bodyAttribute('text-gray-900 dark:text-pg-primary-200'),

            Column::make(__('admin.created'), 'created_at')
                ->sortable()
                ->bodyAttribute('text-gray-900 dark:text-pg-primary-200'),

            Column::action(__('admin.actions')),
        ];
    }

    public function actions(User $row): array
    {
        return [
            Button::add('profile')
                ->slot(__('admin.view_profile'))
                ->class('inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 hover:bg-green-200 transition mr-2')
                ->route('admin.user.profile', ['user' => $row->id]),

            Button::add('edit')
                ->slot(__('admin.edit'))
                ->class('inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 hover:bg-blue-200 transition mr-2')
                ->dispatch('showEdit', ['userId' => $row->id]),

            Button::add('impersonate')
                ->slot(__('admin.impersonation_start_button'))
                ->class('inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800 hover:bg-amber-200 transition mr-2')
                ->confirm(__('admin.impersonation_confirm_start'))
                ->call('impersonate', ['id' => $row->id])
                ->can(function () use ($row): bool {
                    $actor = auth()->user();

                    return (bool) ($actor?->canImpersonateUsers())
                        && ! session()->has('impersonator_id')
                        && $row->id !== $actor->id;
                }),

            Button::add('delete')
                ->slot(__('admin.delete'))
                ->class('inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-800 hover:bg-rose-200 transition')
                ->confirm(__('admin.delete_confirmation'))
                ->call('delete', ['id' => $row->id])
                ->can(fn () => $row->id !== auth()->id()),
        ];
    }

    public function impersonate($id)
    {
        $targetId = is_array($id) ? ($id['id'] ?? $id[0] ?? null) : $id;
        $actor = auth()->user();

        if (! $actor || ! $actor->canImpersonateUsers()) {
            abort(403);
        }

        if (session()->has('impersonator_id')) {
            session()->flash('error', __('admin.impersonation_already_active'));

            return;
        }

        if ((int) $targetId === (int) $actor->id) {
            session()->flash('error', __('admin.impersonation_cannot_impersonate_self'));

            return;
        }

        $target = User::find($targetId);

        if (! $target) {
            session()->flash('error', __('admin.no_data_available'));

            return;
        }

        session(['impersonator_id' => $actor->id]);
        Auth::login($target);
        session()->flash('message', __('admin.impersonation_started', ['name' => $target->name]));

        return redirect()->route('dashboard');
    }

    public function delete($id): void
    {
        // Ensure $id is properly handled (PowerGrid might pass it as array)
        $userId = is_array($id) ? ($id['id'] ?? $id[0] ?? null) : $id;
        
        \Log::info('PowerGrid delete method called with ID: ' . $userId);
        
        try {
            $user = User::findOrFail($userId);
            \Log::info('User found: ' . $user->name . ' (ID: ' . $user->id . ')');
            
            if ($user->id === auth()->id()) {
                \Log::warning('Admin attempted to delete their own account via PowerGrid');
                session()->flash('error', 'You cannot delete your own account.');
                $this->dispatch('pg:eventRefresh-UserTable');
                return;
            }

            $user->delete(); // This will now perform a soft delete
            \Log::info('User soft deleted successfully via PowerGrid: ' . $user->name);
            session()->flash('message', 'User deleted successfully!');
            
            // Refresh the table while maintaining the role filter
            $this->dispatch('pg:eventRefresh-UserTable');
            
        } catch (\Exception $e) {
            $ref = \App\Helpers\ErrorReference::log('User deletion failed', $e, ['user_id' => $userId]);
            session()->flash('error', __('errors.generic_with_ref', ['ref' => $ref]));
        }
    }

    /**
     * Restore a soft-deleted user
     */
    public function restore($id): void
    {
        // Ensure $id is properly handled (PowerGrid might pass it as array)
        $userId = is_array($id) ? ($id['id'] ?? $id[0] ?? null) : $id;
        
        \Log::info('PowerGrid restore method called with ID: ' . $userId);
        
        try {
            $user = User::withTrashed()->findOrFail($userId);
            \Log::info('Soft-deleted user found: ' . $user->name . ' (ID: ' . $user->id . ')');
            
            $user->restore();
            \Log::info('User restored successfully via PowerGrid: ' . $user->name);
            session()->flash('message', 'User restored successfully!');
            
            // Refresh the table while maintaining the role filter
            $this->dispatch('pg:eventRefresh-UserTable');
            
        } catch (\Exception $e) {
            $ref = \App\Helpers\ErrorReference::log('User restoration failed', $e, ['user_id' => $userId]);
            session()->flash('error', __('errors.generic_with_ref', ['ref' => $ref]));
        }
    }

}
