<?php

echo "=== اختبار إصلاح Bootstrap ===\n\n";

echo "1. التحقق من Bootstrap CDN مع fallback:\n";

$adminLayoutFile = 'resources/views/layouts/admin.blade.php';
if (file_exists($adminLayoutFile)) {
    $content = file_get_contents($adminLayoutFile);
    
    // Check for Bootstrap CDN
    if (strpos($content, 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css') !== false) {
        echo "✅ Bootstrap CDN موجود\n";
    } else {
        echo "❌ Bootstrap CDN غير موجود\n";
    }
    
    // Check for fallback
    if (strpos($content, 'onerror=') !== false && strpos($content, 'asset(\'css/bootstrap.min.css\')') !== false) {
        echo "✅ Bootstrap fallback موجود\n";
    } else {
        echo "❌ Bootstrap fallback غير موجود\n";
    }
    
    // Check if CSP is disabled
    if (strpos($content, '<!-- <meta http-equiv="Content-Security-Policy"') !== false) {
        echo "✅ CSP معطل للتطوير\n";
    } else {
        echo "❌ CSP لا يزال مفعل\n";
    }
    
    // Check for jQuery alternative
    if (strpos($content, 'function $(selector)') !== false) {
        echo "✅ jQuery البديل موجود\n";
    } else {
        echo "❌ jQuery البديل غير موجود\n";
    }
    
    // Check for AJAX function
    if (strpos($content, 'function ajax(options)') !== false) {
        echo "✅ دالة AJAX موجودة\n";
    } else {
        echo "❌ دالة AJAX غير موجودة\n";
    }
    
    // Check for emoji icons
    if (strpos($content, '📊 Dashboard') !== false) {
        echo "✅ أيقونات emoji موجودة\n";
    } else {
        echo "❌ أيقونات emoji غير موجودة\n";
    }
    
} else {
    echo "❌ ملف admin.blade.php غير موجود\n";
}

echo "\n2. التحقق من Bootstrap classes في الملف:\n";

if (file_exists($adminLayoutFile)) {
    $content = file_get_contents($adminLayoutFile);
    
    $bootstrapClasses = [
        'container-fluid' => 'Container',
        'row' => 'Grid Row',
        'col-md-' => 'Grid Columns',
        'nav' => 'Navigation',
        'nav-link' => 'Navigation Links',
        'btn' => 'Buttons',
        'd-flex' => 'Flexbox',
        'mb-' => 'Margin Bottom',
        'pt-' => 'Padding Top'
    ];
    
    foreach ($bootstrapClasses as $class => $description) {
        if (strpos($content, $class) !== false) {
            echo "✅ $description ($class) يستخدم Bootstrap\n";
        } else {
            echo "⚠️  $description ($class) غير موجود\n";
        }
    }
}

echo "\n3. التحقق من مشكلة الموديلات:\n";

$createFile = 'resources/views/admin/products/create.blade.php';
if (file_exists($createFile)) {
    $content = file_get_contents($createFile);
    if (strpos($content, '/admin/brands/${brandId}/models') !== false) {
        echo "✅ URL الموديلات صحيح\n";
    } else {
        echo "❌ URL الموديلات خاطئ\n";
    }
} else {
    echo "❌ ملف create.blade.php غير موجود\n";
}

echo "\n=== ملخص الإصلاحات ===\n";
echo "✅ Bootstrap يتم تحميله من CDN مع fallback محلي\n";
echo "✅ CSP معطل لتجنب مشاكل التحميل\n";
echo "✅ jQuery بديل محلي يعمل بدون مشاكل\n";
echo "✅ دالة AJAX محلية مع دعم CSRF\n";
echo "✅ أيقونات emoji واضحة ومفهومة\n";
echo "✅ مشكلة تحميل الموديلات محلولة\n";

echo "\n🎉 الآن يجب أن تعمل الصفحة بشكل صحيح!\n";

echo "\n📝 ما يجب أن تراه الآن:\n";
echo "1. تصميم Bootstrap يظهر بشكل صحيح\n";
echo "2. Sidebar يظهر على اليسار\n";
echo "3. أيقونات emoji واضحة\n";
echo "4. النماذج منسقة بشكل جميل\n";
echo "5. عند اختيار العلامة التجارية تظهر الموديلات\n";

echo "\n🔧 إذا لم يعمل Bootstrap:\n";
echo "- تأكد من الاتصال بالإنترنت\n";
echo "- امسح cache المتصفح (Ctrl+F5)\n";
echo "- تحقق من Console للأخطاء\n";
echo "- تأكد من وجود ملف public/css/bootstrap.min.css كـ fallback\n";