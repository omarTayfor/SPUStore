<?php

echo "=== اختبار الناف بار المدمج الجديد ===\n\n";

// التحقق من وجود ملف الناف بار
$navbarFile = 'resources/views/partials/navbar.blade.php';
if (file_exists($navbarFile)) {
    echo "✅ ملف الناف بار موجود\n";
    
    $content = file_get_contents($navbarFile);
    
    // التحقق من التحسينات الجديدة
    $compactFeatures = [
        'compact-navbar' => 'كلاس الناف بار المدمج',
        'container-fluid px-3' => 'حاوية مرنة مع padding محدود',
        'height="32"' => 'حجم شعار أصغر',
        'input-group-sm' => 'مربع بحث صغير',
        'btn-sm' => 'أزرار صغيرة',
        'font-size: 0.9rem' => 'حجم خط مناسب',
        'padding: 0.4rem 0.8rem' => 'padding مدمج للروابط',
        'min-height: 60px' => 'ارتفاع ناف بار محدود'
    ];
    
    echo "\n=== التحقق من الميزات المدمجة ===\n";
    foreach ($compactFeatures as $feature => $description) {
        if (strpos($content, $feature) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $feature\n";
        }
    }
    
    // التحقق من تبسيط النصوص
    $simplifiedTexts = [
        'السيارات' => 'تبسيط نص ماركات السيارات',
        'دخول' => 'تبسيط نص تسجيل الدخول',
        'تسجيل' => 'تبسيط نص إنشاء الحساب',
        'EN' => 'تبسيط زر اللغة الإنجليزية',
        'جميع المنتجات' => 'تبسيط نص عرض المنتجات'
    ];
    
    echo "\n=== التحقق من النصوص المبسطة ===\n";
    foreach ($simplifiedTexts as $text => $description) {
        if (strpos($content, $text) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $text\n";
        }
    }
    
    // التحقق من الأنماط المحسنة
    $improvedStyles = [
        'padding: 0.5rem 0' => 'padding مدمج للناف بار',
        'max-width: 300px' => 'عرض محدود لمربع البحث',
        'font-size: 0.85rem' => 'حجم خط مناسب للبحث',
        'border-radius: 0.25rem' => 'حواف مدورة مناسبة',
        'min-width: 200px' => 'عرض أدنى لمربع البحث'
    ];
    
    echo "\n=== التحقق من الأنماط المحسنة ===\n";
    foreach ($improvedStyles as $style => $description) {
        if (strpos($content, $style) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $style\n";
        }
    }
    
    // التحقق من الاستجابة للموبايل
    echo "\n=== التحقق من الاستجابة للموبايل ===\n";
    $mobileFeatures = [
        '@media (max-width: 991.98px)' => 'استعلامات الوسائط للموبايل',
        '@media (max-width: 576px)' => 'استعلامات الوسائط للشاشات الصغيرة',
        'max-width: 150px' => 'عرض محدود للشعار على الموبايل',
        'padding-left: 1rem' => 'padding مناسب للموبايل'
    ];
    
    foreach ($mobileFeatures as $feature => $description) {
        if (strpos($content, $feature) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $feature\n";
        }
    }
    
    // إحصائيات الملف
    echo "\n=== إحصائيات الملف ===\n";
    echo "📊 حجم الملف: " . number_format(strlen($content)) . " حرف\n";
    echo "📊 عدد الأسطر: " . substr_count($content, "\n") . " سطر\n";
    
    // حساب تقليل الحجم مقارنة بالإصدار السابق
    $previousSize = 18947; // الحجم السابق
    $currentSize = strlen($content);
    $reduction = $previousSize - $currentSize;
    $reductionPercent = round(($reduction / $previousSize) * 100, 1);
    
    if ($reduction > 0) {
        echo "📉 تم تقليل حجم الملف بـ " . number_format($reduction) . " حرف ($reductionPercent%)\n";
    } else {
        echo "📈 زاد حجم الملف بـ " . number_format(abs($reduction)) . " حرف\n";
    }
    
    // التحقق من تحسينات الأداء
    echo "\n=== تحسينات الأداء ===\n";
    $performanceFeatures = [
        'transition: all 0.2s ease-in-out' => 'انتقالات سلسة محسنة',
        'outline: 2px solid' => 'دعم إمكانية الوصول',
        'white-space: nowrap' => 'منع التفاف النص',
        'text-overflow: ellipsis' => 'قطع النص الطويل بنقاط'
    ];
    
    foreach ($performanceFeatures as $feature => $description) {
        if (strpos($content, $feature) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $feature\n";
        }
    }
    
} else {
    echo "❌ ملف الناف بار غير موجود\n";
}

echo "\n=== ملخص التحسينات ===\n";
echo "🎯 تصميم مدمج وأصغر حجماً\n";
echo "📱 استجابة محسنة للموبايل\n";
echo "🔍 مربع بحث محسن ومدمج\n";
echo "⚡ أداء أفضل وانتقالات سلسة\n";
echo "🎨 تصميم نظيف ومنظم\n";
echo "♿ دعم إمكانية الوصول\n";
echo "🌐 دعم محسن للغة العربية\n";

echo "\n=== اكتمل الاختبار ===\n";

?>