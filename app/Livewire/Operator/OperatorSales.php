<?php

namespace App\Livewire\Operator;

use Livewire\Component;
use App\Models\Sale;
use App\Models\Account;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OperatorSales extends Component
{
    public $isAdminMode = false;
    public $userFilter = '';
    public $search = '';

    public function mount(): void
    {
        $this->isAdminMode = Auth::user()?->isAdmin() ?? false;
    }

    public function delete(int $id): void
    {
        if (!$this->isAdminMode) {
            session()->flash('error', 'Contacte o administrador.');
            return;
        }

        $sale = Sale::with(['product'])->findOrFail($id);

        DB::transaction(function () use ($sale) {
            $paid = (float) $sale->paid_amount;

            $account = Account::lockForUpdate()->findOrFail($sale->account_id);
            $account->balance = ($account->balance ?? 0) - $paid;
            $account->save();

            Transaction::create([
                'account_id' => $sale->account_id,
                'type' => 'adjustment',
                'amount' => -$paid,
                'description' => 'Remoção venda #' . $sale->id,
                'created_by' => Auth::id(),
            ]);

            if ($sale->product) {
                $product = Product::lockForUpdate()->findOrFail($sale->product_id);
                $product->status = 'stock';
                $product->sale_price_kz = null;
                $product->profit_kz = 0;
                $product->save();
            }

            AuditLog::create([
                'table_name' => 'sales',
                'record_id' => $sale->id,
                'old_values' => $sale->toArray(),
                'new_values' => ['deleted' => true],
                'changed_by' => Auth::id(),
            ]);

            $sale->delete();
        });

        session()->flash('success', 'Venda eliminada por ' . (Auth::user()->name ?? 'Admin') . '.');
    }

    public function render()
    {
        $query = Sale::with(['product', 'account', 'creator'])->latest();

        if (!$this->isAdminMode) {
            $query->where('created_by', Auth::id());
        } elseif ($this->userFilter !== '') {
            $query->where('created_by', $this->userFilter);
        }

        if ($this->search !== '') {
            $search = '%' . $this->search . '%';
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', $search);
            });
        }

        $sales = $query->get();

        return view('livewire.operator.operator-sales', [
            'sales' => $sales,
            'users' => $this->isAdminMode ? User::orderBy('name')->get() : collect(),
            'isAdminMode' => $this->isAdminMode,
        ])->layout($this->isAdminMode ? 'layouts.admin' : 'layouts.operator');
    }
}
