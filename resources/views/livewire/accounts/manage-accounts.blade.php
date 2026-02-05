<div>
    @if($isAdminMode)
        <div class="alert alert-warning">
            <strong>Modo Administrador ativo:</strong> alterações não possuem limite de 60 minutos.
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Contas / Cartoes</h4>
                @if($isAdminMode)
                    <span class="badge badge-danger">ADMIN</span>
                @endif
            </div>
        </div>
        <div class="card-body">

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

            <div class="row">
                <div class="col-md-8">
                    <form wire:submit.prevent="{{ $editingId ? 'update' : 'save' }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Nome *</label>
                                <input type="text" class="form-control" wire:model.defer="name">
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-3 form-group">
                                <label>Tipo *</label>
                                <select class="form-control" wire:model.defer="type">
                                    <option value="cash">Dinheiro</option>
                                    <option value="bank">Banco</option>
                                    <option value="visa">Cartao</option>
                                </select>
                                @error('type') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-2 form-group">
                                <label>Moeda *</label>
                                <input type="text" class="form-control" wire:model.defer="currency" placeholder="KZ">
                                @error('currency') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-2 form-group">
                                <label>Saldo</label>
                                <input type="number" step="0.01" class="form-control" wire:model.defer="balance">
                                @error('balance') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-1 form-group">
                                <label>Ativa</label>
                                <div class="custom-control custom-checkbox mt-2">
                                    <input type="checkbox" class="custom-control-input" id="accountActive" wire:model.defer="active">
                                    <label class="custom-control-label" for="accountActive"></label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                {{ $editingId ? 'Atualizar Conta' : 'Guardar Conta' }}
                            </button>
                            @if($editingId)
                                <button type="button" class="btn btn-outline-secondary" wire:click="cancelEdit">
                                    Cancelar
                                </button>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="col-md-4">
                    <div class="card border">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <span>Historico de alteracoes</span>
                                @if($isAdminMode)
                                    <span class="badge badge-danger">ADMIN</span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body" style="max-height: 320px; overflow:auto;">
                            @forelse($auditLogs as $log)
                                <div class="border-bottom pb-2 mb-2">
                                    <div><strong>Conta ID:</strong> {{ $log->record_id }}</div>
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
            </div>

            <div class="row align-items-end">
                <div class="col-md-4 form-group">
                    <label>Pesquisar</label>
                    <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="Nome, tipo ou moeda">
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
                        <th>Nome</th>
                        <th>Tipo</th>
                        <th>Moeda</th>
                        <th>Saldo</th>
                        <th>Estado</th>
                        <th>Vendas</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $account)
                        <tr>
                            <td>{{ $account->name }}</td>
                            <td>{{ ucfirst($account->type) }}</td>
                            <td>{{ $account->currency }}</td>
                            <td>{{ number_format($account->balance, 2) }}</td>
                            <td>
                                <span class="badge {{ $account->active ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $account->active ? 'Ativa' : 'Inativa' }}
                                </span>
                            </td>
                            <td>{{ $account->sales_count }}</td>
                            <td class="text-right">
                                <button class="btn btn-sm btn-outline-primary" wire:click="edit({{ $account->id }})">
                                    Editar
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" wire:click="toggleActive({{ $account->id }})">
                                    {{ $account->active ? 'Desativar' : 'Ativar' }}
                                </button>
                                <button class="btn btn-sm btn-outline-danger" wire:click="delete({{ $account->id }})" @if($account->sales_count > 0) disabled @endif>
                                    Remover
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Sem contas registadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-2">
                {{ $accounts->links() }}
            </div>
        </div>
    </div>
</div>