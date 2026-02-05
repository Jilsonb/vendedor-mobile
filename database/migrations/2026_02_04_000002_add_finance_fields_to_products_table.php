<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('transport_usd', 15, 2)->default(0)->after('purchase_price_usd');
            $table->decimal('card_purchase_fee_kz', 15, 2)->default(0)->after('purchase_price_kz');
            $table->decimal('card_load_fee_kz', 15, 2)->default(0)->after('card_purchase_fee_kz');
            $table->decimal('bank_fees_kz', 15, 2)->default(0)->after('card_load_fee_kz');
            $table->decimal('vat_kz', 15, 2)->default(0)->after('bank_fees_kz');
            $table->decimal('sale_price_kz', 15, 2)->nullable()->after('total_cost');
            $table->decimal('profit_kz', 15, 2)->default(0)->after('sale_price_kz');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'transport_usd',
                'card_purchase_fee_kz',
                'card_load_fee_kz',
                'bank_fees_kz',
                'vat_kz',
                'sale_price_kz',
                'profit_kz',
            ]);
        });
    }
};