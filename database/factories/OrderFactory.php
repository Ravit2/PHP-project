<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 25, 450);

        return [
            'user_id' => User::factory(),
            'order_number' => 'SE-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => fake()->numerify('+855 12 ### ###'),
            'shipping_address' => fake()->streetAddress() . ', Phnom Penh, Cambodia',
            'payment_method' => 'cash_on_delivery',
            'status' => Order::STATUS_PENDING,
            'subtotal' => $subtotal,
            'total_amount' => $subtotal,
            'notes' => null,
        ];
    }
}
