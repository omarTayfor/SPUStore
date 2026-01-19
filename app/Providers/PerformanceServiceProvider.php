<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use App\Services\CacheService;
use App\Services\OptimizedQueryService;

class PerformanceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register performance services
        $this->app->singleton(CacheService::class);
        $this->app->singleton(OptimizedQueryService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Enable query logging in development
        if (config('performance.database.optimization.enable_query_log', false)) {
            $this->enableQueryLogging();
        }

        // Register view composers for cached data
        $this->registerViewComposers();

        // Set up performance monitoring
        if (config('performance.monitoring.enabled', false)) {
            $this->setupPerformanceMonitoring();
        }
    }

    /**
     * Enable query logging for performance analysis
     */
    protected function enableQueryLogging(): void
    {
        DB::listen(function ($query) {
            $threshold = config('performance.database.optimization.slow_query_threshold', 1000);
            
            if ($query->time > $threshold) {
                Log::channel('performance')->warning('Slow Query Detected', [
                    'sql' => $query->sql,
                    'bindings' => $query->bindings,
                    'time' => $query->time . 'ms',
                    'connection' => $query->connectionName,
                ]);
            }
        });
    }

    /**
     * Register view composers for cached data
     */
    protected function registerViewComposers(): void
    {
        // Cache navigation data for all views
        View::composer('*', function ($view) {
            $cacheService = app(CacheService::class);
            
            // Share cached navigation data
            $view->with('cachedNavigation', $cacheService->getNavigationData());
            
            // Share cached site settings
            $view->with('siteSettings', $cacheService->getSiteSettings());
        });

        // Cache dashboard stats for admin views
        View::composer('admin.*', function ($view) {
            $cacheService = app(CacheService::class);
            $view->with('dashboardStats', $cacheService->getDashboardStats());
        });
    }

    /**
     * Set up performance monitoring
     */
    protected function setupPerformanceMonitoring(): void
    {
        // Monitor memory usage
        register_shutdown_function(function () {
            $memoryUsage = memory_get_peak_usage(true);
            $memoryLimit = $this->parseMemoryLimit(ini_get('memory_limit'));
            $memoryPercentage = ($memoryUsage / $memoryLimit) * 100;
            
            $threshold = config('performance.monitoring.memory_limit_threshold', 80);
            
            if ($memoryPercentage > $threshold) {
                Log::channel('performance')->warning('High Memory Usage', [
                    'memory_usage' => $this->formatBytes($memoryUsage),
                    'memory_limit' => $this->formatBytes($memoryLimit),
                    'percentage' => round($memoryPercentage, 2) . '%',
                    'url' => request()->fullUrl(),
                    'method' => request()->method(),
                ]);
            }
        });

        // Monitor request execution time
        $this->app->terminating(function () {
            if (defined('LARAVEL_START')) {
                $executionTime = (microtime(true) - LARAVEL_START) * 1000;
                $threshold = config('performance.monitoring.slow_request_threshold', 2000);
                
                if ($executionTime > $threshold) {
                    Log::channel('performance')->warning('Slow Request', [
                        'execution_time' => round($executionTime, 2) . 'ms',
                        'url' => request()->fullUrl(),
                        'method' => request()->method(),
                        'user_id' => auth()->id(),
                        'ip' => request()->ip(),
                    ]);
                }
            }
        });
    }

    /**
     * Parse memory limit string to bytes
     */
    protected function parseMemoryLimit(string $memoryLimit): int
    {
        $memoryLimit = trim($memoryLimit);
        $last = strtolower($memoryLimit[strlen($memoryLimit) - 1]);
        $value = (int) $memoryLimit;
        
        switch ($last) {
            case 'g':
                $value *= 1024;
                // no break
            case 'm':
                $value *= 1024;
                // no break
            case 'k':
                $value *= 1024;
        }
        
        return $value;
    }

    /**
     * Format bytes to human readable format
     */
    protected function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}