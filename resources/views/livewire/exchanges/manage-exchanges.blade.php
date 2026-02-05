<div class="p-4 space-y-3">
    <h2 class="text-lg font-bold">Registar Troca</h2>

    <select wire:model="sale_id" class="input">
        <option value="">Selecionar Venda</option>
        @foreach($sales as $sale)
            <option value="{{ $sale->id }}">
                {{ $sale->product->name }} - {{ $sale->sale_price }} Kz
            </option>
        @endforeach
    </select>

    <select wire:model="new_product_id" class="input">
        <option value="">Selecionar Novo Produto</option>
        @foreach($products as $product)
            <option value="{{ $product->id }}">
                {{ $product->name }} - {{ $product->total_cost }} Kz
            </option>
        @endforeach
    </select>

    <button wire:click="exchange" class="btn btn-primary w-full">Registar Troca</button>

    @if(session()->has('success'))
        <div class="text-green-600">{{ session('success') }}</div>
    @endif
    @if(session()->has('error'))
        <div class="text-red-600">{{ session('error') }}</div>
    @endif
</div>
