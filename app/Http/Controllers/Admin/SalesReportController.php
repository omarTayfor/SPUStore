<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class SalesReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display sales reports index
     */
    public function index(Request $request): View
    {
        $filters = $this->getFilters($request);
        
        // Get basic statistics
        $stats = $this->getSalesStats($filters);
        
        // Get sales data based on period
        $salesData = $this->getSalesData($filters);
        
        // Get comparison data
        $comparisonData = $this->getComparisonData($filters);
        
        // Get filter options
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        
        return view('admin.reports.sales.index', compact(
            'stats',
            'salesData',
            'comparisonData',
            'categories',
            'brands',
            'filters'
        ));
    }

    /**
     * Get daily sales report
     */
    public function daily(Request $request): View
    {
        $filters = $this->getFilters($request);
        $filters['period'] = 'daily';
        
        $startDate = Carbon::parse($filters['date_from'] ?? now()->startOfMonth());
        $endDate = Carbon::parse($filters['date_to'] ?? now()->endOfMonth());
        
        $dailyData = [];
        $currentDate = $startDate->copy();
        
        while ($currentDate <= $endDate) {
            $dayStart = $currentDate->copy()->startOfDay();
            $dayEnd = $currentDate->copy()->endOfDay();
            
            $dayStats = $this->getSalesStatsForPeriod($dayStart, $dayEnd, $filters);
            $dayStats['date'] = $currentDate->format('Y-m-d');
            $dayStats['day_name'] = $currentDate->translatedFormat('l');
            
            $dailyData[] = $dayStats;
            $currentDate->addDay();
        }
        
        $totalStats = $this->getSalesStats($filters);
        
        return view('admin.reports.sales.daily', compact(
            'dailyData',
            'totalStats',
            'filters',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Get weekly sales report
     */
    public function weekly(Request $request): View
    {
        $filters = $this->getFilters($request);
        $filters['period'] = 'weekly';
        
        $startDate = Carbon::parse($filters['date_from'] ?? now()->subWeeks(12));
        $endDate = Carbon::parse($filters['date_to'] ?? now());
        
        $weeklyData = [];
        $currentDate = $startDate->copy()->startOfWeek();
        
        while ($currentDate <= $endDate) {
            $weekStart = $currentDate->copy()->startOfWeek();
            $weekEnd = $currentDate->copy()->endOfWeek();
            
            $weekStats = $this->getSalesStatsForPeriod($weekStart, $weekEnd, $filters);
            $weekStats['week_start'] = $weekStart->format('Y-m-d');
            $weekStats['week_end'] = $weekEnd->format('Y-m-d');
            $weekStats['week_number'] = $weekStart->weekOfYear;
            
            $weeklyData[] = $weekStats;
            $currentDate->addWeek();
        }
        
        $totalStats = $this->getSalesStats($filters);
        
        return view('admin.reports.sales.weekly', compact(
            'weeklyData',
            'totalStats',
            'filters',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Get monthly sales report
     */
    public function monthly(Request $request): View
    {
        $filters = $this->getFilters($request);
        $filters['period'] = 'monthly';
        
        $months = $filters['months'] ?? 12;
        $monthlyData = $this->reportService->getMonthlySalesData($months);
        
        // Add detailed breakdown for each month
        foreach ($monthlyData as &$month) {
            $monthStart = Carbon::parse($month['month'] . '-01');
            $monthEnd = $monthStart->copy()->endOfMonth();
            
            $monthStats = $this->getSalesStatsForPeriod($monthStart, $monthEnd, $filters);
            $month = array_merge($month, $monthStats);
        }
        
        $totalStats = $this->getSalesStats($filters);
        
        return view('admin.reports.sales.monthly', compact(
            'monthlyData',
            'totalStats',
            'filters'
        ));
    }

    /**
     * Get sales by product report
     */
    public function byProduct(Request $request): View
    {
        $filters = $this->getFilters($request);
        
        $query = Product::select('products.*')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'cancelled');
        
        // Apply date filters
        if (!empty($filters['date_from'])) {
            $query->where('orders.created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->where('orders.created_at', '<=', $filters['date_to']);
        }
        
        // Apply category filter
        if (!empty($filters['category_id'])) {
            $query->where('products.category_id', $filters['category_id']);
        }
        
        // Apply brand filter
        if (!empty($filters['brand_id'])) {
            $query->where('products.brand_id', $filters['brand_id']);
        }
        
        $products = $query->selectRaw('
                products.*,
                COALESCE(SUM(order_items.quantity), 0) as total_quantity,
                COALESCE(SUM(order_items.total), 0) as total_revenue,
                COUNT(DISTINCT orders.id) as orders_count
            ')
            ->groupBy('products.id')
            ->orderBy('total_revenue', 'desc')
            ->paginate(20);
        
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        
        return view('admin.reports.sales.by-product', compact(
            'products',
            'categories',
            'brands',
            'filters'
        ));
    }

    /**
     * Get sales by category report
     */
    public function byCategory(Request $request): View
    {
        $filters = $this->getFilters($request);
        
        $categories = $this->reportService->getSalesByCategory();
        
        return view('admin.reports.sales.by-category', compact(
            'categories',
            'filters'
        ));
    }

    /**
     * Get sales by brand report
     */
    public function byBrand(Request $request): View
    {
        $filters = $this->getFilters($request);
        
        $brands = $this->reportService->getSalesByBrand();
        
        return view('admin.reports.sales.by-brand', compact(
            'brands',
            'filters'
        ));
    }

    /**
     * Export sales report
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'daily');
        $format = $request->get('format', 'excel');
        $filters = $this->getFilters($request);
        
        $data = $this->getExportData($type, $filters);
        
        if ($format === 'pdf') {
            return $this->exportToPdf($data, $type, $filters);
        }
        
        return $this->exportToExcel($data, $type, $filters);
    }

    /**
     * Get sales comparison between periods
     */
    public function comparison(Request $request): JsonResponse
    {
        $request->validate([
            'period1_start' => 'required|date',
            'period1_end' => 'required|date|after_or_equal:period1_start',
            'period2_start' => 'required|date',
            'period2_end' => 'required|date|after_or_equal:period2_start',
        ]);

        $comparison = $this->reportService->getSalesComparison(
            Carbon::parse($request->period1_start),
            Carbon::parse($request->period1_end),
            Carbon::parse($request->period2_start),
            Carbon::parse($request->period2_end)
        );
        
        return response()->json([
            'success' => true,
            'data' => $comparison
        ]);
    }

    /**
     * Get sales data for AJAX requests
     */
    public function getData(Request $request): JsonResponse
    {
        $type = $request->get('type', 'daily');
        $filters = $this->getFilters($request);
        
        $data = $this->getSalesDataByType($type, $filters);
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get filters from request
     */
    private function getFilters(Request $request): array
    {
        return [
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'category_id' => $request->get('category_id'),
            'brand_id' => $request->get('brand_id'),
            'period' => $request->get('period', 'daily'),
            'months' => $request->get('months', 12),
        ];
    }

    /**
     * Get sales statistics for given filters
     */
    private function getSalesStats(array $filters): array
    {
        $query = Order::where('status', '!=', 'cancelled');
        
        if (!empty($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }
        
        $totalSales = $query->sum('total_amount') ?? 0;
        $totalOrders = $query->count();
        $averageOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;
        
        return [
            'total_sales' => $totalSales,
            'total_orders' => $totalOrders,
            'average_order_value' => $averageOrderValue,
        ];
    }

    /**
     * Get sales statistics for specific period
     */
    private function getSalesStatsForPeriod(Carbon $startDate, Carbon $endDate, array $filters): array
    {
        $query = Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$startDate, $endDate]);
        
        $totalSales = $query->sum('total_amount') ?? 0;
        $totalOrders = $query->count();
        $averageOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;
        
        return [
            'total_sales' => $totalSales,
            'total_orders' => $totalOrders,
            'average_order_value' => $averageOrderValue,
        ];
    }

    /**
     * Get sales data based on filters
     */
    private function getSalesData(array $filters): array
    {
        $period = $filters['period'] ?? 'daily';
        
        return $this->getSalesDataByType($period, $filters);
    }

    /**
     * Get sales data by type
     */
    private function getSalesDataByType(string $type, array $filters): array
    {
        switch ($type) {
            case 'daily':
                return $this->reportService->getDailySalesData();
            case 'weekly':
                // Implement weekly data logic
                return [];
            case 'monthly':
                $months = $filters['months'] ?? 12;
                return $this->reportService->getMonthlySalesData($months);
            default:
                return [];
        }
    }

    /**
     * Get comparison data
     */
    private function getComparisonData(array $filters): array
    {
        $currentPeriod = [
            'start' => Carbon::parse($filters['date_from'] ?? now()->startOfMonth()),
            'end' => Carbon::parse($filters['date_to'] ?? now()->endOfMonth()),
        ];
        
        $previousPeriod = [
            'start' => $currentPeriod['start']->copy()->subMonth(),
            'end' => $currentPeriod['end']->copy()->subMonth(),
        ];
        
        return $this->reportService->getSalesComparison(
            $currentPeriod['start'],
            $currentPeriod['end'],
            $previousPeriod['start'],
            $previousPeriod['end']
        );
    }

    /**
     * Get export data
     */
    private function getExportData(string $type, array $filters): array
    {
        return $this->getSalesDataByType($type, $filters);
    }

    /**
     * Export to Excel
     */
    private function exportToExcel(array $data, string $type, array $filters)
    {
        $filename = "sales_report_{$type}_" . date('Y-m-d_H-i-s') . '.xlsx';
        
        // Create a simple array for Excel export
        $exportData = [];
        $headers = [];
        
        switch ($type) {
            case 'daily':
                $headers = ['التاريخ', 'المبيعات', 'عدد الطلبات', 'متوسط قيمة الطلب'];
                foreach ($data as $item) {
                    $exportData[] = [
                        $item['date'] ?? $item['day'],
                        $item['sales'],
                        $item['orders'],
                        $item['orders'] > 0 ? $item['sales'] / $item['orders'] : 0
                    ];
                }
                break;
            case 'monthly':
                $headers = ['الشهر', 'المبيعات', 'عدد الطلبات', 'متوسط قيمة الطلب'];
                foreach ($data as $item) {
                    $exportData[] = [
                        $item['month_name'],
                        $item['sales'],
                        $item['orders'],
                        $item['orders'] > 0 ? $item['sales'] / $item['orders'] : 0
                    ];
                }
                break;
        }
        
        // Create CSV content
        $csvContent = implode(',', $headers) . "\n";
        foreach ($exportData as $row) {
            $csvContent .= implode(',', $row) . "\n";
        }
        
        return response($csvContent)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Export to PDF
     */
    private function exportToPdf(array $data, string $type, array $filters)
    {
        $filename = "sales_report_{$type}_" . date('Y-m-d_H-i-s') . '.pdf';
        
        $pdf = Pdf::loadView('admin.reports.sales.pdf', compact('data', 'type', 'filters'));
        
        return $pdf->download($filename);
    }
}