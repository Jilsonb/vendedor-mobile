<div>
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h3>Utilizadores</h3>
        <input type="text" class="form-control" style="max-width: 260px;" placeholder="Pesquisar" wire:model.debounce.400ms="search">
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Função</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <select class="form-control" wire:change="updateRole({{ $user->id }}, $event.target.value)">
                                    <option value="admin" @if($user->role === 'admin') selected @endif>Admin</option>
                                    <option value="operator" @if($user->role === 'operator') selected @endif>Operador</option>
                                    <option value="client" @if($user->role === 'client') selected @endif>Cliente</option>
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
