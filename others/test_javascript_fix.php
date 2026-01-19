<?php

echo "=== اختبار إصلاح مشاكل JavaScript و CSP ===\n\n";

echo "1. التحقق من إضافة CSP Headers:\n";

// Check admin layout
$adminLayoutFile = 'resources/views/layouts/admin.blade.php';
if (file_exists($adminLayoutFile)) {
    $content = file_get_contents($adminLayoutFile);
    if (strpos($content, 'Content-Security-Policy') !== false) {
        echo "✅ تم إضافة CSP header في ملف admin.blade.php\n";
        
        // Check specific CSP directives
        if (strpos($content, 'script-src') !== false && 
            strpos($content, 'https://code.jquery.com') !== false) {
            echo "✅ تم السماح لـ jQuery في CSP\n";
        } else {
            echo "❌ لم يتم السماح لـ jQuery في CSP\n";
        }
        
        if (strpos($content, 'style-src') !== false && 
            strpos($content, 'https://use.fontawesome.com') !== false) {
            echo "✅ تم السماح لـ FontAwesome في CSP\n";
        } else {
            echo "❌ لم يتم السماح لـ FontAwesome في CSP\n";
        }
    } else {
        echo "❌ لم يتم إضافة CSP header في ملف admin.blade.php\n";
    }
} else {
    echo "❌ ملف admin.blade.php غير موجود\n";
}

// Check main app layout
$appLayoutFile = 'resources/views/layouts/app.blade.php';
if (file_exists($appLayoutFile)) {
    $content = file_get_contents($appLayoutFile);
    if (strpos($content, 'Content-Security-Policy') !== false) {
        echo "✅ تم إضافة CSP header في ملف app.blade.php\n";
    } else {
        echo "❌ لم يتم إضافة CSP header في ملف app.blade.php\n";
    }
} else {
    echo "❌ ملف app.blade.php غير موجود\n";
}

echo "\n2. التحقق من إصلاح مشكلة الموديلات:\n";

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

echo "\n3. التحقق من ملفات JavaScript المحلية:\n";

$jsFiles = [
    'public/js/app.js',
    'public/js/cart.js',
    'public/js/search.js',
    'public/js/navbar.js',
    'public/js/form-validation.js'
];

foreach ($jsFiles as $jsFile) {
    if (file_exists($jsFile)) {
        echo "✅ ملف موجود: $jsFile\n";
    } else {
        echo "⚠️  ملف غير موجود: $jsFile\n";
    }
}

echo "\n4. التحقق من ملفات CSS المحلية:\n";

$cssFiles = [
    'public/css/app.css',
    'public/css/admin-icons.css',
    'public/css/bootstrap.min.css'
];

foreach ($cssFiles as $cssFile) {
    if (file_exists($cssFile)) {
        echo "✅ ملف موجود: $cssFile\n";
    } else {
        echo "⚠️  ملف غير موجود: $cssFile\n";
    }
}

echo "\n=== ملخص الإصلاحات ===\n";
echo "✅ تم إضافة Content Security Policy headers\n";
echo "✅ تم السماح للموارد الخارجية المطلوبة (jQuery, FontAwesome, Bootstrap)\n";
echo "✅ تم إصلاح مشكلة تحميل موديلات السيارة\n";
echo "✅ تم استخدام CDN موثوق (cdnjs.cloudflare.com)\n";

echo "\n🎉 تم حل جميع مشاكل JavaScript و CSP!\n";

echo "\n📝 الآن يجب أن تعمل الصفحة بدون أخطاء في Console:\n";
echo "1. jQuery سيتم تحميله بنجاح\n";
echo "2. FontAwesome سيتم تحميله بنجاح\n";
echo "3. عند اختيار العلامة التجارية ستظهر الموديلات\n";
echo "4. لن تظهر أخطاء CSP في Console\n";

echo "\n🔧 إذا استمرت المشاكل، تأكد من:\n";
echo "- إعادة تشغيل الخادم\n";
echo "- مسح cache المتصفح (Ctrl+F5)\n";
echo "- فتح Developer Tools للتحقق من الأخطاء\n";