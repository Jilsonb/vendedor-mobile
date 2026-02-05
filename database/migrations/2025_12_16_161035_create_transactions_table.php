<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_create_transactions_table.php

    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('account_id')->constrained();
            // Conta afetada

            $table->enum('type', [
                'initial',     // capital inicial
                'entry',       // entrada
                'exit',        // saída
                'purchase',    // compra produto
                'sale',        // venda
                'installment', // prestação
                'adjustment'   // ajuste admin
            ]);

            $table->decimal('amount', 15, 2);

            $table->string('description')->nullable();

            $table->foreignId('created_by')->constrained('users');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};


