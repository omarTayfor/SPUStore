<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class RealtimeController extends Controller
{
    /**
     * Get cart count for current user
     */
    public function cartCount(Request $request): JsonResponse
    {
        try {
            $count = 0;
            
            if (Auth::check()) {
                // Get cart count from database for authenticated users
                $count = Auth::user()->cartItems()->sum('quantity') ?? 0;
            } else {
                // Get cart count from session for guests
                $cart = session('cart', []);
                $count = array_sum(array_column($cart, 'quantity'));
            }

            return response()->json([
                'success' => true,
                'count' => (int) $count,
                'timestamp' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'count' => 0,
                'error' => 'Failed to get cart count'
            ], 500);
        }
    }

    /**
     * Get unread notifications count
     */
    public function notificationsCount(Request $request): JsonResponse
    {
        try {
            $count = 0;
            
            if (Auth::check()) {
                $count = Auth::user()->unreadNotifications()->count();
            }

            return response()->json([
                'success' => true,
                'count' => (int) $count,
                'timestamp' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'count' => 0,
                'error' => 'Failed to get notifications count'
            ], 500);
        }
    }

    /**
     * System status check
     */
    public function systemStatus(Request $request): JsonResponse
    {
        try {
            $status = [
                'database' => $this->checkDatabase(),
                'cache' => $this->checkCache(),
                'storage' => $this->checkStorage(),
                'timestamp' => now()->toISOString()
            ];

            $allHealthy = collect($status)->except('timestamp')->every(fn($check) => $check === true);

            return response()->json([
                'success' => true,
                'healthy' => $allHealthy,
                'status' => $status
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'healthy' => false,
                'error' => 'System status check failed'
            ], 500);
        }
    }

    /**
     * Check database connectivity
     */
    private function checkDatabase(): bool
    {
        try {
            \DB::connection()->getPdo();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check cache system
     */
    private function checkCache(): bool
    {
        try {
            Cache::put('health_check', 'ok', 60);
            return Cache::get('health_check') === 'ok';
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check storage accessibility
     */
    private function checkStorage(): bool
    {
        try {
            return is_writable(storage_path());
        } catch (\Exception $e) {
            return false;
        }
    }
}