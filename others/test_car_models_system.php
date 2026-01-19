<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// إنشاء تطبيق Laravel للاختبار
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🚗 اختبار نظام إدارة موديلات السيارات\n";
echo "=====================================\n\n";

try {
    // اختبار الموديلات
    echo "1. اختبار قراءة الموديلات:\n";
    $models = \App\Models\CarModel::with('brand')->get();
    echo "   ✅ تم العثور على " . $models->count() . " موديل\n";
    
    foreach ($models->take(5) as $model) {
        echo "   - {$model->name} ({$model->brand->name})\n";
    }
    echo "\n";

    // اختبار البراندات
    echo "2. اختبار البراندات النشطة:\n";
    $brands = \App\Models\Brand::active()->get();
    echo "   ✅ تم العثور على " . $brands->count() . " براند نشط\n";
    
    foreach ($brands->take(5) as $brand) {
        $modelsCount = $brand->models()->count();
        echo "   - {$brand->name} ({$modelsCount} موديل)\n";
    }
    echo "\n";

    // اختبار إنشاء موديل جديد
    echo "3. اختبار إنشاء موديل جديد:\n";
    $firstBrand = \App\Models\Brand::first();
    
    if ($firstBrand) {
        $testModel = \App\Models\CarModel::create([
            'name' => 'Test Model ' . time(),
            'slug' => 'test-model-' . time(),
            'brand_id' => $firstBrand->id,
        ]);
        
        echo "   ✅ تم إنشاء موديل اختبار: {$testModel->name}\n";
        
        // حذف الموديل الاختباري
        $testModel->delete();
        echo "   ✅ تم حذف الموديل الاختباري\n";
    } else {
        echo "   ⚠️ لا توجد براندات لإنشاء موديل اختباري\n";
    }
    echo "\n";

    // اختبار العلاقات
    echo "4. اختبار العلاقات:\n";
    $modelWithProducts = \App\Models\CarModel::withCount('products')->first();
    
    if ($modelWithProducts) {
        echo "   ✅ الموديل: {$modelWithProducts->name}\n";
        echo "   ✅ عدد المنتجات: {$modelWithProducts->products_count}\n";
        echo "   ✅ البراند: {$modelWithProducts->brand->name}\n";
    } else {
        echo "   ⚠️ لا توجد موديلات للاختبار\n";
    }
    echo "\n";

    // اختبار الروابط
    echo "5. اختبار الروابط:\n";
    $routes = [
        'admin.car-models.index' => 'قائمة الموديلات',
        'admin.car-models.create' => 'إضافة موديل',
    ];
    
    foreach ($routes as $routeName => $description) {
        try {
            $url = route($routeName);
            echo "   ✅ {$description}: {$url}\n";
        } catch (Exception $e) {
            echo "   ❌ {$description}: خطأ في الرابط\n";
        }
    }
    echo "\n";

    // اختبار الكنترولر
    echo "6. اختبار الكنترولر:\n";
    if (class_exists('\App\Http\Controllers\Admin\CarModelController')) {
        echo "   ✅ كنترولر الموديلات موجود\n";
        
        $controller = new \App\Http\Controllers\Admin\CarModelController();
        echo "   ✅ تم إنشاء كائن الكنترولر بنجاح\n";
    } else {
        echo "   ❌ كنترولر الموديلات غير موجود\n";
    }
    echo "\n";

    // اختبار الصفحات
    echo "7. اختبار ملفات العرض:\n";
    $viewFiles = [
        'admin.car-models.index' => 'صفحة القائمة',
        'admin.car-models.create' => 'صفحة الإضافة',
        'admin.car-models.edit' => 'صفحة التعديل',
        'admin.car-models.show' => 'صفحة العرض',
    ];
    
    foreach ($viewFiles as $viewName => $description) {
        $viewPath = resource_path('views/' . str_replace('.', '/', $viewName) . '.blade.php');
        if (file_exists($viewPath)) {
            echo "   ✅ {$description}: موجود\n";
        } else {
            echo "   ❌ {$description}: غير موجود\n";
        }
    }
    echo "\n";

    echo "🎉 تم اختبار نظام إدارة الموديلات بنجاح!\n";
    echo "يمكنك الآن الوصول إلى:\n";
    echo "- " . route('admin.car-models.index') . "\n";
    echo "- لوحة التحكم > موديلات السيارات\n\n";

} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
    echo "التفاصيل: " . $e->getFile() . ":" . $e->getLine() . "\n";
}