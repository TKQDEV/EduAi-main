<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->randomElement([299000, 499000, 699000, 999000]);

        return [
            'user_id' => User::factory(),
            'subtotal' => $subtotal,
            'discount' => 0,
            'total' => $subtotal,
            'payment_method' => 'vnpay',
            'status' => Order::STATUS_PENDING,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn () => [
            'status' => Order::STATUS_PAID,
            'transaction_no' => (string) fake()->numberBetween(10000000, 99999999),
            'bank_code' => 'NCB',
            'paid_at' => now(),
        ]);
    }
}
