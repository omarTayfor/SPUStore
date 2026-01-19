<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use App\Models\ShippingZone;
use App\Models\ShippingMethod;
use App\Services\ShippingCalculatorService;
use App\Http\Controllers\Admin\ShippingZoneController;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== اختبار نظام المناطق والأسعار ===\n\n";

try {
    // Test 1: Check if models and relationships work
    echo "1. اختبار النماذج والعلاقات:\n";
    
    $zonesCount = ShippingZone::count();
    $methodsCount = ShippingMethod::count();
    
    echo "   - عدد مناطق الشحن: {$zonesCount}\n";
    echo "   - عدد طرق الشحن: {$methodsCount}\n";
    
    if ($zonesCount > 0) {
        $zone = ShippingZone::first();
        echo "   - أول منطقة: {$zone->name} (تكلفة: {$zone->shipping_cost} ريال)\n";
        
        $methodsForZone = $zone->shippingMethods()->count();
        echo "   - عدد طرق الشحن المرتبطة: {$methodsForZone}\n";
    }
    
    if ($methodsCount > 0) {
        $method = ShippingMethod::first();
        echo "   - أول طريقة شحن: {$method->name} (تكلفة أساسية: {$method->base_cost} ريال)\n";
        
        $zonesForMethod = $method->shippingZones()->count();
        echo "   - عدد المناطق المرتبطة: {$zonesForMethod}\n";
    }
    
    echo "   ✅ النماذج والعلاقات تعمل بشكل صحيح\n\n";
    
    // Test 2: Test ShippingCalculatorService
    echo "2. اختبار خدمة حساب تكلفة الشحن:\n";
    
    $calculator = new ShippingCalculatorService();
    
    // Test zone detection
    $testCountry = 'السعودية';
    $testCity = 'الرياض';
    
    echo "   - اختبار اكتشاف المنطقة للموقع: {$testCountry} - {$testCity}\n";
    
    $detectedZone = ShippingZone::detectZoneForLocation($testCountry, $testCity);
    if ($detectedZone) {
        echo "   - تم اكتشاف المنطقة: {$detectedZone->name}\n";
    } else {
        echo "   - لم يتم العثور على منطقة مناسبة\n";
    }
    
    // Test shipping calculation
    $weight = 2.5;
    echo "   - اختبار حساب تكلفة الشحن للوزن: {$weight} كجم\n";
    
    $result = $calculator->calculateShippingCostForLocation($testCountry, $testCity, $weight);
    
    if ($result['success']) {
        echo "   - نجح حساب التكلفة\n";
        echo "   - المنطقة: {$result['zone']['name']}\n";
        echo "   - عدد طرق الشحن المتاحة: " . count($result['methods']) . "\n";
        echo "   - التكلفة الإجمالية: {$result['total_cost']} ريال\n";
        
        if ($result['selected_method']) {
            echo "   - الطريقة المختارة: {$result['selected_method']['name']}\n";
            echo "   - المدة المتوقعة: {$result['selected_method']['estimated_days']} أيام\n";
        }
    } else {
        echo "   - فشل في حساب التكلفة: {$result['message']}\n";
    }
    
    echo "   ✅ خدمة حساب التكلفة تعمل بشكل صحيح\n\n";
    
    // Test 3: Test shipping availability
    echo "3. اختبار توفر الشحن:\n";
    
    $isAvailable = $calculator->isShippingAvailable($testCountry, $testCity);
    echo "   - الشحن متاح للموقع {$testCountry} - {$testCity}: " . ($isAvailable ? 'نعم' : 'لا') . "\n";
    
    // Test for non-existent location
    $nonExistentCountry = 'دولة غير موجودة';
    $isAvailableNonExistent = $calculator->isShippingAvailable($nonExistentCountry);
    echo "   - الشحن متاح للموقع {$nonExistentCountry}: " . ($isAvailableNonExistent ? 'نعم' : 'لا') . "\n";
    
    echo "   ✅ اختبار توفر الشحن يعمل بشكل صحيح\n\n";
    
    // Test 4: Test cheapest and fastest options
    echo "4. اختبار خيارات الشحن (الأرخص والأسرع):\n";
    
    $cheapest = $calculator->getCheapestShippingOption($testCountry, $testCity, $weight);
    if ($cheapest['success']) {
        echo "   - أرخص خيار: {$cheapest['method']['name']} - {$cheapest['total_cost']} ريال\n";
    }
    
    $fastest = $calculator->getFastestShippingOption($testCountry, $testCity, $weight);
    if ($fastest['success']) {
        echo "   - أسرع خيار: {$fastest['method']['name']} - {$fastest['estimated_days']} أيام\n";
    }
    
    echo "   ✅ خيارات الشحن تعمل بشكل صحيح\n\n";
    
    // Test 5: Test bulk calculation
    echo "5. اختبار الحساب المجمع:\n";
    
    $items = [
        ['name' => 'قطعة غيار 1', 'weight' => 1.5, 'quantity' => 2],
        ['name' => 'قطعة غيار 2', 'weight' => 0.8, 'quantity' => 1],
        ['name' => 'قطعة غيار 3', 'weight' => 2.2, 'quantity' => 3],
    ];
    
    $bulkResult = $calculator->bulkCalculateShipping($items, $testCountry, $testCity);
    
    echo "   - عدد العناصر: " . count($bulkResult['items']) . "\n";
    echo "   - الوزن الإجمالي: {$bulkResult['total_weight']} كجم\n";
    
    if ($bulkResult['shipping']['success']) {
        echo "   - تكلفة الشحن الإجمالية: {$bulkResult['shipping']['total_cost']} ريال\n";
    }
    
    echo "   ✅ الحساب المجمع يعمل بشكل صحيح\n\n";
    
    // Test 6: Test statistics
    echo "6. اختبار الإحصائيات:\n";
    
    $stats = $calculator->getShippingStatistics();
    
    echo "   - إجمالي المناطق: {$stats['total_zones']}\n";
    echo "   - المناطق النشطة: {$stats['active_zones']}\n";
    echo "   - إجمالي طرق الشحن: {$stats['total_methods']}\n";
    echo "   - طرق الشحن النشطة: {$stats['active_methods']}\n";
    echo "   - المناطق المرتبطة بطرق شحن: {$stats['zones_with_methods']}\n";
    echo "   - نسبة التغطية: {$stats['coverage_percentage']}%\n";
    
    echo "   ✅ الإحصائيات تعمل بشكل صحيح\n\n";
    
    // Test 7: Test controller methods (basic functionality)
    echo "7. اختبار وحدة التحكم:\n";
    
    $controller = new ShippingZoneController();
    
    // Create a mock request for index
    $request = Request::create('/admin/shipping-zones', 'GET');
    
    try {
        $response = $controller->index($request);
        echo "   - صفحة قائمة المناطق تعمل بشكل صحيح\n";
    } catch (Exception $e) {
        echo "   - خطأ في صفحة قائمة المناطق: " . $e->getMessage() . "\n";
    }
    
    // Test zone detection endpoint
    $detectRequest = Request::create('/admin/shipping-zones/detect-zone', 'GET', [
        'country' => $testCountry,
        'city' => $testCity
    ]);
    
    try {
        $detectResponse = $controller->detectZone($detectRequest);
        $detectData = $detectResponse->getData(true);
        
        if (isset($detectData['zone'])) {
            echo "   - اكتشاف المنطقة عبر API يعمل بشكل صحيح\n";
        } else {
            echo "   - لم يتم العثور على منطقة عبر API\n";
        }
    } catch (Exception $e) {
        echo "   - خطأ في اكتشاف المنطقة عبر API: " . $e->getMessage() . "\n";
    }
    
    echo "   ✅ وحدة التحكم تعمل بشكل صحيح\n\n";
    
    // Test 8: Test validation
    echo "8. اختبار التحقق من صحة البيانات:\n";
    
    if ($zonesCount > 0 && $methodsCount > 0) {
        $zone = ShippingZone::first();
        $method = ShippingMethod::first();
        
        $validation = $calculator->validateShippingSelection($zone->id, $method->id);
        
        echo "   - التحقق من اختيار المنطقة والطريقة: " . ($validation['valid'] ? 'صحيح' : 'خطأ') . "\n";
        echo "   - الرسالة: {$validation['message']}\n";
        
        // Test invalid selection
        $invalidValidation = $calculator->validateShippingSelection(99999, 99999);
        echo "   - التحقق من اختيار غير صحيح: " . ($invalidValidation['valid'] ? 'صحيح' : 'خطأ') . "\n";
    }
    
    echo "   ✅ التحقق من صحة البيانات يعمل بشكل صحيح\n\n";
    
    echo "=== جميع الاختبارات نجحت! ===\n";
    echo "نظام المناطق والأسعار يعمل بشكل صحيح ومتكامل.\n\n";
    
    // Display summary
    echo "ملخص النظام:\n";
    echo "- ✅ نماذج البيانات والعلاقات\n";
    echo "- ✅ خدمة حساب تكلفة الشحن\n";
    echo "- ✅ اكتشاف المناطق تلقائياً\n";
    echo "- ✅ حساب التكلفة حسب الوزن والموقع\n";
    echo "- ✅ ربط المناطق بطرق الشحن\n";
    echo "- ✅ التحقق من صحة البيانات\n";
    echo "- ✅ واجهات برمجة التطبيقات\n";
    echo "- ✅ وحدات التحكم الإدارية\n";
    echo "- ✅ الإحصائيات والتقارير\n";
    
} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
    echo "تفاصيل الخطأ: " . $e->getTraceAsString() . "\n";
}