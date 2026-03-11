<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\NotificationLog as NotificationLogModel;

class NotificationLog extends Component
{
    use WithPagination;

    public string $layout = 'default';

    /** @var string|null Filter by type (class name fragment) */
    public $typeFilter = '';

    /** @var string|null Filter by date (e.g. 2025-02-28) */
    public $dateFilter = '';

    /** @var int|null Filter by user ID */
    public $userId = null;

    protected $queryString = [
        'typeFilter' => ['except' => ''],
        'dateFilter' => ['except' => ''],
        'userId' => ['except' => null],
    ];

    public function updatedTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatedDateFilter(): void
    {
        $this->resetPage();
    }

    public function updatedUserId(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->typeFilter = '';
        $this->dateFilter = '';
        $this->userId = null;
        $this->resetPage();
    }

    public function render()
    {
        $query = NotificationLogModel::query()
            ->with('notifiable')
            ->orderByDesc('created_at');

        // Only apply filters when explicitly set (otherwise show last 50)
        $type = trim((string) $this->typeFilter);
        if ($type !== '') {
            $query->where('type', 'like', '%' . $type . '%');
        }

        $date = trim((string) $this->dateFilter);
        if ($date !== '') {
            $query->whereDate('created_at', $date);
        }

        $uid = $this->userId !== null && $this->userId !== '' ? (int) $this->userId : 0;
        if ($uid > 0) {
            $query->where('notifiable_type', 'App\\Models\\User')
                ->where('notifiable_id', $uid);
        }

        $notifications = $query->paginate(50);

        $view = $this->layout === 'new'
            ? 'livewire.admin.notification-log-new'
            : 'livewire.admin.notification-log';

        return view($view, [
            'notifications' => $notifications,
        ]);
    }
}
