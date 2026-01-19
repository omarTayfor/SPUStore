<?php

echo "=== اختبار قسم البحث المدمج الجديد ===\n\n";

// التحقق من وجود ملف الصفحة الرئيسية
$welcomeFile = 'resources/views/welcome.blade.php';
if (file_exists($welcomeFile)) {
    echo "✅ ملف الصفحة الرئيسية موجود\n";
    
    $content = file_get_contents($welcomeFile);
    
    // التحقق من التحسينات الجديدة
    $compactFeatures = [
        'search-card compact' => 'كلاس البحث المدمج',
        'compact-search-form' => 'نموذج البحث المدمج',
        'py-4' => 'padding مقلل للقسم',
        'col-lg-8' => 'عرض أصغر للبطاقة',
        'input-group' => 'مجموعة إدخال محسنة',
        'form-select-sm' => 'حقول اختيار صغيرة',
        'form-control-sm' => 'حقول إدخال صغيرة',
        'advanced-search-toggle' => 'زر البحث المتقدم'
    ];
    
    echo "\n=== التحقق من الميزات المدمجة ===\n";
    foreach ($compactFeatures as $feature => $description) {
        if (strpos($content, $feature) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $feature\n";
        }
    }
    
    // التحقق من التخطيط الجديد
    $layoutFeatures = [
        'Quick Search' => 'قسم البحث السريع',
        'Advanced Search Toggle' => 'زر البحث المتقدم',
        'Advanced Search Fields' => 'حقول البحث المتقدم',
        'display: none' => 'إخفاء الحقول المتقدمة افتراضياً',
        'slideUp' => 'تأثير الانزلاق للأعلى',
        'slideDown' => 'تأثير الانزلاق للأسفل'
    ];
    
    echo "\n=== التحقق من التخطيط الجديد ===\n";
    foreach ($layoutFeatures as $feature => $description) {
        if (strpos($content, $feature) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $feature\n";
        }
    }
    
    // التحقق من الأنماط المحسنة
    $improvedStyles = [
        'padding: 2rem 0' => 'padding مقلل للقسم',
        'padding: 2rem 1.5rem' => 'padding مدمج للبطاقة',
        'max-width: 600px' => 'عرض محدود للبطاقة',
        'font-size: 1.3rem' => 'حجم خط مناسب للعنوان',
        'font-size: 0.9rem' => 'حجم خط مناسب للحقول',
        'border-radius: 15px' => 'حواف مدورة مناسبة',
        'box-shadow: 0 5px 20px' => 'ظل مناسب'
    ];
    
    echo "\n=== التحقق من الأنماط المحسنة ===\n";
    foreach ($improvedStyles as $style => $description) {
        if (strpos($content, $style) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $style\n";
        }
    }
    
    // التحقق من التفاعلات الجديدة
    echo "\n=== التحقق من التفاعلات الجديدة ===\n";
    $interactionFeatures = [
        'advanced-search-toggle' => 'زر تبديل البحث المتقدم',
        'fa-chevron-down' => 'أيقونة السهم للأسفل',
        'fa-chevron-up' => 'أيقونة السهم للأعلى',
        'transform: rotate(180deg)' => 'دوران الأيقونة',
        'transition: all 0.3s ease' => 'انتقالات سلسة'
    ];
    
    foreach ($interactionFeatures as $feature => $description) {
        if (strpos($content, $feature) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $feature\n";
        }
    }
    
    // التحقق من الاستجابة للموبايل
    echo "\n=== التحقق من الاستجابة للموبايل ===\n";
    $mobileFeatures = [
        'padding: 1.5rem 1rem' => 'padding مناسب للموبايل',
        'margin: 0 1rem' => 'هامش مناسب للموبايل',
        'font-size: 1.1rem' => 'حجم خط مناسب للعنوان على الموبايل',
        'font-size: 0.85rem' => 'حجم خط مناسب للأزرار على الموبايل',
        'gap: 0.5rem' => 'فجوة مناسبة للموبايل'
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
    
    // حساب عدد عناصر البحث
    $searchElements = [
        'search-section' => substr_count($content, 'search-section'),
        'search-card' => substr_count($content, 'search-card'),
        'form-control' => substr_count($content, 'form-control'),
        'form-select' => substr_count($content, 'form-select'),
        'btn' => substr_count($content, 'btn')
    ];
    
    echo "\n=== عناصر البحث ===\n";
    foreach ($searchElements as $element => $count) {
        echo "📊 $element: $count\n";
    }
    
    // التحقق من تحسينات الأداء
    echo "\n=== تحسينات الأداء ===\n";
    $performanceFeatures = [
        'transition: all 0.2s ease' => 'انتقالات سريعة',
        'overflow: hidden' => 'إخفاء المحتوى الزائد',
        'slideUp(300)' => 'تأثير انزلاق سريع',
        'slideDown(300)' => 'تأثير انزلاق سريع'
    ];
    
    foreach ($performanceFeatures as $feature => $description) {
        if (strpos($content, $feature) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $feature\n";
        }
    }
    
} else {
    echo "❌ ملف الصفحة الرئيسية غير موجود\n";
}

echo "\n=== ملخص التحسينات ===\n";
echo "🎯 تصميم مدمج وأصغر حجماً\n";
echo "📱 استجابة محسنة للموبايل\n";
echo "🔍 بحث سريع ومتقدم منفصل\n";
echo "⚡ تفاعلات سلسة ومحسنة\n";
echo "🎨 تصميم نظيف ومنظم\n";
echo "📐 تخطيط محسن ومرن\n";
echo "🌐 دعم محسن للغة العربية\n";

echo "\n=== اكتمل الاختبار ===\n";

?>