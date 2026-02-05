<?php

namespace App\Livewire\Accounts;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Account;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class ManageAccounts extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $name;
    public $type = 'cash';
    public $currency = 'KZ';
    public $balance = 0;
    public $active = true;

    public $editingId = null;
    public $isAdminMode = false;

    public $search = '';
    public $perPage = 10;

    public function mount(): void
    {
        $this->isAdminMode = Auth::user()?->isAdmin() ?? false;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:cash,bank,visa',
            'currency' => 'required|string|max:10',
            'balance' => 'nullable|numeric',
            'active' => 'boolean',
        ]);

        Account::create([
            'name' => $this->name,
            'type' => $this->type,
            'currency' => $this->currency,
            'balance' => $this->balance ?? 0,
            'active' => (bool) $this->active,
            'created_by' => Auth::id(),
        ]);

        session()->flash('success', 'Conta registada com sucesso.');
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $accountQuery = Account::query();
        if (!$this->isAdminMode) {
            $accountQuery->where('created_by', Auth::id());
        }
        $account = $accountQuery->findOrFail($id);

        $this->editingId = $account->id;
        $this->name = $account->name;
        $this->type = $account->type;
        $this->currency = $account->currency;
        $this->balance = $account->balance;
        $this->active = (bool) $account->active;
    }

    public function update(): void
    {
        if (!$this->editingId) {
            return;
        }

        $this->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:cash,bank,visa',
            'currency' => 'required|string|max:10',
            'balance' => 'nullable|numeric',
            'active' => 'boolean',
        ]);

        $accountQuery = Account::query();
        if (!$this->isAdminMode) {
            $accountQuery->where('created_by', Auth::id());
        }
        $account = $accountQuery->findOrFail($this->editingId);
        $account->update([
            'name' => $this->name,
            'type' => $this->type,
            'currency' => $this->currency,
            'balance' => $this->balance ?? 0,
            'active' => (bool) $this->active,
        ]);

        session()->flash('success', 'Conta atualizada com sucesso.');
        $this->resetForm();
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        $accountQuery = Account::withCount('sales');
        if (!$this->isAdminMode) {
            $accountQuery->where('created_by', Auth::id());
        }
        $account = $accountQuery->findOrFail($id);

        if ($account->sales_count > 0) {
            session()->flash('error', 'Nao e possivel remover: a conta ja tem vendas associadas.');
            return;
        }

        $account->delete();
        session()->flash('success', 'Conta removida com sucesso.');
        $this->resetForm();
    }

    public function toggleActive(int $id): void
    {
        $accountQuery = Account::query();
        if (!$this->isAdminMode) {
            $accountQuery->where('created_by', Auth::id());
        }
        $account = $accountQuery->findOrFail($id);
        $account->active = !$account->active;
        $account->save();
    }

    private function resetForm(): void
    {
        $this->reset(['name', 'type', 'currency', 'balance', 'active', 'editingId']);
        $this->active = true;
        $this->type = 'cash';
        $this->currency = 'KZ';
        $this->balance = 0;
    }

    public function render()
    {
        $query = Account::withCount('sales');
        if (!$this->isAdminMode) {
            $query->where('created_by', Auth::id());
        }

        if ($this->search !== '') {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('type', 'like', $search)
                    ->orWhere('currency', 'like', $search);
            });
        }

        $auditLogs = AuditLog::where('table_name', 'accounts')
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('livewire.accounts.manage-accounts', [
            'accounts' => $query->latest()->paginate($this->perPage),
            'auditLogs' => $auditLogs,
            'isAdminMode' => $this->isAdminMode,
        ])->layout($this->isAdminMode ? 'layouts.admin' : 'layouts.operator');
    }
}
