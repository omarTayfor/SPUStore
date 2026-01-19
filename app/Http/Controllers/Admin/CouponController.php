<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class CouponController extends Controller
{
    /**
     * Display a listing of coupons
     */
    public function index(Request $request): View
    {
        $query = Coupon::query();

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Filter by validity
        if ($request->filled('validity')) {
            if ($request->validity === 'valid') {
                $query->valid();
            } elseif ($request->validity === 'expired') {
                $query->where('expires_at', '<', now());
            } elseif ($request->validity === 'not_started') {
                $query->where('starts_at', '>', now());
            }
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Search by code
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('code', 'like', '%' . $search . '%');
        }

        // Sort by specified column
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if (in_array($sortBy, ['code', 'type', 'value', 'used_count', 'expires_at', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->latest();
        }

        $coupons = $query->paginate(15)->withQueryString();

        // Add computed properties for each coupon
        $coupons->getCollection()->transform(function ($coupon) {
            $coupon->status_text = $this->getCouponStatusText($coupon);
            $coupon->usage_percentage = $coupon->usage_limit ? 
                round(($coupon->used_count / $coupon->usage_limit) * 100, 1) : 0;
            return $coupon;
        });

        return view('admin.coupons.index', compact('coupons'));
    }

    /**
     * Show the form for creating a new coupon
     */
    public function create(): View
    {
        return view('admin.coupons.create');
    }

    /**
     * Store a newly created coupon
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:50|unique:coupons,code|regex:/^[A-Z0-9_-]+$/',
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0.01',
            'minimum_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1|max:10000',
            'starts_at' => 'nullable|date|after_or_equal:today',
            'expires_at' => 'nullable|date|after:starts_at',
            'is_active' => 'boolean',
        ], [
            'code.required' => 'كود الكوبون مطلوب',
            'code.unique' => 'كود الكوبون موجود مسبقاً',
            'code.regex' => 'كود الكوبون يجب أن يحتوي على أحرف إنجليزية كبيرة وأرقام فقط',
            'type.required' => 'نوع الخصم مطلوب',
            'type.in' => 'نوع الخصم يجب أن يكون مبلغ ثابت أو نسبة مئوية',
            'value.required' => 'قيمة الخصم مطلوبة',
            'value.numeric' => 'قيمة الخصم يجب أن تكون رقماً',
            'value.min' => 'قيمة الخصم يجب أن تكون أكبر من صفر',
            'usage_limit.integer' => 'حد الاستخدام يجب أن يكون رقماً صحيحاً',
            'usage_limit.min' => 'حد الاستخدام يجب أن يكون على الأقل 1',
            'starts_at.date' => 'تاريخ البداية غير صحيح',
            'starts_at.after_or_equal' => 'تاريخ البداية يجب أن يكون اليوم أو بعده',
            'expires_at.date' => 'تاريخ الانتهاء غير صحيح',
            'expires_at.after' => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ البداية',
        ]);

        // Additional validation for percentage type
        if ($request->type === 'percentage' && $request->value > 100) {
            $validator->errors()->add('value', 'نسبة الخصم لا يمكن أن تكون أكثر من 100%');
        }

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        
        // Convert code to uppercase
        $data['code'] = strtoupper($data['code']);
        
        // Set default values
        $data['minimum_amount'] = $data['minimum_amount'] ?? 0;
        $data['is_active'] = $request->has('is_active');
        $data['used_count'] = 0;

        // Parse dates
        if ($data['starts_at']) {
            $data['starts_at'] = Carbon::parse($data['starts_at']);
        }
        if ($data['expires_at']) {
            $data['expires_at'] = Carbon::parse($data['expires_at'])->endOfDay();
        }

        Coupon::create($data);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'تم إنشاء الكوبون بنجاح');
    }

    /**
     * Display the specified coupon
     */
    public function show(Coupon $coupon): View
    {
        // Get usage statistics
        $stats = [
            'total_usage' => $coupon->used_count,
            'remaining_usage' => $coupon->usage_limit ? ($coupon->usage_limit - $coupon->used_count) : null,
            'usage_percentage' => $coupon->usage_limit ? 
                round(($coupon->used_count / $coupon->usage_limit) * 100, 1) : 0,
            'days_until_expiry' => $coupon->expires_at ? 
                now()->diffInDays($coupon->expires_at, false) : null,
            'is_valid' => $coupon->isValid(),
            'can_be_used' => $coupon->canBeUsed(),
            'status_text' => $this->getCouponStatusText($coupon),
        ];

        // Get recent orders that used this coupon (if Order model has coupon relationship)
        $recentOrders = collect(); // Placeholder - will be implemented when Order model is ready

        return view('admin.coupons.show', compact('coupon', 'stats', 'recentOrders'));
    }

    /**
     * Show the form for editing the specified coupon
     */
    public function edit(Coupon $coupon): View
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    /**
     * Update the specified coupon
     */
    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('coupons', 'code')->ignore($coupon->id)
            ],
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0.01',
            'minimum_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1|max:10000',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
            'is_active' => 'boolean',
        ], [
            'code.required' => 'كود الكوبون مطلوب',
            'code.unique' => 'كود الكوبون موجود مسبقاً',
            'code.regex' => 'كود الكوبون يجب أن يحتوي على أحرف إنجليزية كبيرة وأرقام فقط',
            'type.required' => 'نوع الخصم مطلوب',
            'value.required' => 'قيمة الخصم مطلوبة',
            'value.numeric' => 'قيمة الخصم يجب أن تكون رقماً',
            'expires_at.after' => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ البداية',
        ]);

        // Additional validation for percentage type
        if ($request->type === 'percentage' && $request->value > 100) {
            $validator->errors()->add('value', 'نسبة الخصم لا يمكن أن تكون أكثر من 100%');
        }

        // Don't allow reducing usage limit below current usage
        if ($request->usage_limit && $request->usage_limit < $coupon->used_count) {
            $validator->errors()->add('usage_limit', 
                "حد الاستخدام لا يمكن أن يكون أقل من عدد الاستخدامات الحالية ({$coupon->used_count})");
        }

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        
        // Convert code to uppercase
        $data['code'] = strtoupper($data['code']);
        
        // Set default values
        $data['minimum_amount'] = $data['minimum_amount'] ?? 0;
        $data['is_active'] = $request->has('is_active');

        // Parse dates
        if ($data['starts_at']) {
            $data['starts_at'] = Carbon::parse($data['starts_at']);
        }
        if ($data['expires_at']) {
            $data['expires_at'] = Carbon::parse($data['expires_at'])->endOfDay();
        }

        $coupon->update($data);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'تم تحديث الكوبون بنجاح');
    }

    /**
     * Remove the specified coupon
     */
    public function destroy(Coupon $coupon): RedirectResponse
    {
        // Check if coupon has been used
        if ($coupon->used_count > 0) {
            return redirect()->back()
                ->with('error', "لا يمكن حذف الكوبون لأنه تم استخدامه {$coupon->used_count} مرة");
        }

        $coupon->delete();

        return redirect()->route('admin.coupons.index')
            ->with('success', 'تم حذف الكوبون بنجاح');
    }

    /**
     * Toggle the active status of a coupon
     */
    public function toggleStatus(Coupon $coupon): RedirectResponse
    {
        $coupon->update([
            'is_active' => !$coupon->is_active
        ]);

        $status = $coupon->is_active ? 'تفعيل' : 'إلغاء تفعيل';
        
        return redirect()->back()
            ->with('success', "تم {$status} الكوبون بنجاح");
    }

    /**
     * Bulk update coupons status
     */
    public function bulkUpdateStatus(Request $request): RedirectResponse
    {
        $request->validate([
            'coupon_ids' => 'required|array',
            'coupon_ids.*' => 'exists:coupons,id',
            'status' => 'required|boolean'
        ]);

        $count = Coupon::whereIn('id', $request->coupon_ids)
            ->update(['is_active' => $request->status]);

        $statusText = $request->status ? 'تفعيل' : 'إلغاء تفعيل';
        
        return redirect()->back()
            ->with('success', "تم {$statusText} {$count} كوبون بنجاح");
    }

    /**
     * Generate a random coupon code
     */
    public function generateCode(): \Illuminate\Http\JsonResponse
    {
        do {
            $code = 'SAVE' . strtoupper(substr(md5(uniqid()), 0, 6));
        } while (Coupon::where('code', $code)->exists());

        return response()->json(['code' => $code]);
    }

    /**
     * Validate coupon code (AJAX)
     */
    public function validateCode(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'code' => 'required|string',
            'amount' => 'nullable|numeric|min:0',
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'كود الكوبون غير صحيح'
            ]);
        }

        if (!$coupon->canBeUsed()) {
            $message = 'الكوبون غير متاح للاستخدام';
            
            if (!$coupon->is_active) {
                $message = 'الكوبون غير نشط';
            } elseif ($coupon->starts_at && $coupon->starts_at->isFuture()) {
                $message = 'الكوبون لم يبدأ بعد';
            } elseif ($coupon->expires_at && $coupon->expires_at->isPast()) {
                $message = 'انتهت صلاحية الكوبون';
            } elseif ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
                $message = 'تم استنفاد عدد مرات استخدام الكوبون';
            }

            return response()->json([
                'valid' => false,
                'message' => $message
            ]);
        }

        $amount = $request->amount ?? 0;
        
        if ($amount < $coupon->minimum_amount) {
            return response()->json([
                'valid' => false,
                'message' => "الحد الأدنى للطلب هو {$coupon->minimum_amount} ريال"
            ]);
        }

        $discount = $coupon->calculateDiscount($amount);

        return response()->json([
            'valid' => true,
            'message' => 'الكوبون صالح للاستخدام',
            'coupon' => [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'type' => $coupon->type,
                'value' => $coupon->value,
                'minimum_amount' => $coupon->minimum_amount,
                'discount_amount' => $discount,
            ]
        ]);
    }

    /**
     * Get coupon statistics
     */
    public function statistics(): View
    {
        $stats = [
            'total_coupons' => Coupon::count(),
            'active_coupons' => Coupon::active()->count(),
            'valid_coupons' => Coupon::valid()->count(),
            'expired_coupons' => Coupon::where('expires_at', '<', now())->count(),
            'used_coupons' => Coupon::where('used_count', '>', 0)->count(),
            'total_usage' => Coupon::sum('used_count'),
            'average_usage' => Coupon::where('used_count', '>', 0)->avg('used_count'),
        ];

        // Top used coupons
        $topCoupons = Coupon::where('used_count', '>', 0)
            ->orderBy('used_count', 'desc')
            ->take(10)
            ->get();

        // Recent coupons
        $recentCoupons = Coupon::latest()->take(10)->get();

        // Expiring soon
        $expiringSoon = Coupon::active()
            ->where('expires_at', '>', now())
            ->where('expires_at', '<=', now()->addDays(7))
            ->orderBy('expires_at')
            ->get();

        return view('admin.coupons.statistics', compact(
            'stats', 'topCoupons', 'recentCoupons', 'expiringSoon'
        ));
    }

    /**
     * Show detailed coupon usage reports with filters
     */
    public function reports(Request $request): View
    {
        // Get filter parameters
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $couponId = $request->get('coupon_id');
        $type = $request->get('type');

        // Build query for orders with coupons
        $ordersQuery = \App\Models\Order::whereNotNull('coupon_id')
            ->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);

        if ($couponId) {
            $ordersQuery->where('coupon_id', $couponId);
        }

        // Get orders with coupon relationships
        $orders = $ordersQuery->with(['coupon', 'user'])->get();

        // Calculate summary statistics
        $summary = [
            'total_orders' => $orders->count(),
            'total_savings' => $orders->sum('discount_amount'),
            'average_discount' => $orders->avg('discount_amount') ?? 0,
            'unique_coupons' => $orders->unique('coupon_id')->count(),
            'unique_customers' => $orders->unique('user_id')->count(),
        ];

        // Group by coupon for detailed breakdown
        $couponBreakdown = $orders->groupBy('coupon_id')->map(function ($orderGroup) {
            $coupon = $orderGroup->first()->coupon;
            return [
                'coupon' => $coupon,
                'usage_count' => $orderGroup->count(),
                'total_savings' => $orderGroup->sum('discount_amount'),
                'average_discount' => $orderGroup->avg('discount_amount'),
                'unique_customers' => $orderGroup->unique('user_id')->count(),
                'orders' => $orderGroup->take(5), // Show recent 5 orders
            ];
        })->sortByDesc('total_savings');

        // Daily usage for chart
        $dailyUsage = $orders->groupBy(function ($order) {
            return $order->created_at->format('Y-m-d');
        })->map(function ($dayOrders) {
            return [
                'orders_count' => $dayOrders->count(),
                'total_savings' => $dayOrders->sum('discount_amount'),
                'unique_coupons' => $dayOrders->unique('coupon_id')->count(),
            ];
        })->sortKeys();

        // Get all coupons for filter dropdown
        $allCoupons = Coupon::orderBy('code')->get();

        return view('admin.coupons.reports', compact(
            'summary', 'couponBreakdown', 'dailyUsage', 'allCoupons',
            'startDate', 'endDate', 'couponId', 'type'
        ));
    }

    /**
     * Export coupon usage report to Excel
     */
    public function exportReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'required|in:excel,csv',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        // Get orders with coupons in the date range
        $orders = \App\Models\Order::whereNotNull('coupon_id')
            ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->with(['coupon', 'user'])
            ->get();

        // Prepare data for export
        $exportData = [];
        
        // Summary section
        $exportData[] = ['تقرير استخدام الكوبونات'];
        $exportData[] = ['الفترة:', $startDate->format('Y-m-d') . ' إلى ' . $endDate->format('Y-m-d')];
        $exportData[] = ['تاريخ التصدير:', now()->format('Y-m-d H:i:s')];
        $exportData[] = []; // Empty row

        // Summary statistics
        $exportData[] = ['الملخص'];
        $exportData[] = ['إجمالي الطلبات:', $orders->count()];
        $exportData[] = ['إجمالي التوفير:', number_format($orders->sum('discount_amount'), 2) . ' ريال'];
        $exportData[] = ['متوسط الخصم:', number_format($orders->avg('discount_amount') ?? 0, 2) . ' ريال'];
        $exportData[] = ['عدد الكوبونات المستخدمة:', $orders->unique('coupon_id')->count()];
        $exportData[] = ['عدد العملاء:', $orders->unique('user_id')->count()];
        $exportData[] = []; // Empty row

        // Detailed breakdown by coupon
        $exportData[] = ['تفصيل الكوبونات'];
        $exportData[] = ['كود الكوبون', 'نوع الخصم', 'قيمة الخصم', 'عدد الاستخدامات', 'إجمالي التوفير', 'متوسط الخصم', 'عدد العملاء'];

        $couponBreakdown = $orders->groupBy('coupon_id')->map(function ($orderGroup) {
            $coupon = $orderGroup->first()->coupon;
            return [
                'code' => $coupon->code,
                'type' => $coupon->type === 'fixed' ? 'مبلغ ثابت' : 'نسبة مئوية',
                'value' => $coupon->type === 'fixed' ? 
                    number_format($coupon->value, 2) . ' ريال' : 
                    number_format($coupon->value, 1) . '%',
                'usage_count' => $orderGroup->count(),
                'total_savings' => number_format($orderGroup->sum('discount_amount'), 2),
                'average_discount' => number_format($orderGroup->avg('discount_amount'), 2),
                'unique_customers' => $orderGroup->unique('user_id')->count(),
            ];
        })->sortByDesc('usage_count');

        foreach ($couponBreakdown as $breakdown) {
            $exportData[] = [
                $breakdown['code'],
                $breakdown['type'],
                $breakdown['value'],
                $breakdown['usage_count'],
                $breakdown['total_savings'] . ' ريال',
                $breakdown['average_discount'] . ' ريال',
                $breakdown['unique_customers']
            ];
        }

        $exportData[] = []; // Empty row

        // Daily usage
        $exportData[] = ['الاستخدام اليومي'];
        $exportData[] = ['التاريخ', 'عدد الطلبات', 'إجمالي التوفير', 'عدد الكوبونات'];

        $dailyUsage = $orders->groupBy(function ($order) {
            return $order->created_at->format('Y-m-d');
        })->map(function ($dayOrders, $date) {
            return [
                'date' => $date,
                'orders_count' => $dayOrders->count(),
                'total_savings' => number_format($dayOrders->sum('discount_amount'), 2),
                'unique_coupons' => $dayOrders->unique('coupon_id')->count(),
            ];
        })->sortKeys();

        foreach ($dailyUsage as $day) {
            $exportData[] = [
                $day['date'],
                $day['orders_count'],
                $day['total_savings'] . ' ريال',
                $day['unique_coupons']
            ];
        }

        // Create filename
        $filename = 'coupon_usage_report_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d');

        if ($request->format === 'excel') {
            return $this->exportToExcel($exportData, $filename);
        } else {
            return $this->exportToCsv($exportData, $filename);
        }
    }

    /**
     * Export data to Excel format
     */
    private function exportToExcel(array $data, string $filename)
    {
        // For now, we'll export as CSV since Excel export requires additional packages
        // In a real implementation, you would use Laravel Excel package
        return $this->exportToCsv($data, $filename);
    }

    /**
     * Export data to CSV format
     */
    private function exportToCsv(array $data, string $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            foreach ($data as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get coupon status text
     */
    private function getCouponStatusText(Coupon $coupon): string
    {
        if (!$coupon->is_active) {
            return 'غير نشط';
        }

        if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
            return 'لم يبدأ بعد';
        }

        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return 'منتهي الصلاحية';
        }

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return 'مستنفد';
        }

        return 'نشط';
    }
}