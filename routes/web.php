<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Livewire\Products\ManageProducts;
use App\Livewire\Sales\ManageSales;
use App\Livewire\Installments\ManageInstallments;
use App\Livewire\Exchanges\ManageExchanges;
use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Admin\AuditDashboard;
use App\Livewire\Admin\ProductRequests;
use App\Livewire\Operator\OperatorDashboard;
use App\Livewire\Operator\OperatorSales;
use App\Livewire\Operator\OperatorProducts;
use App\Livewire\Operator\CreateSale;
use App\Livewire\Accounts\ManageAccounts;
use App\Livewire\Finance\FinanceDashboard;
use App\Livewire\Public\PublicCatalog;

Route::get('/', PublicCatalog::class)->name('public.catalog');

Route::get('/auth/facebook', [SocialAuthController::class, 'redirect'])->name('auth.facebook.redirect');
Route::get('/auth/facebook/callback', [SocialAuthController::class, 'callback'])->name('auth.facebook.callback');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| ROTAS AUTENTICADAS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | OPERADOR
    |--------------------------------------------------------------------------
    */
    Route::middleware(['can:operator', 'redirect.admin'])->group(function () {
        Route::get('/produtos', ManageProducts::class)->name('products');
        Route::get('/vendas', ManageSales::class)->name('sales');
        Route::get('/prestacoes', ManageInstallments::class)->name('installments');
        Route::get('/trocas', ManageExchanges::class)->name('exchanges');
        Route::get('/contas', ManageAccounts::class)->name('accounts');
        Route::get('/financeiro', FinanceDashboard::class)->name('finance');

        Route::get('/operator/dashboard', OperatorDashboard::class)
            ->name('operator.dashboard');

        Route::get('/operator/sales', OperatorSales::class)
            ->name('operator.sales');

        Route::get('/operator/products', OperatorProducts::class)
            ->name('operator.products');

        Route::get('/operator/sales/create', CreateSale::class)
            ->name('operator.sales.create');
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::middleware('can:admin')->group(function () {
        Route::get('/admin/dashboard', AdminDashboard::class)
            ->name('admin.dashboard');

        Route::get('/admin/produtos', ManageProducts::class)->name('admin.products');
        Route::get('/admin/vendas', ManageSales::class)->name('admin.sales');
        Route::get('/admin/contas', ManageAccounts::class)->name('admin.accounts');
        Route::get('/admin/financeiro', FinanceDashboard::class)->name('admin.finance');
        Route::get('/admin/auditoria', AuditDashboard::class)->name('admin.audit');
        Route::get('/admin/usuarios', \App\Livewire\Admin\ManageUsers::class)->name('admin.users');
        Route::get('/admin/pedidos', ProductRequests::class)->name('admin.requests');
    });

});