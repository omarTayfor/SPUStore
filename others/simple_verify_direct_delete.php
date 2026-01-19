<?php

echo "🧪 فحص التعديل: الحذف المباشر لموديلات السيارات\n";
echo "=" . str_repeat("=", 50) . "\n\n";

// فحص وجود الملف
$viewPath = __DIR__ . '/resources/views/admin/car-models/index.blade.php';

if (!file_exists($viewPath)) {
    echo "❌ ملف العرض غير موجود: $viewPath\n";
    exit(1);
}

$content = file_get_contents($viewPath);

echo "✅ فحص ملف العرض:\n";
echo "   📁 المسار: $viewPath\n";
echo "   📏 الحجم: " . strlen($content) . " حرف\n\n";

// فحص التعديلات
$checks = [
    'modal_removed' => strpos($content, 'id="deleteModal"') === false,
    'js_function_removed' => strpos($content, 'function deleteModel(') === false,
    'direct_form_added' => strpos($content, 'method="POST"') !== false && 
                          strpos($content, '@method(\'DELETE\')') !== false,
    'form_inline' => strpos($content, 'style="display: inline;"') !== false,
    'csrf_token' => strpos($content, '@csrf') !== false
];

echo "🔍 فحص التعديلات:\n";
echo "   " . ($checks['modal_removed'] ? "✅" : "❌") . " إزالة نافذة التأكيد (Modal)\n";
echo "   " . ($checks['js_function_removed'] ? "✅" : "❌") . " إزالة دالة JavaScript\n";
echo "   " . ($checks['direct_form_added'] ? "✅" : "❌") . " إضافة النموذج المباشر\n";
echo "   " . ($checks['form_inline'] ? "✅" : "❌") . " النموذج مضمن في الجدول\n";
echo "   " . ($checks['csrf_token'] ? "✅" : "❌") . " حماية CSRF موجودة\n\n";

// فحص Controller
$controllerPath = __DIR__ . '/app/Http/Controllers/Admin/CarModelController.php';
if (file_exists($controllerPath)) {
    echo "🎛️ فحص Controller:\n";
    $controllerContent = file_get_contents($controllerPath);
    $hasDestroyMethod = strpos($controllerContent, 'public function destroy(') !== false;
    echo "   " . ($hasDestroyMethod ? "✅" : "❌") . " دالة الحذف موجودة\n\n";
} else {
    echo "⚠️ Controller غير موجود\n\n";
}

// عرض جزء من الكود المعدل
echo "📄 جزء من الكود المعدل:\n";
echo "```php\n";
$lines = explode("\n", $content);
$deleteButtonFound = false;
$lineCount = 0;

foreach ($lines as $i => $line) {
    if (strpos($line, 'method="POST"') !== false && strpos($line, 'destroy') !== false) {
        $deleteButtonFound = true;
        $start = max(0, $i - 2);
        $end = min(count($lines) - 1, $i + 5);
        
        for ($j = $start; $j <= $end; $j++) {
            echo ($j + 1) . ": " . trim($lines[$j]) . "\n";
        }
        break;
    }
}

if (!$deleteButtonFound) {
    echo "لم يتم العثور على زر الحذف المعدل\n";
}
echo "```\n\n";

// النتيجة النهائية
$allPassed = array_reduce($checks, function($carry, $item) {
    return $carry && $item;
}, true);

if ($allPassed) {
    echo "🎉 نجح التعديل بالكامل!\n";
    echo "💡 الآن يمكن حذف الموديلات مباشرة بدون نافذة تأكيد\n";
    echo "🔒 الحماية من CSRF متوفرة\n";
    echo "⚡ الحذف يتم بضغطة واحدة فقط\n";
} else {
    echo "⚠️ بعض التعديلات قد تحتاج مراجعة\n";
    
    $failed = array_filter($checks, function($value) { return !$value; });
    if (!empty($failed)) {
        echo "❌ التعديلات التي فشلت:\n";
        foreach ($failed as $check => $value) {
            echo "   - $check\n";
        }
    }
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "✅ انتهى الفحص\n";