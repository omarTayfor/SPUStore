<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// إنشاء تطبيق Laravel للاختبار
$app = new Application(realpath(__DIR__));
$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

echo "🧪 اختبار الحذف المباشر لموديلات السيارات\n";
echo "=" . str_repeat("=", 50) . "\n\n";

try {
    // تحميل التطبيق
    $kernel->bootstrap();
    
    // فحص وجود الملف المحدث
    $viewPath = resource_path('views/admin/car-models/index.blade.php');
    
    if (!file_exists($viewPath)) {
        throw new Exception("❌ ملف العرض غير موجود: $viewPath");
    }
    
    $content = file_get_contents($viewPath);
    
    echo "✅ فحص ملف العرض:\n";
    echo "   📁 المسار: $viewPath\n";
    echo "   📏 الحجم: " . strlen($content) . " حرف\n\n";
    
    // فحص إزالة نافذة التأكيد
    $hasModal = strpos($content, 'id="deleteModal"') !== false;
    $hasDeleteFunction = strpos($content, 'function deleteModel(') !== false;
    $hasDirectForm = strpos($content, 'method="POST"') !== false && 
                     strpos($content, '@method(\'DELETE\')') !== false;
    
    echo "🔍 فحص التعديلات:\n";
    echo "   " . ($hasModal ? "❌" : "✅") . " إزالة نافذة التأكيد (Modal): " . ($hasModal ? "موجودة" : "محذوفة") . "\n";
    echo "   " . ($hasDeleteFunction ? "❌" : "✅") . " إزالة دالة JavaScript: " . ($hasDeleteFunction ? "موجودة" : "محذوفة") . "\n";
    echo "   " . ($hasDirectForm ? "✅" : "❌") . " إضافة النموذج المباشر: " . ($hasDirectForm ? "موجود" : "غير موجود") . "\n\n";
    
    // فحص وجود الـ route
    echo "🛣️ فحص المسارات:\n";
    
    // محاولة الوصول للمسار
    $request = Request::create('/admin/car-models', 'GET');
    $request->setLaravelSession($app['session.store']);
    
    try {
        $response = $kernel->handle($request);
        echo "   ✅ مسار العرض: متاح (كود: " . $response->getStatusCode() . ")\n";
    } catch (Exception $e) {
        echo "   ⚠️ مسار العرض: " . $e->getMessage() . "\n";
    }
    
    // فحص Controller
    $controllerPath = app_path('Http/Controllers/Admin/CarModelController.php');
    if (file_exists($controllerPath)) {
        echo "   ✅ Controller: موجود\n";
        
        $controllerContent = file_get_contents($controllerPath);
        $hasDestroyMethod = strpos($controllerContent, 'public function destroy(') !== false;
        echo "   " . ($hasDestroyMethod ? "✅" : "❌") . " دالة الحذف: " . ($hasDestroyMethod ? "موجودة" : "غير موجودة") . "\n";
    } else {
        echo "   ❌ Controller: غير موجود\n";
    }
    
    echo "\n📋 ملخص التعديلات:\n";
    echo "   🔧 تم إزالة نافذة تأكيد الحذف (Modal)\n";
    echo "   🔧 تم إزالة دالة JavaScript للحذف\n";
    echo "   🔧 تم إضافة نموذج مباشر للحذف\n";
    echo "   🔧 الحذف الآن يتم بضغطة واحدة مباشرة\n\n";
    
    if (!$hasModal && !$hasDeleteFunction && $hasDirectForm) {
        echo "🎉 نجح التعديل! الحذف المباشر مفعل الآن\n";
        echo "💡 يمكن الآن حذف الموديلات بضغطة واحدة بدون تأكيد\n";
    } else {
        echo "⚠️ قد تحتاج لمراجعة التعديلات\n";
    }
    
} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
    echo "📍 الملف: " . $e->getFile() . "\n";
    echo "📍 السطر: " . $e->getLine() . "\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "✅ انتهى الاختبار\n";