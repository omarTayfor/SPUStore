<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportService
{
    /**
     * Get dashboard statistics
     */
    public function getDashboardStats(): array
    {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();
        $thisYear = Carbon::now()->startOfYear();

        return [
            'total_sales' => $this->getTotalSales(),
            'total_orders' => $this->getTotalOrders(),
            'total_customers' => $this->getTotalCustomers(),
            'total_products' => $this->getTotalProducts(),
            'today_sales' => $this->getSalesForPeriod($today, $today->copy()->endOfDay()),
            'today_orders' => $this->getOrdersForPeriod($today, $today->copy()->endOfDay()),
            'week_sales' => $this->getSalesForPeriod($thisWeek, $thisWeek->copy()->endOfWeek()),
            'week_orders' => $this->getOrdersForPeriod($thisWeek, $thisWeek->copy()->endOfWeek()),
            'month_sales' => $this->getSalesForPeriod($thisMonth, $thisMonth->copy()->endOfMonth()),
            'month_orders' => $this->getOrdersForPeriod($thisMonth, $thisMonth->copy()->endOfMonth()),
            'year_sales' => $this->getSalesForPeriod($thisYear, $thisYear->copy()->endOfYear()),
            'year_orders' => $this->getOrdersForPeriod($thisYear, $thisYear->copy()->endOfYear()),
        ];
    }

    /**
     * Get total sales amount
     */
    public function getTotalSales(): float
    {
        return Order::where('status', '!=', 'cancelled')
            ->sum('total_amount') ?? 0;
    }

    /**
     * Get total orders count
     */
    public function getTotalOrders(): int
    {
        return Order::count();
    }

    /**
     * Get total customers count
     */
    public function getTotalCustomers(): int
    {
        return User::where('role', '!=', 'admin')->orWhereNull('role')->count();
    }

    /**
     * Get total products count
     */
    public function getTotalProducts(): int
    {
        return Product::count();
    }

    /**
     * Get sales for specific period
     */
    public function getSalesForPeriod(Carbon $startDate, Carbon $endDate): float
    {
        return Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount') ?? 0;
    }

    /**
     * Get orders count for specific period
     */
    public function getOrdersForPeriod(Carbon $startDate, Carbon $endDate): int
    {
        return Order::whereBetween('created_at', [$startDate, $endDate])->count();
    }

    /**
     * Get monthly sales data for charts
     */
    public function getMonthlySalesData(int $months = 12): array
    {
        $data = [];
        $startDate = Carbon::now()->subMonths($months - 1)->startOfMonth();

        for ($i = 0; $i < $months; $i++) {
            $monthStart = $startDate->copy()->addMonths($i);
            $monthEnd = $monthStart->copy()->endOfMonth();
            
            $sales = $this->getSalesForPeriod($monthStart, $monthEnd);
            $orders = $this->getOrdersForPeriod($monthStart, $monthEnd);
            
            $data[] = [
                'month' => $monthStart->format('Y-m'),
                'month_name' => $monthStart->translatedFormat('F Y'),
                'sales' => $sales,
                'orders' => $orders,
            ];
        }

        return $data;
    }

    /**
     * Get daily sales data for current month
     */
    public function getDailySalesData(): array
    {
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        $data = [];

        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            $dayStart = $currentDate->copy()->startOfDay();
            $dayEnd = $currentDate->copy()->endOfDay();
            
            $sales = $this->getSalesForPeriod($dayStart, $dayEnd);
            $orders = $this->getOrdersForPeriod($dayStart, $dayEnd);
            
            $data[] = [
                'date' => $currentDate->format('Y-m-d'),
                'day' => $currentDate->format('d'),
                'sales' => $sales,
                'orders' => $orders,
            ];
            
            $currentDate->addDay();
        }

        return $data;
    }

    /**
     * Get top selling products
     */
    public function getTopSellingProducts(int $limit = 10): Collection
    {
        return OrderItem::select('product_id', DB::raw('SUM(quantity) as total_quantity'), DB::raw('SUM(total) as total_revenue'))
            ->with(['product'])
            ->groupBy('product_id')
            ->orderBy('total_quantity', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get top customers by purchase amount
     */
    public function getTopCustomers(int $limit = 10): Collection
    {
        return User::select('users.id', 'users.name', 'users.email', DB::raw('COUNT(orders.id) as orders_count'), DB::raw('COALESCE(SUM(orders.total_amount), 0) as total_spent'))
            ->leftJoin('orders', function($join) {
                $join->on('users.id', '=', 'orders.user_id')
                     ->where('orders.status', '!=', 'cancelled');
            })
            ->where(function($query) {
                $query->where('users.role', '!=', 'admin')->orWhereNull('users.role');
            })
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderBy('total_spent', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent orders
     */
    public function getRecentOrders(int $limit = 10): Collection
    {
        return Order::with(['user', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get order status distribution
     */
    public function getOrderStatusDistribution(): Collection
    {
        return Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();
    }

    /**
     * Get sales by category
     */
    public function getSalesByCategory(): Collection
    {
        return DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'cancelled')
            ->select('categories.name', DB::raw('SUM(order_items.total) as total_sales'), DB::raw('SUM(order_items.quantity) as total_quantity'))
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_sales', 'desc')
            ->get();
    }

    /**
     * Get sales by brand
     */
    public function getSalesByBrand(): Collection
    {
        return DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('brands', 'products.brand_id', '=', 'brands.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'cancelled')
            ->select('brands.name', DB::raw('SUM(order_items.total) as total_sales'), DB::raw('SUM(order_items.quantity) as total_quantity'))
            ->groupBy('brands.id', 'brands.name')
            ->orderBy('total_sales', 'desc')
            ->get();
    }

    /**
     * Get low stock products
     */
    public function getLowStockProducts(int $threshold = 10): Collection
    {
        return Product::where('stock_quantity', '<=', $threshold)
            ->where('stock_quantity', '>', 0)
            ->orderBy('stock_quantity', 'asc')
            ->get();
    }

    /**
     * Get out of stock products
     */
    public function getOutOfStockProducts(): Collection
    {
        return Product::where('stock_quantity', '<=', 0)
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    /**
     * Get sales comparison between periods
     */
    public function getSalesComparison(Carbon $startDate1, Carbon $endDate1, Carbon $startDate2, Carbon $endDate2): array
    {
        $period1Sales = $this->getSalesForPeriod($startDate1, $endDate1);
        $period1Orders = $this->getOrdersForPeriod($startDate1, $endDate1);
        
        $period2Sales = $this->getSalesForPeriod($startDate2, $endDate2);
        $period2Orders = $this->getOrdersForPeriod($startDate2, $endDate2);
        
        $salesChange = $period2Sales > 0 ? (($period1Sales - $period2Sales) / $period2Sales) * 100 : 0;
        $ordersChange = $period2Orders > 0 ? (($period1Orders - $period2Orders) / $period2Orders) * 100 : 0;
        
        return [
            'period1' => [
                'sales' => $period1Sales,
                'orders' => $period1Orders,
                'start_date' => $startDate1->format('Y-m-d'),
                'end_date' => $endDate1->format('Y-m-d'),
            ],
            'period2' => [
                'sales' => $period2Sales,
                'orders' => $period2Orders,
                'start_date' => $startDate2->format('Y-m-d'),
                'end_date' => $endDate2->format('Y-m-d'),
            ],
            'changes' => [
                'sales_change' => $salesChange,
                'orders_change' => $ordersChange,
                'sales_trend' => $salesChange > 0 ? 'up' : ($salesChange < 0 ? 'down' : 'stable'),
                'orders_trend' => $ordersChange > 0 ? 'up' : ($ordersChange < 0 ? 'down' : 'stable'),
            ]
        ];
    }

    /**
     * Get average order value
     */
    public function getAverageOrderValue(): float
    {
        $totalSales = $this->getTotalSales();
        $totalOrders = Order::where('status', '!=', 'cancelled')->count();
        
        return $totalOrders > 0 ? $totalSales / $totalOrders : 0;
    }

    /**
     * Get customer acquisition data
     */
    public function getCustomerAcquisitionData(int $months = 12): array
    {
        $data = [];
        $startDate = Carbon::now()->subMonths($months - 1)->startOfMonth();

        for ($i = 0; $i < $months; $i++) {
            $monthStart = $startDate->copy()->addMonths($i);
            $monthEnd = $monthStart->copy()->endOfMonth();
            
            $newCustomers = User::where(function($query) {
                    $query->where('role', '!=', 'admin')->orWhereNull('role');
                })
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();
            
            $data[] = [
                'month' => $monthStart->format('Y-m'),
                'month_name' => $monthStart->translatedFormat('F Y'),
                'new_customers' => $newCustomers,
            ];
        }

        return $data;
    }

    /**
     * Get revenue growth rate
     */
    public function getRevenueGrowthRate(): array
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $previousMonth = $currentMonth->copy()->subMonth();
        
        $currentMonthSales = $this->getSalesForPeriod($currentMonth, $currentMonth->copy()->endOfMonth());
        $previousMonthSales = $this->getSalesForPeriod($previousMonth, $previousMonth->copy()->endOfMonth());
        
        $growthRate = $previousMonthSales > 0 ? (($currentMonthSales - $previousMonthSales) / $previousMonthSales) * 100 : 0;
        
        return [
            'current_month_sales' => $currentMonthSales,
            'previous_month_sales' => $previousMonthSales,
            'growth_rate' => $growthRate,
            'trend' => $growthRate > 0 ? 'up' : ($growthRate < 0 ? 'down' : 'stable'),
        ];
    }

    /**
     * Export report data to array format
     */
    public function exportReportData(string $reportType, array $filters = []): array
    {
        switch ($reportType) {
            case 'dashboard':
                return $this->getDashboardStats();
            
            case 'monthly_sales':
                $months = $filters['months'] ?? 12;
                return $this->getMonthlySalesData($months);
            
            case 'top_products':
                $limit = $filters['limit'] ?? 10;
                return $this->getTopSellingProducts($limit)->toArray();
            
            case 'top_customers':
                $limit = $filters['limit'] ?? 10;
                return $this->getTopCustomers($limit)->toArray();
            
            case 'sales_by_category':
                return $this->getSalesByCategory()->toArray();
            
            case 'sales_by_brand':
                return $this->getSalesByBrand()->toArray();
            
            case 'low_stock':
                $threshold = $filters['threshold'] ?? 10;
                return $this->getLowStockProducts($threshold)->toArray();
            
            default:
                return [];
        }
    }
}