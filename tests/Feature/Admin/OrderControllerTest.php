<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\ShippingMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_view_orders_index()
    {
        Order::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.orders.index');
        $response->assertViewHas('orders');
    }

    public function test_admin_can_filter_orders_by_status()
    {
        Order::factory()->create(['status' => 'pending']);
        Order::factory()->create(['status' => 'delivered']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.index', ['status' => 'pending']));

        $response->assertStatus(200);
        $orders = $response->viewData('orders');
        $this->assertCount(1, $orders);
        $this->assertEquals('pending', $orders->first()->status);
    }

    public function test_admin_can_view_single_order()
    {
        $order = Order::factory()->create();
        $product = Product::factory()->create();
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.show', $order));

        $response->assertStatus(200);
        $response->assertViewIs('admin.orders.show');
        $response->assertViewHas('order');
        $response->assertSee($order->order_number);
    }

    public function test_admin_can_update_order_status()
    {
        $order = Order::factory()->create(['status' => 'pending']);

        $response = $this->actingAs($this->admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'processing'
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        $order->refresh();
        $this->assertEquals('processing', $order->status);
    }

    public function test_admin_cannot_update_order_with_invalid_status()
    {
        $order = Order::factory()->create(['status' => 'pending']);

        $response = $this->actingAs($this->admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'invalid_status'
            ]);

        $response->assertSessionHasErrors('status');
        
        $order->refresh();
        $this->assertEquals('pending', $order->status);
    }

    public function test_admin_can_generate_order_invoice_pdf()
    {
        $order = Order::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.invoice', $order));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_admin_can_delete_order()
    {
        $order = Order::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.orders.destroy', $order));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }

    public function test_non_admin_cannot_access_orders()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->get(route('admin.orders.index'));

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_orders()
    {
        $response = $this->get(route('admin.orders.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_orders_are_paginated()
    {
        Order::factory()->count(25)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $orders = $response->viewData('orders');
        $this->assertInstanceOf(\Illuminate\Pagination\LengthAwarePaginator::class, $orders);
    }

    public function test_admin_can_search_orders_by_order_number()
    {
        $order1 = Order::factory()->create(['order_number' => 'ORD-001']);
        $order2 = Order::factory()->create(['order_number' => 'ORD-002']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.index', ['search' => 'ORD-001']));

        $response->assertStatus(200);
        $orders = $response->viewData('orders');
        $this->assertCount(1, $orders);
        $this->assertEquals('ORD-001', $orders->first()->order_number);
    }

    public function test_order_status_update_sends_notification()
    {
        $order = Order::factory()->create(['status' => 'pending']);

        $this->actingAs($this->admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'shipped'
            ]);

        // Assert notification was queued
        $this->assertDatabaseHas('jobs', [
            'queue' => 'default'
        ]);
    }
}