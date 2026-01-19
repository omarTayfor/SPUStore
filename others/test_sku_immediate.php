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

echo "=== اختبار التوليد الفوري لرمز المنتج ===\n\n";

try {
    $brand = Brand::first();
    $model = CarModel::where('brand_id', $brand->id)->first();
    
    if (!$brand || !$model) {
        echo "✗ لا توجد بيانات كافية للاختبار\n";
        return;
    }
    
    echo "البيانات المستخدمة:\n";
    echo "العلامة التجارية: {$brand->name}\n";
    echo "الموديل: {$model->name}\n\n";

    $controller = new ProductController();
    
    // Test case matching the screenshot
    echo "اختبار الحالة من الصورة:\n";
    echo "اسم المنتج: Headlight Right\n";
    echo "العلامة التجارية: Ford\n";
    echo "سنوات الإنتاج: 2015\n\n";
    
    $request = new Request([
        'brand_id' => $brand->id,
        'model_id' => $model->id,
        'production_years' => '2015',
        'part_name' => 'Headlight Right'
    ]);
    
    $response = $controller->generateSku($request);
    $responseData = json_decode($response->getContent(), true);
    
    if (isset($responseData['sku'])) {
        $generatedSku = $responseData['sku'];
        echo "✅ رمز المنتج المولد: {$generatedSku}\n";
        
        // تحليل المكونات
        echo "\nتحليل المكونات:\n";
        echo "- حرف العلامة التجارية: " . substr($generatedSku, 0, 1) . " (من {$brand->name})\n";
        echo "- حرف الموديل: " . substr($generatedSku, 1, 1) . " (من {$model->name})\n";
        
        // استخراج السنوات
        if (preg_match('/(\d{2})(\d{2})/', $generatedSku, $matches)) {
            echo "- سنوات الإنتاج: {$matches[1]}{$matches[2]} (من 2015)\n";
        }
        
        // جزء اسم المنتج
        $partCode = preg_replace('/^[A-Z]{2}\d*/', '', $generatedSku);
        echo "- جزء اسم المنتج: {$partCode} (من Headlight Right)\n";
        
    } else {
        echo "✗ فشل في التوليد: " . ($responseData['error'] ?? 'خطأ غير معروف') . "\n";
        echo "الاستجابة الكاملة: " . json_encode($responseData, JSON_UNESCAPED_UNICODE) . "\n";
    }
    
    echo "\n" . str_repeat("=", 50) . "\n";
    
    // Test multiple scenarios quickly
    $testScenarios = [
        ['part_name' => 'Engine', 'years' => '2013-2019'],
        ['part_name' => 'Brake Pad', 'years' => '2015-2018'],
        ['part_name' => 'AC Compressor 2.0', 'years' => '2020-2023'],
        ['part_name' => 'Fuel Pump', 'years' => ''],
    ];
    
    echo "اختبارات سريعة متعددة:\n";
    foreach ($testScenarios as $i => $scenario) {
        $request = new Request([
            'brand_id' => $brand->id,
            'model_id' => $model->id,
            'production_years' => $scenario['years'],
            'part_name' => $scenario['part_name']
        ]);
        
        $response = $controller->generateSku($request);
        $responseData = json_decode($response->getContent(), true);
        
        if (isset($responseData['sku'])) {
            echo ($i + 1) . ". {$scenario['part_name']} → {$responseData['sku']}\n";
        } else {
            echo ($i + 1) . ". {$scenario['part_name']} → خطأ: " . ($responseData['error'] ?? 'غير معروف') . "\n";
        }
    }
    
    echo "\n✅ الاختبار مكتمل!\n";
    echo "\nالآن يجب أن يعمل التوليد الفوري في الواجهة عند:\n";
    echo "- كتابة اسم المنتج\n";
    echo "- اختيار العلامة التجارية\n";
    echo "- اختيار الموديل\n";
    echo "- كتابة سنوات الإنتاج\n";

} catch (Exception $e) {
    echo "✗ حدث خطأ أثناء الاختبار: " . $e->getMessage() . "\n";
    echo "تفاصيل الخطأ:\n" . $e->getTraceAsString() . "\n";
}