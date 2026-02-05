<div class="p-4 space-y-4">
    <h2 class="text-xl font-bold">Admin Dashboard</h2>

    <div class="grid grid-cols-3 gap-4">
        <div class="card">Capital Total: {{ $totalCapital }} Kz</div>
        <div class="card">Lucro Real: {{ $totalProfit }} Kz</div>
        <div class="card">Produtos em Dívida: {{ $productsInDebt }}</div>
    </div>

    <h3 class="text-lg font-semibold mt-4">Últimas alterações (Audit Log)</h3>
    <table class="table-auto w-full">
        <thead>
            <tr>
                <th>Tabela</th>
                <th>Registo</th>
                <th>Alterado por</th>
                <th>Antes</th>
                <th>Depois</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            @foreach($auditLogs as $log)
                <tr>
                    <td>{{ $log->table_name }}</td>
                    <td>{{ $log->record_id }}</td>
                    <td>{{ $log->changed_by }}</td>
                    <td>{{ json_encode($log->old_values) }}</td>
                    <td>{{ json_encode($log->new_values) }}</td>
                    <td>{{ $log->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
