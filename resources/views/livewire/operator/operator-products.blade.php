<div class="container-fluid">
    <h1 class="mb-4">Produtos</h1>

    <table class="table table-striped">
        <thead>
        <tr>
            <th>Nome</th>
            <th>Preço Venda</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ number_format($product->sale_price, 2, ',', '.') }} €</td>
                <td>{{ ucfirst($product->status) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
