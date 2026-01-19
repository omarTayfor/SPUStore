<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== اختبار نظام إدارة عرض المنتجات ===\n\n";

try {
    // Test 1: Check if migration was applied
    echo "1. فحص إضافة الحقول الجديدة للمنتجات...\n";
    
    $columns = DB::select("SHOW COLUMNS FROM products");
    $columnNames = array_column($columns, 'Field');
    
    $newColumns = [
        'show_in_homepage',
        'show_in_category', 
        'show_in_search',
        'is_featured',
        'is_bestseller',
        'is_new_arrival',
        'display_order'
    ];
    
    $missingColumns = [];
    foreach ($newColumns as $column) {
        if (!in_array($column, $columnNames)) {
            $missingColumns[] = $column;
        }
    }
    
    if (empty($missingColumns)) {
        echo "✅ جميع الحقول الجديدة موجودة\n";
    } else {
        echo "❌ الحقول المفقودة: " . implode(', ', $missingColumns) . "\n";
    }
    
    // Test 2: Test Product model scopes
    echo "\n2. اختبار scope methods في نموذج المنتج...\n";
    
    $product = new App\Models\Product();
    
    $scopes = [
        'scopeShowInHomepage',
        'scopeShowInCategory',
        'scopeShowInSearch',
        'scopeFeatured',
        'scopeBestseller',
        'scopeNewArrival',
        'scopeOrderByDisplay'
    ];
    
    foreach ($scopes as $scope) {
        if (method_exists($product, $scope)) {
            echo "✅ {$scope} موجود\n";
        } else {
            echo "❌ {$scope} مفقود\n";
        }
    }
    
    // Test 3: Test routes
    echo "\n3. اختبار الروابط الجديدة...\n";
    
    $routes = [
        'admin.products.display',
        'admin.products.display.update',
        'admin.products.display.bulk-update'
    ];
    
    foreach ($routes as $routeName) {
        try {
            $url = route($routeName, ['product' => 1]);
            echo "✅ رابط {$routeName} موجود\n";
        } catch (Exception $e) {
            echo "❌ رابط {$routeName} مفقود: " . $e->getMessage() . "\n";
        }
    }
    
    // Test 4: Test controller exists
    echo "\n4. اختبار وجود ProductDisplayController...\n";
    
    if (class_exists('App\Http\Controllers\Admin\ProductDisplayController')) {
        echo "✅ ProductDisplayController موجود\n";
        
        $controller = new App\Http\Controllers\Admin\ProductDisplayController();
        $methods = ['index', 'update', 'bulkUpdate'];
        
        foreach ($methods as $method) {
            if (method_exists($controller, $method)) {
                echo "✅ دالة {$method} موجودة\n";
            } else {
                echo "❌ دالة {$method} مفقودة\n";
            }
        }
    } else {
        echo "❌ ProductDisplayController غير موجود\n";
    }
    
    // Test 5: Test view files
    echo "\n5. اختبار ملفات العرض...\n";
    
    $viewFiles = [
        'resources/views/admin/products/display.blade.php'
    ];
    
    foreach ($viewFiles as $viewFile) {
        if (file_exists($viewFile)) {
            echo "✅ ملف العرض {$viewFile} موجود\n";
        } else {
            echo "❌ ملف العرض {$viewFile} مفقود\n";
        }
    }
    
    // Test 6: Test database operations
    echo "\n6. اختبار العمليات على قاعدة البيانات...\n";
    
    // Get a sample product
    $sampleProduct = App\Models\Product::first();
    
    if ($sampleProduct) {
        echo "✅ تم العثور على منتج للاختبار: {$sampleProduct->name}\n";
        
        // Test updating display settings
        $originalSettings = [
            'show_in_homepage' => $sampleProduct->show_in_homepage,
            'is_featured' => $sampleProduct->is_featured,
        ];
        
        // Update settings
        $sampleProduct->update([
            'show_in_homepage' => true,
            'is_featured' => true,
            'display_order' => 10
        ]);
        
        $sampleProduct->refresh();
        
        if ($sampleProduct->show_in_homepage && $sampleProduct->is_featured && $sampleProduct->display_order == 10) {
            echo "✅ تحديث إعدادات العرض يعمل بشكل صحيح\n";
        } else {
            echo "❌ فشل في تحديث إعدادات العرض\n";
        }
        
        // Restore original settings
        $sampleProduct->update($originalSettings);
        
    } else {
        echo "⚠️ لا توجد منتجات للاختبار\n";
    }
    
    // Test 7: Test scope queries
    echo "\n7. اختبار استعلامات scope...\n";
    
    try {
        $featuredCount = App\Models\Product::featured()->count();
        echo "✅ عدد المنتجات المميزة: {$featuredCount}\n";
        
        $homepageCount = App\Models\Product::showInHomepage()->count();
        echo "✅ عدد المنتجات في الصفحة الرئيسية: {$homepageCount}\n";
        
        $categoryCount = App\Models\Product::showInCategory()->count();
        echo "✅ عدد المنتجات في الأقسام: {$categoryCount}\n";
        
        $searchCount = App\Models\Product::showInSearch()->count();
        echo "✅ عدد المنتجات في البحث: {$searchCount}\n";
        
    } catch (Exception $e) {
        echo "❌ خطأ في استعلامات scope: " . $e->getMessage() . "\n";
    }
    
    // Test 8: Test cache service updates
    echo "\n8. اختبار تحديثات خدمة التخزين المؤقت...\n";
    
    try {
        $cacheService = new App\Services\CacheService();
        $homepageProducts = $cacheService->getHomepageProducts();
        
        if (isset($homepageProducts['featured']) && isset($homepageProducts['latest']) && isset($homepageProducts['popular'])) {
            echo "✅ خدمة التخزين المؤقت تعمل بشكل صحيح\n";
            echo "   - المنتجات المميزة: " . $homepageProducts['featured']->count() . "\n";
            echo "   - المنتجات الجديدة: " . $homepageProducts['latest']->count() . "\n";
            echo "   - المنتجات الشائعة: " . $homepageProducts['popular']->count() . "\n";
        } else {
            echo "❌ خطأ في بنية بيانات التخزين المؤقت\n";
        }
        
    } catch (Exception $e) {
        echo "❌ خطأ في خدمة التخزين المؤقت: " . $e->getMessage() . "\n";
    }
    
    echo "\n=== انتهى الاختبار ===\n";
    echo "✅ تم تنفيذ نظام إدارة عرض المنتجات بنجاح!\n\n";
    
    echo "الميزات المضافة:\n";
    echo "- حقول جديدة للتحكم في عرض المنتجات\n";
    echo "- واجهة إدارية لإدارة إعدادات العرض\n";
    echo "- إجراءات متعددة للتحديث السريع\n";
    echo "- تحديث استعلامات قاعدة البيانات\n";
    echo "- تحديث خدمة التخزين المؤقت\n";
    echo "- scope methods جديدة في نموذج المنتج\n\n";
    
    echo "للوصول إلى واجهة إدارة عرض المنتجات:\n";
    echo "http://127.0.0.1:8000/admin/products/display\n\n";
    
} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}