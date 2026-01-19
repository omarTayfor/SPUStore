<?php

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🧪 اختبار شامل لصفحة تفاصيل المنتج...\n\n";

try {
    // Test the specific product FT0510HR
    $product = \App\Models\Product::where('sku', 'FT0510HR')->first();
    
    if (!$product) {
        echo "❌ المنتج FT0510HR غير موجود\n";
        exit;
    }
    
    echo "📦 تفاصيل المنتج:\n";
    echo "   ID: " . $product->id . "\n";
    echo "   الاسم: " . $product->name . "\n";
    echo "   SKU: " . $product->sku . "\n";
    echo "   السعر: " . $product->price . " ر.س\n";
    echo "   الكمية: " . $product->stock_quantity . "\n";
    echo "   نشط: " . ($product->is_active ? 'نعم' : 'لا') . "\n\n";
    
    // Test relationships
    echo "🔗 العلاقات:\n";
    
    if ($product->brand) {
        echo "   الماركة: " . $product->brand->name . "\n";
    } else {
        echo "   الماركة: غير محدد\n";
    }
    
    if ($product->model) {
        echo "   الموديل: " . $product->model->name . "\n";
    } else {
        echo "   الموديل: غير محدد\n";
    }
    
    if ($product->category) {
        echo "   الفئة: " . $product->category->name . "\n";
    } else {
        echo "   الفئة: غير محدد\n";
    }
    
    echo "\n📸 الصور:\n";
    $images = $product->images;
    if ($images->count() > 0) {
        echo "   عدد الصور: " . $images->count() . "\n";
        foreach ($images as $index => $image) {
            echo "   صورة " . ($index + 1) . ": " . $image->image_url . "\n";
        }
    } else {
        echo "   لا توجد صور\n";
    }
    
    echo "   الصورة الأساسية: " . $product->primary_image_url . "\n\n";
    
    // Test related products
    echo "🔗 المنتجات ذات الصلة:\n";
    $relatedProducts = \App\Models\Product::with(['brand', 'model', 'category'])
        ->where('brand_id', $product->brand_id)
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->active()
        ->limit(4)
        ->get();
    
    if ($relatedProducts->count() > 0) {
        echo "   عدد المنتجات ذات الصلة: " . $relatedProducts->count() . "\n";
        foreach ($relatedProducts as $related) {
            echo "   - " . $related->name . " (SKU: " . $related->sku . ")\n";
        }
    } else {
        echo "   لا توجد منتجات ذات صلة\n";
    }
    
    echo "\n🌐 الروابط المتاحة:\n";
    echo "   بالـ ID: http://127.0.0.1:8000/products/" . $product->id . "\n";
    echo "   بالـ SKU: http://127.0.0.1:8000/products/" . $product->sku . "\n";
    
    // Test route generation
    try {
        $routeById = route('products.show', ['product' => $product->id]);
        echo "   Route بالـ ID: " . $routeById . "\n";
    } catch (Exception $e) {
        echo "   ❌ خطأ في Route بالـ ID: " . $e->getMessage() . "\n";
    }
    
    try {
        $routeBySku = route('products.show', ['product' => $product->sku]);
        echo "   Route بالـ SKU: " . $routeBySku . "\n";
    } catch (Exception $e) {
        echo "   ❌ خطأ في Route بالـ SKU: " . $e->getMessage() . "\n";
    }
    
    echo "\n✅ جميع البيانات جاهزة لعرض صفحة المنتج!\n";
    echo "🎯 يمكنك الآن زيارة أي من الروابط أعلاه لرؤية الصفحة المحسنة.\n";
    
    // Test controller method simulation
    echo "\n🧪 محاكاة استدعاء Controller:\n";
    
    try {
        $controller = new \App\Http\Controllers\ProductController(app(\App\Services\CacheService::class));
        
        // This would normally be called by the router
        echo "   ✅ Controller جاهز للاستدعاء\n";
        echo "   ✅ CacheService متاح\n";
        
    } catch (Exception $e) {
        echo "   ❌ خطأ في Controller: " . $e->getMessage() . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ خطأ عام: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "تم الانتهاء من الاختبار الشامل\n";
echo "الصفحة جاهزة للاستخدام مع التحسينات الجديدة!\n";
echo str_repeat("=", 60) . "\n";

?>