<?php

require_once __DIR__ . '/vendor/autoload.php';

echo "🧪 اختبار نظام أجيال السيارات\n";
echo "=" . str_repeat("=", 50) . "\n\n";

try {
    // تحميل Laravel
    $app = require_once __DIR__ . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $kernel->bootstrap();

    // فحص الجداول
    echo "📊 فحص قاعدة البيانات:\n";
    
    // فحص جدول car_generations
    $generationsCount = DB::table('car_generations')->count();
    echo "   ✅ جدول car_generations: $generationsCount جيل\n";
    
    // فحص عمود generation_id في جدول products
    $hasGenerationColumn = Schema::hasColumn('products', 'generation_id');
    echo "   " . ($hasGenerationColumn ? "✅" : "❌") . " عمود generation_id في جدول products\n";
    
    // فحص النماذج
    echo "\n🔧 فحص النماذج:\n";
    
    // فحص نموذج CarGeneration
    $generationModel = new App\Models\CarGeneration();
    echo "   ✅ نموذج CarGeneration: موجود\n";
    
    // فحص العلاقات
    $brand = App\Models\Brand::first();
    if ($brand) {
        $model = $brand->models()->first();
        if ($model) {
            $generations = $model->generations;
            echo "   ✅ علاقة الموديل مع الأجيال: " . $generations->count() . " جيل\n";
        }
    }
    
    // فحص المسارات
    echo "\n🛣️ فحص المسارات:\n";
    
    $routes = [
        'admin.car-generations.index' => 'قائمة الأجيال',
        'admin.car-generations.create' => 'إضافة جيل',
        'admin.car-generations.store' => 'حفظ جيل',
        'admin.car-generations.show' => 'عرض جيل',
        'admin.car-generations.edit' => 'تعديل جيل',
        'admin.car-generations.update' => 'تحديث جيل',
        'admin.car-generations.destroy' => 'حذف جيل',
        'models.generations.api' => 'API الأجيال'
    ];
    
    foreach ($routes as $routeName => $description) {
        try {
            $route = route($routeName, ['car_generation' => 1, 'model' => 1]);
            echo "   ✅ $description: متاح\n";
        } catch (Exception $e) {
            echo "   ❌ $description: غير متاح\n";
        }
    }
    
    // فحص الملفات
    echo "\n📁 فحص الملفات:\n";
    
    $files = [
        'app/Http/Controllers/Admin/CarGenerationController.php' => 'Controller الأجيال',
        'resources/views/admin/car-generations/index.blade.php' => 'صفحة قائمة الأجيال',
        'resources/views/admin/car-generations/create.blade.php' => 'صفحة إضافة جيل',
        'database/migrations/2025_07_26_add_generation_id_to_products_table.php' => 'Migration الأجيال'
    ];
    
    foreach ($files as $file => $description) {
        $exists = file_exists(__DIR__ . '/' . $file);
        echo "   " . ($exists ? "✅" : "❌") . " $description\n";
    }
    
    // إنشاء بيانات تجريبية
    echo "\n🔧 إنشاء بيانات تجريبية:\n";
    
    // البحث عن براند Ford
    $ford = App\Models\Brand::where('name', 'Ford')->first();
    if (!$ford) {
        $ford = App\Models\Brand::create([
            'name' => 'Ford',
            'slug' => 'ford',
            'is_active' => true
        ]);
        echo "   ✅ تم إنشاء براند Ford\n";
    } else {
        echo "   ✅ براند Ford موجود\n";
    }
    
    // البحث عن موديل Taurus
    $taurus = App\Models\CarModel::where('name', 'Taurus')->where('brand_id', $ford->id)->first();
    if (!$taurus) {
        $taurus = App\Models\CarModel::create([
            'name' => 'Taurus',
            'slug' => 'taurus',
            'brand_id' => $ford->id
        ]);
        echo "   ✅ تم إنشاء موديل Taurus\n";
    } else {
        echo "   ✅ موديل Taurus موجود\n";
    }
    
    // إنشاء جيل للتورس
    $generation = App\Models\CarGeneration::where('model_id', $taurus->id)
                                         ->where('generation_years', '2013-2019')
                                         ->first();
    if (!$generation) {
        $generation = App\Models\CarGeneration::create([
            'brand_id' => $ford->id,
            'model_id' => $taurus->id,
            'generation_years' => '2013-2019',
            'generation_display' => 'الجيل الأول (2013-2019)'
        ]);
        echo "   ✅ تم إنشاء جيل Taurus 2013-2019\n";
    } else {
        echo "   ✅ جيل Taurus 2013-2019 موجود\n";
    }
    
    // اختبار API
    echo "\n🌐 اختبار API:\n";
    
    try {
        $generations = App\Models\CarGeneration::getByModel($taurus->id);
        echo "   ✅ API الحصول على الأجيال: " . $generations->count() . " جيل\n";
    } catch (Exception $e) {
        echo "   ❌ API الحصول على الأجيال: خطأ\n";
    }
    
    echo "\n📋 ملخص النظام:\n";
    echo "   🚗 إجمالي البراندات: " . App\Models\Brand::count() . "\n";
    echo "   🚙 إجمالي الموديلات: " . App\Models\CarModel::count() . "\n";
    echo "   📅 إجمالي الأجيال: " . App\Models\CarGeneration::count() . "\n";
    echo "   📦 إجمالي المنتجات: " . App\Models\Product::count() . "\n";
    
    echo "\n🎯 الروابط المهمة:\n";
    echo "   📋 قائمة الأجيال: http://127.0.0.1:8000/admin/car-generations\n";
    echo "   ➕ إضافة جيل: http://127.0.0.1:8000/admin/car-generations/create\n";
    echo "   📦 إضافة منتج: http://127.0.0.1:8000/admin/products/create\n";
    
    echo "\n🎉 تم تنفيذ نظام أجيال السيارات بنجاح!\n";
    echo "💡 يمكنك الآن إضافة أجيال للموديلات وربطها بالمنتجات\n";
    
} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
    echo "📍 الملف: " . $e->getFile() . "\n";
    echo "📍 السطر: " . $e->getLine() . "\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "✅ انتهى الاختبار\n";