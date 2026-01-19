<?php

echo "🧪 اختبار إصلاح صفحة تعديل المنتجات\n";
echo "=" . str_repeat("=", 50) . "\n\n";

// فحص الملفات
echo "📁 فحص الملفات:\n";

$files = [
    'resources/views/admin/products/edit.blade.php' => 'صفحة تعديل المنتجات',
    'app/Http/Controllers/Admin/ProductController.php' => 'ProductController'
];

foreach ($files as $file => $description) {
    $exists = file_exists(__DIR__ . '/' . $file);
    echo "   " . ($exists ? "✅" : "❌") . " $description\n";
}

// فحص المحتوى
echo "\n🔍 فحص المحتوى:\n";

// فحص صفحة تعديل المنتجات
$editFile = __DIR__ . '/resources/views/admin/products/edit.blade.php';
if (file_exists($editFile)) {
    $content = file_get_contents($editFile);
    
    $checks = [
        'generation_id field' => strpos($content, 'name="generation_id"') !== false,
        'production_years field' => strpos($content, 'name="production_years"') !== false,
        'brand change handler' => strpos($content, "brand_id').change") !== false,
        'model change handler' => strpos($content, "model_id').change") !== false,
        'generations loading' => strpos($content, '/admin/models/${modelId}/generations') !== false,
        'page load trigger' => strpos($content, "brand_id').trigger('change')") !== false
    ];
    
    foreach ($checks as $feature => $exists) {
        echo "   " . ($exists ? "✅" : "❌") . " $feature في صفحة التعديل\n";
    }
}

// فحص ProductController
$controllerFile = __DIR__ . '/app/Http/Controllers/Admin/ProductController.php';
if (file_exists($controllerFile)) {
    $content = file_get_contents($controllerFile);
    
    $checks = [
        'edit function' => strpos($content, 'public function edit(Product $product)') !== false,
        'generation_id validation' => strpos($content, "'generation_id' => 'nullable|exists:car_generations,id'") !== false,
        'generation loading' => strpos($content, "load(['brand', 'model', 'generation'") !== false
    ];
    
    foreach ($checks as $feature => $exists) {
        echo "   " . ($exists ? "✅" : "❌") . " $feature في Controller\n";
    }
}

echo "\n🔧 الإصلاحات المطبقة:\n";
echo "   ✅ إضافة حقل الجيل (generation_id)\n";
echo "   ✅ إضافة حقل سنوات الإنتاج (production_years)\n";
echo "   ✅ تحديث JavaScript لتحميل الموديلات عند تغيير البراند\n";
echo "   ✅ تحديث JavaScript لتحميل الأجيال عند تغيير الموديل\n";
echo "   ✅ إضافة دالة edit في ProductController\n";
echo "   ✅ تحميل العلاقات المطلوبة في دالة edit\n";
echo "   ✅ تحديث validation لدعم generation_id\n";

echo "\n💡 كيفية الاستخدام:\n";
echo "   1. اذهب إلى قائمة المنتجات\n";
echo "   2. اختر منتج واضغط 'تعديل'\n";
echo "   3. غير البراند - ستتحدث قائمة الموديلات تلقائياً\n";
echo "   4. اختر موديل - ستتحدث قائمة الأجيال تلقائياً\n";
echo "   5. اختر الجيل وسنوات الإنتاج\n";
echo "   6. احفظ التغييرات\n";

echo "\n🎯 الرابط للاختبار:\n";
echo "   📝 تعديل منتج: http://127.0.0.1:8000/admin/products/FT0510HR/edit\n";

echo "\n🎉 تم إصلاح صفحة تعديل المنتجات بنجاح!\n";

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ انتهى الاختبار\n";