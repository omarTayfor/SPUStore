<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\ReportService;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReportServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ReportService $reportService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->reportService = new ReportService();
    }

    public function test_get_sales_report_returns_correct_data()
    {
        $startDate = Carbon::now()->subWeek();
        $endDate = Carbon::now();

        // Create test orders
        Order::factory()->create([
            'total_amount' => 100.00,
            'status' => 'delivered',
            'created_at' => Carbon::now()->subDays(3)
        ]);
        
        Order::factory()->create([
            'total_amount' => 150.00,
            'status' => 'delivered',
            'created_at' => Carbon::now()->subDays(2)
        ]);

        $report = $this->reportService->getSalesReport($startDate, $endDate);

        $this->assertEquals(250.00, $report['total_sales']);
        $this->assertEquals(2, $report['total_orders']);
        $this->assertEquals(125.00, $report['average_order_value']);
    }

    public function test_get_top_selling_products_returns_correct_products()
    {
        $product1 = Product::factory()->create();
        $product2 = Product::factory()->create();
        $product3 = Product::factory()->create();

        $order1 = Order::factory()->create(['status' => 'delivered']);
        $order2 = Order::factory()->create(['status' => 'delivered']);

        // Product 1: 10 units sold
        OrderItem::factory()->create([
            'order_id' => $order1->id,
            'product_id' => $product1->id,
            'quantity' => 5
        ]);
        OrderItem::factory()->create([
            'order_id' => $order2->id,
            'product_id' => $product1->id,
            'quantity' => 5
        ]);

        // Product 2: 3 units sold
        OrderItem::factory()->create([
            'order_id' => $order1->id,
            'product_id' => $product2->id,
            'quantity' => 3
        ]);

        $topProducts = $this->reportService->getTopSellingProducts(2);

        $this->assertCount(2, $topProducts);
        $this->assertEquals($product1->id, $topProducts->first()->id);
        $this->assertEquals(10, $topProducts->first()->total_sold);
    }

    public function test_get_top_customers_returns_correct_customers()
    {
        $customer1 = User::factory()->create();
        $customer2 = User::factory()->create();

        Order::factory()->create([
            'user_id' => $customer1->id,
            'total_amount' => 300.00,
            'status' => 'delivered'
        ]);
        Order::factory()->create([
            'user_id' => $customer1->id,
            'total_amount' => 200.00,
            'status' => 'delivered'
        ]);
        Order::factory()->create([
            'user_id' => $customer2->id,
            'total_amount' => 150.00,
            'status' => 'delivered'
        ]);

        $topCustomers = $this->reportService->getTopCustomers(2);

        $this->assertCount(2, $topCustomers);
        $this->assertEquals($customer1->id, $topCustomers->first()->id);
        $this->assertEquals(500.00, $topCustomers->first()->total_spent);
    }

    public function test_get_dashboard_stats_returns_correct_statistics()
    {
        // Create test data
        Order::factory()->count(5)->create(['status' => 'delivered']);
        Order::factory()->count(2)->create(['status' => 'pending']);
        User::factory()->count(10)->create(['is_admin' => false]);
        Product::factory()->count(20)->create();

        $stats = $this->reportService->getDashboardStats();

        $this->assertEquals(7, $stats['total_orders']);
        $this->assertEquals(5, $stats['completed_orders']);
        $this->assertEquals(2, $stats['pending_orders']);
        $this->assertEquals(10, $stats['total_customers']);
        $this->assertEquals(20, $stats['total_products']);
    }

    public function test_get_monthly_sales_returns_correct_data()
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        Order::factory()->create([
            'total_amount' => 100.00,
            'status' => 'delivered',
            'created_at' => $currentMonth->copy()->addDays(5)
        ]);
        
        Order::factory()->create([
            'total_amount' => 200.00,
            'status' => 'delivered',
            'created_at' => $lastMonth->copy()->addDays(10)
        ]);

        $monthlySales = $this->reportService->getMonthlySales();

        $this->assertArrayHasKey($currentMonth->format('Y-m'), $monthlySales);
        $this->assertArrayHasKey($lastMonth->format('Y-m'), $monthlySales);
        $this->assertEquals(100.00, $monthlySales[$currentMonth->format('Y-m')]);
        $this->assertEquals(200.00, $monthlySales[$lastMonth->format('Y-m')]);
    }

    public function test_get_low_stock_products_returns_products_below_threshold()
    {
        Product::factory()->create(['stock_quantity' => 5]);
        Product::factory()->create(['stock_quantity' => 2]);
        Product::factory()->create(['stock_quantity' => 15]);

        $lowStockProducts = $this->reportService->getLowStockProducts(10);

        $this->assertCount(2, $lowStockProducts);
    }

    public function test_export_report_generates_file()
    {
        $data = [
            ['Name' => 'Product 1', 'Sales' => 100],
            ['Name' => 'Product 2', 'Sales' => 200]
        ];

        $filePath = $this->reportService->exportReport('products', $data, 'excel');

        $this->assertNotEmpty($filePath);
        $this->assertStringContains('products', $filePath);
    }
}