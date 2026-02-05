<?php

namespace App\Livewire\Operator;

use Livewire\Component;
use App\Models\Product;

class OperatorProducts extends Component
{
    public function render()
    {
        $products = Product::latest()->get();

        return view('livewire.operator.operator-products', compact('products'))
            ->layout('layouts.operator');
    }
}
