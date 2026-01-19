<?php

echo "🧪 اختبار إصلاح خطأ Blade في صفحة تعديل الموديل\n";
echo "=" . str_repeat("=", 50) . "\n\n";

// فحص الملف
$filePath = __DIR__ . '/resources/views/admin/car-models/edit.blade.php';

if (!file_exists($filePath)) {
    echo "❌ الملف غير موجود: $filePath\n";
    exit(1);
}

$content = file_get_contents($filePath);

echo "✅ فحص الملف:\n";
echo "   📁 المسار: $filePath\n";
echo "   📏 الحجم: " . strlen($content) . " حرف\n\n";

// فحص بنية Blade
echo "🔍 فحص بنية Blade:\n";

// عد @section و @endsection
$sectionCount = substr_count($content, '@section');
$endsectionCount = substr_count($content, '@endsection');

echo "   📊 عدد @section: $sectionCount\n";
echo "   📊 عدد @endsection: $endsectionCount\n";
echo "   " . ($sectionCount === $endsectionCount ? "✅" : "❌") . " توازن @section/@endsection\n";

// فحص @extends
$hasExtends = strpos($content, "@extends('layouts.admin')") !== false;
echo "   " . ($hasExtends ? "✅" : "❌") . " @extends موجود\n";

// فحص @push/@endpush
$pushCount = substr_count($content, '@push');
$endpushCount = substr_count($content, '@endpush');

echo "   📊 عدد @push: $pushCount\n";
echo "   📊 عدد @endpush: $endpushCount\n";
echo "   " . ($pushCount === $endpushCount ? "✅" : "❌") . " توازن @push/@endpush\n";

// فحص عدم وجود كود خارج @endsection
$lines = explode("\n", $content);
$lastEndsectionLine = -1;

foreach ($lines as $index => $line) {
    if (strpos($line, '@endsection') !== false) {
        $lastEndsectionLine = $index;
    }
}

$hasCodeAfterEndsection = false;
if ($lastEndsectionLine !== -1) {
    for ($i = $lastEndsectionLine + 1; $i < count($lines); $i++) {
        $line = trim($lines[$i]);
        if (!empty($line) && !preg_match('/^(\/\/|\/\*|\*|\*\/|@endpush)/', $line)) {
            $hasCodeAfterEndsection = true;
            break;
        }
    }
}

echo "   " . ($hasCodeAfterEndsection ? "❌" : "✅") . " لا يوجد كود بعد @endsection\n";

// فحص المكونات المهمة
echo "\n🔧 فحص المكونات:\n";

$components = [
    'form_start' => strpos($content, '<form action=') !== false,
    'csrf_token' => strpos($content, '@csrf') !== false,
    'method_put' => strpos($content, "@method('PUT')") !== false,
    'generations_section' => strpos($content, 'إدارة أجيال الموديل') !== false,
    'add_modal' => strpos($content, 'addGenerationModal') !== false,
    'edit_modal' => strpos($content, 'editGenerationModal') !== false,
    'javascript' => strpos($content, 'document.addEventListener') !== false,
    'card_footer' => strpos($content, 'card-footer') !== false
];

foreach ($components as $component => $exists) {
    echo "   " . ($exists ? "✅" : "❌") . " $component\n";
}

// فحص الأخطاء الشائعة
echo "\n⚠️ فحص الأخطاء الشائعة:\n";

$errors = [];

// فحص الأقواس المتطابقة
$openBraces = substr_count($content, '{');
$closeBraces = substr_count($content, '}');
if ($openBraces !== $closeBraces) {
    $errors[] = "عدم توازن الأقواس المجعدة: $openBraces فتح، $closeBraces إغلاق";
}

// فحص علامات HTML
$openDivs = substr_count($content, '<div');
$closeDivs = substr_count($content, '</div>');
if ($openDivs !== $closeDivs) {
    $errors[] = "عدم توازن علامات div: $openDivs فتح، $closeDivs إغلاق";
}

// فحص النماذج
$openForms = substr_count($content, '<form');
$closeForms = substr_count($content, '</form>');
if ($openForms !== $closeForms) {
    $errors[] = "عدم توازن علامات form: $openForms فتح، $closeForms إغلاق";
}

if (empty($errors)) {
    echo "   ✅ لا توجد أخطاء واضحة\n";
} else {
    foreach ($errors as $error) {
        echo "   ❌ $error\n";
    }
}

echo "\n📋 النتيجة النهائية:\n";

$allGood = $sectionCount === $endsectionCount && 
           $pushCount === $endpushCount && 
           !$hasCodeAfterEndsection && 
           $hasExtends && 
           empty($errors);

if ($allGood) {
    echo "   🎉 الملف سليم ولا يحتوي على أخطاء Blade!\n";
    echo "   ✅ يمكن الآن الوصول للصفحة بدون مشاكل\n";
} else {
    echo "   ⚠️ قد تحتاج لمراجعة إضافية\n";
}

echo "\n🔗 اختبر الرابط:\n";
echo "   http://127.0.0.1:8000/admin/car-models/taurus/edit\n";

echo "\n" . str_repeat("=", 60) . "\n";
echo "✅ انتهى الفحص\n";