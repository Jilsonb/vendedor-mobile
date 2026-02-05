<div class="p-4 space-y-3">
    <h2 class="text-lg font-bold">Registar Prestação</h2>

    <select wire:model="sale_id" class="input">
        <option value="">Selecionar Venda</option>
        @foreach($sales as $sale)
            <option value="{{ $sale->id }}">
                {{ $sale->product->name }} - Restante: {{ $sale->remaining_amount }} Kz
            </option>
        @endforeach
    </select>

    <input wire:model="amount" type="number" class="input" placeholder="Valor da prestação">

    <button wire:click="pay" class="btn btn-primary w-full">Registar Prestação</button>

    @if(session()->has('success'))
        <div class="text-green-600">{{ session('success') }}</div>
    @endif
    @if(session()->has('error'))
        <div class="text-red-600">{{ session('error') }}</div>
    @endif
</div>
