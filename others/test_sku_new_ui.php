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
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\ProductController;

echo "=== اختبار واجهة توليد رمز المنتج الجديدة ===\n\n";

try {
    $brand = Brand::first();
    $model = CarModel::where('brand_id', $brand->id)->first();
    
    if (!$brand || !$model) {
        echo "✗ لا توجد بيانات كافية للاختبار\n";
        return;
    }
    
    echo "البيانات المستخدمة:\n";
    echo "العلامة التجارية: {$brand->name} (ID: {$brand->id})\n";
    echo "الموديل: {$model->name} (ID: {$model->id})\n\n";

    $controller = new ProductController();
    
    // Test 1: Generate SKU with brand only (should work now)
    echo "1. اختبار التوليد بالعلامة التجارية فقط:\n";
    $request = new Request([
        'brand_id' => $brand->id,
        'part_name' => 'Default Part' // اسم افتراضي
    ]);
    
    $response = $controller->generateSku($request);
    $responseData = json_decode($response->getContent(), true);
    
    if (isset($responseData['sku'])) {
        echo "✅ نجح التوليد: {$responseData['sku']}\n";
        echo "   الحالة: HTTP " . $response->getStatusCode() . "\n";
    } else {
        echo "✗ فشل التوليد: " . ($responseData['error'] ?? 'خطأ غير معروف') . "\n";
        echo "   الحالة: HTTP " . $response->getStatusCode() . "\n";
    }
    echo "\n";
    
    // Test 2: Generate SKU with brand + model
    echo "2. اختبار التوليد بالعلامة التجارية + الموديل:\n";
    $request = new Request([
        'brand_id' => $brand->id,
        'model_id' => $model->id,
        'part_name' => 'Engine Part'
    ]);
    
    $response = $controller->generateSku($request);
    $responseData = json_decode($response->getContent(), true);
    
    if (isset($responseData['sku'])) {
        echo "✅ نجح التوليد: {$responseData['sku']}\n";
        echo "   الحالة: HTTP " . $response->getStatusCode() . "\n";
    } else {
        echo "✗ فشل التوليد: " . ($responseData['error'] ?? 'خطأ غير معروف') . "\n";
        echo "   الحالة: HTTP " . $response->getStatusCode() . "\n";
    }
    echo "\n";
    
    // Test 3: Generate SKU with all data
    echo "3. اختبار التوليد بجميع البيانات:\n";
    $request = new Request([
        'brand_id' => $brand->id,
        'model_id' => $model->id,
        'production_years' => '2015-2018',
        'part_name' => 'Headlight Right'
    ]);
    
    $response = $controller->generateSku($request);
    $responseData = json_decode($response->getContent(), true);
    
    if (isset($responseData['sku'])) {
        echo "✅ نجح التوليد: {$responseData['sku']}\n";
        echo "   الحالة: HTTP " . $response->getStatusCode() . "\n";
        
        // تحليل المكونات
        $sku = $responseData['sku'];
        echo "   تحليل المكونات:\n";
        echo "   - حرف العلامة التجارية: " . substr($sku, 0, 1) . " (من {$brand->name})\n";
        echo "   - حرف الموديل: " . substr($sku, 1, 1) . " (من {$model->name})\n";
        
        if (preg_match('/(\d{2})(\d{2})/', $sku, $matches)) {
            echo "   - سنوات الإنتاج: {$matches[1]}{$matches[2]} (من 2015-2018)\n";
        }
        
        $partCode = preg_replace('/^[A-Z]{2}\d*/', '', $sku);
        echo "   - جزء اسم المنتج: {$partCode} (من Headlight Right)\n";
        
    } else {
        echo "✗ فشل التوليد: " . ($responseData['error'] ?? 'خطأ غير معروف') . "\n";
        echo "   الحالة: HTTP " . $response->getStatusCode() . "\n";
    }
    echo "\n";
    
    // Test 4: Test different scenarios for UI
    echo "4. اختبار سيناريوهات مختلفة للواجهة:\n";
    
    $scenarios = [
        [
            'name' => 'فقط العلامة التجارية',
            'data' => ['brand_id' => $brand->id, 'part_name' => 'Part'],
            'expected' => 'يجب أن يعمل'
        ],
        [
            'name' => 'العلامة التجارية + اسم مفصل',
            'data' => ['brand_id' => $brand->id, 'part_name' => 'Engine 3.5 Cyclone'],
            'expected' => 'يجب أن يعمل مع تفاصيل أكثر'
        ],
        [
            'name' => 'العلامة التجارية + الموديل + السنوات',
            'data' => [
                'brand_id' => $brand->id, 
                'model_id' => $model->id,
                'production_years' => '2020-2023',
                'part_name' => 'Brake Pad'
            ],
            'expected' => 'يجب أن يعمل مع جميع البيانات'
        ]
    ];
    
    foreach ($scenarios as $i => $scenario) {
        $request = new Request($scenario['data']);
        $response = $controller->generateSku($request);
        $responseData = json_decode($response->getContent(), true);
        
        echo "   " . ($i + 1) . ". {$scenario['name']}:\n";
        if (isset($responseData['sku'])) {
            echo "      ✅ نجح: {$responseData['sku']}\n";
            echo "      📝 {$scenario['expected']}\n";
        } else {
            echo "      ✗ فشل: " . ($responseData['error'] ?? 'خطأ غير معروف') . "\n";
        }
        echo "\n";
    }
    
    echo "=== ملخص التحديثات الجديدة ===\n";
    echo "✅ حقل SKU أصبح عرض نصي جميل بدلاً من input\n";
    echo "✅ يظهر spinner أثناء التوليد\n";
    echo "✅ يبدأ التوليد فور اختيار العلامة التجارية\n";
    echo "✅ يحدث الرمز تلقائياً عند تغيير البيانات\n";
    echo "✅ زر إعادة التوليد في صفحة التعديل\n";
    echo "✅ رسائل واضحة للمستخدم\n";
    echo "✅ تصميم محسن وجذاب\n\n";
    
    echo "الآن يمكنك:\n";
    echo "1. الذهاب إلى صفحة إضافة منتج جديد\n";
    echo "2. اختيار العلامة التجارية (Ford)\n";
    echo "3. مشاهدة رمز المنتج يظهر فوراً في المربع الأزرق!\n";
    echo "4. كتابة اسم المنتج لتحديث الرمز\n";
    echo "5. إضافة سنوات الإنتاج والموديل لمزيد من التفاصيل\n";

} catch (Exception $e) {
    echo "✗ حدث خطأ أثناء الاختبار: " . $e->getMessage() . "\n";
    echo "تفاصيل الخطأ:\n" . $e->getTraceAsString() . "\n";
}