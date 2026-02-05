<div>
    @if($isAdminMode)
        <div class="alert alert-warning">
            <strong>Modo Administrador ativo:</strong> alterações não possuem limite de 60 minutos.
        </div>
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span>Capital Inicial</span>
                    @if($isAdminMode)
                        <span class="badge badge-danger">ADMIN</span>
                    @endif
                </div>
                <div class="card-body">
                    @if (session()->has('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form wire:submit.prevent="saveInitialCapital">
                        <div class="form-group">
                            <label>Valor (KZ)</label>
                            <input type="number" step="0.01" class="form-control" wire:model.defer="initial_amount">
                            @error('initial_amount') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Data</label>
                            <input type="date" class="form-control" wire:model.defer="initial_date">
                        </div>
                        <div class="form-group">
                            <label>Conta</label>
                            <select class="form-control" wire:model.defer="initial_account_id">
                                <option value="">-- Selecione --</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                                @endforeach
                            </select>
                            @error('initial_account_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <button class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span>Taxa de Cambio</span>
                    @if($isAdminMode)
                        <span class="badge badge-danger">ADMIN</span>
                    @endif
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="saveExchangeRate">
                        <div class="form-group">
                            <label>Taxa (KZ por 1 USD)</label>
                            <input type="number" step="0.01" class="form-control" wire:model.defer="exchange_rate">
                            @error('exchange_rate') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Data</label>
                            <input type="date" class="form-control" wire:model.defer="exchange_date">
                        </div>
                        <button class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<div class="row">
    @if($isAdminMode)
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span>Fundo de Maneio</span>
                    <span class="badge badge-danger">ADMIN</span>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="saveWorkingFund">
                        <div class="form-group">
                            <label>Valor (KZ)</label>
                            <input type="number" step="0.01" class="form-control" wire:model.defer="working_fund_amount">
                            @error('working_fund_amount') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Data</label>
                            <input type="date" class="form-control" wire:model.defer="working_fund_date">
                        </div>
                        <button class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card p-3">Capital inicial: {{ number_format($capitalInicial, 2) }} Kz</div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">Capital disponivel: {{ number_format($capitalDisponivel, 2) }} Kz</div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">Capital em stock: {{ number_format($capitalEmStock, 2) }} Kz</div>
    </div>
    <div class="col-md-4 mt-3">
        <div class="card p-3">Capital recuperado: {{ number_format($capitalRecuperado, 2) }} Kz</div>
    </div>
    <div class="col-md-4 mt-3">
        <div class="card p-3">Fundo de maneio: {{ number_format($workingFund, 2) }} Kz</div>
    </div>
    <div class="col-md-4 mt-3">
        <div class="card p-3">Lucro total: {{ number_format($lucroTotal, 2) }} Kz</div>
    </div>
    <div class="col-md-4 mt-3">
        <div class="card p-3">Total compras: {{ number_format($totalCompras, 2) }} Kz</div>
    </div>
</div>

<div class="card mt-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span>Relatorio de Stock</span>
            @if($isAdminMode)
                <span class="badge badge-danger">ADMIN</span>
            @endif
        </div>
        <div class="card-body">
            <div>Produtos em stock: {{ $stockCount }}</div>
            <div>Custo total investido: {{ number_format($stockCost, 2) }} Kz</div>
            <div>Valor potencial de venda: {{ number_format($stockPotential, 2) }} Kz</div>
            <div>Lucro potencial: {{ number_format($stockProfit, 2) }} Kz</div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span>Relatorio de Vendas</span>
            @if($isAdminMode)
                <span class="badge badge-danger">ADMIN</span>
            @endif
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 form-group">
                    <label>De</label>
                    <input type="date" class="form-control" wire:model.debounce.400ms="salesFrom">
                </div>
                <div class="col-md-3 form-group">
                    <label>Ate</label>
                    <input type="date" class="form-control" wire:model.debounce.400ms="salesTo">
                </div>
                <div class="col-md-3 form-group">
                    <label>Total vendido</label>
                    <input type="text" class="form-control" value="{{ number_format($totalSold, 2) }} Kz" readonly>
                </div>
                <div class="col-md-3 form-group">
                    <label>Lucro periodo</label>
                    <input type="text" class="form-control" value="{{ number_format($totalProfit, 2) }} Kz" readonly>
                </div>
            </div>

            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Conta</th>
                        <th>Preco</th>
                        <th>Lucro</th>
                        <th>Operador</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td>{{ $sale->product->name ?? '-' }}</td>
                            <td>{{ $sale->account->name ?? '-' }}</td>
                            <td>{{ number_format($sale->sale_price, 2) }} Kz</td>
                            <td>{{ number_format(($sale->sale_price - ($sale->product->total_cost ?? 0)), 2) }} Kz</td>
                            <td>{{ $sale->creator->name ?? '-' }}</td>
                            <td>{{ $sale->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Sem vendas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-2">{{ $sales->links() }}</div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span>Historico de alteracoes</span>
                    @if($isAdminMode)
                        <span class="badge badge-danger">ADMIN</span>
                    @endif
                </div>
                <div class="card-body" style="max-height: 320px; overflow:auto;">
                    @forelse($auditLogs as $log)
                        <div class="border-bottom pb-2 mb-2">
                            <div><strong>Tabela:</strong> {{ $log->table_name }}</div>
                            <div><strong>Registro ID:</strong> {{ $log->record_id }}</div>
                            <div><strong>Alterado por:</strong> {{ $log->user->name ?? $log->changed_by }}</div>
                            <div><small class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</small></div>
                            @php
                                $old = $log->old_values ?? [];
                                $new = $log->new_values ?? [];
                            @endphp
                            @if(!empty($new))
                                <ul class="mb-0">
                                    @foreach($new as $field => $value)
                                        <li>
                                            <strong>{{ $field }}:</strong>
                                            {{ $old[$field] ?? '-' }} -> {{ $value }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @empty
                        <div class="text-muted">Sem alteracoes recentes.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span>Registos recentes</span>
                    @if($isAdminMode)
                        <span class="badge badge-danger">ADMIN</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Ultimas taxas de cambio</strong>
                        <ul class="mt-2">
                            @forelse($recentRates as $rate)
                                <li>{{ number_format($rate->rate, 2) }} Kz ({{ $rate->created_at->format('d/m/Y') }})</li>
                            @empty
                                <li class="text-muted">Sem registos</li>
                            @endforelse
                        </ul>
                    </div>
                    <div>
                        <strong>Ultimas transacoes</strong>
                        <ul class="mt-2">
                            @forelse($recentTransactions as $tx)
                                <li>{{ $tx->type }} - {{ number_format($tx->amount, 2) }} Kz ({{ $tx->created_at->format('d/m/Y') }})</li>
                            @empty
                                <li class="text-muted">Sem registos</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>