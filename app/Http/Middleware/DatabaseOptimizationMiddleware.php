<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DatabaseOptimizationMiddleware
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
        // تفعيل تسجيل الاستعلامات في وضع التطوير
        if (config('app.debug')) {
            DB::enableQueryLog();
        }

        $response = $next($request);

        // تحليل الاستعلامات بعد معالجة الطلب
        if (config('app.debug')) {
            $this->analyzeQueries($request);
        }

        return $response;
    }

    /**
     * تحليل الاستعلامات وتحديد المشاكل
     */
    private function analyzeQueries(Request $request): void
    {
        $queries = DB::getQueryLog();
        
        if (empty($queries)) {
            return;
        }

        $totalTime = 0;
        $slowQueries = [];
        $duplicateQueries = [];
        $queryCounts = [];

        foreach ($queries as $query) {
            $totalTime += $query['time'];
            
            // تحديد الاستعلامات البطيئة
            if ($query['time'] > 100) { // أكثر من 100ms
                $slowQueries[] = [
                    'sql' => $query['query'],
                    'time' => $query['time'],
                    'bindings' => $query['bindings'],
                ];
            }

            // تحديد الاستعلامات المكررة
            $queryHash = md5($query['query']);
            if (isset($queryCounts[$queryHash])) {
                $queryCounts[$queryHash]++;
                if ($queryCounts[$queryHash] > 3) {
                    $duplicateQueries[] = [
                        'sql' => $query['query'],
                        'count' => $queryCounts[$queryHash],
                    ];
                }
            } else {
                $queryCounts[$queryHash] = 1;
            }
        }

        // تسجيل التحليل
        $this->logQueryAnalysis($request, [
            'total_queries' => count($queries),
            'total_time' => round($totalTime, 2),
            'average_time' => round($totalTime / count($queries), 2),
            'slow_queries' => $slowQueries,
            'duplicate_queries' => $duplicateQueries,
        ]);

        // تحذيرات الأداء
        $this->logPerformanceWarnings($request, [
            'total_queries' => count($queries),
            'total_time' => $totalTime,
            'slow_queries_count' => count($slowQueries),
            'duplicate_queries_count' => count($duplicateQueries),
        ]);
    }

    /**
     * تسجيل تحليل الاستعلامات
     */
    private function logQueryAnalysis(Request $request, array $analysis): void
    {
        Log::info('Database Query Analysis', [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'analysis' => $analysis,
        ]);
    }

    /**
     * تسجيل تحذيرات الأداء
     */
    private function logPerformanceWarnings(Request $request, array $metrics): void
    {
        $warnings = [];

        // تحذير من كثرة الاستعلامات
        if ($metrics['total_queries'] > 50) {
            $warnings[] = "كثرة الاستعلامات: {$metrics['total_queries']} استعلام";
        }

        // تحذير من الاستعلامات البطيئة
        if ($metrics['slow_queries_count'] > 0) {
            $warnings[] = "استعلامات بطيئة: {$metrics['slow_queries_count']} استعلام";
        }

        // تحذير من الاستعلامات المكررة
        if ($metrics['duplicate_queries_count'] > 0) {
            $warnings[] = "استعلامات مكررة: {$metrics['duplicate_queries_count']} استعلام";
        }

        // تحذير من الوقت الإجمالي
        if ($metrics['total_time'] > 1000) { // أكثر من ثانية
            $warnings[] = "وقت استعلامات طويل: " . round($metrics['total_time'], 2) . "ms";
        }

        if (!empty($warnings)) {
            Log::warning('Database Performance Issues', [
                'url' => $request->fullUrl(),
                'warnings' => $warnings,
                'metrics' => $metrics,
            ]);
        }
    }
}
