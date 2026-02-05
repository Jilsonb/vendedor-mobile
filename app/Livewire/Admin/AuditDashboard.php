<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\AuditLog;
use App\Models\User;

#[Layout('layouts.admin')]
class AuditDashboard extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $tableFilter = '';
    public $userFilter = '';
    public $dateFrom;
    public $dateTo;
    public $recordId;

    public function updatingTableFilter(): void
    {
        $this->resetPage();
    }

    public function updatingUserFilter(): void
    {
        $this->resetPage();
    }

    public function updatingDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatingDateTo(): void
    {
        $this->resetPage();
    }

    public function updatingRecordId(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = AuditLog::with('user')->latest();

        if ($this->tableFilter !== '') {
            $query->where('table_name', $this->tableFilter);
        }

        if ($this->userFilter !== '') {
            $query->where('changed_by', $this->userFilter);
        }

        if ($this->recordId) {
            $query->where('record_id', $this->recordId);
        }

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        return view('livewire.admin.audit-dashboard', [
            'logs' => $query->paginate(15),
            'users' => User::orderBy('name')->get(),
            'tables' => AuditLog::select('table_name')->distinct()->orderBy('table_name')->get(),
        ]);
    }
}