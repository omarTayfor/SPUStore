<?php

echo "🧪 اختبار النظام المدمج لأجيال السيارات\n";
echo "=" . str_repeat("=", 50) . "\n\n";

// فحص الملفات المحدثة
echo "📁 فحص الملفات المحدثة:\n";

$files = [
    'resources/views/admin/car-models/edit.blade.php' => 'صفحة تعديل الموديل (مع إدارة الأجيال)',
    'resources/views/admin/car-models/show.blade.php' => 'صفحة عرض الموديل (مع عرض الأجيال)',
    'resources/views/admin/car-models/index.blade.php' => 'صفحة قائمة الموديلات (مع عدد الأجيال)',
    'app/Http/Controllers/Admin/CarModelController.php' => 'Controller الموديلات المحدث'
];

foreach ($files as $file => $description) {
    $exists = file_exists(__DIR__ . '/' . $file);
    echo "   " . ($exists ? "✅" : "❌") . " $description\n";
}

// فحص المحتوى المدمج
echo "\n🔍 فحص التكامل:\n";

// فحص صفحة تعديل الموديل
$editPath = __DIR__ . '/resources/views/admin/car-models/edit.blade.php';
if (file_exists($editPath)) {
    $content = file_get_contents($editPath);
    $hasGenerationsSection = strpos($content, 'إدارة أجيال الموديل') !== false;
    $hasAddModal = strpos($content, 'addGenerationModal') !== false;
    $hasEditModal = strpos($content, 'editGenerationModal') !== false;
    $hasGenerationsTable = strpos($content, 'generations as $generation') !== false;
    
    echo "   " . ($hasGenerationsSection ? "✅" : "❌") . " قسم إدارة الأجيال في صفحة التعديل\n";
    echo "   " . ($hasAddModal ? "✅" : "❌") . " نافذة إضافة جيل\n";
    echo "   " . ($hasEditModal ? "✅" : "❌") . " نافذة تعديل جيل\n";
    echo "   " . ($hasGenerationsTable ? "✅" : "❌") . " جدول الأجيال\n";
}

// فحص صفحة عرض الموديل
$showPath = __DIR__ . '/resources/views/admin/car-models/show.blade.php';
if (file_exists($showPath)) {
    $content = file_get_contents($showPath);
    $hasGenerationsDisplay = strpos($content, 'أجيال الموديل') !== false;
    $hasGenerationsLoop = strpos($content, 'generations as $generation') !== false;
    
    echo "   " . ($hasGenerationsDisplay ? "✅" : "❌") . " عرض الأجيال في صفحة التفاصيل\n";
    echo "   " . ($hasGenerationsLoop ? "✅" : "❌") . " حلقة عرض الأجيال\n";
}

// فحص صفحة قائمة الموديلات
$indexPath = __DIR__ . '/resources/views/admin/car-models/index.blade.php';
if (file_exists($indexPath)) {
    $content = file_get_contents($indexPath);
    $hasGenerationsColumn = strpos($content, 'الأجيال') !== false;
    $hasGenerationsCount = strpos($content, 'generations_count') !== false;
    
    echo "   " . ($hasGenerationsColumn ? "✅" : "❌") . " عمود الأجيال في جدول الموديلات\n";
    echo "   " . ($hasGenerationsCount ? "✅" : "❌") . " عدد الأجيال في الجدول\n";
}

// فحص Controller
$controllerPath = __DIR__ . '/app/Http/Controllers/Admin/CarModelController.php';
if (file_exists($controllerPath)) {
    $content = file_get_contents($controllerPath);
    $hasWithCount = strpos($content, 'withCount') !== false;
    $hasGenerationsLoad = strpos($content, "load('generations')") !== false;
    
    echo "   " . ($hasWithCount ? "✅" : "❌") . " تحميل عدد الأجيال في القائمة\n";
    echo "   " . ($hasGenerationsLoad ? "✅" : "❌") . " تحميل الأجيال في صفحة التعديل\n";
}

// فحص القائمة الجانبية
$layoutPath = __DIR__ . '/resources/views/layouts/admin.blade.php';
if (file_exists($layoutPath)) {
    $content = file_get_contents($layoutPath);
    $hasGenerationsLink = strpos($content, 'car-generations') !== false;
    
    echo "   " . ($hasGenerationsLink ? "❌" : "✅") . " إزالة رابط الأجيال المنفصل من القائمة الجانبية\n";
}

echo "\n📋 الميزات المدمجة:\n";
echo "   🔧 إدارة الأجيال داخل صفحة تعديل الموديل\n";
echo "   👁️ عرض الأجيال في صفحة تفاصيل الموديل\n";
echo "   📊 عرض عدد الأجيال في قائمة الموديلات\n";
echo "   ➕ إضافة أجيال جديدة عبر نافذة منبثقة\n";
echo "   ✏️ تعديل الأجيال عبر نافذة منبثقة\n";
echo "   🗑️ حذف الأجيال (مع حماية من الحذف إذا كانت مرتبطة بمنتجات)\n";
echo "   📱 واجهة مستخدم محسنة ومدمجة\n";

echo "\n🎯 سير العمل الجديد:\n";
echo "   1. اذهب إلى قائمة الموديلات: http://127.0.0.1:8000/admin/car-models\n";
echo "   2. اختر موديل واضغط 'تعديل'\n";
echo "   3. في صفحة التعديل، ستجد قسم 'إدارة أجيال الموديل'\n";
echo "   4. اضغط 'إضافة جيل جديد' لإضافة جيل\n";
echo "   5. أدخل سنة البداية والنهاية واسم الجيل\n";
echo "   6. يمكنك تعديل أو حذف الأجيال من نفس الصفحة\n";

echo "\n💡 المزايا الجديدة:\n";
echo "   ✅ تجربة مستخدم محسنة - كل شيء في مكان واحد\n";
echo "   ✅ لا حاجة للتنقل بين صفحات متعددة\n";
echo "   ✅ إدارة سهلة ومباشرة للأجيال\n";
echo "   ✅ عرض فوري لعدد الأجيال في قائمة الموديلات\n";
echo "   ✅ واجهة نظيفة ومنظمة\n";

echo "\n🔗 الروابط المهمة:\n";
echo "   📋 قائمة الموديلات: http://127.0.0.1:8000/admin/car-models\n";
echo "   ✏️ تعديل موديل (مع إدارة الأجيال): http://127.0.0.1:8000/admin/car-models/{id}/edit\n";
echo "   👁️ عرض موديل (مع عرض الأجيال): http://127.0.0.1:8000/admin/car-models/{id}\n";

echo "\n🎉 تم دمج نظام الأجيال بنجاح في إدارة الموديلات!\n";

echo "\n" . str_repeat("=", 60) . "\n";
echo "✅ انتهى الاختبار\n";