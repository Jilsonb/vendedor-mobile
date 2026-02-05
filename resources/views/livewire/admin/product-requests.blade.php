<div>
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h3>Pedidos de Produtos</h3>
        <select class="form-control" style="max-width: 220px;" wire:model="statusFilter">
            <option value="all">Todos</option>
            <option value="new">Novos</option>
            <option value="contacted">Contactado</option>
            <option value="closed">Fechado</option>
        </select>
    </div>

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Cliente</th>
                        <th>Contacto</th>
                        <th>Mensagem</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th>A??es</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                        <tr>
                            <td>{{ $req->product->name ?? '-' }}</td>
                            <td>{{ $req->user->name ?? $req->name ?? '-' }}</td>
                            <td>
                                {{ $req->email ?? '-' }}<br>
                                {{ $req->phone ?? '-' }}
                            </td>
                            <td>{{ $req->message ?? '-' }}</td>
                            <td>
                                <select class="form-control" wire:change="updateStatus({{ $req->id }}, $event.target.value)">
                                    <option value="new" @if($req->status === 'new') selected @endif>Novo</option>
                                    <option value="contacted" @if($req->status === 'contacted') selected @endif>Contactado</option>
                                    <option value="closed" @if($req->status === 'closed') selected @endif>Fechado</option>
                                </select>
                            </td>
                            <td>{{ $req->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <button class="btn btn-sm btn-success" wire:click="approve({{ $req->id }})">Aprovar</button>
                                <button class="btn btn-sm btn-outline-danger" wire:click="reject({{ $req->id }})">Fechar</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Sem pedidos</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
