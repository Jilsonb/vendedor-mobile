<div class="container-fluid">
    <h1 class="mb-4">Dashboard Admin</h1>

    @if($inactiveAccountsWithBalanceCount > 0)
        <div class="alert alert-warning">
            Existem {{ $inactiveAccountsWithBalanceCount }} contas inativas com saldo.
            Total em contas inativas: {{ number_format($inactiveAccountsWithBalanceTotal, 2) }} Kz
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-header">
            <strong>Filtro por periodo</strong>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 form-group">
                    <label>De</label>
                    <input type="date" class="form-control" wire:model.debounce.400ms="dateFrom">
                </div>
                <div class="col-md-3 form-group">
                    <label>Ate</label>
                    <input type="date" class="form-control" wire:model.debounce.400ms="dateTo">
                </div>
                <div class="col-md-3 form-group">
                    <label>Vendas no periodo</label>
                    <input type="text" class="form-control" value="{{ $salesCountPeriod }}" readonly>
                </div>
                <div class="col-md-3 form-group">
                    <label>Capital recuperado (periodo)</label>
                    <input type="text" class="form-control" value="{{ number_format($capitalRecuperadoPeriod, 2) }} Kz" readonly>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 form-group">
                    <label>Lucro no periodo</label>
                    <input type="text" class="form-control" value="{{ number_format($lucroPeriod, 2) }} Kz" readonly>
                </div>
                <div class="col-md-3 form-group">
                    <label>Contas ativas consideradas</label>
                    <input type="text" class="form-control" value="{{ $activeAccountsCount }}" readonly>
                </div>
                <div class="col-md-3 form-group">
                    <label>Recuperado (vendas no periodo)</label>
                    <input type="text" class="form-control" value="{{ number_format($capitalRecuperadoVendasPeriod, 2) }} Kz" readonly>
                </div>
                <div class="col-md-3 form-group">
                    <label>Recuperado (prestações no periodo)</label>
                    <input type="text" class="form-control" value="{{ number_format($capitalRecuperadoPrestacoesPeriod, 2) }} Kz" readonly>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ number_format($capitalInicial, 2) }} Kz</h3>
                    <p>Capital Inicial</p>
                </div>
                <div class="icon"><i class="fas fa-wallet"></i></div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($capitalDisponivel, 2) }} Kz</h3>
                    <p>Capital Disponivel</p>
                </div>
                <div class="icon"><i class="fas fa-coins"></i></div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ number_format($capitalEmStock, 2) }} Kz</h3>
                    <p>Capital em Stock</p>
                </div>
                <div class="icon"><i class="fas fa-boxes"></i></div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ number_format($capitalRecuperado, 2) }} Kz</h3>
                    <p>Capital Recuperado</p>
                </div>
                <div class="icon"><i class="fas fa-hand-holding-usd"></i></div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ number_format($lucroTotal, 2) }} Kz</h3>
                    <p>Lucro Total</p>
                </div>
                <div class="icon"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-light">
                <div class="inner">
                    <h3>{{ number_format($fundoManeio, 2) }} Kz</h3>
                    <p>Fundo de Maneio</p>
                </div>
                <div class="icon"><i class="fas fa-piggy-bank"></i></div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($lucroLiquido, 2) }} Kz</h3>
                    <p>Lucro Liquido</p>
                </div>
                <div class="icon"><i class="fas fa-balance-scale"></i></div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $productsOnInstallment }}</h3>
                    <p>Vendas em Prestacao</p>
                </div>
                <div class="icon"><i class="fas fa-hand-holding-usd"></i></div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="small-box bg-teal">
                <div class="inner">
                    <h3>{{ number_format($capitalRecuperadoVendas, 2) }} Kz</h3>
                    <p>Recuperado em Vendas</p>
                </div>
                <div class="icon"><i class="fas fa-receipt"></i></div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-indigo">
                <div class="inner">
                    <h3>{{ number_format($capitalRecuperadoPrestacoes, 2) }} Kz</h3>
                    <p>Recuperado em Prestacoes</p>
                </div>
                <div class="icon"><i class="fas fa-calendar-check"></i></div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalProducts }}</h3>
                    <p>Produtos</p>
                </div>
                <div class="icon"><i class="fas fa-box"></i></div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Grafico mensal de capital recuperado</h3>
        </div>
        <div class="card-body">
            <canvas id="capitalChart" height="100"></canvas>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Top produtos com maior lucro</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Lucro (Kz)</th>
                                <th>Vendas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProfitProducts as $p)
                                <tr>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ number_format($p->total_profit, 2) }}</td>
                                    <td>{{ $p->total_sales }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Sem dados</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Top produtos mais vendidos</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Vendas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topSoldProducts as $p)
                                <tr>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->total_sales }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Sem dados</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Lucro do Operador</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>Vendedor</th>
                        <th>Lucro (Kz)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($userProfits as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ number_format($user->total_profit, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function () {
        function renderCapitalChart() {
            const el = document.getElementById('capitalChart');
            if (!el) return;

            const labels = @json($monthlyLabels);
            const data = @json($monthlyValues);

            if (el._chart) {
                el._chart.destroy();
            }

            el._chart = new Chart(el.getContext('2d'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Capital recuperado (Kz)',
                        data,
                        backgroundColor: '#17a2b8'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', renderCapitalChart);
        if (window.Livewire) {
            window.Livewire.hook('message.processed', renderCapitalChart);
        }
    })();
</script>
