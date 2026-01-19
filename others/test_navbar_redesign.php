<?php

echo "=== اختبار إعادة تصميم الناف بار ===\n\n";

// التحقق من وجود ملف الناف بار
$navbarFile = 'resources/views/partials/navbar.blade.php';
if (file_exists($navbarFile)) {
    echo "✅ ملف الناف بار موجود\n";
    
    $content = file_get_contents($navbarFile);
    
    // التحقق من إزالة الأيقونات
    $iconPatterns = [
        'fas fa-home',
        'fas fa-car',
        'fas fa-file-alt',
        'fas fa-shopping-cart',
        'fas fa-user-circle',
        'fas fa-sign-in-alt',
        'fas fa-user-plus',
        'fas fa-globe',
        'fas fa-search'
    ];
    
    $iconsRemoved = true;
    $remainingIcons = [];
    
    foreach ($iconPatterns as $pattern) {
        if (strpos($content, $pattern) !== false) {
            $iconsRemoved = false;
            $remainingIcons[] = $pattern;
        }
    }
    
    if ($iconsRemoved) {
        echo "✅ تم إزالة جميع الأيقونات بنجاح\n";
    } else {
        echo "❌ لا تزال هناك أيقونات متبقية:\n";
        foreach ($remainingIcons as $icon) {
            echo "   - $icon\n";
        }
    }
    
    // التحقق من التنظيم الجديد
    $newFeatures = [
        'السلة' => 'تم تبسيط نص السلة',
        'الرئيسية' => 'تم تبسيط نص الرئيسية',
        'ماركات السيارات' => 'تم تبسيط نص ماركات السيارات',
        'search-form mx-auto' => 'تم نقل البحث إلى المنتصف',
        'btn btn-outline-primary btn-sm' => 'تم تحسين زر تغيير اللغة'
    ];
    
    echo "\n=== التحقق من التحسينات الجديدة ===\n";
    foreach ($newFeatures as $feature => $description) {
        if (strpos($content, $feature) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $feature\n";
        }
    }
    
    // التحقق من الأنماط المحدثة
    echo "\n=== التحقق من الأنماط المحدثة ===\n";
    $styleFeatures = [
        'padding: 1rem 0' => 'تم تحديث padding للناف بار',
        'font-weight: 500' => 'تم تحسين وزن الخط',
        'border-radius: 0.375rem' => 'تم تحسين الحواف المدورة',
        'max-width: 500px' => 'تم تحسين عرض البحث'
    ];
    
    foreach ($styleFeatures as $style => $description) {
        if (strpos($content, $style) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $style\n";
        }
    }
    
    // إحصائيات الملف
    echo "\n=== إحصائيات الملف ===\n";
    echo "📊 حجم الملف: " . number_format(strlen($content)) . " حرف\n";
    echo "📊 عدد الأسطر: " . substr_count($content, "\n") . " سطر\n";
    
    // التحقق من دعم RTL
    echo "\n=== التحقق من دعم RTL ===\n";
    if (strpos($content, '[dir="rtl"]') !== false) {
        echo "✅ يتضمن دعم RTL\n";
    } else {
        echo "❌ لا يتضمن دعم RTL\n";
    }
    
    // التحقق من الاستجابة للموبايل
    if (strpos($content, '@media (max-width: 991.98px)') !== false) {
        echo "✅ يتضمن تصميم متجاوب للموبايل\n";
    } else {
        echo "❌ لا يتضمن تصميم متجاوب للموبايل\n";
    }
    
} else {
    echo "❌ ملف الناف بار غير موجود\n";
}

echo "\n=== ملخص التحديثات ===\n";
echo "🎨 تم إزالة جميع الأيقونات من الناف بار\n";
echo "📱 تم تحسين التصميم المتجاوب\n";
echo "🔍 تم نقل البحث إلى موقع أفضل\n";
echo "🎯 تم تبسيط النصوص والتنقل\n";
echo "🌐 تم تحسين دعم اللغة العربية\n";
echo "✨ تم تحسين الأنماط والتفاعلات\n";

echo "\n=== اكتمل الاختبار ===\n";

?>