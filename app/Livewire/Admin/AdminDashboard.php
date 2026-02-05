<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Account;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Transaction;
use App\Models\WorkingFund;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboard extends Component
{
    public $dateFrom;
    public $dateTo;

    public function mount(): void
    {
        $this->dateFrom = Carbon::now()->subDays(30)->format('Y-m-d');
        $this->dateTo = Carbon::now()->format('Y-m-d');
    }

    public function render()
    {
        $capitalInicial = Transaction::where('type', 'initial')->sum('amount');
        $activeAccountsQuery = Account::where('active', true);
        $capitalDisponivel = $activeAccountsQuery->sum('balance');
        $activeAccountsCount = $activeAccountsQuery->count();
        $inactiveAccountsWithBalance = Account::where('active', false)
            ->where('balance', '>', 0)
            ->get(['id', 'balance']);
        $inactiveAccountsWithBalanceCount = $inactiveAccountsWithBalance->count();
        $inactiveAccountsWithBalanceTotal = $inactiveAccountsWithBalance->sum('balance');
        $capitalEmStock = Product::where('status', 'stock')->sum('total_cost');
        $capitalRecuperadoVendas = Transaction::where('type', 'sale')
            ->whereHas('account', function ($q) {
                $q->where('active', true);
            })
            ->sum('amount');
        $capitalRecuperadoPrestacoes = Transaction::where('type', 'installment')
            ->whereHas('account', function ($q) {
                $q->where('active', true);
            })
            ->sum('amount');
        $capitalRecuperado = $capitalRecuperadoVendas + $capitalRecuperadoPrestacoes;
        $fundoManeio = WorkingFund::latest('id')->value('amount') ?? 0;
        $lucroTotal = Sale::join('products', 'products.id', '=', 'sales.product_id')
            ->sum(DB::raw('sales.sale_price - products.total_cost'));
        $lucroLiquido = $lucroTotal - $capitalInicial - $fundoManeio;

        $totalProducts = Product::count();
        $productsOnInstallment = Sale::where('type', 'installment')
            ->where('remaining_amount', '>', 0)
            ->count();

        $salesPeriodQuery = Sale::query();
        if ($this->dateFrom) {
            $salesPeriodQuery->whereDate('sales.created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $salesPeriodQuery->whereDate('sales.created_at', '<=', $this->dateTo);
        }

        $salesCountPeriod = (clone $salesPeriodQuery)->count();
        $lucroPeriod = (clone $salesPeriodQuery)
            ->join('products', 'products.id', '=', 'sales.product_id')
            ->sum(DB::raw('sales.sale_price - products.total_cost'));

        $transactionsPeriodQuery = Transaction::whereIn('type', ['sale', 'installment'])
            ->whereHas('account', function ($q) {
                $q->where('active', true);
            });
        if ($this->dateFrom) {
            $transactionsPeriodQuery->whereDate('transactions.created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $transactionsPeriodQuery->whereDate('transactions.created_at', '<=', $this->dateTo);
        }

        $capitalRecuperadoPeriod = (clone $transactionsPeriodQuery)->sum('amount');
        $capitalRecuperadoVendasPeriod = (clone $transactionsPeriodQuery)
            ->where('type', 'sale')
            ->sum('amount');
        $capitalRecuperadoPrestacoesPeriod = (clone $transactionsPeriodQuery)
            ->where('type', 'installment')
            ->sum('amount');

        $topProfitProducts = Sale::select(
                'products.id',
                'products.name',
                DB::raw('SUM(sales.sale_price - products.total_cost) as total_profit'),
                DB::raw('COUNT(sales.id) as total_sales')
            )
            ->join('products', 'products.id', '=', 'sales.product_id')
            ->when($this->dateFrom, function ($q) {
                $q->whereDate('sales.created_at', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($q) {
                $q->whereDate('sales.created_at', '<=', $this->dateTo);
            })
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_profit')
            ->limit(5)
            ->get();

        $topSoldProducts = Sale::select(
                'products.id',
                'products.name',
                DB::raw('COUNT(sales.id) as total_sales')
            )
            ->join('products', 'products.id', '=', 'sales.product_id')
            ->when($this->dateFrom, function ($q) {
                $q->whereDate('sales.created_at', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($q) {
                $q->whereDate('sales.created_at', '<=', $this->dateTo);
            })
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sales')
            ->limit(5)
            ->get();

        $userProfits = Sale::select(
                'users.id',
                'users.name',
                DB::raw('SUM(sales.operator_profit_kz) as total_profit')
            )
            ->join('users', 'users.id', '=', 'sales.created_by')
            ->when($this->dateFrom, function ($q) {
                $q->whereDate('sales.created_at', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($q) {
                $q->whereDate('sales.created_at', '<=', $this->dateTo);
            })
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_profit')
            ->get();

        $start = Carbon::now()->startOfMonth()->subMonths(11);
        $monthlyLabels = [];
        $monthlyValues = [];
        for ($i = 0; $i < 12; $i++) {
            $label = $start->format('Y-m');
            $monthlyLabels[] = $start->format('m/Y');
            $monthlyValues[] = Transaction::whereIn('type', ['sale', 'installment'])
                ->whereHas('account', function ($q) {
                    $q->where('active', true);
                })
                ->whereYear('created_at', $start->year)
                ->whereMonth('created_at', $start->month)
                ->sum('amount');
            $start->addMonth();
        }

        return view('livewire.admin.admin-dashboard', [
            'capitalInicial' => $capitalInicial,
            'capitalDisponivel' => $capitalDisponivel,
            'capitalEmStock' => $capitalEmStock,
            'capitalRecuperado' => $capitalRecuperado,
            'capitalRecuperadoVendas' => $capitalRecuperadoVendas,
            'capitalRecuperadoPrestacoes' => $capitalRecuperadoPrestacoes,
            'lucroTotal' => $lucroTotal,
            'fundoManeio' => $fundoManeio,
            'lucroLiquido' => $lucroLiquido,
            'activeAccountsCount' => $activeAccountsCount,
            'inactiveAccountsWithBalanceCount' => $inactiveAccountsWithBalanceCount,
            'inactiveAccountsWithBalanceTotal' => $inactiveAccountsWithBalanceTotal,
            'totalProducts' => $totalProducts,
            'productsOnInstallment' => $productsOnInstallment,
            'salesCountPeriod' => $salesCountPeriod,
            'capitalRecuperadoPeriod' => $capitalRecuperadoPeriod,
            'capitalRecuperadoVendasPeriod' => $capitalRecuperadoVendasPeriod,
            'capitalRecuperadoPrestacoesPeriod' => $capitalRecuperadoPrestacoesPeriod,
            'lucroPeriod' => $lucroPeriod,
            'topProfitProducts' => $topProfitProducts,
            'topSoldProducts' => $topSoldProducts,
            'userProfits' => $userProfits,
            'monthlyLabels' => $monthlyLabels,
            'monthlyValues' => $monthlyValues,
        ])->layout('layouts.admin');
    }
}
