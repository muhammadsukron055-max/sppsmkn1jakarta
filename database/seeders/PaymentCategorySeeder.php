<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('payment_categories')->insert([
            [
                'name' => 'SPP',
                'price' => 250000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Uang Gedung',
                'price' => 500000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Seragam',
                'price' => 300000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
