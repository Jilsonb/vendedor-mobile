<?php

namespace App\Livewire\Operator;

use Livewire\Component;
use App\Models\Sale;

class OperatorDashboard extends Component
{
    public $totalSales;
    public $totalProfit;

    public function mount()
    {
        $userId = auth()->id();

        $this->totalSales = Sale::where('created_by', $userId)->count();

        $this->totalProfit = Sale::where('created_by', $userId)
            ->with('product')
            ->get()
            ->sum(fn ($sale) =>
                $sale->sale_price - $sale->product->cost_price
            );
    }

    public function render()
    {
        return view('livewire.operator.operator-dashboard')
            ->layout('layouts.operator');
    }
}
