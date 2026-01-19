<?php

echo "=== اختبار تحديث السايد بار ===\n\n";

// التحقق من وجود ملف التخطيط
$layoutFile = __DIR__ . '/resources/views/layouts/admin.blade.php';
if (file_exists($layoutFile)) {
    echo "✅ ملف التخطيط موجود: $layoutFile\n";
    
    $content = file_get_contents($layoutFile);
    
    // التحقق من إزالة الأيقونات
    if (strpos($content, 'nav-icon') === false) {
        echo "✅ تم إزالة الأيقونات من السايد بار\n";
    } else {
        echo "❌ لا تزال الأيقونات موجودة في السايد بار\n";
    }
    
    // التحقق من وجود عناوين الأقسام
    if (strpos($content, 'nav-section-header') !== false) {
        echo "✅ تم إضافة عناوين الأقسام\n";
    } else {
        echo "❌ عناوين الأقسام غير موجودة\n";
    }
    
    // التحقق من وجود الأقسام المختلفة
    $sections = [
        'إدارة المنتجات',
        'إدارة العملاء',
        'الإعدادات المالية',
        'أدوات النظام',
        'روابط سريعة'
    ];
    
    foreach ($sections as $section) {
        if (strpos($content, $section) !== false) {
            echo "✅ القسم موجود: $section\n";
        } else {
            echo "❌ القسم غير موجود: $section\n";
        }
    }
    
} else {
    echo "❌ ملف التخطيط غير موجود\n";
}

// التحقق من ملف CSS
$cssFile = __DIR__ . '/public/css/admin-styles.css';
if (file_exists($cssFile)) {
    echo "✅ ملف CSS موجود: $cssFile\n";
    
    $cssContent = file_get_contents($cssFile);
    
    // التحقق من وجود تنسيق عناوين الأقسام
    if (strpos($cssContent, 'nav-section-header') !== false) {
        echo "✅ تم إضافة تنسيق عناوين الأقسام في CSS\n";
    } else {
        echo "❌ تنسيق عناوين الأقسام غير موجود في CSS\n";
    }
    
    if (strpos($cssContent, 'nav-section-title') !== false) {
        echo "✅ تم إضافة تنسيق عناوين الأقسام في CSS\n";
    } else {
        echo "❌ تنسيق عناوين الأقسام غير موجود في CSS\n";
    }
    
} else {
    echo "❌ ملف CSS غير موجود\n";
}

echo "\n=== انتهى الاختبار ===\n";