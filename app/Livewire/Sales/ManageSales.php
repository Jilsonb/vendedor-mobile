<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Traits\CanEditWithinTime;

class ManageSales extends Component
{
    use CanEditWithinTime;
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $product_id;
    public $sale_price;
    public $type = 'cash';
    public $installments = 1;
    public $installment_value;
    public $account_id;
    public $paid_amount = 0;
    public $remaining_amount = 0;
    public $customer_name;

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

    public function updatedSalePrice(): void
    {
        $this->calculateRemaining();
        $this->calculateInstallment();
    }

    public function updatedPaidAmount(): void
    {
        $this->calculateRemaining();
    }

    public function updatedInstallments(): void
    {
        $this->calculateInstallment();
    }

    public function updatedType(): void
    {
        if ($this->type !== 'installment') {
            $this->installments = 1;
            $this->installment_value = null;
        }

        if ($this->type === 'cash') {
            $this->paid_amount = $this->sale_price ?? 0;
            $this->calculateRemaining();
        }

        if ($this->type === 'exchange') {
            $this->paid_amount = 0;
            $this->remaining_amount = 0;
        }

        if ($this->type === 'installment') {
            $this->paid_amount = $this->paid_amount ?? 0;
            $this->calculateRemaining();
        }
    }

    private function calculateInstallment(): void
    {
        if ($this->type === 'installment' && $this->installments && $this->sale_price) {
            $this->installment_value = $this->sale_price / $this->installments;
        }
    }

    private function calculateRemaining(): void
    {
        $this->remaining_amount = max(
            ($this->sale_price ?? 0) - ($this->paid_amount ?? 0),
            0
        );
    }

    public function save()
    {
        $this->validate([
            'product_id' => 'required|exists:products,id',
            'account_id' => 'required|exists:accounts,id',
            'sale_price' => 'required|numeric|min:0',
            'type' => 'required|in:cash,installment,exchange',
            'paid_amount' => 'nullable|numeric|min:0',
            'installments' => 'required_if:type,installment|nullable|integer|min:1',
        ]);

        $paid = $this->type === 'cash' ? $this->sale_price : ($this->paid_amount ?? 0);
        $remaining = $this->type === 'installment'
            ? max(($this->sale_price ?? 0) - $paid, 0)
            : 0;

        DB::transaction(function () use ($paid, $remaining) {
            $product = Product::lockForUpdate()->findOrFail($this->product_id);
            $profit = ($this->sale_price ?? 0) - ($product->total_cost ?? 0);
            $operatorPercent = $product->operator_profit_percent ?? 0;
            $operatorProfit = max($profit, 0) * ($operatorPercent / 100);

            $sale = Sale::create([
                'product_id' => $this->product_id,
                'account_id' => $this->account_id,
                'sale_price' => $this->sale_price,
                'type' => $this->type,
                'installments' => $this->type === 'installment' ? $this->installments : null,
                'installment_value' => $this->type === 'installment' ? $this->installment_value : null,
                'paid_amount' => $paid,
                'remaining_amount' => $remaining,
                'customer_name' => $this->customer_name,
                'operator_profit_percent' => $operatorPercent,
                'operator_profit_kz' => $operatorProfit,
                'created_by' => Auth::id(),
            ]);

            if ($paid > 0) {
                $account = Account::lockForUpdate()->findOrFail($this->account_id);
                $account->balance = ($account->balance ?? 0) + $paid;
                $account->save();

                Transaction::create([
                    'account_id' => $this->account_id,
                    'type' => 'sale',
                    'amount' => $paid,
                    'description' => 'Venda #' . $sale->id,
                    'created_by' => Auth::id(),
                ]);
            }

            $product->status = 'sold';
            $product->sale_price_kz = $this->sale_price;
            $product->profit_kz = ($this->sale_price ?? 0) - ($product->total_cost ?? 0);
            $product->save();
        });

        session()->flash('success', 'Venda registada com sucesso');
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $sale = Sale::with('product')->findOrFail($id);

        if (!$this->isAdminMode && $sale->created_by !== Auth::id()) {
            session()->flash('error', 'Contacte o administrador.');
            return;
        }

        if (!$this->isAdminMode && !$sale->canEdit(Auth::user())) {
            session()->flash('error', 'Edição bloqueada após 60 minutos. Contacte o administrador.');
            return;
        }

        $this->editingId = $sale->id;
        $this->product_id = $sale->product_id;
        $this->account_id = $sale->account_id;
        $this->sale_price = $sale->sale_price;
        $this->type = $sale->type;
        $this->installments = $sale->installments ?? 1;
        $this->installment_value = $sale->installment_value;
        $this->paid_amount = $sale->paid_amount;
        $this->remaining_amount = $sale->remaining_amount;
        $this->customer_name = $sale->customer_name;
    }

