<?php

echo "=== اختبار تنظيف لوحة التحكم من الأيقونات ===\n\n";

// التحقق من ملف لوحة التحكم
$dashboardFile = __DIR__ . '/resources/views/admin/dashboard/index.blade.php';
if (file_exists($dashboardFile)) {
    echo "✅ ملف لوحة التحكم موجود: $dashboardFile\n";
    
    $content = file_get_contents($dashboardFile);
    
    // التحقق من إزالة الأيقونات Font Awesome
    $fontAwesomeIcons = [
        'fa-dollar-sign',
        'fa-shopping-cart', 
        'fa-users',
        'fa-boxes',
        'fa-calendar-day',
        'fa-calendar-week',
        'fa-calendar-alt',
        'fa-chart-line',
        'fa-ellipsis-v'
    ];
    
    $iconsFound = 0;
    foreach ($fontAwesomeIcons as $icon) {
        if (strpos($content, $icon) !== false) {
            $iconsFound++;
            echo "⚠️  أيقونة لا تزال موجودة: $icon\n";
        }
    }
    
    if ($iconsFound === 0) {
        echo "✅ تم إزالة جميع أيقونات Font Awesome\n";
    } else {
        echo "❌ لا تزال هناك $iconsFound أيقونة موجودة\n";
    }
    
    // التحقق من وجود التحسينات الجديدة
    $improvements = [
        'dashboard-header' => 'رأس لوحة التحكم المحسن',
        'stat-card' => 'بطاقات الإحصائيات المحسنة',
        'stat-content' => 'محتوى الإحصائيات المنظم',
        'stat-label' => 'تسميات الإحصائيات',
        'stat-value' => 'قيم الإحصائيات',
        'revenue-growth-indicator' => 'مؤشر نمو الإيرادات'
    ];
    
    foreach ($improvements as $class => $description) {
        if (strpos($content, $class) !== false) {
            echo "✅ $description موجود\n";
        } else {
            echo "❌ $description غير موجود\n";
        }
    }
    
    // التحقق من وجود التنسيقات الجديدة
    if (strpos($content, '@push(\'styles\')') !== false) {
        echo "✅ تم إضافة تنسيقات CSS مخصصة\n";
    } else {
        echo "❌ تنسيقات CSS مخصصة غير موجودة\n";
    }
    
} else {
    echo "❌ ملف لوحة التحكم غير موجود\n";
}

echo "\n=== انتهى الاختبار ===\n";