<div>
    @if($isAdminMode)
        <div class="alert alert-warning">
            <strong>Modo Administrador ativo:</strong> alterações não possuem limite de 60 minutos.
        </div>
    @endif

    <div class="card">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="sales-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="list-tab" data-toggle="pill" href="#list" role="tab">
                        Vendas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="create-tab" data-toggle="pill" href="#create" role="tab">
                        Registar Venda
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body">
            <div class="tab-content">

                <div class="tab-pane fade show active" id="list" role="tabpanel">
                    <h4>Historico de Vendas</h4>

                    <div class="row align-items-end mt-3">
                        <div class="col-md-4 form-group">
                            <label>Pesquisar por produto</label>
                            <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="Nome do produto">
                        </div>

                        <div class="col-md-2 form-group">
                            <label>Mostrar</label>
                            <select class="form-control" wire:model="perPage">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                    </div>

                    <table class="table table-bordered table-hover mt-3">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Conta</th>
                                <th>Preco</th>
                                <th>Pago</th>
                                <th>Divida</th>
                                <th>Tipo</th>
                                <th>Data</th>
                                @if($isAdminMode)
                                    <th>Vendido por</th>
                                @endif
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sales as $sale)
                                <tr>
                                    <td>{{ $sale->product->name ?? '-' }}</td>
                                    <td>{{ $sale->account->name ?? '-' }}</td>
                                    <td>{{ number_format($sale->sale_price, 2, ',', '.') }} Kz</td>
                                    <td>{{ number_format($sale->paid_amount, 2, ',', '.') }} Kz</td>
                                    <td>{{ number_format($sale->remaining_amount, 2, ',', '.') }} Kz</td>
                                    <td>{{ ucfirst($sale->type) }}</td>
                                    <td>{{ $sale->created_at->format('d/m/Y') }}</td>
                                    @if($isAdminMode)
                                        <td>{{ $sale->creator->name ?? '-' }}</td>
                                    @endif
                                    <td class="text-right">
                                        <button class="btn btn-sm btn-outline-primary" wire:click="edit({{ $sale->id }})">
                                            Editar
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isAdminMode ? 9 : 8 }}" class="text-center text-muted">Sem vendas registadas</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-2">
                        {{ $sales->links() }}
                    </div>
                </div>

                <div class="tab-pane fade" id="create" role="tabpanel">
                    <h4>
                        {{ $editingId ? 'Editar Venda' : 'Registar Venda' }}
                        @if($isAdminMode)
                            <span class="badge badge-danger ml-2">ADMIN</span>
                        @endif
                    </h4>

                    @if (session()->has('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session()->has('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form wire:submit.prevent="{{ $editingId ? 'update' : 'save' }}" class="mt-3">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Produto</label>
                                <select wire:model="product_id" class="form-control">
                                    <option value="">-- Selecionar --</option>
                                    @forelse($products as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->name }}
                                        </option>
                                    @empty
                                        <option value="" disabled>Sem produtos em stock</option>
                                    @endforelse
                                </select>
                                @error('product_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Conta</label>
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

                            <div class="col-md-4 form-group">
                                <label>Preco de Venda</label>
                                <input type="number" step="0.01" wire:model.debounce.300ms="sale_price" class="form-control">
                                @error('sale_price') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-4 form-group">
                                <label>Tipo</label>
                                <select wire:model="type" class="form-control">
                                    <option value="cash">Dinheiro</option>
                                    <option value="installment">Prestacoes</option>
                                    <option value="exchange">Troca</option>
                                </select>
                            </div>

                            <div class="col-md-4 form-group">
                                <label>Valor Pago</label>
                                <input type="number" step="0.01" wire:model.debounce.300ms="paid_amount" class="form-control" @if($type === 'cash' || $type === 'exchange') readonly @endif>
                            </div>

                            @if($type === 'installment')
                                <div class="col-md-4 form-group">
                                    <label>No de Prestacoes</label>
                                    <input type="number" wire:model.debounce.300ms="installments" class="form-control">
                                </div>

                                <div class="col-md-4 form-group">
                                    <label>Valor por Prestacao</label>
                                    <input type="number" step="0.01" wire:model="installment_value" class="form-control" readonly>
                                </div>
                            @endif

                            <div class="col-md-4 form-group">
                                <label>Valor em Divida</label>
                                <input type="number" step="0.01" wire:model="remaining_amount" class="form-control" readonly>
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Cliente (opcional)</label>
                                <input type="text" wire:model.defer="customer_name" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" @if($accounts->isEmpty()) disabled @endif>
                                <i class="fas fa-save"></i> {{ $editingId ? 'Atualizar Venda' : 'Guardar Venda' }}
                            </button>
                            @if($editingId)
                                <button type="button" class="btn btn-outline-secondary" wire:click="cancelEdit">
                                    Cancelar
                                </button>
                            @endif
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
