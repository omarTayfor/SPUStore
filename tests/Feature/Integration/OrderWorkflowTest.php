<?php

namespace Tests\Feature\Integration;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Coupon;
use App\Models\ShippingMethod;
use App\Notifications\OrderStatusChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

class OrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
        $this->customer = User::factory()->create(['is_admin' => false]);
        Notification::fake();
    }

    public function test_complete_order_workflow()
    {
        // Create order with items
        $product = Product::factory()->create(['price' => 100.00]);
        $shippingMethod = ShippingMethod::factory()->create(['cost' => 10.00]);
        $coupon = Coupon::factory()->create([
            'type' => 'fixed',
            'value' => 15.00,
            'is_active' => true
        ]);

        $order = Order::factory()->create([
            'user_id' => $this->customer->id,
            'shipping_method_id' => $shippingMethod->id,
            'coupon_id' => $coupon->id,
            'status' => 'pending',
            'subtotal' => 100.00,
            'shipping_amount' => 10.00,
            'discount_amount' => 15.00,
            'total_amount' => 95.00
        ]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 100.00
        ]);

        // Admin updates order status to processing
        $this->actingAs($this->admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'processing'
            ]);

        $order->refresh();
        $this->assertEquals('processing', $order->status);

        // Notification should be sent to customer
        Notification::assertSentTo($this->customer, OrderStatusChanged::class);

        // Admin updates order status to shipped
        $this->actingAs($this->admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'shipped'
            ]);

        $order->refresh();
        $this->assertEquals('shipped', $order->status);

        // Admin generates invoice
        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.invoice', $order));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');

        // Admin completes order
        $this->actingAs($this->admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'delivered'
            ]);

        $order->refresh();
        $this->assertEquals('delivered', $order->status);

        // Verify coupon usage was incremented
        $coupon->refresh();
        $this->assertEquals(1, $coupon->used_count);
    }

    public function test_order_cancellation_workflow()
    {
        $order = Order::factory()->create([
            'user_id' => $this->customer->id,
            'status' => 'pending'
        ]);

        // Admin cancels order
        $this->actingAs($this->admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'cancelled'
            ]);

        $order->refresh();
        $this->assertEquals('cancelled', $order->status);

        // Notification should be sent
        Notification::assertSentTo($this->customer, OrderStatusChanged::class);
    }

    public function test_order_with_coupon_validation()
    {
        $expiredCoupon = Coupon::factory()->create([
            'expires_at' => now()->subDay(),
            'is_active' => true
        ]);

        $order = Order::factory()->create([
            'user_id' => $this->customer->id,
            'coupon_id' => $expiredCoupon->id,
            'status' => 'pending'
        ]);

        // Order should not be processed with expired coupon
        $this->assertFalse($expiredCoupon->isValid());
    }

    public function test_bulk_order_status_update()
    {
        $orders = Order::factory()->count(5)->create([
            'status' => 'pending'
        ]);

        foreach ($orders as $order) {
            $this->actingAs($this->admin)
                ->patch(route('admin.orders.update-status', $order), [
                    'status' => 'processing'
                ]);
        }

        foreach ($orders as $order) {
            $order->refresh();
            $this->assertEquals('processing', $order->status);
        }
    }
}