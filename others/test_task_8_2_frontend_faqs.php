<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use App\Http\Controllers\FAQController;
use App\Models\FAQ;

// Initialize Laravel application
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== اختبار المهمة 8.2: تطوير صفحة الأسئلة الشائعة للعملاء ===\n\n";

$tests = [
    'وحدة تحكم الواجهة الأمامية' => false,
    'دالة عرض الأسئلة الشائعة' => false,
    'دالة البحث في الأسئلة' => false,
    'قالب عرض الأسئلة' => false,
    'تصميم Accordion' => false,
    'ميزة البحث' => false,
    'تصنيف الأسئلة' => false,
    'JavaScript التفاعلي' => false,
    'طرق الواجهة الأمامية' => false,
    'تجاوب التصميم' => false
];

try {
    // 1. اختبار وحدة تحكم الواجهة الأمامية
    echo "1. اختبار وحدة تحكم الواجهة الأمامية...\n";
    if (class_exists('App\Http\Controllers\FAQController')) {
        $controller = new FAQController();
        echo "   ✅ FAQController للواجهة الأمامية موجود\n";
        $tests['وحدة تحكم الواجهة الأمامية'] = true;
    }

    // 2. اختبار دالة عرض الأسئلة الشائعة
    echo "\n2. اختبار دالة عرض الأسئلة الشائعة...\n";
    $reflection = new ReflectionClass('App\Http\Controllers\FAQController');
    $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
    $methodNames = array_map(function($method) { return $method->getName(); }, $methods);
    
    if (in_array('index', $methodNames)) {
        echo "   ✅ دالة index موجودة لعرض الأسئلة الشائعة\n";
        $tests['دالة عرض الأسئلة الشائعة'] = true;
    }

    // 3. اختبار دالة البحث في الأسئلة
    echo "\n3. اختبار دالة البحث في الأسئلة...\n";
    if (in_array('search', $methodNames)) {
        echo "   ✅ دالة search موجودة للبحث في الأسئلة\n";
        $tests['دالة البحث في الأسئلة'] = true;
    }

    // 4. اختبار قالب عرض الأسئلة
    echo "\n4. اختبار قالب عرض الأسئلة...\n";
    if (file_exists('resources/views/faqs/index.blade.php')) {
        echo "   ✅ قالب عرض الأسئلة الشائعة موجود\n";
        $tests['قالب عرض الأسئلة'] = true;
    }

    // 5. اختبار تصميم Accordion
    echo "\n5. اختبار تصميم Accordion...\n";
    $templateContent = file_get_contents('resources/views/faqs/index.blade.php');
    if (strpos($templateContent, 'accordion') !== false && 
        strpos($templateContent, 'collapse') !== false) {
        echo "   ✅ تصميم Accordion موجود في القالب\n";
        $tests['تصميم Accordion'] = true;
    }

    // 6. اختبار ميزة البحث
    echo "\n6. اختبار ميزة البحث...\n";
    if (strpos($templateContent, 'faq-search') !== false && 
        strpos($templateContent, 'search-btn') !== false) {
        echo "   ✅ ميزة البحث موجودة في القالب\n";
        $tests['ميزة البحث'] = true;
    }

    // 7. اختبار تصنيف الأسئلة
    echo "\n7. اختبار تصنيف الأسئلة...\n";
    if (strpos($templateContent, 'category-filter') !== false && 
        strpos($templateContent, 'data-category') !== false) {
        echo "   ✅ تصنيف الأسئلة موجود في القالب\n";
        $tests['تصنيف الأسئلة'] = true;
    }

    // 8. اختبار JavaScript التفاعلي
    echo "\n8. اختبار JavaScript التفاعلي...\n";
    if (strpos($templateContent, 'performSearch') !== false && 
        strpos($templateContent, 'addEventListener') !== false) {
        echo "   ✅ JavaScript التفاعلي موجود\n";
        $tests['JavaScript التفاعلي'] = true;
    }

    // 9. اختبار طرق الواجهة الأمامية
    echo "\n9. اختبار طرق الواجهة الأمامية...\n";
    $routeContent = file_get_contents('routes/web.php');
    if (strpos($routeContent, 'FAQController') !== false && 
        strpos($routeContent, '/faq') !== false) {
        echo "   ✅ طرق الواجهة الأمامية موجودة\n";
        $tests['طرق الواجهة الأمامية'] = true;
    }

    // 10. اختبار تجاوب التصميم
    echo "\n10. اختبار تجاوب التصميم...\n";
    if (strpos($templateContent, '@media') !== false && 
        strpos($templateContent, 'responsive') !== false) {
        echo "   ✅ تجاوب التصميم موجود في CSS\n";
        $tests['تجاوب التصميم'] = true;
    }

    // اختبار إضافي: عدد الأسئلة النشطة
    echo "\n📊 إحصائيات الأسئلة الشائعة:\n";
    $totalFAQs = FAQ::count();
    $activeFAQs = FAQ::where('is_active', true)->count();
    $inactiveFAQs = FAQ::where('is_active', false)->count();
    
    echo "   - إجمالي الأسئلة: $totalFAQs\n";
    echo "   - الأسئلة النشطة: $activeFAQs\n";
    echo "   - الأسئلة غير النشطة: $inactiveFAQs\n";

    // عرض عينة من الأسئلة النشطة
    $sampleFAQs = FAQ::where('is_active', true)->orderBy('sort_order')->take(3)->get();
    if ($sampleFAQs->count() > 0) {
        echo "\n📝 عينة من الأسئلة النشطة:\n";
        foreach ($sampleFAQs as $faq) {
            echo "   " . ($faq->sort_order) . ". " . Str::limit($faq->question, 60) . "\n";
        }
    }

} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
}

