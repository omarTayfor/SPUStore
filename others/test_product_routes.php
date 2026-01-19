<?php

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔗 اختبار روابط المنتجات...\n\n";

try {
    // Get a sample product
    $product = \App\Models\Product::first();
    
    if (!$product) {
        echo "❌ لا توجد منتجات في قاعدة البيانات\n";
        exit;
    }
    
    echo "📦 منتج الاختبار:\n";
    echo "   ID: " . $product->id . "\n";
    echo "   الاسم: " . $product->name . "\n";
    echo "   SKU: " . $product->sku . "\n\n";
    
    echo "🔗 الروابط المتاحة:\n";
    echo "   بالـ ID: http://127.0.0.1:8000/products/" . $product->id . "\n";
    echo "   بالـ SKU: http://127.0.0.1:8000/products/" . $product->sku . "\n\n";
    
    // Test the specific product FT0510HR
    $specificProduct = \App\Models\Product::where('sku', 'FT0510HR')->first();
    
    if ($specificProduct) {
        echo "✅ المنتج المطلوب FT0510HR:\n";
        echo "   ID: " . $specificProduct->id . "\n";
        echo "   الاسم: " . $specificProduct->name . "\n";
        echo "   SKU: " . $specificProduct->sku . "\n\n";
        
        echo "🎯 الروابط الصحيحة للمنتج FT0510HR:\n";
        echo "   بالـ ID: http://127.0.0.1:8000/products/" . $specificProduct->id . "\n";
        echo "   بالـ SKU: http://127.0.0.1:8000/products/" . $specificProduct->sku . "\n\n";
        
        echo "💡 كلا الرابطين يجب أن يعملا الآن بعد التحديث!\n";
    } else {
        echo "❌ المنتج FT0510HR غير موجود\n";
    }
    
    // Test route resolution
    echo "\n🧪 اختبار حل المسارات:\n";
    
    // Test with ID
    try {
        $route = route('products.show', ['product' => $product->id]);
        echo "✅ مسار بالـ ID: " . $route . "\n";
    } catch (Exception $e) {
        echo "❌ خطأ في مسار ID: " . $e->getMessage() . "\n";
    }
    
    // Test with SKU
    try {
        $route = route('products.show', ['product' => $product->sku]);
        echo "✅ مسار بالـ SKU: " . $route . "\n";
    } catch (Exception $e) {
        echo "❌ خطأ في مسار SKU: " . $e->getMessage() . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ خطأ: " . $e->getMessage() . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "تم الانتهاء من اختبار الروابط\n";
echo str_repeat("=", 50) . "\n";

?>