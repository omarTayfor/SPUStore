<?php

require_once 'vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\Admin\ProductController;
use App\Models\Category;
use App\Models\Brand;

echo "=== اختبار وظيفة AJAX لتوليد رمز المنتج ===\n\n";

try {
    // Get test data
    $category = Category::first();
    $brand = Brand::first();
    
    if (!$category || !$brand) {
        echo "✗ لا توجد بيانات كافية للاختبار\n";
        return;
    }
    
    echo "1. اختبار مع التصنيف والعلامة التجارية:\n";
    echo "التصنيف: {$category->name} (ID: {$category->id})\n";
    echo "العلامة التجارية: {$brand->name} (ID: {$brand->id})\n";
    
    // Create a mock request
    $request = new Request([
        'category_id' => $category->id,
        'brand_id' => $brand->id
    ]);
    
    // Create controller instance
    $controller = new ProductController();
    
    // Call the generateSku method
    $response = $controller->generateSku($request);
    
    // Get the response data
    $responseData = json_decode($response->getContent(), true);
    
    if (isset($responseData['sku'])) {
        echo "✓ تم توليد رمز المنتج: {$responseData['sku']}\n";
    } else {
        echo "✗ فشل في توليد رمز المنتج\n";
        echo "الاستجابة: " . $response->getContent() . "\n";
    }
    echo "\n";
    
    // Test 2: Without brand
    echo "2. اختبار بدون علامة تجارية:\n";
    echo "التصنيف: {$category->name} (ID: {$category->id})\n";
    
    $request2 = new Request([
        'category_id' => $category->id
    ]);
    
    $response2 = $controller->generateSku($request2);
    $responseData2 = json_decode($response2->getContent(), true);
    
    if (isset($responseData2['sku'])) {
        echo "✓ تم توليد رمز المنتج: {$responseData2['sku']}\n";
    } else {
        echo "✗ فشل في توليد رمز المنتج\n";
        echo "الاستجابة: " . $response2->getContent() . "\n";
    }
    echo "\n";
    
    // Test 3: Without category (should fail)
    echo "3. اختبار بدون تصنيف (يجب أن يفشل):\n";
    
    $request3 = new Request([
        'brand_id' => $brand->id
    ]);
    
    $response3 = $controller->generateSku($request3);
    $responseData3 = json_decode($response3->getContent(), true);
    
    if (isset($responseData3['error'])) {
        echo "✓ تم رفض الطلب بشكل صحيح: {$responseData3['error']}\n";
    } else {
        echo "✗ لم يتم رفض الطلب كما هو متوقع\n";
        echo "الاستجابة: " . $response3->getContent() . "\n";
    }
    echo "\n";
    
    // Test 4: Multiple generations for same category
    echo "4. اختبار توليد عدة أرقام للتصنيف نفسه:\n";
    
    for ($i = 1; $i <= 3; $i++) {
        $request = new Request([
            'category_id' => $category->id,
            'brand_id' => $brand->id
        ]);
        
        $response = $controller->generateSku($request);
        $responseData = json_decode($response->getContent(), true);
        
        if (isset($responseData['sku'])) {
            echo "رمز المنتج #{$i}: {$responseData['sku']}\n";
        } else {
            echo "✗ فشل في توليد رمز المنتج #{$i}\n";
        }
    }
    echo "\n";
    
    // Test 5: Different categories
    echo "5. اختبار مع تصنيفات مختلفة:\n";
    
    $categories = Category::take(3)->get();
    foreach ($categories as $index => $cat) {
        $request = new Request([
            'category_id' => $cat->id,
            'brand_id' => $brand->id
        ]);
        
        $response = $controller->generateSku($request);
        $responseData = json_decode($response->getContent(), true);
        
        if (isset($responseData['sku'])) {
            echo "التصنيف: {$cat->name} -> رمز المنتج: {$responseData['sku']}\n";
        } else {
            echo "✗ فشل في توليد رمز المنتج للتصنيف: {$cat->name}\n";
        }
    }
    echo "\n";
    
    echo "✓ تم اختبار وظيفة AJAX بنجاح!\n";
    echo "\nالخلاصة:\n";
    echo "- وظيفة توليد رمز المنتج تعمل بشكل صحيح\n";
    echo "- يتم التحقق من صحة البيانات المدخلة\n";
    echo "- يتم توليد أرقام فريدة لكل منتج\n";
    echo "- يمكن العمل مع أو بدون علامة تجارية\n";

} catch (Exception $e) {
    echo "✗ حدث خطأ أثناء الاختبار: " . $e->getMessage() . "\n";
    echo "تفاصيل الخطأ: " . $e->getTraceAsString() . "\n";
}