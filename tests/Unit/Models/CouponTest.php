<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CouponTest extends TestCase
{
    use RefreshDatabase;

    public function test_coupon_is_valid_when_active_and_not_expired()
    {
        $coupon = Coupon::factory()->create([
            'is_active' => true,
            'starts_at' => Carbon::now()->subDay(),
            'expires_at' => Carbon::now()->addDay(),
            'usage_limit' => 10,
            'used_count' => 5
        ]);

        $this->assertTrue($coupon->isValid());
    }

    public function test_coupon_is_invalid_when_inactive()
    {
        $coupon = Coupon::factory()->create([
            'is_active' => false,
            'starts_at' => Carbon::now()->subDay(),
            'expires_at' => Carbon::now()->addDay()
        ]);

        $this->assertFalse($coupon->isValid());
    }

    public function test_coupon_is_invalid_when_expired()
    {
        $coupon = Coupon::factory()->create([
            'is_active' => true,
            'starts_at' => Carbon::now()->subWeek(),
            'expires_at' => Carbon::now()->subDay()
        ]);

        $this->assertFalse($coupon->isValid());
    }

    public function test_coupon_is_invalid_when_not_started()
    {
        $coupon = Coupon::factory()->create([
            'is_active' => true,
            'starts_at' => Carbon::now()->addDay(),
            'expires_at' => Carbon::now()->addWeek()
        ]);

        $this->assertFalse($coupon->isValid());
    }

    public function test_coupon_is_invalid_when_usage_limit_exceeded()
    {
        $coupon = Coupon::factory()->create([
            'is_active' => true,
            'starts_at' => Carbon::now()->subDay(),
            'expires_at' => Carbon::now()->addDay(),
            'usage_limit' => 5,
            'used_count' => 5
        ]);

        $this->assertFalse($coupon->canBeUsed());
    }

    public function test_coupon_calculates_fixed_discount_correctly()
    {
        $coupon = Coupon::factory()->create([
            'type' => 'fixed',
            'value' => 10.00
        ]);

        $discount = $coupon->calculateDiscount(100.00);
        $this->assertEquals(10.00, $discount);
    }

    public function test_coupon_calculates_percentage_discount_correctly()
    {
        $coupon = Coupon::factory()->create([
            'type' => 'percentage',
            'value' => 15.00
        ]);

        $discount = $coupon->calculateDiscount(100.00);
        $this->assertEquals(15.00, $discount);
    }

    public function test_coupon_respects_minimum_amount()
    {
        $coupon = Coupon::factory()->create([
            'minimum_amount' => 50.00
        ]);

        $this->assertTrue($coupon->meetsMinimumAmount(60.00));
        $this->assertFalse($coupon->meetsMinimumAmount(40.00));
    }

    public function test_coupon_active_scope()
    {
        Coupon::factory()->create(['is_active' => true]);
        Coupon::factory()->create(['is_active' => false]);

        $activeCoupons = Coupon::active()->get();
        $this->assertCount(1, $activeCoupons);
    }

    public function test_coupon_valid_scope()
    {
        Coupon::factory()->create([
            'is_active' => true,
            'starts_at' => Carbon::now()->subDay(),
            'expires_at' => Carbon::now()->addDay()
        ]);
        
        Coupon::factory()->create([
            'is_active' => true,
            'starts_at' => Carbon::now()->subWeek(),
            'expires_at' => Carbon::now()->subDay()
        ]);

        $validCoupons = Coupon::valid()->get();
        $this->assertCount(1, $validCoupons);
    }
}