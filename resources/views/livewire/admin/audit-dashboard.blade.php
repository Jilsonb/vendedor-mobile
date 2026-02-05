<div>
    <div class="card mb-3">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Painel de Auditoria</h4>
            <span class="badge badge-danger">ADMIN</span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 form-group">
                    <label>Tabela</label>
                    <select class="form-control" wire:model="tableFilter">
                        <option value="">Todas</option>
                        @foreach($tables as $t)
                            <option value="{{ $t->table_name }}">{{ $t->table_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 form-group">
                    <label>Utilizador</label>
                    <select class="form-control" wire:model="userFilter">
                        <option value="">Todos</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 form-group">
                    <label>Registro ID</label>
                    <input type="number" class="form-control" wire:model.debounce.300ms="recordId">
                </div>
                <div class="col-md-2 form-group">
                    <label>De</label>
                    <input type="date" class="form-control" wire:model="dateFrom">
                </div>
                <div class="col-md-2 form-group">
                    <label>Ate</label>
                    <input type="date" class="form-control" wire:model="dateTo">
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span>Historico de alteracoes</span>
            <span class="badge badge-danger">ADMIN</span>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Tabela</th>
                        <th>Registro</th>
                        <th>Utilizador</th>
                        <th>Alteracoes (antes -> depois)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $log->table_name }}</td>
                            <td>#{{ $log->record_id }}</td>
                            <td>{{ $log->user->name ?? $log->changed_by }}</td>
                            <td>
                                @php
                                    $old = $log->old_values ?? [];
                                    $new = $log->new_values ?? [];
                                @endphp
                                @if(empty($new))
                                    <span class="text-muted">Sem detalhes</span>
                                @else
                                    <ul class="mb-0">
                                        @foreach($new as $field => $value)
                                            <li>
                                                <strong>{{ $field }}:</strong>
                                                {{ $old[$field] ?? '-' }} -> {{ $value }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Sem registos</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-2">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>