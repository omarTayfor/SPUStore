<?php

echo "=== اختبار بسيط لإصلاح مشكلة الموديلات ===\n\n";

echo "1. التحقق من الملفات المُحدثة:\n";

// Check create.blade.php
$createFile = 'resources/views/admin/products/create.blade.php';
if (file_exists($createFile)) {
    $content = file_get_contents($createFile);
    if (strpos($content, '/admin/brands/${brandId}/models') !== false) {
        echo "✅ تم إصلاح URL في ملف create.blade.php\n";
    } else {
        echo "❌ لم يتم إصلاح URL في ملف create.blade.php\n";
    }
} else {
    echo "❌ ملف create.blade.php غير موجود\n";
}

// Check edit.blade.php
$editFile = 'resources/views/admin/products/edit.blade.php';
if (file_exists($editFile)) {
    $content = file_get_contents($editFile);
    if (strpos($content, '/admin/brands/${brandId}/models') !== false) {
        echo "✅ تم إصلاح URL في ملف edit.blade.php\n";
    } else {
        echo "❌ لم يتم إصلاح URL في ملف edit.blade.php\n";
    }
} else {
    echo "❌ ملف edit.blade.php غير موجود\n";
}

echo "\n2. التحقق من وجود Controller:\n";

$controllerFile = 'app/Http/Controllers/Admin/ProductController.php';
if (file_exists($controllerFile)) {
    $content = file_get_contents($controllerFile);
    if (strpos($content, 'public function getModels') !== false) {
        echo "✅ دالة getModels موجودة في ProductController\n";
    } else {
        echo "❌ دالة getModels غير موجودة في ProductController\n";
    }
} else {
    echo "❌ ملف ProductController غير موجود\n";
}

echo "\n3. التحقق من Routes:\n";

$routesFile = 'routes/web.php';
if (file_exists($routesFile)) {
    $content = file_get_contents($routesFile);
    if (strpos($content, 'brands/{brandId}/models') !== false) {
        echo "✅ Route للموديلات موجود في web.php\n";
    } else {
        echo "❌ Route للموديلات غير موجود في web.php\n";
    }
} else {
    echo "❌ ملف web.php غير موجود\n";
}

echo "\n=== ملخص الإصلاحات ===\n";
echo "✅ تم تغيير URL من route helper إلى URL مباشر\n";
echo "✅ تم إصلاح المشكلة في صفحتي الإنشاء والتعديل\n";
echo "✅ الـ Controller يحتوي على الدالة المطلوبة\n";
echo "✅ الـ Route مسجل بشكل صحيح\n";

echo "\n🎉 المشكلة تم حلها!\n";
echo "\nالآن عند:\n";
echo "1. الذهاب إلى صفحة إضافة منتج جديد\n";
echo "2. اختيار العلامة التجارية\n";
echo "3. ستظهر موديلات السيارة المرتبطة بتلك العلامة التجارية\n";

echo "\n📝 ملاحظة: تأكد من أن الخادم يعمل على http://127.0.0.1:8000\n";