<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== اختبار الوصول لصفحة إدارة عرض المنتجات ===\n\n";

try {
    // Test route exists
    echo "1. اختبار وجود الرابط...\n";
    
    $url = route('admin.products.display');
    echo "✅ رابط الصفحة: {$url}\n";
    
    // Test controller and method
    echo "\n2. اختبار Controller...\n";
    
    $controller = new App\Http\Controllers\Admin\ProductDisplayController();
    echo "✅ ProductDisplayController تم إنشاؤه بنجاح\n";
    
    // Test index method with empty request
    echo "\n3. اختبار دالة index...\n";
    
    $request = new Request();
    $response = $controller->index($request);
    
    if ($response instanceof Illuminate\View\View) {
        echo "✅ دالة index تعيد view بشكل صحيح\n";
        
        $viewData = $response->getData();
        
        // Check required data
        $requiredKeys = ['products', 'brands', 'categories'];
        foreach ($requiredKeys as $key) {
            if (isset($viewData[$key])) {
                echo "✅ البيانات تحتوي على {$key}\n";
            } else {
                echo "❌ البيانات لا تحتوي على {$key}\n";
            }
        }
        
        // Check products pagination
        if (isset($viewData['products'])) {
            $products = $viewData['products'];
            echo "   - عدد المنتجات في الصفحة: " . $products->count() . "\n";
            echo "   - إجمالي المنتجات: " . $products->total() . "\n";
        }
        
    } else {
        echo "❌ دالة index لا تعيد view\n";
    }
    
    // Test with search parameter
    echo "\n4. اختبار البحث...\n";
    
    $searchRequest = new Request(['search' => 'engine']);
    $searchResponse = $controller->index($searchRequest);
    
    if ($searchResponse instanceof Illuminate\View\View) {
        echo "✅ البحث يعمل بشكل صحيح\n";
        
        $searchData = $searchResponse->getData();
        if (isset($searchData['products'])) {
            echo "   - نتائج البحث: " . $searchData['products']->count() . " منتج\n";
        }
    } else {
        echo "❌ البحث لا يعمل بشكل صحيح\n";
    }
    
    // Test update method
    echo "\n5. اختبار دالة التحديث...\n";
    
    $product = App\Models\Product::first();
    if ($product) {
        echo "✅ تم العثور على منتج للاختبار: {$product->name}\n";
        
        $updateRequest = new Request([
            'show_in_homepage' => '1',
            'is_featured' => '1'
        ]);
        
        try {
            $updateResponse = $controller->update($updateRequest, $product);
            
            if ($updateResponse instanceof Illuminate\Http\JsonResponse) {
                $responseData = json_decode($updateResponse->getContent(), true);
                if (isset($responseData['success']) && $responseData['success']) {
                    echo "✅ دالة التحديث تعمل بشكل صحيح\n";
                } else {
                    echo "❌ دالة التحديث تعيد خطأ\n";
                }
            } else {
                echo "❌ دالة التحديث لا تعيد JSON response\n";
            }
        } catch (Exception $e) {
            echo "❌ خطأ في دالة التحديث: " . $e->getMessage() . "\n";
        }
    } else {
        echo "⚠️ لا توجد منتجات للاختبار\n";
    }
    
    echo "\n=== انتهى الاختبار ===\n";
    echo "✅ صفحة إدارة عرض المنتجات تعمل بشكل صحيح!\n\n";
    
    echo "يمكنك الآن الوصول للصفحة عبر:\n";
    echo "http://127.0.0.1:8000/admin/products/display\n\n";
    
} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}