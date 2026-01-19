<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PerformanceMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $startTime = microtime(true);
        
        // تسجيل بداية الطلب
        $this->logRequestStart($request);
        
        $response = $next($request);
        
        // حساب وقت الاستجابة
        $endTime = microtime(true);
        $responseTime = ($endTime - $startTime) * 1000; // بالميلي ثانية
        
        // تسجيل وقت الاستجابة
        $this->logResponseTime($request, $responseTime);
        
        // إضافة headers للأداء
        $this->addPerformanceHeaders($response, $responseTime);
        
        // تحسين التخزين المؤقت للصفحات الثابتة
        $this->optimizeCaching($request, $response);
        
        return $response;
    }

    /**
     * تسجيل بداية الطلب
     */
    private function logRequestStart(Request $request): void
    {
        if (config('app.debug')) {
            Log::info('Request Started', [
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }
    }

    /**
     * تسجيل وقت الاستجابة
     */
    private function logResponseTime(Request $request, float $responseTime): void
    {
        // تسجيل الاستعلامات البطيئة
        if ($responseTime > 2000) { // أكثر من ثانيتين
            Log::warning('Slow Request Detected', [
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'response_time' => round($responseTime, 2) . 'ms',
                'memory_usage' => round(memory_get_usage() / 1024 / 1024, 2) . 'MB',
            ]);
        }

        // تسجيل إحصائيات الأداء
        if (config('app.debug')) {
            Log::info('Request Completed', [
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'response_time' => round($responseTime, 2) . 'ms',
                'memory_peak' => round(memory_get_peak_usage() / 1024 / 1024, 2) . 'MB',
            ]);
        }
    }

    /**
     * إضافة headers للأداء
     */
    private function addPerformanceHeaders($response, float $responseTime): void
    {
        // إضافة وقت الاستجابة
        $response->headers->set('X-Response-Time', round($responseTime, 2) . 'ms');
        
        // إضافة استخدام الذاكرة
        $response->headers->set('X-Memory-Usage', round(memory_get_usage() / 1024 / 1024, 2) . 'MB');
        
        // إضافة معلومات الأداء
        $response->headers->set('X-Performance-Score', $this->calculatePerformanceScore($responseTime));
    }

    /**
     * تحسين التخزين المؤقت
     */
    private function optimizeCaching(Request $request, $response): void
    {
        // التخزين المؤقت للصفحات الثابتة
        if ($this->shouldCache($request, $response)) {
            $cacheKey = 'page_cache_' . md5($request->fullUrl());
            $cacheTTL = $this->getCacheTTL($request);
            
            Cache::put($cacheKey, [
                'content' => $response->getContent(),
                'headers' => $response->headers->all(),
                'status' => $response->getStatusCode(),
            ], $cacheTTL);
        }
    }

    /**
     * تحديد ما إذا كان يجب تخزين الصفحة مؤقتاً
     */
    private function shouldCache(Request $request, $response): bool
    {
        // لا تخزن مؤقتاً إذا كان هناك أخطاء
        if ($response->getStatusCode() !== 200) {
            return false;
        }

        // لا تخزن مؤقتاً للطلبات POST, PUT, DELETE
        if (!in_array($request->method(), ['GET', 'HEAD'])) {
            return false;
        }

        // لا تخزن مؤقتاً إذا كان المستخدم مسجل دخول
        if (auth()->check()) {
            return false;
        }

        // تخزن مؤقتاً الصفحات الثابتة فقط
        $staticPages = ['/', '/products', '/categories', '/brands', '/about', '/contact'];
        return in_array($request->path(), $staticPages);
    }

    /**
     * الحصول على وقت انتهاء التخزين المؤقت
     */
    private function getCacheTTL(Request $request): int
    {
        $path = $request->path();
        
        switch ($path) {
            case '/':
                return 3600; // ساعة واحدة للصفحة الرئيسية
            case 'products':
                return 1800; // 30 دقيقة لصفحة المنتجات
            case 'categories':
            case 'brands':
                return 7200; // ساعتان للفئات والعلامات التجارية
            default:
                return 1800; // 30 دقيقة افتراضياً
        }
    }

    /**
     * حساب نقاط الأداء
     */
    private function calculatePerformanceScore(float $responseTime): string
    {
        if ($responseTime < 500) {
            return 'A+'; // ممتاز
        } elseif ($responseTime < 1000) {
            return 'A'; // جيد جداً
        } elseif ($responseTime < 2000) {
            return 'B'; // جيد
        } elseif ($responseTime < 3000) {
            return 'C'; // متوسط
        } else {
            return 'D'; // يحتاج تحسين
        }
    }
}
