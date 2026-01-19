<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use App\Models\ShippingMethod;
use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_number' => 'ORD-' . $this->faker->unique()->numberBetween(1000, 9999),
            'status' => $this->faker->randomElement(['pending', 'processing', 'shipped', 'delivered', 'cancelled']),
            'subtotal' => $this->faker->randomFloat(2, 50, 500),
            'shipping_amount' => $this->faker->randomFloat(2, 5, 25),
            'tax_amount' => $this->faker->randomFloat(2, 0, 50),
            'discount_amount' => $this->faker->randomFloat(2, 0, 100),
            'total_amount' => function (array $attributes) {
                return $attributes['subtotal'] + $attributes['shipping_amount'] + $attributes['tax_amount'] - $attributes['discount_amount'];
            },
            'payment_method' => $this->faker->randomElement(['cash', 'bank_transfer', 'credit_card']),
            'payment_status' => $this->faker->randomElement(['pending', 'paid', 'failed', 'refunded']),
            'shipping_method_id' => null,
            'coupon_id' => null,
            'shipping_address' => [
                'name' => $this->faker->name,
                'address' => $this->faker->address,
                'city' => $this->faker->city,
                'phone' => $this->faker->phoneNumber
            ],
            'billing_address' => [
                'name' => $this->faker->name,
                'address' => $this->faker->address,
                'city' => $this->faker->city,
                'phone' => $this->faker->phoneNumber
            ],
            'notes' => $this->faker->optional()->sentence,
            'shipped_at' => $this->faker->optional()->dateTimeBetween('-1 month', 'now'),
            'delivered_at' => $this->faker->optional()->dateTimeBetween('-1 month', 'now'),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'payment_status' => 'pending'
        ]);
    }

    public function processing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'processing',
            'payment_status' => 'paid'
        ]);
    }

    public function shipped(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'shipped',
            'payment_status' => 'paid',
            'shipped_at' => now()
        ]);
    }

    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'delivered',
            'payment_status' => 'paid',
            'shipped_at' => now()->subDays(2),
            'delivered_at' => now()
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled'
        ]);
    }

    public function withShipping(): static
    {
        return $this->state(fn (array $attributes) => [
            'shipping_method_id' => ShippingMethod::factory()
        ]);
    }

    public function withCoupon(): static
    {
        return $this->state(fn (array $attributes) => [
            'coupon_id' => Coupon::factory()
        ]);
    }
}