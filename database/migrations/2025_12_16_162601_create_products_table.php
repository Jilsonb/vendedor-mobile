<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{// database/migrations/xxxx_create_products_table.php


    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('name'); 
            // Ex: iPhone 13 Pro 256GB

            $table->string('imei')->nullable()->unique();

            // Compra
            $table->decimal('purchase_price_usd', 15, 2);
            $table->decimal('exchange_rate', 15, 2);
            $table->decimal('purchase_price_kz', 15, 2);

            // Custos adicionais
            $table->decimal('card_fee', 15, 2)->default(0); // 2.5%
            $table->decimal('customs_fee', 15, 2)->default(0); // alfândega
            $table->decimal('other_costs', 15, 2)->default(0);

            // Custo real final
            $table->decimal('total_cost', 15, 2);

            // Estado do produto
            $table->enum('status', [
                'stock',
                'delivered',
                'sold',
                'exchanged'
            ])->default('stock');

            $table->foreignId('account_id')->constrained();
            // conta usada na compra (Visa específica)

            $table->foreignId('created_by')->constrained('users');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
