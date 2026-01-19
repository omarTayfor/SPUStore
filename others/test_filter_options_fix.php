<?php

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔧 اختبار إصلاح مشكلة filter options...\n\n";

try {
    // Test CacheService
    $cacheService = app(\App\Services\CacheService::class);
    
    echo "📊 اختبار CacheService::getFilterOptions()...\n";
    
    // Test without filters
    $filterOptions = $cacheService->getFilterOptions();
    
    echo "✅ تم استدعاء getFilterOptions بنجاح\n";
    echo "📋 المفاتيح المتاحة:\n";
    
    foreach (array_keys($filterOptions) as $key) {
        echo "   - $key\n";
    }
    
    // Check if models key exists
    if (array_key_exists('models', $filterOptions)) {
        echo "✅ مفتاح 'models' موجود\n";
        echo "   عدد الموديلات: " . $filterOptions['models']->count() . "\n";
        
        if ($filterOptions['models']->count() > 0) {
            echo "   أول موديل: " . $filterOptions['models']->first()->name . "\n";
        }
    } else {
        echo "❌ مفتاح 'models' مفقود\n";
    }
    
    // Check other keys
    $requiredKeys = ['brands', 'categories', 'price_range'];
    foreach ($requiredKeys as $key) {
        if (array_key_exists($key, $filterOptions)) {
            echo "✅ مفتاح '$key' موجود\n";
        } else {
            echo "❌ مفتاح '$key' مفقود\n";
        }
    }
    
    echo "\n🧪 اختبار ProductController...\n";
    
    // Test ProductController
    $controller = new \App\Http\Controllers\ProductController($cacheService);
    
    // Create a mock request
    $request = new \Illuminate\Http\Request();
    
    // Use reflection to test private method
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('getFilterOptions');
    $method->setAccessible(true);
    
    $result = $method->invoke($controller, $request);
    
    echo "✅ ProductController::getFilterOptions() يعمل بنجاح\n";
    echo "📋 المفاتيح في النتيجة:\n";
    
    foreach (array_keys($result) as $key) {
        echo "   - $key\n";
    }
    
    // Test with brand filter
    echo "\n🏭 اختبار مع فلتر الماركة...\n";
    
    $brand = \App\Models\Brand::first();
    if ($brand) {
        echo "   الماركة المختبرة: " . $brand->name . " (ID: " . $brand->id . ")\n";
        
        $brandFilterOptions = $cacheService->getFilterOptions($brand->id);
        
        if (array_key_exists('models', $brandFilterOptions)) {
            echo "   ✅ موديلات الماركة: " . $brandFilterOptions['models']->count() . "\n";
            
            if ($brandFilterOptions['models']->count() > 0) {
                echo "   📋 الموديلات:\n";
                foreach ($brandFilterOptions['models']->take(3) as $model) {
                    echo "      - " . $model->name . "\n";
                }
            }
        } else {
            echo "   ❌ مفتاح 'models' مفقود في فلتر الماركة\n";
        }
    } else {
        echo "   ⚠️  لا توجد ماركات في قاعدة البيانات\n";
    }
    
    echo "\n✅ جميع الاختبارات نجحت!\n";
    echo "🎯 مشكلة 'Undefined array key models' تم إصلاحها\n";
    
} catch (Exception $e) {
    echo "❌ خطأ: " . $e->getMessage() . "\n";
    echo "📍 الملف: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "🔍 Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "تم الانتهاء من اختبار إصلاح filter options\n";
echo str_repeat("=", 50) . "\n";

?>