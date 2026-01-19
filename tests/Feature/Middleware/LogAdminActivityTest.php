<?php

namespace Tests\Feature\Middleware;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\ActivityLog;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LogAdminActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_activity_is_logged_on_order_update()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $order = Order::factory()->create(['status' => 'pending']);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'processing'
            ]);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'order_status_updated',
            'model_type' => Order::class,
            'model_id' => $order->id
        ]);
    }

    public function test_admin_activity_is_logged_on_product_creation()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Test Product',
                'description' => 'Test Description',
                'price' => 100.00,
                'stock_quantity' => 10,
                'category_id' => 1,
                'brand_id' => 1
            ]);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'product_created'
        ]);
    }

    public function test_admin_activity_is_logged_on_customer_block()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($admin)
            ->patch(route('admin.customers.toggle-status', $customer));

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'customer_status_changed',
            'model_type' => User::class,
            'model_id' => $customer->id
        ]);
    }

    public function test_regular_user_activity_is_not_logged()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get('/dashboard');

        $this->assertDatabaseMissing('activity_logs', [
            'user_id' => $user->id
        ]);
    }
}