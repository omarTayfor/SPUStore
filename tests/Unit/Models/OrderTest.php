<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Order;
use App\Models\User;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\Coupon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_belongs_to_user()
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $order->user);
        $this->assertEquals($user->id, $order->user->id);
    }

    public function test_order_has_many_items()
    {
        $order = Order::factory()->create();
        $product = Product::factory()->create();
        
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id
        ]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $order->items);
        $this->assertCount(1, $order->items);
    }

    public function test_order_belongs_to_shipping_method()
    {
        $shippingMethod = ShippingMethod::factory()->create();
        $order = Order::factory()->create(['shipping_method_id' => $shippingMethod->id]);

        $this->assertInstanceOf(ShippingMethod::class, $order->shippingMethod);
        $this->assertEquals($shippingMethod->id, $order->shippingMethod->id);
    }

    public function test_order_belongs_to_coupon()
    {
        $coupon = Coupon::factory()->create();
        $order = Order::factory()->create(['coupon_id' => $coupon->id]);

        $this->assertInstanceOf(Coupon::class, $order->coupon);
        $this->assertEquals($coupon->id, $order->coupon->id);
    }

    public function test_order_calculates_total_correctly()
    {
        $order = Order::factory()->create([
            'subtotal' => 100.00,
            'shipping_amount' => 10.00,
            'tax_amount' => 5.00,
            'discount_amount' => 15.00
        ]);

        $expectedTotal = 100.00 + 10.00 + 5.00 - 15.00; // 100.00
        $this->assertEquals($expectedTotal, $order->calculateTotal());
    }

    public function test_order_status_scopes()
    {
        Order::factory()->create(['status' => 'pending']);
        Order::factory()->create(['status' => 'processing']);
        Order::factory()->create(['status' => 'shipped']);
        Order::factory()->create(['status' => 'delivered']);
        Order::factory()->create(['status' => 'cancelled']);

        $this->assertCount(1, Order::pending()->get());
        $this->assertCount(1, Order::processing()->get());
        $this->assertCount(1, Order::shipped()->get());
        $this->assertCount(1, Order::delivered()->get());
        $this->assertCount(1, Order::cancelled()->get());
    }

    public function test_order_can_be_cancelled()
    {
        $order = Order::factory()->create(['status' => 'pending']);
        
        $this->assertTrue($order->canBeCancelled());
        
        $order->update(['status' => 'shipped']);
        $this->assertFalse($order->canBeCancelled());
    }

    public function test_order_generates_unique_order_number()
    {
        $order1 = Order::factory()->create();
        $order2 = Order::factory()->create();

        $this->assertNotEquals($order1->order_number, $order2->order_number);
        $this->assertNotEmpty($order1->order_number);
        $this->assertNotEmpty($order2->order_number);
    }
}