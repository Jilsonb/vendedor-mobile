<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exchanges', function (Blueprint $table) {
            $table->id();

            $table->foreignId('old_product_id')->constrained('products');
            $table->foreignId('new_product_id')->constrained('products');

            $table->decimal('difference_amount', 15, 2)->default(0);
            // positivo ou negativo

            $table->foreignId('account_id')->nullable()->constrained();
            // se houver diferença em dinheiro

            $table->foreignId('created_by')->constrained('users');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exchanges');
    }
};
