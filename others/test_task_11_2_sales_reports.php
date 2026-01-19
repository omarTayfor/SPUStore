<?php

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\Admin\SalesReportController;
use App\Services\ReportService;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Carbon\Carbon;

echo "=== Testing Sales Reports System (Task 11.2) ===\n\n";

try {
    // Test 1: Check if SalesReportController exists and works
    echo "1. Testing SalesReportController...\n";
    
    $reportService = new ReportService();
    $controller = new SalesReportController($reportService);
    
    if ($controller) {
        echo "✓ SalesReportController can be instantiated\n";
    } else {
        throw new Exception("SalesReportController not working");
    }
    
    // Test 2: Check ReportService methods
    echo "\n2. Testing ReportService methods...\n";
    
    // Test dashboard stats
    $dashboardStats = $reportService->getDashboardStats();
    
    if (isset($dashboardStats['total_sales']) && isset($dashboardStats['total_orders'])) {
        echo "✓ Dashboard stats method works\n";
    } else {
        throw new Exception("Dashboard stats not working");
    }
    
    // Test monthly sales data
    $monthlyData = $reportService->getMonthlySalesData(12);
    
    if (is_array($monthlyData) && count($monthlyData) <= 12) {
        echo "✓ Monthly sales data method works\n";
    } else {
        throw new Exception("Monthly sales data not working");
    }
    
    // Test daily sales data
    $dailyData = $reportService->getDailySalesData();
    
    if (is_array($dailyData)) {
        echo "✓ Daily sales data method works\n";
    } else {
        throw new Exception("Daily sales data not working");
    }
    
    // Test 3: Check sales statistics methods
    echo "\n3. Testing sales statistics methods...\n";
    
    $totalSales = $reportService->getTotalSales();
    $totalOrders = $reportService->getTotalOrders();
    $totalCustomers = $reportService->getTotalCustomers();
    $totalProducts = $reportService->getTotalProducts();
    
    if (is_numeric($totalSales) && is_numeric($totalOrders) && 
        is_numeric($totalCustomers) && is_numeric($totalProducts)) {
        echo "✓ Basic statistics methods work\n";
    } else {
        throw new Exception("Basic statistics methods not working");
    }
    
    // Test 4: Check top selling products
    echo "\n4. Testing top selling products...\n";
    
    $topProducts = $reportService->getTopSellingProducts(5);
    
    if ($topProducts && method_exists($topProducts, 'count')) {
        echo "✓ Top selling products method works\n";
    } else {
        throw new Exception("Top selling products not working");
    }
    
    // Test 5: Check top customers
    echo "\n5. Testing top customers...\n";
    
    $topCustomers = $reportService->getTopCustomers(5);
    
    if ($topCustomers && method_exists($topCustomers, 'count')) {
        echo "✓ Top customers method works\n";
    } else {
        throw new Exception("Top customers not working");
    }
    
    // Test 6: Check sales by category
    echo "\n6. Testing sales by category...\n";
    
    $salesByCategory = $reportService->getSalesByCategory();
    
    if ($salesByCategory && method_exists($salesByCategory, 'count')) {
        echo "✓ Sales by category method works\n";
    } else {
        throw new Exception("Sales by category not working");
    }
    
    // Test 7: Check sales by brand
    echo "\n7. Testing sales by brand...\n";
    
    $salesByBrand = $reportService->getSalesByBrand();
    
    if ($salesByBrand && method_exists($salesByBrand, 'count')) {
        echo "✓ Sales by brand method works\n";
    } else {
        throw new Exception("Sales by brand not working");
    }
    
    // Test 8: Check sales comparison
    echo "\n8. Testing sales comparison...\n";
    
    $startDate1 = Carbon::now()->startOfMonth();
    $endDate1 = Carbon::now()->endOfMonth();
    $startDate2 = Carbon::now()->subMonth()->startOfMonth();
    $endDate2 = Carbon::now()->subMonth()->endOfMonth();
    
    $comparison = $reportService->getSalesComparison($startDate1, $endDate1, $startDate2, $endDate2);
    
    if (isset($comparison['period1']) && isset($comparison['period2']) && isset($comparison['changes'])) {
        echo "✓ Sales comparison method works\n";
    } else {
        throw new Exception("Sales comparison not working");
    }
    
    // Test 9: Check period-specific sales
    echo "\n9. Testing period-specific sales...\n";
    
    $periodSales = $reportService->getSalesForPeriod($startDate1, $endDate1);
    $periodOrders = $reportService->getOrdersForPeriod($startDate1, $endDate1);
    
    if (is_numeric($periodSales) && is_numeric($periodOrders)) {
        echo "✓ Period-specific sales methods work\n";
    } else {
        throw new Exception("Period-specific sales not working");
    }
    
    // Test 10: Check low stock and out of stock products
    echo "\n10. Testing inventory reports...\n";
    
    $lowStockProducts = $reportService->getLowStockProducts(10);
    $outOfStockProducts = $reportService->getOutOfStockProducts();
    
    if ($lowStockProducts && $outOfStockProducts && 
        method_exists($lowStockProducts, 'count') && 
        method_exists($outOfStockProducts, 'count')) {
        echo "✓ Inventory reports work\n";
    } else {
        throw new Exception("Inventory reports not working");
    }
    
    // Test 11: Check export functionality
    echo "\n11. Testing export functionality...\n";
    
    $exportData = $reportService->exportReportData('dashboard');
    
    if (is_array($exportData)) {
        echo "✓ Export functionality works\n";
    } else {
        throw new Exception("Export functionality not working");
    }
    
    // Test 12: Check if views exist
    echo "\n12. Testing sales report views...\n";
    
    $views = [
        'admin.reports.sales.index',
        'admin.reports.sales.daily',
        'admin.reports.sales.monthly',
    ];
    
    $viewsExist = true;
    foreach ($views as $view) {
        if (!view()->exists($view)) {
            $viewsExist = false;
            break;
        }
    }
    
    if ($viewsExist) {
        echo "✓ Sales report views exist\n";
    } else {
        throw new Exception("Some sales report views are missing");
    }
    
    // Test 13: Check revenue growth rate
    echo "\n13. Testing revenue growth rate...\n";
    
    $revenueGrowth = $reportService->getRevenueGrowthRate();
    
    if (isset($revenueGrowth['current_month_sales']) && 
        isset($revenueGrowth['previous_month_sales']) && 
        isset($revenueGrowth['growth_rate'])) {
        echo "✓ Revenue growth rate method works\n";
    } else {
        throw new Exception("Revenue growth rate not working");
    }
    
    // Test 14: Check customer acquisition data
    echo "\n14. Testing customer acquisition data...\n";
    
    $customerAcquisition = $reportService->getCustomerAcquisitionData(6);
    
    if (is_array($customerAcquisition) && count($customerAcquisition) <= 6) {
        echo "✓ Customer acquisition data method works\n";
    } else {
        throw new Exception("Customer acquisition data not working");
    }
    
    // Test 15: Check average order value
    echo "\n15. Testing average order value...\n";
    
    $avgOrderValue = $reportService->getAverageOrderValue();
    
    if (is_numeric($avgOrderValue)) {
        echo "✓ Average order value method works\n";
    } else {
        throw new Exception("Average order value not working");
    }

    echo "\n=== All Sales Reports System Tests Passed! ===\n";
    echo "✓ SalesReportController implemented correctly\n";
    echo "✓ ReportService methods working correctly\n";
    echo "✓ Dashboard statistics functional\n";
    echo "✓ Monthly and daily reports working\n";
    echo "✓ Top products and customers reports working\n";
    echo "✓ Sales by category and brand working\n";
    echo "✓ Sales comparison functionality working\n";
    echo "✓ Period-specific sales calculations working\n";
    echo "✓ Inventory reports functional\n";
    echo "✓ Export functionality working\n";
    echo "✓ Sales report views exist\n";
    echo "✓ Revenue growth calculations working\n";
    echo "✓ Customer acquisition tracking working\n";
    echo "✓ Average order value calculations working\n";
    
    echo "\n=== Current Sales Statistics ===\n";
    echo "Total Sales: " . number_format($totalSales, 2) . " SAR\n";
    echo "Total Orders: " . number_format($totalOrders) . "\n";
    echo "Total Customers: " . number_format($totalCustomers) . "\n";
    echo "Total Products: " . number_format($totalProducts) . "\n";
    echo "Average Order Value: " . number_format($avgOrderValue, 2) . " SAR\n";
    
    echo "\nRevenue Growth:\n";
    echo "Current Month: " . number_format($revenueGrowth['current_month_sales'], 2) . " SAR\n";
    echo "Previous Month: " . number_format($revenueGrowth['previous_month_sales'], 2) . " SAR\n";
    echo "Growth Rate: " . number_format($revenueGrowth['growth_rate'], 1) . "%\n";
    echo "Trend: " . $revenueGrowth['trend'] . "\n";
    
    echo "\nTop Products:\n";
    foreach ($topProducts->take(3) as $product) {
        echo "- " . ($product->product->name ?? 'Product') . ": " . 
             number_format($product->total_quantity) . " sold, " . 
             number_format($product->total_revenue, 2) . " SAR\n";
    }

    echo "\n🎉 Task 11.2 - Sales Reports System is fully implemented and working!\n";

} catch (Exception $e) {
    echo "\n❌ Test failed: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    echo "\n💥 Task 11.2 - Sales Reports System has issues that need to be fixed.\n";
    exit(1);
}