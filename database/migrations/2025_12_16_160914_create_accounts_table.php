<?php
// database/migrations/xxxx_create_accounts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();

            $table->string('name'); 
            // Ex: Caixa Principal, Visa Kito, Banco BAI

            $table->enum('type', ['cash', 'bank', 'visa']);
            $table->string('currency')->default('KZ');

            $table->decimal('balance', 15, 2)->default(0);

            $table->boolean('active')->default(true);

            $table->foreignId('created_by')->constrained('users');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
