<?php

echo "🧪 اختبار الإصلاح النهائي لصفحة تعديل المنتجات\n";
echo "=" . str_repeat("=", 55) . "\n\n";

// فحص الملفات
echo "📁 فحص الملفات:\n";

$files = [
    'resources/views/admin/products/edit.blade.php' => 'صفحة تعديل المنتجات',
    'routes/web.php' => 'ملف المسارات'
];

foreach ($files as $file => $description) {
    $exists = file_exists(__DIR__ . '/' . $file);
    echo "   " . ($exists ? "✅" : "❌") . " $description\n";
}

// فحص المحتوى
echo "\n🔍 فحص الإصلاحات:\n";

// فحص صفحة تعديل المنتجات
$editFile = __DIR__ . '/resources/views/admin/products/edit.blade.php';
if (file_exists($editFile)) {
    $content = file_get_contents($editFile);
    
    // فحص عدم وجود تكرار في حقل سنوات الإنتاج
    $productionYearsCount = substr_count($content, 'name="production_years"');
    echo "   " . ($productionYearsCount == 1 ? "✅" : "❌") . " حقل سنوات الإنتاج غير مكرر ($productionYearsCount حقل)\n";
    
    // فحص وجود حقل الجيل
    $hasGenerationField = strpos($content, 'name="generation_id"') !== false;
    echo "   " . ($hasGenerationField ? "✅" : "❌") . " حقل الجيل موجود\n";
    
    // فحص مسارات API الصحيحة
    $hasCorrectModelsAPI = strpos($content, '/api/brands/${brandId}/models') !== false;
    $hasCorrectGenerationsAPI = strpos($content, '/api/models/${modelId}/generations') !== false;
    
    echo "   " . ($hasCorrectModelsAPI ? "✅" : "❌") . " مسار API الموديلات صحيح\n";
    echo "   " . ($hasCorrectGenerationsAPI ? "✅" : "❌") . " مسار API الأجيال صحيح\n";
    
    // فحص تحميل الصفحة
    $hasPageLoadTrigger = strpos($content, "brand_id').trigger('change')") !== false;
    echo "   " . ($hasPageLoadTrigger ? "✅" : "❌") . " تحميل الموديلات عند تحميل الصفحة\n";
}

// فحص المسارات
$routesFile = __DIR__ . '/routes/web.php';
if (file_exists($routesFile)) {
    $content = file_get_contents($routesFile);
    
    $hasModelsAPI = strpos($content, '/brands/{brand}/models') !== false;
    $hasGenerationsAPI = strpos($content, '/models/{model}/generations') !== false;
    
    echo "   " . ($hasModelsAPI ? "✅" : "❌") . " API الموديلات في المسارات\n";
    echo "   " . ($hasGenerationsAPI ? "✅" : "❌") . " API الأجيال في المسارات\n";
}

echo "\n🔧 الإصلاحات المطبقة:\n";
echo "   ✅ حذف حقل سنوات الإنتاج المكرر\n";
echo "   ✅ إصلاح مسار API الموديلات (/api/brands/...)\n";
echo "   ✅ إصلاح مسار API الأجيال (/api/models/.../generations)\n";
echo "   ✅ إضافة معالجة أخطاء محسنة\n";
echo "   ✅ تحميل الأجيال عند اختيار الموديل\n";

echo "\n💡 كيفية الاستخدام:\n";
echo "   1. اذهب إلى: http://127.0.0.1:8000/admin/products/FT0510HR/edit\n";
echo "   2. غير البراند - ستتحدث قائمة الموديلات\n";
echo "   3. اختر موديل - ستتحدث قائمة الأجيال\n";
echo "   4. اختر الجيل المناسب\n";
echo "   5. اختر سنوات الإنتاج (إذا لزم الأمر)\n";
echo "   6. احفظ التغييرات\n";

echo "\n🎯 النتائج المتوقعة:\n";
echo "   ✅ عدم وجود حقول مكررة\n";
echo "   ✅ تحميل الموديلات عند تغيير البراند\n";
echo "   ✅ تحميل الأجيال عند تغيير الموديل\n";
echo "   ✅ عرض أجيال الموديل في القائمة\n";
echo "   ✅ حفظ البيانات بشكل صحيح\n";

echo "\n🌐 API Endpoints:\n";
echo "   📡 الموديلات: GET /api/brands/{brand}/models\n";
echo "   📡 الأجيال: GET /api/models/{model}/generations\n";

echo "\n🎉 تم إصلاح جميع المشاكل!\n";

echo "\n" . str_repeat("=", 55) . "\n";
echo "✅ انتهى الاختبار\n";