    public function update(): void
    {
        if (!$this->editingId) {
            return;
        }

        $sale = Sale::lockForUpdate()->findOrFail($this->editingId);

        if (!$this->isAdminMode && $sale->created_by !== Auth::id()) {
            session()->flash('error', 'Contacte o administrador.');
            return;
        }

        if (!$this->isAdminMode && !$sale->canEdit(Auth::user())) {
            session()->flash('error', 'Edição bloqueada após 60 minutos. Contacte o administrador.');
            return;
        }

        $this->validate([
            'product_id' => 'required|exists:products,id',
            'account_id' => 'required|exists:accounts,id',
            'sale_price' => 'required|numeric|min:0',
            'type' => 'required|in:cash,installment,exchange',
            'paid_amount' => 'nullable|numeric|min:0',
            'installments' => 'required_if:type,installment|nullable|integer|min:1',
        ]);

        $newPaid = $this->type === 'cash' ? $this->sale_price : ($this->paid_amount ?? 0);
        $newRemaining = $this->type === 'installment'
            ? max(($this->sale_price ?? 0) - $newPaid, 0)
            : 0;

        DB::transaction(function () use ($sale, $newPaid, $newRemaining) {
            $oldPaid = (float) $sale->paid_amount;
            $oldAccountId = (int) $sale->account_id;
            $newAccountId = (int) $this->account_id;

            $product = Product::lockForUpdate()->findOrFail($this->product_id);
            $profit = ($this->sale_price ?? 0) - ($product->total_cost ?? 0);
            $operatorPercent = $product->operator_profit_percent ?? 0;
            $operatorProfit = max($profit, 0) * ($operatorPercent / 100);

            $sale->update([
                'product_id' => $this->product_id,
                'account_id' => $this->account_id,
                'sale_price' => $this->sale_price,
                'type' => $this->type,
                'installments' => $this->type === 'installment' ? $this->installments : null,
                'installment_value' => $this->type === 'installment' ? $this->installment_value : null,
                'paid_amount' => $newPaid,
                'remaining_amount' => $newRemaining,
                'customer_name' => $this->customer_name,
                'operator_profit_percent' => $operatorPercent,
                'operator_profit_kz' => $operatorProfit,
            ]);

            if ($oldAccountId === $newAccountId) {
                $delta = $newPaid - $oldPaid;
                if ($delta != 0) {
                    $account = Account::lockForUpdate()->findOrFail($newAccountId);
                    $account->balance = ($account->balance ?? 0) + $delta;
                    $account->save();

                    Transaction::create([
                        'account_id' => $newAccountId,
                        'type' => 'adjustment',
                        'amount' => $delta,
                        'description' => 'Ajuste venda #' . $sale->id,
                        'created_by' => Auth::id(),
                    ]);
                }
            } else {
                $oldAccount = Account::lockForUpdate()->findOrFail($oldAccountId);
                $oldAccount->balance = ($oldAccount->balance ?? 0) - $oldPaid;
                $oldAccount->save();

                $newAccount = Account::lockForUpdate()->findOrFail($newAccountId);
                $newAccount->balance = ($newAccount->balance ?? 0) + $newPaid;
                $newAccount->save();

                Transaction::create([
                    'account_id' => $oldAccountId,
                    'type' => 'adjustment',
                    'amount' => -$oldPaid,
                    'description' => 'Estorno venda #' . $sale->id,
                    'created_by' => Auth::id(),
                ]);

                Transaction::create([
                    'account_id' => $newAccountId,
                    'type' => 'adjustment',
                    'amount' => $newPaid,
                    'description' => 'Ajuste venda #' . $sale->id,
                    'created_by' => Auth::id(),
                ]);
            }

            $product->status = 'sold';
            $product->sale_price_kz = $this->sale_price;
            $product->profit_kz = ($this->sale_price ?? 0) - ($product->total_cost ?? 0);
            $product->save();
        });

        session()->flash('success', 'Venda atualizada com sucesso');
        $this->resetForm();
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset([
            'product_id',
            'sale_price',
            'type',
            'installments',
            'installment_value',
            'account_id',
            'paid_amount',
            'remaining_amount',
            'customer_name',
            'editingId',
        ]);
        $this->type = 'cash';
        $this->installments = 1;
    }

    public function render()
    {
        $salesQuery = Sale::with(['product', 'account', 'creator'])->latest();

        if (!$this->isAdminMode) {
            $salesQuery->where('created_by', Auth::id());
        }

        if ($this->search !== '') {
            $search = '%' . $this->search . '%';
            $salesQuery->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', $search);
            });
        }

        $productsQuery = Product::where('status', 'stock');
        $accountsQuery = Account::where('active', true)->orderBy('name');

        if (!$this->isAdminMode) {
            $productsQuery->where('created_by', Auth::id());
            $accountsQuery->where('created_by', Auth::id());
        }

        return view('livewire.sales.manage-sales', [
            'products' => $productsQuery->get(),
            'accounts' => $accountsQuery->get(),
            'sales' => $salesQuery->paginate($this->perPage),
            'isAdminMode' => $this->isAdminMode,
        ])->layout($this->isAdminMode ? 'layouts.admin' : 'layouts.operator');
    }
}


