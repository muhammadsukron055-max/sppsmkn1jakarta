<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\CashTransaction;
use App\Models\Student;
use App\Models\User;
use App\Models\PaymentCategory;

class CashTransactionFactory extends Factory
{
    protected $model = CashTransaction::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::inRandomOrder()->value('id'),
            'payment_category_id' => PaymentCategory::inRandomOrder()->value('id'), // ✅ BENAR
            'amount' => fake()->numberBetween(100000, 500000),
            'date_paid' => fake()->date(),
            'transaction_note' => fake()->sentence(),
            'payment_proof' => null, // ✅ optional
            'created_by' => User::inRandomOrder()->value('id'),
        ];
    }
}
