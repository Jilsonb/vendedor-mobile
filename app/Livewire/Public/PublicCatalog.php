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
    public $search = '';
    public $filter_condition = '';
    public $max_price = null;
    public $categories = [];
    public $featured = [];

    public function mount(): void
    {
        if (Auth::check()) {
            $this->name = Auth::user()->name;
            $this->email = Auth::user()->email;
        }

        // Basic categories for the marketplace (project-specific)
        $this->categories = collect([
            (object)['name' => 'Telemóveis', 'slug' => 'telemoveis', 'icon_url' => '/images/icons/phone.svg'],
            (object)['name' => 'Acessórios', 'slug' => 'acessorios', 'icon_url' => '/images/icons/accessory.svg'],
            (object)['name' => 'Tablets', 'slug' => 'tablets', 'icon_url' => '/images/icons/tablet.svg'],
            (object)['name' => 'Promoções', 'slug' => 'promocoes', 'icon_url' => '/images/icons/offer.svg'],
        ]);

        $this->featured = Product::where('status', 'stock')
            ->whereNotNull('public_price_kz')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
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

    public function filterByCategory(string $slug): void
    {
        $this->filter_condition = $slug;
    }

    public function render()
    {
        $query = Product::where('status', 'stock')
            ->whereNotNull('public_price_kz');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->max_price) {
            $query->where('public_price_kz', '<=', $this->max_price);
        }

        // project has no categories table; filter_condition is a soft filter by keywords
        if ($this->filter_condition) {
            if ($this->filter_condition === 'promocoes') {
                $query->where('public_price_kz', '<', 20000);
            } elseif ($this->filter_condition === 'telemoveis') {
                $query->where('name', 'like', '%phone%')->orWhere('name', 'like', '%iPhone%')->orWhere('name', 'like', '%Samsung%');
            }
        }

        $products = $query->orderBy('created_at', 'desc')->get();

        return view('livewire.public.catalog', [
            'products' => $products,
            'categories' => $this->categories,
            'featured' => $this->featured,
        ])->layout('layouts.guest');
    }
}
