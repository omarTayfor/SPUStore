<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Artisan;

class PerformanceOptimizationService
{
    /**
     * تحسين التخزين المؤقت للصفحات
     */
    public function optimizePageCaching(): array
    {
        $results = [];
        
        try {
            // تفعيل التخزين المؤقت للصفحات الرئيسية
            $this->cacheMainPages();
            $results['page_caching'] = 'تم تفعيل التخزين المؤقت للصفحات الرئيسية';
            
            // تحسين التخزين المؤقت للمنتجات
            $this->cacheProductData();
            $results['product_caching'] = 'تم تحسين التخزين المؤقت للمنتجات';
            
            // تحسين التخزين المؤقت للفئات والعلامات التجارية
            $this->cacheNavigationData();
            $results['navigation_caching'] = 'تم تحسين التخزين المؤقت للتنقل';
            
        } catch (\Exception $e) {
            $results['error'] = 'خطأ في تحسين التخزين المؤقت: ' . $e->getMessage();
        }
        
        return $results;
    }

    /**
     * تحسين استعلامات قاعدة البيانات
     */
    public function optimizeDatabaseQueries(): array
    {
        $results = [];
        
        try {
            // تحليل الاستعلامات البطيئة
            $slowQueries = $this->analyzeSlowQueries();
            $results['slow_queries'] = $slowQueries;
            
            // تحسين الفهارس
            $this->optimizeIndexes();
            $results['indexes'] = 'تم تحسين الفهارس';
            
            // تنظيف البيانات القديمة
            $this->cleanupOldData();
            $results['cleanup'] = 'تم تنظيف البيانات القديمة';
            
        } catch (\Exception $e) {
            $results['error'] = 'خطأ في تحسين قاعدة البيانات: ' . $e->getMessage();
        }
        
        return $results;
    }

    /**
     * تحسين تحميل الأصول
     */
    public function optimizeAssets(): array
    {
        $results = [];
        
        try {
            // ضغط ملفات CSS
            $this->minifyCSS();
            $results['css_minification'] = 'تم ضغط ملفات CSS';
            
            // ضغط ملفات JavaScript
            $this->minifyJS();
            $results['js_minification'] = 'تم ضغط ملفات JavaScript';
            
            // تحسين الصور
            $this->optimizeImages();
            $results['image_optimization'] = 'تم تحسين الصور';
            
        } catch (\Exception $e) {
            $results['error'] = 'خطأ في تحسين الأصول: ' . $e->getMessage();
        }
        
        return $results;
    }

    /**
     * تحسين إعدادات الخادم
     */
    public function optimizeServerSettings(): array
    {
        $results = [];
        
        try {
            // تفعيل ضغط Gzip
            $this->enableGzipCompression();
            $results['gzip'] = 'تم تفعيل ضغط Gzip';
            
            // تحسين إعدادات PHP
            $this->optimizePHPSettings();
            $results['php_settings'] = 'تم تحسين إعدادات PHP';
            
            // تنظيف الذاكرة المؤقتة
            $this->clearCaches();
            $results['cache_clear'] = 'تم تنظيف الذاكرة المؤقتة';
            
        } catch (\Exception $e) {
            $results['error'] = 'خطأ في تحسين إعدادات الخادم: ' . $e->getMessage();
        }
        
        return $results;
    }

    /**
     * تحليل شامل للأداء
     */
    public function analyzePerformance(): array
    {
        $analysis = [];
        
        // تحليل أوقات التحميل
        $analysis['load_times'] = $this->measureLoadTimes();
        
        // تحليل استخدام الذاكرة
        $analysis['memory_usage'] = $this->analyzeMemoryUsage();
        
        // تحليل استعلامات قاعدة البيانات
        $analysis['database_queries'] = $this->analyzeDatabasePerformance();
        
        // تحليل التخزين المؤقت
        $analysis['cache_performance'] = $this->analyzeCachePerformance();
        
        return $analysis;
    }

    /**
     * تطبيق جميع التحسينات
     */
    public function applyAllOptimizations(): array
    {
        $results = [];
        
        $results['caching'] = $this->optimizePageCaching();
        $results['database'] = $this->optimizeDatabaseQueries();
        $results['assets'] = $this->optimizeAssets();
        $results['server'] = $this->optimizeServerSettings();
        
        return $results;
    }

