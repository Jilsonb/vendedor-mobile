<div>
    @if($isAdminMode)
        <div class="alert alert-warning">
            <strong>Modo Administrador ativo:</strong> alterações não possuem limite de 60 minutos.
        </div>
    @endif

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

    <div class="card">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="product-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab === 'stock' ? 'active' : '' }}" id="stock-tab" href="#" role="tab" wire:click.prevent="setTab('stock')">
                        Stock
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activeTab === 'create' ? 'active' : '' }}" id="create-tab" href="#" role="tab" wire:click.prevent="setTab('create')">
                        Registar Produto
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body">
            <div class="tab-content">

                <div class="tab-pane fade {{ $activeTab === 'stock' ? 'show active' : '' }}" id="stock" role="tabpanel">
                    <h4>Produtos @if($isAdminMode)<span class="badge badge-danger ml-2">ADMIN</span>@endif</h4>

                    <div class="row align-items-end mt-3">
                        <div class="col-md-4 form-group">
                            <label>Pesquisar</label>
                            <input type="text" class="form-control" placeholder="Nome ou IMEI" wire:model.debounce.500ms="search">
                        </div>

                        <div class="col-md-3 form-group">
                            <label>Estado</label>
                            <select class="form-control" wire:model="statusFilter">
                                <option value="all">Todos</option>
                                <option value="stock">Stock</option>
                                <option value="sold">Vendido</option>
                                <option value="delivered">Entregue</option>
                                <option value="exchanged">Trocado</option>
                            </select>
                        </div>

                        <div class="col-md-3 form-group">
                            <label>Mostrar</label>
                            <select class="form-control" wire:model="perPage">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>

                        <div class="col-md-2 form-group">
                            <div class="custom-control custom-checkbox mt-4">
                                <input type="checkbox" class="custom-control-input" id="mineOnly" wire:model="mineOnly">
                                <label class="custom-control-label" for="mineOnly">Apenas meus</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">Total: {{ $products->total() }}</small>
                        <div wire:loading class="text-muted">A carregar...</div>
                    </div>

                    <table class="table table-bordered table-hover mt-3">
                        <thead>
                            <tr>
                                <th>Imagem</th>
                                <th>Nome</th>
                                <th>IMEI</th>
                                <th>Custo Total</th>
                                <th>Preco Venda</th>
                                <th>Preco Publico</th>
                                <th>Conta</th>
                                <th>Registado por</th>
                                <th>Data</th>
                                <th>Estado</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td>
                                        @if($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width:48px;height:48px;object-fit:cover;border-radius:6px;">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->imei ?? '-' }}</td>
                                    <td>{{ number_format($product->total_cost, 2) }} Kz</td>
                                    <td>{{ $product->sale_price_kz ? number_format($product->sale_price_kz, 2) . ' Kz' : '-' }}</td>
                                    <td>{{ $product->public_price_kz ? number_format($product->public_price_kz, 2) . ' Kz' : '-' }}</td>
                                    <td>{{ $product->account->name ?? '-' }}</td>
                                    <td>{{ $product->creator->name ?? '-' }}</td>
                                    <td>{{ $product->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        @php
                                            $statusClasses = [
                                                'stock' => 'badge badge-success',
                                                'delivered' => 'badge badge-info',
                                                'sold' => 'badge badge-primary',
                                                'exchanged' => 'badge badge-warning',
                                            ];
                                        @endphp
                                        <span class="{{ $statusClasses[$product->status] ?? 'badge badge-secondary' }}">
                                            {{ ucfirst($product->status) }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <button class="btn btn-sm btn-outline-primary" wire:click="edit({{ $product->id }})">
                                            Editar
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        Nenhum produto registado.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-2">
                        {{ $products->links() }}
                    </div>
                </div>

                <div class="tab-pane fade {{ $activeTab === 'create' ? 'show active' : '' }}" id="create" role="tabpanel">
                    <h4>
                        {{ $editingId ? 'Editar Produto' : 'Registar Novo Produto' }}
                        @if($isAdminMode)
                            <span class="badge badge-danger ml-2">ADMIN</span>
                        @endif
                    </h4>

                    <form wire:submit.prevent="{{ $editingId ? 'update' : 'save' }}" class="mt-3">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Nome *</label>
                                <input type="text" class="form-control" wire:model.defer="name">
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label>IMEI</label>
                                <input type="text" class="form-control" wire:model.defer="imei">
                                @error('imei') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Imagem (URL eBay ou link)</label>
                                <input type="url" class="form-control" wire:model.defer="image_url" placeholder="Cole o link do item eBay">
                                @error('image_url') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label>ID do item eBay</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" wire:model.defer="ebay_item_id" placeholder="Ex: 1234567890">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="button" wire:click="fetchEbayImage">Buscar imagem</button>
                                    </div>
                                </div>
                                @error('ebay_item_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                                <input type="url" class="form-control" wire:model.defer="image_url" placeholder="Cole o link do item eBay">
                                @error('image_url') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label>Preco Produto USD *</label>
                                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="purchase_price_usd">
                                @error('purchase_price_usd') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label>Transporte USD</label>
                                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="transport_usd">
                                @error('transport_usd') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label>Taxa de Cambio *</label>
                                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="exchange_rate">
                                @error('exchange_rate') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label>Taxa Compra Cartao</label>
                                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="card_purchase_fee_kz">
                                @error('card_purchase_fee_kz') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label>Taxa Carregamento Cartao</label>
                                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="card_load_fee_kz">
                                @error('card_load_fee_kz') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label>Emolumentos Bancarios</label>
                                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="bank_fees_kz">
                                @error('bank_fees_kz') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label>IVA</label>
                                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="vat_kz">
                                @error('vat_kz') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label>Alfandega</label>
                                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="customs_fee">
                                @error('customs_fee') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label>Outros Custos</label>
                                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="other_costs">
                                @error('other_costs') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label>Preco de Venda (Kz)</label>
                                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="sale_price_kz">
                                @error('sale_price_kz') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            @if($isAdminMode)
                                <div class="col-md-3 form-group">
                                    <label>Lucro do operador (%)</label>
                                    <input type="number" min="0" max="100" step="0.01" class="form-control" wire:model.debounce.300ms="operator_profit_percent">
                                    @error('operator_profit_percent') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            @endif
                                <input type="number" min="0" step="0.01" class="form-control" wire:model.debounce.300ms="sale_price_kz">
                                @error('sale_price_kz') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Conta *</label>
                                <select class="form-control" wire:model.defer="account_id">
                                    <option value="">-- Selecione --</option>
                                    @forelse($accounts as $account)
                                        <option value="{{ $account->id }}">{{ $account->name }}</option>
                                    @empty
                                        <option value="" disabled>Sem contas ativas</option>
                                    @endforelse
                                </select>
                                @error('account_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        @php
                            $usdTotal = (float) ($purchase_price_usd ?? 0) + (float) ($transport_usd ?? 0);
                            $purchaseKz = $usdTotal * (float) ($exchange_rate ?? 0);
                            $total = $purchaseKz
                                + (float) ($card_purchase_fee_kz ?? 0)
                                + (float) ($card_load_fee_kz ?? 0)
                                + (float) ($bank_fees_kz ?? 0)
                                + (float) ($vat_kz ?? 0)
                                + (float) ($customs_fee ?? 0)
                                + (float) ($other_costs ?? 0);
                        @endphp

                        <div class="row mt-2">
                            <div class="col-md-4 form-group">
                                <label>Total USD</label>
                                <input type="text" class="form-control" value="{{ number_format($usdTotal, 2) }} USD" readonly>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Convertido para Kz</label>
                                <input type="text" class="form-control" value="{{ number_format($purchaseKz, 2) }} Kz" readonly>
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Custo Total Final</label>
                                <input type="text" class="form-control" value="{{ number_format($total, 2) }} Kz" readonly>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary">
                                <i class="fas fa-save"></i> {{ $editingId ? 'Atualizar Produto' : 'Guardar Produto' }}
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