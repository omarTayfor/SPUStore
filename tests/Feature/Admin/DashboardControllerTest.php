<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_view_dashboard()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.index');
    }

    public function test_dashboard_displays_correct_statistics()
    {
        // Create test data
        Order::factory()->count(5)->create(['status' => 'delivered']);
        Order::factory()->count(3)->create(['status' => 'pending']);
        User::factory()->count(10)->create(['is_admin' => false]);
        Product::factory()->count(20)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('stats');
        
        $stats = $response->viewData('stats');
        $this->assertEquals(8, $stats['total_orders']);
        $this->assertEquals(5, $stats['completed_orders']);
        $this->assertEquals(3, $stats['pending_orders']);
        $this->assertEquals(10, $stats['total_customers']);
        $this->assertEquals(20, $stats['total_products']);
    }

    public function test_dashboard_displays_recent_orders()
    {
        Order::factory()->count(10)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('recentOrders');
        
        $recentOrders = $response->viewData('recentOrders');
        $this->assertCount(5, $recentOrders); // Should limit to 5 recent orders
    }

    public function test_dashboard_displays_top_selling_products()
    {
        $products = Product::factory()->count(5)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('topProducts');
    }

    public function test_dashboard_displays_monthly_sales_chart_data()
    {
        Order::factory()->count(3)->create([
            'status' => 'delivered',
            'total_amount' => 100.00
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('monthlySales');
        
        $monthlySales = $response->viewData('monthlySales');
        $this->assertIsArray($monthlySales);
    }

    public function test_dashboard_displays_low_stock_products()
    {
        Product::factory()->create(['stock_quantity' => 2]);
        Product::factory()->create(['stock_quantity' => 1]);
        Product::factory()->create(['stock_quantity' => 50]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('lowStockProducts');
        
        $lowStockProducts = $response->viewData('lowStockProducts');
        $this->assertCount(2, $lowStockProducts);
    }

    public function test_non_admin_cannot_access_dashboard()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_dashboard()
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_dashboard_handles_empty_data_gracefully()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        
        $stats = $response->viewData('stats');
        $this->assertEquals(0, $stats['total_orders']);
        $this->assertEquals(0, $stats['total_customers']);
        $this->assertEquals(0, $stats['total_products']);
    }

    public function test_dashboard_ajax_stats_endpoint()
    {
        Order::factory()->count(5)->create(['status' => 'delivered']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard.stats'));

        $response->assertStatus(200);
        $response->assertJson([
            'total_orders' => 5,
            'completed_orders' => 5,
            'pending_orders' => 0
        ]);
    }

    public function test_dashboard_performance_with_large_dataset()
    {
        // Create a large dataset to test performance
        Order::factory()->count(1000)->create();
        Product::factory()->count(500)->create();
        User::factory()->count(200)->create(['is_admin' => false]);

        $startTime = microtime(true);
        
        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        $this->assertLessThan(2.0, $executionTime); // Should load within 2 seconds
    }
}