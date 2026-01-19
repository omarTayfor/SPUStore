<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CouponService;
use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CouponController extends Controller
{
    protected CouponService $couponService;

    public function __construct(CouponService $couponService)
    {
        $this->couponService = $couponService;
    }

    /**
     * Validate a coupon code
     */
    public function validateCoupon(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:50',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $user = Auth::user();
            $result = $this->couponService->validateCoupon(
                $request->input('code'),
                $request->input('amount'),
                $user
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => 'حدث خطأ في التحقق من الكوبون',
                'error_code' => 'VALIDATION_ERROR',
            ], 500);
        }
    }

    /**
     * Apply a coupon to an order
     */
    public function apply(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'coupon_code' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $order = Order::findOrFail($request->input('order_id'));
            
            // Check if user owns the order
            if (Auth::check() && $order->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح لك بتعديل هذا الطلب',
                ], 403);
            }

            $result = $this->couponService->applyCoupon($order, $request->input('coupon_code'));

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في تطبيق الكوبون',
                'error_code' => 'APPLICATION_ERROR',
            ], 500);
        }
    }

    /**
     * Remove a coupon from an order
     */
    public function remove(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $order = Order::findOrFail($request->input('order_id'));
            
            // Check if user owns the order
            if (Auth::check() && $order->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح لك بتعديل هذا الطلب',
                ], 403);
            }

            $result = $this->couponService->removeCoupon($order);

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في إلغاء الكوبون',
            ], 500);
        }
    }

    /**
     * Get active coupons
     */
    public function getActive(): JsonResponse
    {
        try {
            $coupons = $this->couponService->getActiveCoupons();

            return response()->json([
                'success' => true,
                'coupons' => $coupons->map(function ($coupon) {
                    return [
                        'id' => $coupon->id,
                        'code' => $coupon->code,
                        'type' => $coupon->type,
                        'value' => $coupon->value,
                        'minimum_amount' => $coupon->minimum_amount,
                        'expires_at' => $coupon->expires_at?->format('Y-m-d'),
                        'description' => $this->getCouponDescription($coupon),
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب الكوبونات',
            ], 500);
        }
    }

    /**
     * Get coupon recommendations for the authenticated user
     */
    public function getRecommendations(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'يجب تسجيل الدخول أولاً',
                ], 401);
            }

            $recommendations = $this->couponService->getCouponRecommendations(
                $user,
                $request->input('amount')
            );

            return response()->json([
                'success' => true,
                'recommendations' => $recommendations->map(function ($coupon) {
                    return [
                        'id' => $coupon->id,
                        'code' => $coupon->code,
                        'type' => $coupon->type,
                        'value' => $coupon->value,
                        'minimum_amount' => $coupon->minimum_amount,
                        'potential_discount' => $coupon->potential_discount,
                        'savings_percentage' => $coupon->savings_percentage,
                        'expires_at' => $coupon->expires_at?->format('Y-m-d'),
                        'description' => $this->getCouponDescription($coupon),
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب التوصيات',
            ], 500);
        }
    }

    /**
     * Bulk validate multiple coupons
     */
    public function bulkValidate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'codes' => 'required|array|min:1|max:10',
            'codes.*' => 'required|string|max:50',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $user = Auth::user();
            $result = $this->couponService->bulkValidateCoupons(
                $request->input('codes'),
                $request->input('amount'),
                $user
            );

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في التحقق من الكوبونات',
            ], 500);
        }
    }

    /**
     * Get coupon usage statistics (admin only)
     */
    public function getUsageStats(Request $request, int $couponId): JsonResponse
    {
        try {
            $coupon = Coupon::findOrFail($couponId);
            $stats = $this->couponService->getCouponUsageStats($coupon);

            return response()->json([
                'success' => true,
                'coupon' => [
                    'id' => $coupon->id,
                    'code' => $coupon->code,
                    'type' => $coupon->type,
                    'value' => $coupon->value,
                ],
                'stats' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب الإحصائيات',
            ], 500);
        }
    }

    /**
     * Get system-wide coupon statistics (admin only)
     */
    public function getSystemStats(): JsonResponse
    {
        try {
            $stats = $this->couponService->getSystemStats();

            return response()->json([
                'success' => true,
                'stats' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب إحصائيات النظام',
            ], 500);
        }
    }

    /**
     * Get top performing coupons (admin only)
     */
    public function getTopPerforming(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 10);
        
        if ($limit > 50) {
            $limit = 50;
        }

        try {
            $coupons = $this->couponService->getTopPerformingCoupons($limit);

            return response()->json([
                'success' => true,
                'coupons' => $coupons->map(function ($coupon) {
                    return [
                        'id' => $coupon->id,
                        'code' => $coupon->code,
                        'type' => $coupon->type,
                        'value' => $coupon->value,
                        'used_count' => $coupon->used_count,
                        'stats' => $coupon->stats,
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب الكوبونات الأعلى أداءً',
            ], 500);
        }
    }

    /**
     * Generate usage report for a date range (admin only)
     */
    public function generateReport(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $startDate = Carbon::parse($request->input('start_date'));
            $endDate = Carbon::parse($request->input('end_date'));

            // Limit the date range to prevent performance issues
            if ($startDate->diffInDays($endDate) > 365) {
                return response()->json([
                    'success' => false,
                    'message' => 'نطاق التاريخ لا يمكن أن يتجاوز 365 يوماً',
                ], 422);
            }

            $report = $this->couponService->generateUsageReport($startDate, $endDate);

            return response()->json([
                'success' => true,
                'report' => $report,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في إنشاء التقرير',
            ], 500);
        }
    }

    /**
     * Clean up expired coupons (admin only)
     */
    public function cleanupExpired(): JsonResponse
    {
        try {
            $count = $this->couponService->cleanupExpiredCoupons();

            return response()->json([
                'success' => true,
                'message' => "تم إلغاء تفعيل {$count} كوبون منتهي الصلاحية",
                'cleaned_count' => $count,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في تنظيف الكوبونات المنتهية',
            ], 500);
        }
    }

    /**
     * Get coupon description for display
     */
    private function getCouponDescription(Coupon $coupon): string
    {
        $description = '';
        
        if ($coupon->type === 'fixed') {
            $description = "خصم {$coupon->value} ريال";
        } else {
            $description = "خصم {$coupon->value}%";
        }

        if ($coupon->minimum_amount > 0) {
            $description .= " للطلبات أكثر من {$coupon->minimum_amount} ريال";
        }

        if ($coupon->expires_at) {
            $description .= " - ينتهي في {$coupon->expires_at->format('Y-m-d')}";
        }

        return $description;
    }
}