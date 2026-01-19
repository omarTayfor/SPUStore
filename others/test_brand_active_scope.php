<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== اختبار Brand::active() scope ===\n\n";

try {
    // Test Brand::active() scope
    echo "1. اختبار Brand::active() scope...\n";
    
    $activeBrands = App\Models\Brand::active()->get();
    echo "✅ عدد العلامات التجارية النشطة: " . $activeBrands->count() . "\n";
    
    // Test Category::active() scope
    echo "\n2. اختبار Category::active() scope...\n";
    
    $activeCategories = App\Models\Category::active()->get();
    echo "✅ عدد الفئات النشطة: " . $activeCategories->count() . "\n";
    
    // Test ProductDisplayController
    echo "\n3. اختبار ProductDisplayController...\n";
    
    $controller = new App\Http\Controllers\Admin\ProductDisplayController();
    
    // Create a mock request
    $request = new Illuminate\Http\Request();
    
    // Test the index method
    $response = $controller->index($request);
    
    if ($response instanceof Illuminate\View\View) {
        echo "✅ ProductDisplayController::index() يعمل بشكل صحيح\n";
        
        $data = $response->getData();
        if (isset($data['brands']) && isset($data['categories'])) {
            echo "✅ البيانات تحتوي على brands و categories\n";
            echo "   - عدد العلامات التجارية: " . $data['brands']->count() . "\n";
            echo "   - عدد الفئات: " . $data['categories']->count() . "\n";
        } else {
            echo "❌ البيانات لا تحتوي على brands أو categories\n";
        }
    } else {
        echo "❌ ProductDisplayController::index() لا يعيد view\n";
    }
    
    echo "\n=== انتهى الاختبار ===\n";
    echo "✅ تم إصلاح خطأ Brand::active() بنجاح!\n";
    
} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}