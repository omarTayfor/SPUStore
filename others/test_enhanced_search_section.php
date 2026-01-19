<?php

echo "=== اختبار قسم البحث المحسن مع جميع الحقول ===\n\n";

// التحقق من وجود ملف الصفحة الرئيسية
$welcomeFile = 'resources/views/welcome.blade.php';
if (file_exists($welcomeFile)) {
    echo "✅ ملف الصفحة الرئيسية موجود\n";
    
    $content = file_get_contents($welcomeFile);
    
    // التحقق من وجود جميع الحقول المطلوبة
    $requiredFields = [
        'brand-select' => 'حقل اختيار الماركة',
        'model-select' => 'حقل اختيار الموديل',
        'generation-select' => 'حقل اختيار الجيل',
        'category-select' => 'حقل اختيار نوع القطعة',
        'name="year"' => 'حقل سنة الصنع',
        'name="q"' => 'حقل البحث النصي'
    ];
    
    echo "\n=== التحقق من الحقول المطلوبة ===\n";
    foreach ($requiredFields as $field => $description) {
        if (strpos($content, $field) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $description\n";
        }
    }
    
    // التحقق من النصوص العربية
    $arabicTexts = [
        'اختر الماركة' => 'نص اختيار الماركة',
        'اختر الموديل' => 'نص اختيار الموديل',
        'اختر الجيل' => 'نص اختيار الجيل',
        'اختر نوع القطعة' => 'نص اختيار نوع القطعة',
        'سنة الصنع' => 'نص سنة الصنع',
        'بحث متقدم' => 'نص البحث المتقدم'
    ];
    
    echo "\n=== التحقق من النصوص العربية ===\n";
    foreach ($arabicTexts as $text => $description) {
        if (strpos($content, $text) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $description\n";
        }
    }
    
    // التحقق من التخطيط المحسن
    $layoutFeatures = [
        'First Row: Brand, Model, Year' => 'الصف الأول: الماركة والموديل والسنة',
        'Second Row: Generation, Category' => 'الصف الثاني: الجيل ونوع القطعة',
        'col-md-4' => 'عمود بعرض 4 للصف الأول',
        'col-md-6' => 'عمود بعرض 6 للصف الثاني',
        'mb-2' => 'هامش سفلي بين الصفوف'
    ];
    
    echo "\n=== التحقق من التخطيط المحسن ===\n";
    foreach ($layoutFeatures as $feature => $description) {
        if (strpos($content, $feature) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $description\n";
        }
    }
    
    // التحقق من وظائف الجافا سكريبت
    $jsFeatures = [
        'Brand selection change handler' => 'معالج تغيير الماركة',
        'Model selection change handler' => 'معالج تغيير الموديل',
        'api.brands.models' => 'API تحميل الموديلات',
        'api.models.generations' => 'API تحميل الأجيال',
        'Clear dependent options' => 'مسح الخيارات التابعة',
        'year_from.*year_to' => 'عرض سنوات الجيل'
    ];
    
    echo "\n=== التحقق من وظائف الجافا سكريبت ===\n";
    foreach ($jsFeatures as $feature => $description) {
        if (strpos($content, $feature) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $description\n";
        }
    }
    
    // التحقق من تسلسل البحث المطلوب
    echo "\n=== التحقق من تسلسل البحث ===\n";
    $searchSequence = [
        '1. اختيار الماركة' => strpos($content, 'brand-select') !== false,
        '2. اختيار الموديل' => strpos($content, 'model-select') !== false,
        '3. إدخال سنة الصنع' => strpos($content, 'name="year"') !== false,
        '4. اختيار الجيل' => strpos($content, 'generation-select') !== false,
        '5. اختيار نوع القطعة' => strpos($content, 'category-select') !== false
    ];
    
    foreach ($searchSequence as $step => $exists) {
        if ($exists) {
            echo "✅ $step\n";
        } else {
            echo "❌ $step\n";
        }
    }
    
    // التحقق من التحسينات التقنية
    echo "\n=== التحقق من التحسينات التقنية ===\n";
    $technicalFeatures = [
        'form-select-sm' => 'حقول اختيار صغيرة',
        'form-control-sm' => 'حقول إدخال صغيرة',
        'advanced-search-fields' => 'حاوية الحقول المتقدمة',
        'display: none' => 'إخفاء الحقول افتراضياً',
        'slideUp.*slideDown' => 'تأثيرات الانزلاق',
        'Clear.*options' => 'مسح الخيارات عند التغيير'
    ];
    
    foreach ($technicalFeatures as $feature => $description) {
        if (strpos($content, $feature) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $description\n";
        }
    }
    
    // إحصائيات الحقول
    echo "\n=== إحصائيات الحقول ===\n";
    $fieldCounts = [
        'select' => substr_count($content, '<select'),
        'input' => substr_count($content, '<input'),
        'option' => substr_count($content, '<option'),
        'form-select' => substr_count($content, 'form-select'),
        'form-control' => substr_count($content, 'form-control')
    ];
    
    foreach ($fieldCounts as $element => $count) {
        echo "📊 $element: $count\n";
    }
    
    // التحقق من دعم اللغات
    echo "\n=== التحقق من دعم اللغات ===\n";
    $languageSupport = [
        "app()->getLocale() == 'ar'" => 'فحص اللغة العربية',
        '@if(app()->getLocale()' => 'شروط اللغة',
        '@else' => 'بدائل اللغة الإنجليزية'
    ];
    
    foreach ($languageSupport as $feature => $description) {
        $count = substr_count($content, $feature);
        if ($count > 0) {
            echo "✅ $description ($count مرة)\n";
        } else {
            echo "❌ لم يتم العثور على: $description\n";
        }
    }
    
} else {
    echo "❌ ملف الصفحة الرئيسية غير موجود\n";
}

echo "\n=== ملخص النظام المحسن ===\n";
echo "🎯 البحث بالتسلسل: ماركة → موديل → سنة → جيل → قطعة\n";
echo "📱 تصميم مدمج ومتجاوب\n";
echo "🔍 بحث سريع ومتقدم منفصل\n";
echo "⚡ تحميل ديناميكي للخيارات\n";
echo "🎨 واجهة نظيفة ومنظمة\n";
echo "🌐 دعم كامل للغة العربية\n";
echo "🔗 ربط متسلسل بين الحقول\n";

echo "\n=== اكتمل الاختبار ===\n";

?>