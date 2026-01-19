<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CouponControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_view_coupons_index()
    {
        Coupon::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.coupons.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.coupons.index');
        $response->assertViewHas('coupons');
    }

    public function test_admin_can_view_create_coupon_form()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.coupons.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.coupons.create');
    }

    public function test_admin_can_create_coupon()
    {
        $couponData = [
            'code' => 'SAVE20',
            'type' => 'percentage',
            'value' => 20.00,
            'minimum_amount' => 100.00,
            'usage_limit' => 50,
            'starts_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'expires_at' => Carbon::now()->addMonth()->format('Y-m-d H:i:s'),
            'is_active' => true
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.coupons.store'), $couponData);

        $response->assertRedirect(route('admin.coupons.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('coupons', ['code' => 'SAVE20']);
    }

    public function test_admin_cannot_create_coupon_with_duplicate_code()
    {
        Coupon::factory()->create(['code' => 'DUPLICATE']);

        $couponData = [
            'code' => 'DUPLICATE',
            'type' => 'fixed',
            'value' => 10.00
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.coupons.store'), $couponData);

        $response->assertSessionHasErrors('code');
    }

    public function test_admin_can_view_single_coupon()
    {
        $coupon = Coupon::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.coupons.show', $coupon));

        $response->assertStatus(200);
        $response->assertViewIs('admin.coupons.show');
        $response->assertViewHas('coupon');
        $response->assertSee($coupon->code);
    }

    public function test_admin_can_view_edit_coupon_form()
    {
        $coupon = Coupon::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.coupons.edit', $coupon));

        $response->assertStatus(200);
        $response->assertViewIs('admin.coupons.edit');
        $response->assertViewHas('coupon');
    }

    public function test_admin_can_update_coupon()
    {
        $coupon = Coupon::factory()->create(['code' => 'OLD_CODE']);

        $updateData = [
            'code' => 'NEW_CODE',
            'type' => 'percentage',
            'value' => 15.00,
            'minimum_amount' => 50.00,
            'usage_limit' => 100,
            'starts_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'expires_at' => Carbon::now()->addMonth()->format('Y-m-d H:i:s'),
            'is_active' => true
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.coupons.update', $coupon), $updateData);

        $response->assertRedirect(route('admin.coupons.index'));
        $response->assertSessionHas('success');
        
        $coupon->refresh();
        $this->assertEquals('NEW_CODE', $coupon->code);
        $this->assertEquals(15.00, $coupon->value);
    }

    public function test_admin_can_delete_coupon()
    {
        $coupon = Coupon::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.coupons.destroy', $coupon));

        $response->assertRedirect(route('admin.coupons.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('coupons', ['id' => $coupon->id]);
    }

    public function test_admin_can_toggle_coupon_status()
    {
        $coupon = Coupon::factory()->create(['is_active' => true]);

        $response = $this->actingAs($this->admin)
            ->patch(route('admin.coupons.toggle-status', $coupon));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        $coupon->refresh();
        $this->assertFalse($coupon->is_active);
    }

    public function test_admin_can_view_coupon_statistics()
    {
        $coupon = Coupon::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.coupons.statistics', $coupon));

        $response->assertStatus(200);
        $response->assertViewIs('admin.coupons.statistics');
        $response->assertViewHas('coupon');
    }

    public function test_admin_can_view_coupon_reports()
    {
        Coupon::factory()->count(5)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.coupons.reports'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.coupons.reports');
        $response->assertViewHas('coupons');
    }

    public function test_coupon_validation_rules_work_correctly()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.coupons.store'), []);

        $response->assertSessionHasErrors(['code', 'type', 'value']);
    }

    public function test_coupon_value_validation_for_percentage_type()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.coupons.store'), [
                'code' => 'TEST',
                'type' => 'percentage',
                'value' => 150.00 // Invalid: over 100%
            ]);

        $response->assertSessionHasErrors('value');
    }

    public function test_non_admin_cannot_access_coupons()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->get(route('admin.coupons.index'));

        $response->assertStatus(403);
    }
}