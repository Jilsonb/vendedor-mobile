<?php

namespace App\Livewire\Exchanges;

use Livewire\Component;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\Auth;
use App\Traits\CanEditWithinTime;

class ManageExchanges extends Component
{
    use CanEditWithinTime;

    public $sale_id, $new_product_id, $difference = 0;

    public function exchange()
    {
        $this->validate([
            'sale_id' => 'required|exists:sales,id',
            'new_product_id' => 'required|exists:products,id',
        ]);

        $sale = Sale::with('product')->findOrFail($this->sale_id);
        $newProduct = Product::findOrFail($this->new_product_id);

        if (!$sale->canEdit(Auth::user())) {
            session()->flash('error', 'Troca bloqueada após 60 minutos. Contacte o administrador.');
            return;
        }

        if ($sale->created_by !== Auth::id()) {
            session()->flash('error', 'Você não tem permissão para alterar esta venda. Contacte o administrador.');
            return;
        }

        if (!$sale->product) {
            session()->flash('error', 'A venda selecionada não possui produto associado.');
            return;
        }

        if ($newProduct->status !== 'stock') {
            session()->flash('error', 'O novo produto não está disponível em stock.');
            return;
        }

        if ((int) $sale->product_id === (int) $newProduct->id) {
            session()->flash('error', 'Selecione um produto diferente para a troca.');
            return;
        }

        $diff = (float) $newProduct->total_cost - (float) $sale->product->total_cost;
        $this->difference = $diff;
        $sale->product_id = $newProduct->id;
        $sale->save();

        session()->flash('success', 'Troca registada com sucesso. Diferença: ' . $diff . ' Kz');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.exchanges.manage-exchanges', [
            'sales' => Sale::where('created_by', Auth::id())->get(),
            'products' => Product::where('status', 'stock')->get(),
        ]);
    }
}