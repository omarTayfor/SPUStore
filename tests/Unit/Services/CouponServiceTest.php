<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\CouponService;
use App\Models\Coupon;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CouponServiceTest extends TestCase
{
    use RefreshDatabase;

    protected CouponService $couponService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->couponService = new CouponService();
    }

    public function test_validate_coupon_returns_success_for_valid_coupon()
    {
        $coupon = Coupon::factory()->create([
            'code' => 'VALID10',
            'is_active' => true,
            'starts_at' => Carbon::now()->subDay(),
            'expires_at' => Carbon::now()->addDay(),
            'minimum_amount' => 50.00,
            'usage_limit' => 10,
            'used_count' => 5
        ]);

        $result = $this->couponService->validateCoupon('VALID10', 100.00);

        $this->assertTrue($result['valid']);
        $this->assertEquals($coupon->id, $result['coupon']->id);
    }

    public function test_validate_coupon_returns_error_for_invalid_code()
    {
        $result = $this->couponService->validateCoupon('INVALID', 100.00);

        $this->assertFalse($result['valid']);
        $this->assertEquals('Coupon code not found', $result['message']);
    }

    public function test_validate_coupon_returns_error_for_inactive_coupon()
    {
        Coupon::factory()->create([
            'code' => 'INACTIVE',
            'is_active' => false
        ]);

        $result = $this->couponService->validateCoupon('INACTIVE', 100.00);

        $this->assertFalse($result['valid']);
        $this->assertEquals('Coupon is not active', $result['message']);
    }

    public function test_validate_coupon_returns_error_for_expired_coupon()
    {
        Coupon::factory()->create([
            'code' => 'EXPIRED',
            'is_active' => true,
            'expires_at' => Carbon::now()->subDay()
        ]);

        $result = $this->couponService->validateCoupon('EXPIRED', 100.00);

        $this->assertFalse($result['valid']);
        $this->assertEquals('Coupon has expired', $result['message']);
    }

    public function test_validate_coupon_returns_error_for_minimum_amount_not_met()
    {
        Coupon::factory()->create([
            'code' => 'MIN50',
            'is_active' => true,
            'starts_at' => Carbon::now()->subDay(),
            'expires_at' => Carbon::now()->addDay(),
            'minimum_amount' => 50.00
        ]);

        $result = $this->couponService->validateCoupon('MIN50', 30.00);

        $this->assertFalse($result['valid']);
        $this->assertEquals('Minimum order amount not met', $result['message']);
    }

    public function test_apply_coupon_updates_order_with_discount()
    {
        $coupon = Coupon::factory()->create([
            'code' => 'SAVE10',
            'type' => 'fixed',
            'value' => 10.00,
            'is_active' => true,
            'starts_at' => Carbon::now()->subDay(),
            'expires_at' => Carbon::now()->addDay()
        ]);

        $order = Order::factory()->create([
            'subtotal' => 100.00,
            'discount_amount' => 0
        ]);

        $result = $this->couponService->applyCoupon($order, 'SAVE10');

        $this->assertTrue($result);
        $order->refresh();
        $this->assertEquals(10.00, $order->discount_amount);
        $this->assertEquals($coupon->id, $order->coupon_id);
    }

    public function test_get_active_coupons_returns_only_active_coupons()
    {
        Coupon::factory()->create(['is_active' => true]);
        Coupon::factory()->create(['is_active' => false]);
        Coupon::factory()->create(['is_active' => true]);

        $activeCoupons = $this->couponService->getActiveCoupons();

        $this->assertCount(2, $activeCoupons);
    }

    public function test_get_coupon_usage_stats_returns_correct_statistics()
    {
        $coupon = Coupon::factory()->create([
            'usage_limit' => 100,
            'used_count' => 25
        ]);

        $stats = $this->couponService->getCouponUsageStats($coupon);

        $this->assertEquals(25, $stats['used_count']);
        $this->assertEquals(100, $stats['usage_limit']);
        $this->assertEquals(75, $stats['remaining_uses']);
        $this->assertEquals(25, $stats['usage_percentage']);
    }

    public function test_increment_coupon_usage_increases_used_count()
    {
        $coupon = Coupon::factory()->create(['used_count' => 5]);

        $this->couponService->incrementCouponUsage($coupon);

        $coupon->refresh();
        $this->assertEquals(6, $coupon->used_count);
    }
}