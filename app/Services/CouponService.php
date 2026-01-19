<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CouponService
{
    /**
     * Validate a coupon for use
     */
    public function validateCoupon(string $code, float $orderAmount, ?User $user = null): array
    {
        try {
            // Find the coupon
            $coupon = Coupon::where('code', strtoupper($code))->first();

            if (!$coupon) {
                return [
                    'valid' => false,
                    'message' => 'كود الكوبون غير صحيح',
                    'error_code' => 'COUPON_NOT_FOUND',
                    'coupon' => null,
                    'discount_amount' => 0,
                ];
            }

            // Check if coupon is active
            if (!$coupon->is_active) {
                return [
                    'valid' => false,
                    'message' => 'الكوبون غير نشط',
                    'error_code' => 'COUPON_INACTIVE',
                    'coupon' => $coupon,
                    'discount_amount' => 0,
                ];
            }

            // Check if coupon has started
            if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
                return [
                    'valid' => false,
                    'message' => 'الكوبون لم يبدأ بعد. يبدأ في: ' . $coupon->starts_at->format('Y-m-d'),
                    'error_code' => 'COUPON_NOT_STARTED',
                    'coupon' => $coupon,
                    'discount_amount' => 0,
                ];
            }

            // Check if coupon has expired
            if ($coupon->expires_at && $coupon->expires_at->isPast()) {
                return [
                    'valid' => false,
                    'message' => 'انتهت صلاحية الكوبون في: ' . $coupon->expires_at->format('Y-m-d'),
                    'error_code' => 'COUPON_EXPIRED',
                    'coupon' => $coupon,
                    'discount_amount' => 0,
                ];
            }

            // Check usage limit
            if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
                return [
                    'valid' => false,
                    'message' => 'تم استنفاد عدد مرات استخدام الكوبون',
                    'error_code' => 'COUPON_USAGE_LIMIT_EXCEEDED',
                    'coupon' => $coupon,
                    'discount_amount' => 0,
                ];
            }

            // Check minimum order amount
            if ($orderAmount < $coupon->minimum_amount) {
                return [
                    'valid' => false,
                    'message' => "الحد الأدنى للطلب هو {$coupon->minimum_amount} ريال. قيمة طلبك الحالية: {$orderAmount} ريال",
                    'error_code' => 'MINIMUM_AMOUNT_NOT_REACHED',
                    'coupon' => $coupon,
                    'discount_amount' => 0,
                ];
            }

            // Check if user has already used this coupon (if user is provided)
            if ($user && $this->hasUserUsedCoupon($user, $coupon)) {
                return [
                    'valid' => false,
                    'message' => 'لقد استخدمت هذا الكوبون من قبل',
                    'error_code' => 'COUPON_ALREADY_USED_BY_USER',
                    'coupon' => $coupon,
                    'discount_amount' => 0,
                ];
            }

            // Calculate discount
            $discountAmount = $this->calculateDiscount($coupon, $orderAmount);

            return [
                'valid' => true,
                'message' => 'الكوبون صالح للاستخدام',
                'error_code' => null,
                'coupon' => $coupon,
                'discount_amount' => $discountAmount,
                'final_amount' => max(0, $orderAmount - $discountAmount),
                'savings_percentage' => $orderAmount > 0 ? round(($discountAmount / $orderAmount) * 100, 2) : 0,
            ];

        } catch (\Exception $e) {
            Log::error('Error validating coupon: ' . $e->getMessage(), [
                'code' => $code,
                'order_amount' => $orderAmount,
                'user_id' => $user?->id,
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'valid' => false,
                'message' => 'حدث خطأ في التحقق من الكوبون',
                'error_code' => 'VALIDATION_ERROR',
                'coupon' => null,
                'discount_amount' => 0,
            ];
        }
    }

    /**
     * Apply a coupon to an order
     */
    public function applyCoupon(Order $order, string $couponCode): array
    {
        try {
            DB::beginTransaction();

            // Validate the coupon first
            $validation = $this->validateCoupon($couponCode, $order->total_amount, $order->user);

            if (!$validation['valid']) {
                DB::rollBack();
                return $validation;
            }

            $coupon = $validation['coupon'];
            $discountAmount = $validation['discount_amount'];

            // Update the order with coupon information
            $order->update([
                'coupon_id' => $coupon->id,
                'discount_amount' => $discountAmount,
                'total_amount' => max(0, $order->total_amount - $discountAmount),
            ]);

            // Increment the coupon usage count
            $coupon->increment('used_count');

            // Log the coupon usage
            $this->logCouponUsage($coupon, $order, $discountAmount);

            DB::commit();

            return [
                'success' => true,
                'message' => "تم تطبيق الكوبون بنجاح. وفرت {$discountAmount} ريال!",
                'coupon' => $coupon,
                'discount_amount' => $discountAmount,
                'original_amount' => $order->total_amount + $discountAmount,
                'final_amount' => $order->total_amount,
                'savings_percentage' => $validation['savings_percentage'],
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error applying coupon: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'coupon_code' => $couponCode,
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'حدث خطأ في تطبيق الكوبون',
                'error_code' => 'APPLICATION_ERROR',
                'coupon' => null,
                'discount_amount' => 0,
            ];
        }
    }

    /**
     * Remove a coupon from an order
     */
    public function removeCoupon(Order $order): array
    {
        try {
            DB::beginTransaction();

            if (!$order->coupon_id) {
                return [
                    'success' => false,
                    'message' => 'لا يوجد كوبون مطبق على هذا الطلب',
                ];
            }

            $coupon = Coupon::find($order->coupon_id);
            $discountAmount = $order->discount_amount;

            // Update the order
            $order->update([
                'coupon_id' => null,
                'discount_amount' => 0,
                'total_amount' => $order->total_amount + $discountAmount,
            ]);

            // Decrement the coupon usage count
            if ($coupon) {
                $coupon->decrement('used_count');
            }

            DB::commit();

            return [
                'success' => true,
                'message' => 'تم إلغاء الكوبون بنجاح',
                'original_discount' => $discountAmount,
                'new_total' => $order->total_amount,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error removing coupon: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'حدث خطأ في إلغاء الكوبون',
            ];
        }
    }

    /**
     * Get active and valid coupons
     */
    public function getActiveCoupons(): Collection
    {
        return Coupon::valid()->get();
    }

    /**
     * Get coupons that are expiring soon
     */
    public function getExpiringSoonCoupons(int $days = 7): Collection
    {
        return Coupon::active()
            ->where('expires_at', '>', now())
            ->where('expires_at', '<=', now()->addDays($days))
            ->orderBy('expires_at')
            ->get();
    }

    /**
     * Get coupon usage statistics
     */
    public function getCouponUsageStats(Coupon $coupon): array
    {
        $orders = Order::where('coupon_id', $coupon->id)->get();
        
        return [
            'total_usage' => $coupon->used_count,
            'remaining_usage' => $coupon->usage_limit ? ($coupon->usage_limit - $coupon->used_count) : null,
            'usage_percentage' => $coupon->usage_limit ? 
                round(($coupon->used_count / $coupon->usage_limit) * 100, 2) : 0,
            'total_savings' => $orders->sum('discount_amount'),
            'average_discount' => $orders->avg('discount_amount') ?? 0,
            'orders_count' => $orders->count(),
            'unique_customers' => $orders->unique('user_id')->count(),
            'first_used_at' => $orders->min('created_at'),
            'last_used_at' => $orders->max('created_at'),
            'days_until_expiry' => $coupon->expires_at ? 
                now()->diffInDays($coupon->expires_at, false) : null,
            'is_valid' => $coupon->isValid(),
            'can_be_used' => $coupon->canBeUsed(),
        ];
    }

    /**
     * Get overall coupon system statistics
     */
    public function getSystemStats(): array
    {
        $totalCoupons = Coupon::count();
        $activeCoupons = Coupon::active()->count();
        $validCoupons = Coupon::valid()->count();
        $expiredCoupons = Coupon::where('expires_at', '<', now())->count();
        $usedCoupons = Coupon::where('used_count', '>', 0)->count();
        
        $totalUsage = Coupon::sum('used_count');
        $totalSavings = Order::whereNotNull('coupon_id')->sum('discount_amount');
        $ordersWithCoupons = Order::whereNotNull('coupon_id')->count();
        $totalOrders = Order::count();

        return [
            'total_coupons' => $totalCoupons,
            'active_coupons' => $activeCoupons,
            'valid_coupons' => $validCoupons,
            'expired_coupons' => $expiredCoupons,
            'used_coupons' => $usedCoupons,
            'unused_coupons' => $totalCoupons - $usedCoupons,
            'total_usage' => $totalUsage,
            'total_savings' => $totalSavings,
            'average_usage' => $usedCoupons > 0 ? round($totalUsage / $usedCoupons, 2) : 0,
            'average_savings' => $ordersWithCoupons > 0 ? round($totalSavings / $ordersWithCoupons, 2) : 0,
            'coupon_adoption_rate' => $totalOrders > 0 ? round(($ordersWithCoupons / $totalOrders) * 100, 2) : 0,
            'expiring_soon' => $this->getExpiringSoonCoupons()->count(),
        ];
    }

    /**
     * Get top performing coupons
     */
    public function getTopPerformingCoupons(int $limit = 10): Collection
    {
        return Coupon::where('used_count', '>', 0)
            ->orderBy('used_count', 'desc')
            ->take($limit)
            ->get()
            ->map(function ($coupon) {
                $stats = $this->getCouponUsageStats($coupon);
                $coupon->stats = $stats;
                return $coupon;
            });
    }

    /**
     * Get coupons by performance metrics
     */
    public function getCouponsByPerformance(): array
    {
        $mostUsed = Coupon::orderBy('used_count', 'desc')->take(5)->get();
        $highestSavings = Order::select('coupon_id', DB::raw('SUM(discount_amount) as total_savings'))
            ->whereNotNull('coupon_id')
            ->groupBy('coupon_id')
            ->orderBy('total_savings', 'desc')
            ->take(5)
            ->with('coupon')
            ->get();

        return [
            'most_used' => $mostUsed,
            'highest_savings' => $highestSavings,
            'least_used' => Coupon::where('used_count', 0)->take(5)->get(),
            'expiring_soon' => $this->getExpiringSoonCoupons(7),
        ];
    }

    /**
     * Bulk validate multiple coupons
     */
    public function bulkValidateCoupons(array $codes, float $orderAmount, ?User $user = null): array
    {
        $results = [];
        
        foreach ($codes as $code) {
            $results[$code] = $this->validateCoupon($code, $orderAmount, $user);
        }

        // Find the best coupon (highest discount)
        $validCoupons = array_filter($results, fn($result) => $result['valid']);
        
        if (!empty($validCoupons)) {
            $bestCoupon = array_reduce($validCoupons, function ($best, $current) {
                return ($current['discount_amount'] > ($best['discount_amount'] ?? 0)) ? $current : $best;
            });

            return [
                'results' => $results,
                'valid_count' => count($validCoupons),
                'best_coupon' => $bestCoupon,
                'total_possible_savings' => array_sum(array_column($validCoupons, 'discount_amount')),
            ];
        }

        return [
            'results' => $results,
            'valid_count' => 0,
            'best_coupon' => null,
            'total_possible_savings' => 0,
        ];
    }

    /**
     * Generate coupon usage report for a date range
     */
    public function generateUsageReport(Carbon $startDate, Carbon $endDate): array
    {
        $orders = Order::whereNotNull('coupon_id')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['coupon', 'user'])
            ->get();

        $totalSavings = $orders->sum('discount_amount');
        $totalOrders = $orders->count();
        $uniqueCoupons = $orders->unique('coupon_id')->count();
        $uniqueCustomers = $orders->unique('user_id')->count();

        $couponBreakdown = $orders->groupBy('coupon_id')->map(function ($orderGroup) {
            $coupon = $orderGroup->first()->coupon;
            return [
                'coupon' => $coupon,
                'usage_count' => $orderGroup->count(),
                'total_savings' => $orderGroup->sum('discount_amount'),
                'average_discount' => $orderGroup->avg('discount_amount'),
                'unique_customers' => $orderGroup->unique('user_id')->count(),
            ];
        })->sortByDesc('total_savings');

        $dailyUsage = $orders->groupBy(function ($order) {
            return $order->created_at->format('Y-m-d');
        })->map(function ($dayOrders) {
            return [
                'orders_count' => $dayOrders->count(),
                'total_savings' => $dayOrders->sum('discount_amount'),
                'unique_coupons' => $dayOrders->unique('coupon_id')->count(),
            ];
        });

        return [
            'period' => [
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'days' => $startDate->diffInDays($endDate) + 1,
            ],
            'summary' => [
                'total_savings' => $totalSavings,
                'total_orders' => $totalOrders,
                'unique_coupons_used' => $uniqueCoupons,
                'unique_customers' => $uniqueCustomers,
                'average_discount_per_order' => $totalOrders > 0 ? round($totalSavings / $totalOrders, 2) : 0,
                'average_orders_per_day' => round($totalOrders / ($startDate->diffInDays($endDate) + 1), 2),
            ],
            'coupon_breakdown' => $couponBreakdown->values(),
            'daily_usage' => $dailyUsage,
        ];
    }

    /**
     * Calculate discount amount for a coupon and order amount
     */
    private function calculateDiscount(Coupon $coupon, float $orderAmount): float
    {
        if ($orderAmount < $coupon->minimum_amount) {
            return 0;
        }

        if ($coupon->type === 'fixed') {
            return min($coupon->value, $orderAmount);
        }

        if ($coupon->type === 'percentage') {
            return ($orderAmount * $coupon->value) / 100;
        }

        return 0;
    }

    /**
     * Check if a user has already used a specific coupon
     */
    private function hasUserUsedCoupon(User $user, Coupon $coupon): bool
    {
        return Order::where('user_id', $user->id)
            ->where('coupon_id', $coupon->id)
            ->exists();
    }

    /**
     * Log coupon usage for analytics
     */
    private function logCouponUsage(Coupon $coupon, Order $order, float $discountAmount): void
    {
        try {
            Log::info('Coupon applied successfully', [
                'coupon_id' => $coupon->id,
                'coupon_code' => $coupon->code,
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'discount_amount' => $discountAmount,
                'order_total' => $order->total_amount,
                'applied_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Don't fail the main operation if logging fails
            Log::error('Failed to log coupon usage: ' . $e->getMessage());
        }
    }

    /**
     * Clean up expired coupons (mark as inactive)
     */
    public function cleanupExpiredCoupons(): int
    {
        return Coupon::where('expires_at', '<', now())
            ->where('is_active', true)
            ->update(['is_active' => false]);
    }

    /**
     * Get coupon recommendations for a user based on their order history
     */
    public function getCouponRecommendations(User $user, float $orderAmount): Collection
    {
        // Get valid coupons that the user hasn't used
        $availableCoupons = Coupon::valid()
            ->where('minimum_amount', '<=', $orderAmount)
            ->whereNotIn('id', function ($query) use ($user) {
                $query->select('coupon_id')
                    ->from('orders')
                    ->where('user_id', $user->id)
                    ->whereNotNull('coupon_id');
            })
            ->get();

        // Calculate potential savings for each coupon
        return $availableCoupons->map(function ($coupon) use ($orderAmount) {
            $discount = $this->calculateDiscount($coupon, $orderAmount);
            $coupon->potential_discount = $discount;
            $coupon->savings_percentage = $orderAmount > 0 ? round(($discount / $orderAmount) * 100, 2) : 0;
            return $coupon;
        })->sortByDesc('potential_discount');
    }
}