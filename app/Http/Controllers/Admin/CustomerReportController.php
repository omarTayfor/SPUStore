<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display top customers report
     */
    public function topCustomers(Request $request): View
    {
        $filters = $this->getFilters($request);
        $limit = $request->get('limit', 20);
        
        $topCustomers = $this->reportService->getTopCustomers($limit);
        
        // Add additional customer analytics
        foreach ($topCustomers as $customer) {
            $customer->first_order_date = Order::where('user_id', $customer->id)
                                               ->where('status', '!=', 'cancelled')
                                               ->min('created_at');
            $customer->last_order_date = Order::where('user_id', $customer->id)
                                              ->where('status', '!=', 'cancelled')
                                              ->max('created_at');
            $customer->average_order_value = $customer->orders_count > 0 ? 
                                           $customer->total_spent / $customer->orders_count : 0;
        }
        
        return view('admin.reports.customers.top-customers', compact(
            'topCustomers',
            'filters',
            'limit'
        ));
    }

    /**
     * Display customer analytics report
     */
    public function analytics(Request $request): View
    {
        $filters = $this->getFilters($request);
        
        // Get customer acquisition data
        $acquisitionData = $this->reportService->getCustomerAcquisitionData(12);
        
        // Get customer segmentation
        $customerSegmentation = $this->getCustomerSegmentation($filters);
        
        // Get customer lifetime value
        $lifetimeValueData = $this->getCustomerLifetimeValue($filters);
        
        // Get repeat customer rate
        $repeatCustomerRate = $this->getRepeatCustomerRate($filters);
        
        return view('admin.reports.customers.analytics', compact(
            'acquisitionData',
            'customerSegmentation',
            'lifetimeValueData',
            'repeatCustomerRate',
            'filters'
        ));
    }

    /**
     * Display customer activity report
     */
    public function activity(Request $request): View
    {
        $filters = $this->getFilters($request);
        
        // Get active customers (customers who made orders in the last 30 days)
        $activeCustomers = $this->getActiveCustomers(30);
        
        // Get inactive customers (customers who haven't ordered in the last 90 days)
        $inactiveCustomers = $this->getInactiveCustomers(90);
        
        // Get new customers (registered in the last 30 days)
        $newCustomers = $this->getNewCustomers(30);
        
        return view('admin.reports.customers.activity', compact(
            'activeCustomers',
            'inactiveCustomers',
            'newCustomers',
            'filters'
        ));
    }

    /**
     * Display customer orders report
     */
    public function orders(Request $request): View
    {
        $filters = $this->getFilters($request);
        $customerId = $request->get('customer_id');
        
        if ($customerId) {
            $customer = User::findOrFail($customerId);
            $orders = Order::where('user_id', $customerId)
                          ->with(['items.product'])
                          ->orderBy('created_at', 'desc')
                          ->paginate(20);
            
            $customerStats = [
                'total_orders' => Order::where('user_id', $customerId)->count(),
                'total_spent' => Order::where('user_id', $customerId)
                                     ->where('status', '!=', 'cancelled')
                                     ->sum('total_amount'),
                'average_order_value' => Order::where('user_id', $customerId)
                                             ->where('status', '!=', 'cancelled')
                                             ->avg('total_amount'),
                'first_order' => Order::where('user_id', $customerId)->min('created_at'),
                'last_order' => Order::where('user_id', $customerId)->max('created_at'),
            ];
            
            return view('admin.reports.customers.customer-orders', compact(
                'customer',
                'orders',
                'customerStats',
                'filters'
            ));
        }
        
        // Show customer selection page
        $customers = User::where(function($query) {
                $query->where('role', '!=', 'admin')->orWhereNull('role');
            })
            ->withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->paginate(20);
        
        return view('admin.reports.customers.select-customer', compact('customers', 'filters'));
    }

    /**
     * Export customers report
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'top_customers');
        $format = $request->get('format', 'excel');
        $filters = $this->getFilters($request);
        
        $data = $this->getExportData($type, $filters, $request);
        
        if ($format === 'pdf') {
            return $this->exportToPdf($data, $type, $filters);
        }
        
        return $this->exportToExcel($data, $type, $filters);
    }

    /**
     * Get filters from request
     */
    private function getFilters(Request $request): array
    {
        return [
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'city' => $request->get('city'),
            'status' => $request->get('status'),
        ];
    }

    /**
     * Get customer segmentation data
     */
    private function getCustomerSegmentation(array $filters): array
    {
        $segments = [
            'high_value' => User::select('users.*')
                ->leftJoin('orders', function($join) {
                    $join->on('users.id', '=', 'orders.user_id')
                         ->where('orders.status', '!=', 'cancelled');
                })
                ->where(function($query) {
                    $query->where('users.role', '!=', 'admin')->orWhereNull('users.role');
                })
                ->groupBy('users.id')
                ->havingRaw('COALESCE(SUM(orders.total_amount), 0) >= 1000')
                ->count(),
                
            'medium_value' => User::select('users.*')
                ->leftJoin('orders', function($join) {
                    $join->on('users.id', '=', 'orders.user_id')
                         ->where('orders.status', '!=', 'cancelled');
                })
                ->where(function($query) {
                    $query->where('users.role', '!=', 'admin')->orWhereNull('users.role');
                })
                ->groupBy('users.id')
                ->havingRaw('COALESCE(SUM(orders.total_amount), 0) >= 500 AND COALESCE(SUM(orders.total_amount), 0) < 1000')
                ->count(),
                
            'low_value' => User::select('users.*')
                ->leftJoin('orders', function($join) {
                    $join->on('users.id', '=', 'orders.user_id')
                         ->where('orders.status', '!=', 'cancelled');
                })
                ->where(function($query) {
                    $query->where('users.role', '!=', 'admin')->orWhereNull('users.role');
                })
                ->groupBy('users.id')
                ->havingRaw('COALESCE(SUM(orders.total_amount), 0) < 500')
                ->count(),
        ];
        
        return $segments;
    }

    /**
     * Get customer lifetime value data
     */
    private function getCustomerLifetimeValue(array $filters): array
    {
        $avgLifetimeValue = User::select(DB::raw('AVG(customer_totals.total_spent) as avg_ltv'))
            ->fromSub(function ($query) {
                $query->select('users.id', DB::raw('COALESCE(SUM(orders.total_amount), 0) as total_spent'))
                    ->from('users')
                    ->leftJoin('orders', function($join) {
                        $join->on('users.id', '=', 'orders.user_id')
                             ->where('orders.status', '!=', 'cancelled');
                    })
                    ->where(function($q) {
                        $q->where('users.role', '!=', 'admin')->orWhereNull('users.role');
                    })
                    ->groupBy('users.id');
            }, 'customer_totals')
            ->value('avg_ltv') ?? 0;
        
        return [
            'average_lifetime_value' => $avgLifetimeValue,
        ];
    }

    /**
     * Get repeat customer rate
     */
    private function getRepeatCustomerRate(array $filters): array
    {
        $totalCustomers = User::where(function($query) {
                $query->where('role', '!=', 'admin')->orWhereNull('role');
            })
            ->whereHas('orders')
            ->count();
        
        $repeatCustomers = User::where(function($query) {
                $query->where('role', '!=', 'admin')->orWhereNull('role');
            })
            ->whereHas('orders', function($query) {
                $query->havingRaw('COUNT(*) > 1');
            })
            ->count();
        
        $repeatRate = $totalCustomers > 0 ? ($repeatCustomers / $totalCustomers) * 100 : 0;
        
        return [
            'total_customers' => $totalCustomers,
            'repeat_customers' => $repeatCustomers,
            'repeat_rate' => $repeatRate,
        ];
    }

    /**
     * Get active customers
     */
    private function getActiveCustomers(int $days): int
    {
        $cutoffDate = Carbon::now()->subDays($days);
        
        return User::where(function($query) {
                $query->where('role', '!=', 'admin')->orWhereNull('role');
            })
            ->whereHas('orders', function($query) use ($cutoffDate) {
                $query->where('created_at', '>=', $cutoffDate);
            })
            ->count();
    }

    /**
     * Get inactive customers
     */
    private function getInactiveCustomers(int $days): int
    {
        $cutoffDate = Carbon::now()->subDays($days);
        
        return User::where(function($query) {
                $query->where('role', '!=', 'admin')->orWhereNull('role');
            })
            ->whereHas('orders')
            ->whereDoesntHave('orders', function($query) use ($cutoffDate) {
                $query->where('created_at', '>=', $cutoffDate);
            })
            ->count();
    }

    /**
     * Get new customers
     */
    private function getNewCustomers(int $days): int
    {
        $cutoffDate = Carbon::now()->subDays($days);
        
        return User::where(function($query) {
                $query->where('role', '!=', 'admin')->orWhereNull('role');
            })
            ->where('created_at', '>=', $cutoffDate)
            ->count();
    }

    /**
     * Get export data based on type
     */
    private function getExportData(string $type, array $filters, Request $request): array
    {
        switch ($type) {
            case 'top_customers':
                $limit = $request->get('limit', 50);
                $customers = $this->reportService->getTopCustomers($limit);
                return $customers->map(function ($customer) {
                    return [
                        'name' => $customer->name,
                        'email' => $customer->email,
                        'phone' => $customer->phone ?? 'N/A',
                        'city' => $customer->city ?? 'N/A',
                        'orders_count' => $customer->orders_count,
                        'total_spent' => $customer->total_spent,
                        'average_order_value' => $customer->orders_count > 0 ? 
                                               $customer->total_spent / $customer->orders_count : 0,
                        'registration_date' => $customer->created_at->format('Y-m-d'),
                    ];
                })->toArray();
                
            case 'all_customers':
                $customers = User::where(function($query) {
                        $query->where('role', '!=', 'admin')->orWhereNull('role');
                    })
                    ->withCount('orders')
                    ->with(['orders' => function($query) {
                        $query->where('status', '!=', 'cancelled');
                    }])
                    ->get();
                    
                return $customers->map(function ($customer) {
                    $totalSpent = $customer->orders->sum('total_amount');
                    return [
                        'name' => $customer->name,
                        'email' => $customer->email,
                        'phone' => $customer->phone ?? 'N/A',
                        'city' => $customer->city ?? 'N/A',
                        'orders_count' => $customer->orders_count,
                        'total_spent' => $totalSpent,
                        'average_order_value' => $customer->orders_count > 0 ? 
                                               $totalSpent / $customer->orders_count : 0,
                        'registration_date' => $customer->created_at->format('Y-m-d'),
                        'last_login' => $customer->last_login_at ? 
                                       $customer->last_login_at->format('Y-m-d') : 'N/A',
                    ];
                })->toArray();
                
            default:
                return [];
        }
    }

    /**
     * Export to Excel (CSV format)
     */
    private function exportToExcel(array $data, string $type, array $filters)
    {
        $filename = "customers_report_{$type}_" . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [];
        switch ($type) {
            case 'top_customers':
                $headers = ['الاسم', 'البريد الإلكتروني', 'الهاتف', 'المدينة', 'عدد الطلبات', 'إجمالي المشتريات', 'متوسط قيمة الطلب', 'تاريخ التسجيل'];
                break;
            case 'all_customers':
                $headers = ['الاسم', 'البريد الإلكتروني', 'الهاتف', 'المدينة', 'عدد الطلبات', 'إجمالي المشتريات', 'متوسط قيمة الطلب', 'تاريخ التسجيل', 'آخر دخول'];
                break;
        }
        
        $csvContent = "\xEF\xBB\xBF" . implode(',', $headers) . "\n";
        foreach ($data as $row) {
            $csvContent .= implode(',', array_map(function($field) {
                return '"' . str_replace('"', '""', $field) . '"';
            }, array_values($row))) . "\n";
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
        $filename = "customers_report_{$type}_" . date('Y-m-d_H-i-s') . '.pdf';
        
        $pdf = Pdf::loadView('admin.reports.customers.pdf', compact('data', 'type', 'filters'))
                  ->setPaper('a4', 'landscape');
        
        return $pdf->download($filename);
    }
}