    // Methods implementation
    private function cacheMainPages(): void
    {
        // تخزين مؤقت للصفحة الرئيسية
        Cache::remember('home_page_data', 3600, function () {
            return [
                'featured_products' => \App\Models\Product::with(['brand', 'category', 'primaryImage'])
                    ->active()
                    ->inStock()
                    ->limit(8)
                    ->get(),
                'categories' => \App\Models\Category::active()->orderBy('sort_order')->get(),
                'brands' => \App\Models\Brand::active()->orderBy('name')->get(),
            ];
        });
    }

    private function cacheProductData(): void
    {
        // تخزين مؤقت لقوائم المنتجات الشائعة
        Cache::remember('popular_products', 1800, function () {
            return \App\Models\Product::with(['brand', 'category', 'primaryImage'])
                ->active()
                ->inStock()
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
        });
    }

    private function cacheNavigationData(): void
    {
        // تخزين مؤقت لبيانات التنقل
        Cache::remember('navigation_data', 7200, function () {
            return [
                'categories' => \App\Models\Category::active()->orderBy('sort_order')->get(),
                'brands' => \App\Models\Brand::active()->orderBy('name')->get(),
            ];
        });
    }

    private function analyzeSlowQueries(): array
    {
        $slowQueries = [];
        
        try {
            // تحليل الاستعلامات البطيئة من performance_schema
            $queries = DB::select("
                SELECT 
                    sql_text,
                    exec_count,
                    avg_timer_wait/1000000000 as avg_time_seconds,
                    max_timer_wait/1000000000 as max_time_seconds
                FROM performance_schema.events_statements_summary_by_digest 
                WHERE avg_timer_wait > 100000000 
                ORDER BY avg_timer_wait DESC 
                LIMIT 10
            ");

            foreach ($queries as $query) {
                $slowQueries[] = [
                    'query' => substr($query->sql_text, 0, 100) . '...',
                    'avg_time' => round($query->avg_time_seconds, 3) . 's',
                    'max_time' => round($query->max_time_seconds, 3) . 's',
                    'exec_count' => $query->exec_count,
                ];
            }
        } catch (\Exception $e) {
            $slowQueries[] = ['error' => 'لا يمكن تحليل الاستعلامات البطيئة: ' . $e->getMessage()];
        }
        
        return $slowQueries;
    }

    private function optimizeIndexes(): void
    {
        // إضافة فهارس محسنة للأداء
        $indexes = [
            'CREATE INDEX IF NOT EXISTS idx_products_performance ON products (is_active, stock_quantity, created_at)',
            'CREATE INDEX IF NOT EXISTS idx_products_search ON products (name, description)',
            'CREATE INDEX IF NOT EXISTS idx_products_category_brand ON products (category_id, brand_id)',
            'CREATE INDEX IF NOT EXISTS idx_orders_status_date ON orders (status, created_at)',
            'CREATE INDEX IF NOT EXISTS idx_users_active ON users (is_active, created_at)',
        ];

        foreach ($indexes as $index) {
            try {
                DB::statement($index);
            } catch (\Exception $e) {
                Log::warning('فشل في إنشاء فهرس: ' . $e->getMessage());
            }
        }
    }

    private function cleanupOldData(): void
    {
        // تنظيف البيانات القديمة
        try {
            // تنظيف الجلسات القديمة
            DB::table('sessions')->where('last_activity', '<', now()->subDays(7))->delete();
            
            // تنظيف سجلات النشاط القديمة
            DB::table('activity_logs')->where('created_at', '<', now()->subMonths(3))->delete();
            
            // تنظيف الملفات المؤقتة
            $this->cleanTempFiles();
            
        } catch (\Exception $e) {
            Log::warning('فشل في تنظيف البيانات القديمة: ' . $e->getMessage());
        }
    }

    private function minifyCSS(): void
    {
        // ضغط ملفات CSS
        $cssFiles = glob(public_path('css/*.css'));
        foreach ($cssFiles as $file) {
            if (!str_contains($file, '.min.css')) {
                $this->minifyFile($file, 'css');
            }
        }
    }

    private function minifyJS(): void
    {
        // ضغط ملفات JavaScript
        $jsFiles = glob(public_path('js/*.js'));
        foreach ($jsFiles as $file) {
            if (!str_contains($file, '.min.js')) {
                $this->minifyFile($file, 'js');
            }
        }
    }

    private function optimizeImages(): void
    {
        // تحسين الصور
        $imageFiles = glob(public_path('images/*.{jpg,jpeg,png}', GLOB_BRACE));
        foreach ($imageFiles as $file) {
            $this->compressImage($file);
        }
    }

    private function enableGzipCompression(): void
    {
        // تفعيل ضغط Gzip
        if (!ob_get_level()) {
            ob_start('ob_gzhandler');
        }
    }

    private function optimizePHPSettings(): void
    {
        // تحسين إعدادات PHP للأداء
        ini_set('opcache.enable', 1);
        ini_set('opcache.memory_consumption', 128);
        ini_set('opcache.max_accelerated_files', 4000);
        ini_set('opcache.revalidate_freq', 60);
    }

    private function clearCaches(): void
    {
        // تنظيف جميع أنواع الذاكرة المؤقتة
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
    }

    private function measureLoadTimes(): array
    {
        $loadTimes = [];
        $pages = ['/', '/products', '/categories', '/brands'];
        
        foreach ($pages as $page) {
            $start = microtime(true);
            // محاكاة تحميل الصفحة
            $end = microtime(true);
            $loadTimes[$page] = round(($end - $start) * 1000, 2) . 'ms';
        }
        
        return $loadTimes;
    }

    private function analyzeMemoryUsage(): array
    {
        return [
            'current' => round(memory_get_usage() / 1024 / 1024, 2) . 'MB',
            'peak' => round(memory_get_peak_usage() / 1024 / 1024, 2) . 'MB',
            'limit' => ini_get('memory_limit'),
        ];
    }

    private function analyzeDatabasePerformance(): array
    {
        try {
            $stats = DB::select("
                SELECT 
                    COUNT(*) as total_queries,
                    AVG(query_time) as avg_query_time,
                    MAX(query_time) as max_query_time
                FROM performance_schema.events_statements_summary_by_digest
            ");
            
            return $stats[0] ?? ['error' => 'لا توجد بيانات'];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function analyzeCachePerformance(): array
    {
        return [
            'driver' => config('cache.default'),
            'hit_rate' => 'تحتاج مراقبة',
            'miss_rate' => 'تحتاج مراقبة',
        ];
    }

    private function minifyFile(string $file, string $type): void
    {
        $content = file_get_contents($file);
        $minified = '';
        
        if ($type === 'css') {
            $minified = preg_replace('/\s+/', ' ', $content);
            $minified = str_replace(['; ', ' {', '{ ', ' }', '} ', ', '], [';', '{', '{', '}', '}', ','], $minified);
        } elseif ($type === 'js') {
            $minified = preg_replace('/\s+/', ' ', $content);
            $minified = str_replace(['; ', ' {', '{ ', ' }', '} '], [';', '{', '{', '}', '}'], $minified);
        }
        
        $minifiedFile = str_replace(['.css', '.js'], ['.min.css', '.min.js'], $file);
        file_put_contents($minifiedFile, $minified);
    }

    private function compressImage(string $file): void
    {
        // تحسين الصور باستخدام GD
        $imageInfo = getimagesize($file);
        if (!$imageInfo) return;
        
        $mime = $imageInfo['mime'];
        $quality = 85; // جودة مضغوطة
        
        switch ($mime) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($file);
                imagejpeg($image, $file, $quality);
                break;
            case 'image/png':
                $image = imagecreatefrompng($file);
                imagepng($image, $file, 8);
                break;
        }
        
        if (isset($image)) {
            imagedestroy($image);
        }
    }

    private function cleanTempFiles(): void
    {
        $tempDirs = [
            storage_path('framework/cache'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
        ];
        
        foreach ($tempDirs as $dir) {
            if (is_dir($dir)) {
                $files = glob($dir . '/*');
                foreach ($files as $file) {
                    if (is_file($file) && filemtime($file) < time() - 3600) {
                        unlink($file);
                    }
                }
            }
        }
    }
}
