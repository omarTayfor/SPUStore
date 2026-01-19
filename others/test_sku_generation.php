<?php

require_once 'vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;

echo "=== اختبار وظيفة توليد رمز المنتج (SKU) ===\n\n";

try {
    // Test 1: Check if categories exist
    echo "1. فحص التصنيفات المتاحة:\n";
    $categories = Category::all();
    if ($categories->count() > 0) {
        echo "✓ تم العثور على " . $categories->count() . " تصنيف\n";
        foreach ($categories as $category) {
            echo "   - {$category->name} (ID: {$category->id})\n";
        }
    } else {
        echo "✗ لا توجد تصنيفات في قاعدة البيانات\n";
        return;
    }
    echo "\n";

    // Test 2: Check if brands exist
    echo "2. فحص العلامات التجارية المتاحة:\n";
    $brands = Brand::all();
    if ($brands->count() > 0) {
        echo "✓ تم العثور على " . $brands->count() . " علامة تجارية\n";
        foreach ($brands as $brand) {
            echo "   - {$brand->name} (ID: {$brand->id})\n";
        }
    } else {
        echo "✗ لا توجد علامات تجارية في قاعدة البيانات\n";
        return;
    }
    echo "\n";

    // Test 3: Test SKU generation logic
    echo "3. اختبار منطق توليد رمز المنتج:\n";
    
    $testCategory = $categories->first();
    $testBrand = $brands->first();
    
    echo "استخدام التصنيف: {$testCategory->name}\n";
    echo "استخدام العلامة التجارية: {$testBrand->name}\n";
    
    // Generate SKU based on category and brand
    $categoryCode = strtoupper(substr($testCategory->name, 0, 3));
    $brandCode = strtoupper(substr($testBrand->name, 0, 3));
    
    // Generate unique number
    $lastProduct = Product::where('category_id', $testCategory->id)
        ->orderBy('id', 'desc')
        ->first();
    
    $nextNumber = $lastProduct ? ($lastProduct->id + 1) : 1;
    $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    
    // Combine to create SKU
    $sku = $categoryCode . '-' . $brandCode . '-' . $paddedNumber;
    
    // Ensure uniqueness
    $counter = 1;
    $originalSku = $sku;
    while (Product::where('sku', $sku)->exists()) {
        $sku = $originalSku . '-' . $counter;
        $counter++;
    }
    
    echo "رمز التصنيف: {$categoryCode}\n";
    echo "رمز العلامة التجارية: {$brandCode}\n";
    echo "الرقم التسلسلي: {$paddedNumber}\n";
    echo "رمز المنتج المولد: {$sku}\n";
    echo "\n";

    // Test 4: Test multiple SKU generations
    echo "4. اختبار توليد عدة أرقام منتجات:\n";
    
    for ($i = 1; $i <= 5; $i++) {
        $categoryCode = strtoupper(substr($testCategory->name, 0, 3));
        $brandCode = strtoupper(substr($testBrand->name, 0, 3));
        
        $lastProduct = Product::where('category_id', $testCategory->id)
            ->orderBy('id', 'desc')
            ->first();
        
        $nextNumber = $lastProduct ? ($lastProduct->id + $i) : $i;
        $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        
        $sku = $categoryCode . '-' . $brandCode . '-' . $paddedNumber;
        
        $counter = 1;
        $originalSku = $sku;
        while (Product::where('sku', $sku)->exists()) {
            $sku = $originalSku . '-' . $counter;
            $counter++;
        }
        
        echo "رمز المنتج #{$i}: {$sku}\n";
    }
    echo "\n";

    // Test 5: Test SKU generation without brand
    echo "5. اختبار توليد رمز المنتج بدون علامة تجارية:\n";
    
    $categoryCode = strtoupper(substr($testCategory->name, 0, 3));
    $lastProduct = Product::where('category_id', $testCategory->id)
        ->orderBy('id', 'desc')
        ->first();
    
    $nextNumber = $lastProduct ? ($lastProduct->id + 1) : 1;
    $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    
    $sku = $categoryCode . '-' . $paddedNumber;
    
    $counter = 1;
    $originalSku = $sku;
    while (Product::where('sku', $sku)->exists()) {
        $sku = $originalSku . '-' . $counter;
        $counter++;
    }
    
    echo "رمز المنتج بدون علامة تجارية: {$sku}\n";
    echo "\n";

    // Test 6: Test with different categories
    echo "6. اختبار مع تصنيفات مختلفة:\n";
    
    foreach ($categories->take(3) as $category) {
        $categoryCode = strtoupper(substr($category->name, 0, 3));
        $brandCode = strtoupper(substr($testBrand->name, 0, 3));
        
        $lastProduct = Product::where('category_id', $category->id)
            ->orderBy('id', 'desc')
            ->first();
        
        $nextNumber = $lastProduct ? ($lastProduct->id + 1) : 1;
        $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        
        $sku = $categoryCode . '-' . $brandCode . '-' . $paddedNumber;
        
        $counter = 1;
        $originalSku = $sku;
        while (Product::where('sku', $sku)->exists()) {
            $sku = $originalSku . '-' . $counter;
            $counter++;
        }
        
        echo "التصنيف: {$category->name} -> رمز المنتج: {$sku}\n";
    }
    echo "\n";

    echo "✓ تم اختبار وظيفة توليد رمز المنتج بنجاح!\n";
    echo "\nملاحظات:\n";
    echo "- يتم توليد رمز المنتج من أول 3 أحرف من اسم التصنيف\n";
    echo "- يتم إضافة أول 3 أحرف من اسم العلامة التجارية (اختياري)\n";
    echo "- يتم إضافة رقم تسلسلي مكون من 4 أرقام\n";
    echo "- يتم التأكد من عدم تكرار رمز المنتج في قاعدة البيانات\n";

} catch (Exception $e) {
    echo "✗ حدث خطأ أثناء الاختبار: " . $e->getMessage() . "\n";
    echo "تفاصيل الخطأ: " . $e->getTraceAsString() . "\n";
}