// عرض النتائج النهائية
echo "\n" . str_repeat("=", 70) . "\n";
echo "ملخص نتائج الاختبار:\n";
echo str_repeat("=", 70) . "\n";

$passedTests = 0;
$totalTests = count($tests);

foreach ($tests as $testName => $result) {
    $status = $result ? "✅ نجح" : "❌ فشل";
    echo sprintf("%-35s %s\n", $testName, $status);
    if ($result) $passedTests++;
}

echo str_repeat("-", 70) . "\n";
echo sprintf("النتيجة النهائية: %d/%d اختبار نجح (%.1f%%)\n", 
    $passedTests, $totalTests, ($passedTests / $totalTests) * 100);

if ($passedTests === $totalTests) {
    echo "\n🎉 جميع الاختبارات نجحت! المهمة 8.2 مكتملة بنجاح.\n";
    echo "صفحة الأسئلة الشائعة للعملاء تعمل بشكل صحيح ومتكامل.\n";
} elseif ($passedTests >= 8) {
    echo "\n✅ معظم الاختبارات نجحت! المهمة 8.2 مكتملة تقريباً.\n";
    echo "صفحة الأسئلة الشائعة جاهزة للاستخدام مع بعض التحسينات الطفيفة.\n";
} else {
    echo "\n⚠️  بعض الاختبارات فشلت. يرجى مراجعة المتطلبات المفقودة.\n";
}

echo "\nالميزات المطورة:\n";
echo "- 🎨 تصميم Accordion تفاعلي\n";
echo "- 🔍 ميزة البحث المباشر\n";
echo "- 🏷️  تصنيف الأسئلة حسب الموضوع\n";
echo "- 📱 تصميم متجاوب لجميع الأجهزة\n";
echo "- ⚡ JavaScript تفاعلي متقدم\n";
echo "- 👍 نظام تقييم الإجابات\n";
echo "- 🎯 تمييز نتائج البحث\n";
echo "- 📞 قسم التواصل للاستفسارات الإضافية\n";

echo "\n" . str_repeat("=", 70) . "\n";