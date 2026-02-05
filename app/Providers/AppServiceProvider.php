<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Transaction;
use App\Models\Account;
use App\Models\ExchangeRate;
use App\Observers\AuditObserver;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (class_exists(\App\Models\Product::class)) {
            \App\Models\Product::observe(\App\Observers\AuditObserver::class);
        }

        if (class_exists(\App\Models\Sale::class)) {
            \App\Models\Sale::observe(\App\Observers\AuditObserver::class);
        }

        if (class_exists(\App\Models\Transaction::class)) {
            \App\Models\Transaction::observe(\App\Observers\AuditObserver::class);
        }

        if (class_exists(\App\Models\Account::class)) {
            \App\Models\Account::observe(\App\Observers\AuditObserver::class);
        }

        if (class_exists(\App\Models\ExchangeRate::class)) {
            \App\Models\ExchangeRate::observe(\App\Observers\AuditObserver::class);
        }

        Gate::define('admin', function ($user) {
            return $user->isAdmin();
        });

        Gate::define('operator', function ($user) {
            return $user->isOperator();
        });
    }
}