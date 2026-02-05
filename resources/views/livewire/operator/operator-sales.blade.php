<div class="container-fluid">
    <h1 class="mb-4">
        Minhas Vendas
        @if($isAdminMode)
            <span class="badge badge-danger ml-2">ADMIN</span>
        @endif
    </h1>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row align-items-end mb-3">
        <div class="col-md-4 form-group">
            <label>Pesquisar por produto</label>
            <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="Nome do produto">
        </div>

        @if($isAdminMode)
            <div class="col-md-4 form-group">
                <label>Utilizador</label>
                <select class="form-control" wire:model="userFilter">
                    <option value="">Todos</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif
    </div>

    <table class="table table-bordered">
        <thead class="thead-dark">
        <tr>
            <th>Produto</th>
            <th>Preco</th>
            <th>Conta</th>
            <th>Tipo</th>
            <th>Data</th>
            @if($isAdminMode)
                <th>Operador</th>
                <th></th>
            @endif
        </tr>
        </thead>
        <tbody>
        @forelse($sales as $sale)
            <tr>
                <td>{{ $sale->product->name ?? '-' }}</td>
                <td>{{ number_format($sale->sale_price, 2, ',', '.') }} Kz</td>
                <td>{{ $sale->account->name ?? '-' }}</td>
                <td>{{ ucfirst($sale->type) }}</td>
                <td>{{ $sale->created_at->format('d/m/Y') }}</td>
                @if($isAdminMode)
                    <td>{{ $sale->creator->name ?? '-' }}</td>
                    <td class="text-right">
                        <button class="btn btn-sm btn-outline-danger" wire:click="delete({{ $sale->id }})">
                            Eliminar
                        </button>
                    </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="{{ $isAdminMode ? 7 : 5 }}" class="text-center">Sem vendas registadas</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
