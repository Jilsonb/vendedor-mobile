<?php

namespace App\Livewire\Operator;

use Livewire\Component;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class CreateSale extends Component
{
    public $product_id;
    public $sale_price;
    public $type = 'cash';

    public $installments;
    public $installment_value;

    public $paid_amount = 0;
    public $remaining_amount;

    public $customer_name;
    public $account_id;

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
            $this->installments = null;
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
                'created_by' => auth()->id(),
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
                    'created_by' => auth()->id(),
                ]);
            }

            $product->status = 'sold';
            $product->sale_price_kz = $this->sale_price;
            $product->profit_kz = ($this->sale_price ?? 0) - ($product->total_cost ?? 0);
            $product->save();
        });

        session()->flash('success', 'Venda registada com sucesso!');
        return redirect()->route('operator.sales');
    }

    public function render()
    {
        return view('livewire.operator.create-sale', [
            'products' => Product::where('status', 'stock')->get(),
            'accounts' => Account::where('active', true)
                ->where('created_by', auth()->id())
                ->orderBy('name')
                ->get(),
        ])->layout('layouts.operator');
    }
}
