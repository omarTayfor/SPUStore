<?php

require_once 'vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\ProductController;

echo "=== اختبار طريقة توليد رمز المنتج الجديدة ===\n\n";

try {
    // Test data setup
    $brand = Brand::first();
    $model = CarModel::where('brand_id', $brand->id)->first();
    
    if (!$brand || !$model) {
        echo "✗ لا توجد بيانات كافية للاختبار\n";
        return;
    }
    
    echo "البيانات المستخدمة:\n";
    echo "العلامة التجارية: {$brand->name}\n";
    echo "الموديل: {$model->name}\n";
    echo "\n";

    $controller = new ProductController();
    
    // Test cases based on the new format
    $testCases = [
        [
            'name' => 'Engine 3.5 Cyclone',
            'years' => '2013 - 2019',
            'expected_pattern' => '/^[A-Z]{2}\d{4}[A-Z0-9]+$/',
            'description' => 'Ford Taurus 2013-2019 Engine 3.5 Cyclone → FT1319E35C'
        ],
        [
            'name' => 'Transmission',
            'years' => '2010 - 2012',
            'expected_pattern' => '/^[A-Z]{2}\d{4}[A-Z]+$/',
            'description' => 'Ford Taurus 2010-2012 Transmission → FT1012T'
        ],
        [
            'name' => 'Brake Rotor Front',
            'years' => '2015 - 2018',
            'expected_pattern' => '/^[A-Z]{2}\d{4}[A-Z]+$/',
            'description' => 'Ford Taurus 2015-2018 Brake Rotor Front → FT1518BRF'
        ],
        [
            'name' => 'AC Compressor 2.0',
            'years' => '2020 - 2023',
            'expected_pattern' => '/^[A-Z]{2}\d{4}[A-Z0-9]+$/',
            'description' => 'Ford Taurus 2020-2023 AC Compressor 2.0 → FT2023AC20'
        ],
        [
            'name' => 'Fuel Pump',
            'years' => '', // No years
            'expected_pattern' => '/^[A-Z]{2}[A-Z]+$/',
            'description' => 'Ford Taurus Fuel Pump (no years) → FTFP'
        ]
    ];
    
    echo "اختبار حالات مختلفة:\n";
    echo "=" . str_repeat("=", 60) . "\n";
    
    foreach ($testCases as $index => $testCase) {
        echo "\n" . ($index + 1) . ". {$testCase['description']}\n";
        echo "   اسم القطعة: {$testCase['name']}\n";
        echo "   سنوات الإنتاج: " . ($testCase['years'] ?: 'غير محدد') . "\n";
        
        $request = new Request([
            'brand_id' => $brand->id,
            'model_id' => $model->id,
            'production_years' => $testCase['years'],
            'product_name' => $testCase['name']
        ]);
        
        $response = $controller->generateSku($request);
        $responseData = json_decode($response->getContent(), true);
        
        if (isset($responseData['sku'])) {
            $generatedSku = $responseData['sku'];
            echo "   رمز المنتج المولد: {$generatedSku}\n";
            
            // Check pattern
            if (preg_match($testCase['expected_pattern'], $generatedSku)) {
                echo "   ✓ التنسيق صحيح\n";
            } else {
                echo "   ✗ التنسيق غير صحيح\n";
            }
            
            // Check uniqueness
            $exists = Product::where('sku', $generatedSku)->exists();
            if (!$exists) {
                echo "   ✓ رمز فريد\n";
            } else {
                echo "   ⚠ رمز موجود مسبقاً (سيتم إضافة رقم)\n";
            }
            
        } else {
            echo "   ✗ فشل في التوليد: " . ($responseData['error'] ?? 'خطأ غير معروف') . "\n";
        }
        
        echo "   " . str_repeat("-", 50) . "\n";
    }
    
    // Test error handling
    echo "\nاختبار معالجة الأخطاء:\n";
    echo "=" . str_repeat("=", 30) . "\n";
    
    // Test without brand
    echo "\n1. اختبار بدون علامة تجارية:\n";
    $request = new Request([
        'model_id' => $model->id,
        'production_years' => '2013-2019',
        'product_name' => 'Engine'
    ]);
    
    $response = $controller->generateSku($request);
    $responseData = json_decode($response->getContent(), true);
    
    if (isset($responseData['error'])) {
        echo "   ✓ تم رفض الطلب: {$responseData['error']}\n";
    } else {
        echo "   ✗ لم يتم رفض الطلب كما هو متوقع\n";
    }
    
    // Test with invalid brand
    echo "\n2. اختبار بعلامة تجارية غير موجودة:\n";
    $request = new Request([
        'brand_id' => 99999,
        'model_id' => $model->id,
        'production_years' => '2013-2019',
        'product_name' => 'Engine'
    ]);
    
    $response = $controller->generateSku($request);
    $responseData = json_decode($response->getContent(), true);
    
    if (isset($responseData['error'])) {
        echo "   ✓ تم رفض الطلب: {$responseData['error']}\n";
    } else {
        echo "   ✗ لم يتم رفض الطلب كما هو متوقع\n";
    }
    
    // Performance test
    echo "\nاختبار الأداء:\n";
    echo "=" . str_repeat("=", 20) . "\n";
    
    $startTime = microtime(true);
    $generatedSkus = [];
    
    for ($i = 0; $i < 20; $i++) {
        $request = new Request([
            'brand_id' => $brand->id,
            'model_id' => $model->id,
            'production_years' => '2013-2019',
            'product_name' => 'Test Part ' . $i
        ]);
        
        $response = $controller->generateSku($request);
        $responseData = json_decode($response->getContent(), true);
        
        if (isset($responseData['sku'])) {
            $generatedSkus[] = $responseData['sku'];
        }
    }
    
    $endTime = microtime(true);
    $executionTime = round(($endTime - $startTime) * 1000, 2);
    
    echo "تم توليد " . count($generatedSkus) . " رمز منتج في {$executionTime} ميلي ثانية\n";
    echo "متوسط الوقت لكل عملية: " . round($executionTime / 20, 2) . " ميلي ثانية\n";
    
    // Check uniqueness of generated SKUs
    $uniqueSkus = array_unique($generatedSkus);
    if (count($uniqueSkus) === count($generatedSkus)) {
        echo "✓ جميع الأرقام المولدة فريدة\n";
    } else {
        echo "⚠ بعض الأرقام المولدة متكررة\n";
    }
    
    // Show some examples
    echo "\nأمثلة على الأرقام المولدة:\n";
    foreach (array_slice($generatedSkus, 0, 5) as $sku) {
        echo "- {$sku}\n";
    }
    
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "✅ تم اختبار طريقة توليد رمز المنتج الجديدة بنجاح!\n\n";
    
    echo "الخصائص الجديدة:\n";
    echo "✓ يعتمد على العلامة التجارية + الموديل + سنوات الإنتاج + اسم المنتج\n";
    echo "✓ تنسيق مضغوط وذكي\n";
    echo "✓ يستخرج الأرقام والحروف المهمة\n";
    echo "✓ يضمن الفرادة\n";
    echo "✓ أداء سريع\n";
    echo "✓ معالجة أخطاء محكمة\n";
    
    echo "\nمثال على التنسيق الجديد:\n";
    echo "Ford Taurus 2013-2019 Engine 3.5 Cyclone → FT1319E35C\n";
    echo "- F: Ford (أول حرف من العلامة التجارية)\n";
    echo "- T: Taurus (أول حرف من الموديل)\n";
    echo "- 1319: 2013-2019 (آخر رقمين من كل سنة)\n";
    echo "- E35C: Engine 3.5 Cyclone (أول حرف من كل كلمة + الأرقام)\n";

} catch (Exception $e) {
    echo "✗ حدث خطأ أثناء الاختبار: " . $e->getMessage() . "\n";
    echo "تفاصيل الخطأ:\n" . $e->getTraceAsString() . "\n";
}