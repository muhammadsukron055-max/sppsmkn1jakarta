<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CashTransaction;

class CashTransactionSeeder extends Seeder
{
    public function run(): void
    {
        CashTransaction::factory()->count(1000)->create();
    }
}
