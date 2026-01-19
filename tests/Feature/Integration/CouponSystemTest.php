<?php

namespace Tests\Feature\Integration;

use Tests\TestCase;
use App\Models\User;
use App\Models\Coupon;
use App\Models\Order;
use App\Services\CouponService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CouponSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected CouponService $couponService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
        $this->couponService = new CouponService();
    }

    public function test_complete_coupon_lifecycle()
    {
        // Admin creates coupon
        $couponData = [
            'code' => 'SAVE20',
            'type' => 'percentage',
            'value' => 20.00,
            'minimum_amount' => 100.00,
            'usage_limit' => 10,
            'starts_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'expires_at' => Carbon::now()->addMonth()->format('Y-m-d H:i:s'),
            'is_active' => true
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.coupons.store'), $couponData);

        $response->assertRedirect(route('admin.coupons.index'));
        $coupon = Coupon::where('code', 'SAVE20')->first();
        $this->assertNotNull($coupon);

        // Validate coupon
        $validation = $this->couponService->validateCoupon('SAVE20', 150.00);
        $this->assertTrue($validation['valid']);

        // Apply coupon to order
        $order = Order::factory()->create([
            'subtotal' => 150.00,
            'discount_amount' => 0
        ]);

        $applied = $this->couponService->applyCoupon($order, 'SAVE20');
        $this->assertTrue($applied);

        $order->refresh();
        $this->assertEquals(30.00, $order->discount_amount); // 20% of 150
        $this->assertEquals($coupon->id, $order->coupon_id);

        // Check usage increment
        $coupon->refresh();
        $this->assertEquals(1, $coupon->used_count);

        // Admin views coupon statistics
        $response = $this->actingAs($this->admin)
            ->get(route('admin.coupons.statistics', $coupon));

        $response->assertStatus(200);
        $response->assertSee('1'); // Used count
        $response->assertSee('9'); // Remaining uses

        // Admin deactivates coupon
        $this->actingAs($this->admin)
            ->patch(route('admin.coupons.toggle-status', $coupon));

        $coupon->refresh();
        $this->assertFalse($coupon->is_active);

        // Validate deactivated coupon
        $validation = $this->couponService->validateCoupon('SAVE20', 150.00);
        $this->assertFalse($validation['valid']);
        $this->assertEquals('Coupon is not active', $validation['message']);
    }

    public function test_coupon_usage_limit_enforcement()
    {
        $coupon = Coupon::factory()->create([
            'code' => 'LIMITED',
            'usage_limit' => 2,
            'used_count' => 1,
            'is_active' => true
        ]);

        // First application should work
        $validation = $this->couponService->validateCoupon('LIMITED', 100.00);
        $this->assertTrue($validation['valid']);

        // Increment usage to limit
        $coupon->increment('used_count');

        // Second application should fail
        $validation = $this->couponService->validateCoupon('LIMITED', 100.00);
        $this->assertFalse($validation['valid']);
        $this->assertStringContains('usage limit', $validation['message']);
    }

    public function test_coupon_minimum_amount_validation()
    {
        $coupon = Coupon::factory()->create([
            'code' => 'MIN100',
            'minimum_amount' => 100.00,
            'is_active' => true
        ]);

        // Below minimum should fail
        $validation = $this->couponService->validateCoupon('MIN100', 50.00);
        $this->assertFalse($validation['valid']);
        $this->assertStringContains('minimum', $validation['message']);

        // Above minimum should pass
        $validation = $this->couponService->validateCoupon('MIN100', 150.00);
        $this->assertTrue($validation['valid']);
    }

    public function test_coupon_date_range_validation()
    {
        $futureCoupon = Coupon::factory()->create([
            'code' => 'FUTURE',
            'starts_at' => Carbon::now()->addDay(),
            'expires_at' => Carbon::now()->addWeek(),
            'is_active' => true
        ]);

        $expiredCoupon = Coupon::factory()->create([
            'code' => 'EXPIRED',
            'starts_at' => Carbon::now()->subWeek(),
            'expires_at' => Carbon::now()->subDay(),
            'is_active' => true
        ]);

        // Future coupon should fail
        $validation = $this->couponService->validateCoupon('FUTURE', 100.00);
        $this->assertFalse($validation['valid']);

        // Expired coupon should fail
        $validation = $this->couponService->validateCoupon('EXPIRED', 100.00);
        $this->assertFalse($validation['valid']);
    }

    public function test_coupon_reports_generation()
    {
        $coupon1 = Coupon::factory()->create(['used_count' => 5]);
        $coupon2 = Coupon::factory()->create(['used_count' => 3]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.coupons.reports'));

        $response->assertStatus(200);
        $response->assertViewHas('coupons');
        
        $coupons = $response->viewData('coupons');
        $this->assertCount(2, $coupons);
    }
}