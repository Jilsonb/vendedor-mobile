<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('operator_profit_percent', 5, 2)
                ->default(0)
                ->after('profit_kz');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->decimal('operator_profit_percent', 5, 2)
                ->default(0)
                ->after('customer_name');
            $table->decimal('operator_profit_kz', 15, 2)
                ->default(0)
                ->after('operator_profit_percent');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['operator_profit_percent', 'operator_profit_kz']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['operator_profit_percent']);
        });
    }
};
