<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display the admin dashboard
     */
    public function index(): View
    {
        $stats = $this->reportService->getDashboardStats();
        $monthlySales = $this->reportService->getMonthlySalesData(12);
        $dailySales = $this->reportService->getDailySalesData();
        $topProducts = $this->reportService->getTopSellingProducts(5);
        $topCustomers = $this->reportService->getTopCustomers(5);
        $recentOrders = $this->reportService->getRecentOrders(10);
        $orderStatusDistribution = $this->reportService->getOrderStatusDistribution();
        $salesByCategory = $this->reportService->getSalesByCategory();
        $lowStockProducts = $this->reportService->getLowStockProducts(10);
        $outOfStockProducts = $this->reportService->getOutOfStockProducts();
        $revenueGrowth = $this->reportService->getRevenueGrowthRate();
        $customerAcquisition = $this->reportService->getCustomerAcquisitionData(6);

        // Calculate comparison with previous periods
        $currentMonth = Carbon::now()->startOfMonth();
        $previousMonth = $currentMonth->copy()->subMonth();
        $monthComparison = $this->reportService->getSalesComparison(
            $currentMonth,
            $currentMonth->copy()->endOfMonth(),
            $previousMonth,
            $previousMonth->copy()->endOfMonth()
        );

        $currentWeek = Carbon::now()->startOfWeek();
        $previousWeek = $currentWeek->copy()->subWeek();
        $weekComparison = $this->reportService->getSalesComparison(
            $currentWeek,
            $currentWeek->copy()->endOfWeek(),
            $previousWeek,
            $previousWeek->copy()->endOfWeek()
        );

        return view('admin.dashboard.index', compact(
            'stats',
            'monthlySales',
            'dailySales',
            'topProducts',
            'topCustomers',
            'recentOrders',
            'orderStatusDistribution',
            'salesByCategory',
            'lowStockProducts',
            'outOfStockProducts',
            'revenueGrowth',
            'customerAcquisition',
            'monthComparison',
            'weekComparison'
        ));
    }

    /**
     * Get dashboard statistics via AJAX
     */
    public function getStats(): JsonResponse
    {
        $stats = $this->reportService->getDashboardStats();
        
        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get monthly sales data for charts
     */
    public function getMonthlySalesData(Request $request): JsonResponse
    {
        $months = $request->get('months', 12);
        $data = $this->reportService->getMonthlySalesData($months);
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get daily sales data for current month
     */
    public function getDailySalesData(): JsonResponse
    {
        $data = $this->reportService->getDailySalesData();
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get top selling products
     */
    public function getTopProducts(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 10);
        $products = $this->reportService->getTopSellingProducts($limit);
        
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Get top customers
     */
    public function getTopCustomers(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 10);
        $customers = $this->reportService->getTopCustomers($limit);
        
        return response()->json([
            'success' => true,
            'data' => $customers
        ]);
    }

    /**
     * Get order status distribution
     */
    public function getOrderStatusDistribution(): JsonResponse
    {
        $data = $this->reportService->getOrderStatusDistribution();
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get sales by category
     */
    public function getSalesByCategory(): JsonResponse
    {
        $data = $this->reportService->getSalesByCategory();
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get sales by brand
     */
    public function getSalesByBrand(): JsonResponse
    {
        $data = $this->reportService->getSalesByBrand();
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get low stock products
     */
    public function getLowStockProducts(Request $request): JsonResponse
    {
        $threshold = $request->get('threshold', 10);
        $products = $this->reportService->getLowStockProducts($threshold);
        
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Get sales comparison between periods
     */
    public function getSalesComparison(Request $request): JsonResponse
    {
        $request->validate([
            'start_date_1' => 'required|date',
            'end_date_1' => 'required|date|after_or_equal:start_date_1',
            'start_date_2' => 'required|date',
            'end_date_2' => 'required|date|after_or_equal:start_date_2',
        ]);

        $comparison = $this->reportService->getSalesComparison(
            Carbon::parse($request->start_date_1),
            Carbon::parse($request->end_date_1),
            Carbon::parse($request->start_date_2),
            Carbon::parse($request->end_date_2)
        );
        
        return response()->json([
            'success' => true,
            'data' => $comparison
        ]);
    }

    /**
     * Get customer acquisition data
     */
    public function getCustomerAcquisitionData(Request $request): JsonResponse
    {
        $months = $request->get('months', 12);
        $data = $this->reportService->getCustomerAcquisitionData($months);
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get revenue growth rate
     */
    public function getRevenueGrowthRate(): JsonResponse
    {
        $data = $this->reportService->getRevenueGrowthRate();
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Export dashboard data
     */
    public function exportData(Request $request)
    {
        $reportType = $request->get('type', 'dashboard');
        $format = $request->get('format', 'json');
        $filters = $request->except(['type', 'format']);
        
        $data = $this->reportService->exportReportData($reportType, $filters);
        
        if ($format === 'csv') {
            return $this->exportToCsv($data, $reportType);
        }
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Export data to CSV format
     */
    private function exportToCsv(array $data, string $reportType)
    {
        $filename = $reportType . '_report_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($data, $reportType) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            if (!empty($data)) {
                // Write headers
                if (is_array($data[0])) {
                    fputcsv($file, array_keys($data[0]));
                    
                    // Write data
                    foreach ($data as $row) {
                        fputcsv($file, $row);
                    }
                } else {
                    // Handle single dimensional array
                    fputcsv($file, ['Key', 'Value']);
                    foreach ($data as $key => $value) {
                        fputcsv($file, [$key, $value]);
                    }
                }
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Refresh dashboard cache
     */
    public function refreshCache(): JsonResponse
    {
        // Clear any cached data if using cache
        // This is a placeholder for cache clearing logic
        
        return response()->json([
            'success' => true,
            'message' => 'تم تحديث بيانات لوحة المعلومات بنجاح'
        ]);
    }
}