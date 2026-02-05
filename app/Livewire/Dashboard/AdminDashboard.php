<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Account;
use App\Models\AuditLog;

class AdminDashboard extends Component
{
    public function render()
    {
        $totalCapital = Account::sum('balance');
        $totalProfit = Sale::sum('paid_amount') - Product::sum('total_cost');
        $productsInDebt = Sale::where('remaining_amount','>',0)->count();
        $auditLogs = AuditLog::latest()->take(20)->get();

        return view('livewire.dashboard.admin-dashboard', compact(
            'totalCapital','totalProfit','productsInDebt','auditLogs'
        ));
    }
}
