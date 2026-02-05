<div class="container-fluid">
    <h1 class="mb-4">Registar Venda</h1>

    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="card p-4">

        <div class="form-group">
            <label>Produto</label>
            <select wire:model="product_id" class="form-control">
                <option value="">-- Selecionar --</option>
                @forelse($products as $product)
                    <option value="{{ $product->id }}">
                        {{ $product->name }} ({{ number_format($product->sale_price ?? 0, 2, ',', '.') }} Kz)
                    </option>
                @empty
                    <option value="" disabled>Sem produtos em stock</option>
                @endforelse
            </select>
            @error('product_id') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Conta / Cartao</label>
            <select wire:model="account_id" class="form-control">
                <option value="">-- Selecionar --</option>
                @forelse($accounts as $account)
                    <option value="{{ $account->id }}">
                        {{ $account->name }} ({{ strtoupper($account->type) }})
                    </option>
                @empty
                    <option value="" disabled>Sem contas ativas</option>
                @endforelse
            </select>
            @error('account_id') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Preco de Venda</label>
            <input type="number" step="0.01" wire:model.debounce.300ms="sale_price" class="form-control">
            @error('sale_price') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Tipo de Venda</label>
            <select wire:model="type" class="form-control">
                <option value="cash">Dinheiro</option>
                <option value="installment">Prestacoes</option>
                <option value="exchange">Troca</option>
            </select>
        </div>

        @if($type === 'installment')
            <div class="form-row">
                <div class="col">
                    <label>No de Prestacoes</label>
                    <input type="number" wire:model.debounce.300ms="installments" class="form-control">
                </div>

                <div class="col">
                    <label>Valor por Prestacao</label>
                    <input type="number" step="0.01" wire:model="installment_value" class="form-control" readonly>
                </div>
            </div>
        @endif

        <div class="form-group mt-3">
            <label>Valor Pago</label>
            <input type="number" step="0.01" wire:model.debounce.300ms="paid_amount" class="form-control" @if($type === 'cash' || $type === 'exchange') readonly @endif>
        </div>

        <div class="form-group">
            <label>Valor em Divida</label>
            <input type="number" step="0.01" wire:model="remaining_amount" class="form-control" readonly>
        </div>

        <div class="form-group">
            <label>Cliente (opcional)</label>
            <input type="text" wire:model.defer="customer_name" class="form-control">
        </div>

        <button class="btn btn-success mt-3" @if($accounts->isEmpty()) disabled @endif>
            <i class="fas fa-save"></i> Guardar Venda
        </button>

    </form>
</div>