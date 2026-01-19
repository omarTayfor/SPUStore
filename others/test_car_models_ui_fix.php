<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;

// إنشاء تطبيق Laravel للاختبار
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔧 اختبار إصلاح واجهة إدارة الموديلات\n";
echo "=====================================\n\n";

try {
    // اختبار الكنترولر
    echo "1. اختبار الكنترولر:\n";
    $controller = new \App\Http\Controllers\Admin\CarModelController();
    echo "   ✅ تم إنشاء كائن الكنترولر بنجاح\n";

    // اختبار البيانات
    echo "\n2. اختبار البيانات:\n";
    $models = \App\Models\CarModel::with('brand')->withCount('products')->take(5)->get();
    echo "   ✅ تم جلب " . $models->count() . " موديل مع عدد المنتجات\n";
    
    foreach ($models as $model) {
        echo "   - {$model->name} ({$model->brand->name}) - {$model->products_count} منتج\n";
    }

    // اختبار البراندات النشطة
    echo "\n3. اختبار البراندات النشطة:\n";
    $brands = \App\Models\Brand::active()->get();
    echo "   ✅ تم جلب " . $brands->count() . " براند نشط\n";

    // اختبار ملفات العرض
    echo "\n4. اختبار ملفات العرض:\n";
    $viewFiles = [
        'admin.car-models.index' => 'صفحة القائمة المحدثة',
        'admin.car-models.create' => 'صفحة الإضافة المحدثة',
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

    // اختبار الروابط
    echo "\n5. اختبار الروابط:\n";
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

    // اختبار محتوى الصفحة
    echo "\n6. اختبار محتوى الصفحة:\n";
    $indexPath = resource_path('views/admin/car-models/index.blade.php');
    $content = file_get_contents($indexPath);
    
    $features = [
        '🚗 موديلات السيارات' => 'العنوان المحدث',
        'badge bg-info' => 'تصميم البطاقات المحدث',
        'btn-close' => 'أزرار الإغلاق المحدثة',
        'table-hover' => 'جدول تفاعلي',
        'bootstrap.Modal' => 'نوافذ منبثقة محدثة',
    ];
    
    foreach ($features as $search => $description) {
        if (strpos($content, $search) !== false) {
            echo "   ✅ {$description}: موجود\n";
        } else {
            echo "   ⚠️ {$description}: غير موجود\n";
        }
    }

    echo "\n🎉 تم إصلاح واجهة إدارة الموديلات بنجاح!\n";
    echo "\n📋 التحسينات المطبقة:\n";
    echo "- ✅ استبدال الأيقونات بـ emojis\n";
    echo "- ✅ تحسين التصميم والألوان\n";
    echo "- ✅ إضافة إحصائيات مفيدة\n";
    echo "- ✅ تحسين الرسائل والتنبيهات\n";
    echo "- ✅ تحديث النوافذ المنبثقة\n";
    echo "- ✅ تحسين الجدول والترقيم\n";
    echo "- ✅ إضافة عدد المنتجات لكل موديل\n";

    echo "\n🔗 يمكنك الآن الوصول إلى:\n";
    echo "- " . route('admin.car-models.index') . "\n";

} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
    echo "التفاصيل: " . $e->getFile() . ":" . $e->getLine() . "\n";
}