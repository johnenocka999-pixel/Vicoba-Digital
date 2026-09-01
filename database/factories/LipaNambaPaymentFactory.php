<?php

namespace Database\Factories;

use App\Models\LipaNambaPayment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LipaNambaPaymentFactory extends Factory
{
    protected $model = LipaNambaPayment::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'amount' => fake()->randomFloat(2, 1000, 500000),
            'reference' => fake()->optional()->bothify('TXN-####-????'),
            'phone' => fake()->optional()->phoneNumber(),
            'notes' => fake()->optional()->sentence(),
            'paid_at' => fake()->dateTimeBetween('-6 months'),
        ];
    }
}
