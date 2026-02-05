<?php

namespace App\Livewire\Public;

use Livewire\Component;
use App\Models\Product;
use App\Models\ProductRequest;
use Illuminate\Support\Facades\Auth;

class PublicCatalog extends Component
{
    public $selectedProductId;
    public $name;
    public $email;
    public $phone;
    public $message;

    public function mount(): void
    {
        if (Auth::check()) {
            $this->name = Auth::user()->name;
            $this->email = Auth::user()->email;
        }
    }

    public function selectProduct(int $id): void
    {
        $this->selectedProductId = $id;
    }

    public function submitRequest(): void
    {
        $rules = [
            'selectedProductId' => 'required|exists:products,id',
            'phone' => 'required|string|max:50',
        ];

        if (!Auth::check()) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email|max:255';
        }

        $this->validate($rules);

        ProductRequest::create([
            'product_id' => $this->selectedProductId,
            'user_id' => Auth::id(),
            'name' => Auth::check() ? Auth::user()->name : $this->name,
            'email' => Auth::check() ? Auth::user()->email : $this->email,
            'phone' => $this->phone,
            'message' => $this->message,
            'status' => 'new',
        ]);

        session()->flash('success', 'Pedido enviado com sucesso.');
        $this->reset(['selectedProductId', 'phone', 'message']);
        if (!Auth::check()) {
            $this->reset(['name', 'email']);
        }
    }

    public function render()
    {
        $products = Product::where('status', 'stock')
            ->whereNotNull('public_price_kz')
            ->where('name', 'like', '%iphone%')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.public.catalog', [
            'products' => $products,
        ])->layout('layouts.guest');
    }
}
