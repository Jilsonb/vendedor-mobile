<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class Cart extends Component
{
    public $items = [];
    protected $listeners = [
        'addToCart' => 'add',
    ];

    public function mount()
    {
        $this->items = session('cart', []);
    }

    public function add(int $productId)
    {
        $product = Product::find($productId);
        if (!$product) return;

        $cart = session('cart', []);
        if (isset($cart[$productId])) {
            $cart[$productId]['qty'] += 1;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->public_price_kz,
                'qty' => 1,
            ];
        }
        session(['cart' => $cart]);
        $this->items = $cart;
        $this->emit('cartUpdated');
    }

    public function remove(int $productId)
    {
        $cart = session('cart', []);
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session(['cart' => $cart]);
            $this->items = $cart;
            $this->emit('cartUpdated');
        }
    }

    public function clear()
    {
        session(['cart' => []]);
        $this->items = [];
        $this->emit('cartUpdated');
    }

    public function render()
    {
        return view('livewire.cart');
    }
}
