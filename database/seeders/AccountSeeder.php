<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        Account::create([
            'name' => 'Caixa',
            'type' => 'cash',
            'balance' => 0,
            'created_by' => 1, // ADMIN
        ]);

        Account::create([
            'name' => 'Banco',
            'type' => 'bank',
            'balance' => 0,
            'created_by' => 1,
        ]);

        Account::create([
            'name' => 'Visa Kito',
            'type' => 'visa',
            'balance' => 0,
            'created_by' => 1,
        ]);
    }
}