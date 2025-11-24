<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'buyer_id' => User::factory(),
            'seller_id' => User::factory()->admin(),
            'order_number' => 'ORD-' . fake()->unique()->numberBetween(1000, 9999),
            'total_amount' => fake()->randomFloat(2, 100, 5000),
            'order_status' => fake()->randomElement(['pending', 'confirmed', 'processing', 'shipped', 'delivered']),
            'payment_status' => fake()->randomElement(['pending', 'paid', 'failed']),
            'payment_method' => fake()->randomElement(['cod', 'razorpay', 'stripe']),
        ];
    }
}

