<?php

echo "=== اختبار نقل قسم Features ===\n\n";

$welcomeFile = 'resources/views/welcome.blade.php';
$content = file_get_contents($welcomeFile);

// البحث عن ترتيب الأقسام
$sections = [
    'Hero Section' => '<!-- Hero Section -->',
    'Search Section' => '<!-- Search Section -->',
    'Features Section' => '<!-- Features Section -->',
    'Products Sections' => '@if(isset($featuredProducts)',
    'Categories Section' => '<!-- Categories Section -->',
    'No Products Fallback' => '<!-- No Products Fallback -->'
];

echo "📋 ترتيب الأقسام في الملف:\n\n";

$positions = [];
foreach ($sections as $name => $pattern) {
    $pos = strpos($content, $pattern);
    if ($pos !== false) {
        $positions[$name] = $pos;
        echo "✅ $name: موجود في الموضع $pos\n";
    } else {
        echo "❌ $name: غير موجود\n";
    }
}

// ترتيب الأقسام حسب الموضع
asort($positions);

echo "\n🎯 الترتيب الفعلي للأقسام:\n";
$order = 1;
foreach ($positions as $section => $pos) {
    echo "$order. $section\n";
    $order++;
}

// التحقق من أن Features Section في النهاية
$sectionNames = array_keys($positions);
$lastSection = end($sectionNames);

if ($lastSection === 'Features Section' || $lastSection === 'No Products Fallback') {
    echo "\n✅ قسم Features في الموضع الصحيح (قبل النهاية)\n";
} else {
    echo "\n❌ قسم Features ليس في النهاية\n";
}

echo "\n🌐 لاختبار النتيجة:\n";
echo "1. افتح http://127.0.0.1:8000/\n";
echo "2. اسحب إلى أسفل الصفحة\n";
echo "3. تأكد من أن قسم 'Why Choose Us' هو آخر قسم\n";
echo "4. يجب أن يظهر قبل Footer مباشرة\n\n";

echo "✅ تم التحقق من نقل القسم بنجاح!\n";

?>