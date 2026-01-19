<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PerformanceOptimizationService;

class OptimizePerformance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'performance:optimize 
                            {--type=all : نوع التحسين (all, cache, database, assets, server)}
                            {--analyze : تحليل الأداء فقط}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'تحسين أداء الموقع وتطبيق التحسينات المختلفة';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 بدء تحسين أداء الموقع...');
        $this->newLine();

        $service = new PerformanceOptimizationService();
        $type = $this->option('type');
        $analyzeOnly = $this->option('analyze');

        if ($analyzeOnly) {
            $this->analyzePerformance($service);
            return;
        }

        switch ($type) {
            case 'cache':
                $this->optimizeCaching($service);
                break;
            case 'database':
                $this->optimizeDatabase($service);
                break;
            case 'assets':
                $this->optimizeAssets($service);
                break;
            case 'server':
                $this->optimizeServer($service);
                break;
            case 'all':
            default:
                $this->optimizeAll($service);
                break;
        }

        $this->newLine();
        $this->info('✅ تم الانتهاء من تحسين الأداء!');
    }

    /**
     * تحليل الأداء فقط
     */
    private function analyzePerformance(PerformanceOptimizationService $service): void
    {
        $this->info('📊 تحليل أداء الموقع...');
        
        $analysis = $service->analyzePerformance();
        
        $this->table(['المقياس', 'القيمة'], [
            ['أوقات التحميل', json_encode($analysis['load_times'])],
            ['استخدام الذاكرة', json_encode($analysis['memory_usage'])],
            ['أداء قاعدة البيانات', json_encode($analysis['database_queries'])],
            ['أداء التخزين المؤقت', json_encode($analysis['cache_performance'])],
        ]);
    }

    /**
     * تحسين التخزين المؤقت
     */
    private function optimizeCaching(PerformanceOptimizationService $service): void
    {
        $this->info('💾 تحسين التخزين المؤقت...');
        
        $results = $service->optimizePageCaching();
        
        foreach ($results as $key => $message) {
            if ($key === 'error') {
                $this->error("❌ $message");
            } else {
                $this->info("✅ $message");
            }
        }
    }

    /**
     * تحسين قاعدة البيانات
     */
    private function optimizeDatabase(PerformanceOptimizationService $service): void
    {
        $this->info('🗄️ تحسين قاعدة البيانات...');
        
        $results = $service->optimizeDatabaseQueries();
        
        if (isset($results['slow_queries']) && !empty($results['slow_queries'])) {
            $this->warn('⚠️ الاستعلامات البطيئة:');
            foreach ($results['slow_queries'] as $query) {
                if (isset($query['error'])) {
                    $this->error("❌ {$query['error']}");
                } else {
                    $this->line("   - {$query['query']} ({$query['avg_time']})");
                }
            }
        }
        
        foreach ($results as $key => $message) {
            if ($key !== 'slow_queries' && $key !== 'error') {
                $this->info("✅ $message");
            }
        }
        
        if (isset($results['error'])) {
            $this->error("❌ {$results['error']}");
        }
    }

    /**
     * تحسين الأصول
     */
    private function optimizeAssets(PerformanceOptimizationService $service): void
    {
        $this->info('📦 تحسين الأصول...');
        
        $results = $service->optimizeAssets();
        
        foreach ($results as $key => $message) {
            if ($key === 'error') {
                $this->error("❌ $message");
            } else {
                $this->info("✅ $message");
            }
        }
    }

    /**
     * تحسين إعدادات الخادم
     */
    private function optimizeServer(PerformanceOptimizationService $service): void
    {
        $this->info('⚙️ تحسين إعدادات الخادم...');
        
        $results = $service->optimizeServerSettings();
        
        foreach ($results as $key => $message) {
            if ($key === 'error') {
                $this->error("❌ $message");
            } else {
                $this->info("✅ $message");
            }
        }
    }

    /**
     * تطبيق جميع التحسينات
     */
    private function optimizeAll(PerformanceOptimizationService $service): void
    {
        $this->info('🔧 تطبيق جميع التحسينات...');
        
        $results = $service->applyAllOptimizations();
        
        // عرض نتائج التخزين المؤقت
        $this->info('💾 نتائج تحسين التخزين المؤقت:');
        foreach ($results['caching'] as $key => $message) {
            if ($key === 'error') {
                $this->error("   ❌ $message");
            } else {
                $this->info("   ✅ $message");
            }
        }
        
        // عرض نتائج قاعدة البيانات
        $this->info('🗄️ نتائج تحسين قاعدة البيانات:');
        foreach ($results['database'] as $key => $message) {
            if ($key === 'error') {
                $this->error("   ❌ $message");
            } elseif ($key === 'slow_queries') {
                $this->warn("   ⚠️ تم العثور على استعلامات بطيئة");
            } else {
                $this->info("   ✅ $message");
            }
        }
        
        // عرض نتائج الأصول
        $this->info('📦 نتائج تحسين الأصول:');
        foreach ($results['assets'] as $key => $message) {
            if ($key === 'error') {
                $this->error("   ❌ $message");
            } else {
                $this->info("   ✅ $message");
            }
        }
        
        // عرض نتائج الخادم
        $this->info('⚙️ نتائج تحسين الخادم:');
        foreach ($results['server'] as $key => $message) {
            if ($key === 'error') {
                $this->error("   ❌ $message");
            } else {
                $this->info("   ✅ $message");
            }
        }
    }
}
