<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_view_sales_reports()
    {
        Order::factory()->count(5)->create(['status' => 'delivered']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.sales.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.reports.sales.index');
        $response->assertViewHas('salesData');
    }

    public function test_admin_can_view_daily_sales_report()
    {
        Order::factory()->create([
            'status' => 'delivered',
            'total_amount' => 100.00,
            'created_at' => Carbon::today()
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.sales.daily'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.reports.sales.daily');
        $response->assertViewHas('dailySales');
    }

    public function test_admin_can_view_monthly_sales_report()
    {
        Order::factory()->create([
            'status' => 'delivered',
            'total_amount' => 500.00,
            'created_at' => Carbon::now()->startOfMonth()
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.sales.monthly'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.reports.sales.monthly');
        $response->assertViewHas('monthlySales');
    }

    public function test_admin_can_view_product_reports()
    {
        $product = Product::factory()->create();
        $order = Order::factory()->create(['status' => 'delivered']);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 5
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.products.top-selling'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.reports.products.top-selling');
        $response->assertViewHas('topProducts');
    }

    public function test_admin_can_view_inventory_report()
    {
        Product::factory()->create(['stock_quantity' => 2]);
        Product::factory()->create(['stock_quantity' => 50]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.products.inventory'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.reports.products.inventory');
        $response->assertViewHas('products');
    }

    public function test_admin_can_view_low_stock_report()
    {
        Product::factory()->create(['stock_quantity' => 2]);
        Product::factory()->create(['stock_quantity' => 1]);
        Product::factory()->create(['stock_quantity' => 50]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.products.low-stock'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.reports.products.low-stock');
        $response->assertViewHas('lowStockProducts');
        
        $lowStockProducts = $response->viewData('lowStockProducts');
        $this->assertCount(2, $lowStockProducts);
    }

    public function test_admin_can_view_customer_reports()
    {
        $customer = User::factory()->create(['is_admin' => false]);
        Order::factory()->create([
            'user_id' => $customer->id,
            'status' => 'delivered',
            'total_amount' => 200.00
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.customers.top-customers'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.reports.customers.top-customers');
        $response->assertViewHas('topCustomers');
    }

    public function test_admin_can_view_customer_analytics()
    {
        User::factory()->count(10)->create(['is_admin' => false]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.customers.analytics'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.reports.customers.analytics');
        $response->assertViewHas('customerStats');
    }

    public function test_admin_can_export_sales_report_to_pdf()
    {
        Order::factory()->count(3)->create(['status' => 'delivered']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.sales.export', ['format' => 'pdf']));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_admin_can_export_product_report_to_excel()
    {
        Product::factory()->count(5)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.products.export', ['format' => 'excel']));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_reports_can_be_filtered_by_date_range()
    {
        Order::factory()->create([
            'status' => 'delivered',
            'created_at' => Carbon::now()->subDays(10)
        ]);
        Order::factory()->create([
            'status' => 'delivered',
            'created_at' => Carbon::now()->subDays(2)
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.sales.index', [
                'date_from' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'date_to' => Carbon::now()->format('Y-m-d')
            ]));

        $response->assertStatus(200);
        $salesData = $response->viewData('salesData');
        $this->assertEquals(1, $salesData['total_orders']);
    }

    public function test_non_admin_cannot_access_reports()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->get(route('admin.reports.sales.index'));

        $response->assertStatus(403);
    }
}