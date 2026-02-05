<?php

namespace App\Livewire\Finance;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Account;
use App\Models\ExchangeRate;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\Sale;
use App\Models\AuditLog;
use App\Models\WorkingFund;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinanceDashboard extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $initial_amount;
    public $initial_date;
    public $initial_account_id;

    public $exchange_rate;
    public $exchange_date;

    public $working_fund_amount;
    public $working_fund_date;

    public $salesFrom;
    public $salesTo;

    public $isAdminMode = false;

    public function mount(): void
    {
        $this->isAdminMode = Auth::user()?->isAdmin() ?? false;
        $this->exchange_rate = ExchangeRate::latest('id')->value('rate');
        $this->working_fund_amount = WorkingFund::latest('id')->value('amount');
    }

    public function saveInitialCapital(): void
    {
        $this->validate([
            'initial_amount' => 'required|numeric|min:0',
            'initial_account_id' => 'required|exists:accounts,id',
            'initial_date' => 'nullable|date',
        ]);

        DB::transaction(function () {
            $account = Account::lockForUpdate()->findOrFail($this->initial_account_id);
            $account->balance = ($account->balance ?? 0) + $this->initial_amount;
            $account->save();

            Transaction::create([
                'account_id' => $this->initial_account_id,
                'type' => 'initial',
                'amount' => $this->initial_amount,
                'description' => 'Capital inicial',
                'created_by' => Auth::id(),
                'created_at' => $this->initial_date ? Carbon::parse($this->initial_date) : now(),
            ]);
        });

        session()->flash('success', 'Capital inicial registado com sucesso.');
        $this->reset(['initial_amount', 'initial_date', 'initial_account_id']);
    }

    public function saveWorkingFund(): void
    {
        $this->validate([
            'working_fund_amount' => 'required|numeric|min:0',
            'working_fund_date' => 'nullable|date',
        ]);

        WorkingFund::create([
            'amount' => $this->working_fund_amount,
            'fund_date' => $this->working_fund_date,
            'created_by' => Auth::id(),
        ]);

        session()->flash('success', 'Fundo de maneio guardado.');
        $this->reset(['working_fund_date']);
    }

    public function recalculateBalances(): void
    {
        if (!$this->isAdminMode) {
            session()->flash('error', 'Acesso negado.');
            return;
        }

        DB::transaction(function () {
            $totals = Transaction::select('account_id', DB::raw("SUM(CASE WHEN type = 'purchase' THEN -amount ELSE amount END) as total"))
                ->groupBy('account_id')
                ->pluck('total', 'account_id');

            Account::query()->each(function ($account) use ($totals) {
                $account->balance = (float) ($totals[$account->id] ?? 0);
                $account->save();
            });
        });

        session()->flash('success', 'Saldos recalculados com base nas transa??es.');
    }

    public function saveExchangeRate(): void
    {
        $this->validate([
            'exchange_rate' => 'required|numeric|min:0',
            'exchange_date' => 'nullable|date',
        ]);

        ExchangeRate::create([
            'rate' => $this->exchange_rate,
            'rate_date' => $this->exchange_date,
            'created_by' => Auth::id(),
        ]);

        session()->flash('success', 'Taxa de cambio guardada.');
        $this->reset(['exchange_date']);
    }

    public function render()
    {
        $capitalInicial = Transaction::where('type', 'initial')->sum('amount');
        $capitalDisponivel = Account::sum('balance');
        $capitalEmStock = Product::where('status', 'stock')->sum('total_cost');
        $capitalRecuperado = Transaction::whereIn('type', ['sale', 'installment'])->sum('amount');

        $workingFund = WorkingFund::latest('id')->value('amount') ?? 0;

        $lucroTotal = Sale::join('products', 'products.id', '=', 'sales.product_id')
            ->sum(DB::raw('sales.sale_price - products.total_cost'));

        $totalCompras = Transaction::where('type', 'purchase')->sum('amount');

        $stockCount = Product::where('status', 'stock')->count();
        $stockCost = $capitalEmStock;
        $stockPotential = Product::where('status', 'stock')->sum('sale_price_kz');
        $stockProfit = Product::where('status', 'stock')
            ->sum(DB::raw('sale_price_kz - total_cost'));

        $salesQuery = Sale::with(['product', 'account', 'creator']);
        if ($this->salesFrom) {
            $salesQuery->whereDate('created_at', '>=', $this->salesFrom);
        }
        if ($this->salesTo) {
            $salesQuery->whereDate('created_at', '<=', $this->salesTo);
        }
        $sales = $salesQuery->latest()->paginate(10);

        $totalSold = $salesQuery->clone()->sum('sale_price');
        $totalProfit = $salesQuery->clone()
            ->join('products', 'products.id', '=', 'sales.product_id')
            ->sum(DB::raw('sales.sale_price - products.total_cost'));

        $auditLogs = AuditLog::whereIn('table_name', ['transactions', 'exchange_rates'])
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        $recentRates = ExchangeRate::latest()->take(5)->get();
        $recentTransactions = Transaction::latest()->take(5)->get();

        return view('livewire.finance.finance-dashboard', [
            'accounts' => Account::where('active', true)->orderBy('name')->get(),
            'capitalInicial' => $capitalInicial,
            'capitalDisponivel' => $capitalDisponivel,
            'capitalEmStock' => $capitalEmStock,
            'capitalRecuperado' => $capitalRecuperado,
            'lucroTotal' => $lucroTotal,
            'workingFund' => $workingFund,
            'totalCompras' => $totalCompras,
            'stockCount' => $stockCount,
            'stockCost' => $stockCost,
            'stockPotential' => $stockPotential,
            'stockProfit' => $stockProfit,
            'sales' => $sales,
            'totalSold' => $totalSold,
            'totalProfit' => $totalProfit,
            'auditLogs' => $auditLogs,
            'recentRates' => $recentRates,
            'recentTransactions' => $recentTransactions,
            'isAdminMode' => $this->isAdminMode,
        ])->layout($this->isAdminMode ? 'layouts.admin' : 'layouts.operator');
    }
}
