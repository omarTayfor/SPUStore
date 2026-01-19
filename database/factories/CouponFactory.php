<?php

namespace Database\Factories;

use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->unique()->lexify('????-####')),
            'type' => $this->faker->randomElement(['fixed', 'percentage']),
            'value' => $this->faker->randomFloat(2, 5, 100),
            'minimum_amount' => $this->faker->randomFloat(2, 0, 200),
            'usage_limit' => $this->faker->optional()->numberBetween(1, 1000),
            'used_count' => 0,
            'starts_at' => Carbon::now()->subDays($this->faker->numberBetween(0, 30)),
            'expires_at' => Carbon::now()->addDays($this->faker->numberBetween(1, 90)),
            'is_active' => $this->faker->boolean(80), // 80% chance of being active
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'starts_at' => Carbon::now()->subMonth(),
            'expires_at' => Carbon::now()->subDay()
        ]);
    }

    public function notStarted(): static
    {
        return $this->state(fn (array $attributes) => [
            'starts_at' => Carbon::now()->addDay(),
            'expires_at' => Carbon::now()->addMonth()
        ]);
    }

    public function fixed(float $amount = 10.00): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'fixed',
            'value' => $amount
        ]);
    }

    public function percentage(float $percent = 15.00): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'percentage',
            'value' => $percent
        ]);
    }

    public function limitedUse(int $limit = 10): static
    {
        return $this->state(fn (array $attributes) => [
            'usage_limit' => $limit
        ]);
    }

    public function unlimitedUse(): static
    {
        return $this->state(fn (array $attributes) => [
            'usage_limit' => null
        ]);
    }

    public function withMinimumAmount(float $amount): static
    {
        return $this->state(fn (array $attributes) => [
            'minimum_amount' => $amount
        ]);
    }

    public function used(int $count = 1): static
    {
        return $this->state(fn (array $attributes) => [
            'used_count' => $count
        ]);
    }
}