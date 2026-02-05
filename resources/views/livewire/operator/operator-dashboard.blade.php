<div class="container-fluid">
    <h1 class="mb-4">Dashboard do Operador</h1>

    <div class="row">

        <div class="col-md-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalSales }}</h3>
                    <p>Total de Vendas</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($totalProfit, 2, ',', '.') }} €</h3>
                    <p>Lucro Total</p>
                </div>
                <div class="icon">
                    <i class="fas fa-euro-sign"></i>
                </div>
            </div>
        </div>

    </div>
</div>
