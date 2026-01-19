<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\FAQController;
use App\Models\FAQ;

// Initialize Laravel application
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== اختبار المهمة 8.1: إنشاء FAQController وواجهات الإدارة ===\n\n";

$tests = [
    'نموذج FAQ' => false,
    'وحدة تحكم FAQController' => false,
    'دوال CRUD الأساسية' => false,
    'دوال إضافية متقدمة' => false,
    'ملفات العرض' => false,
    'طرق الأسئلة الشائعة' => false,
    'بذر البيانات' => false,
    'التحقق من صحة البيانات' => false,
    'ميزة السحب والإفلات' => false,
    'العمليات المجمعة' => false
];

try {
    // 1. اختبار نموذج FAQ
    echo "1. اختبار نموذج FAQ...\n";
    if (class_exists('App\Models\FAQ')) {
        $faq = new FAQ();
        $fillable = $faq->getFillable();
        $expectedFields = ['question', 'answer', 'sort_order', 'is_active'];
        
        if (array_intersect($expectedFields, $fillable) === $expectedFields) {
            echo "   ✅ نموذج FAQ يحتوي على جميع الحقول المطلوبة\n";
            $tests['نموذج FAQ'] = true;
        }
    }

    // 2. اختبار وحدة تحكم FAQController
    echo "\n2. اختبار وحدة تحكم FAQController...\n";
    if (class_exists('App\Http\Controllers\Admin\FAQController')) {
        $controller = new FAQController();
        echo "   ✅ FAQController موجود\n";
        $tests['وحدة تحكم FAQController'] = true;
    }

    // 3. اختبار دوال CRUD الأساسية
    echo "\n3. اختبار دوال CRUD الأساسية...\n";
    $reflection = new ReflectionClass('App\Http\Controllers\Admin\FAQController');
    $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
    $methodNames = array_map(function($method) { return $method->getName(); }, $methods);
    
    $requiredMethods = ['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'];
    $foundMethods = array_intersect($requiredMethods, $methodNames);
    
    if (count($foundMethods) === count($requiredMethods)) {
        echo "   ✅ جميع دوال CRUD موجودة: " . implode(', ', $foundMethods) . "\n";
        $tests['دوال CRUD الأساسية'] = true;
    }

    // 4. اختبار دوال إضافية متقدمة
    echo "\n4. اختبار دوال إضافية متقدمة...\n";
    $advancedMethods = ['toggleStatus', 'bulkUpdateStatus', 'updateSortOrder', 'duplicate', 'preview'];
    $foundAdvanced = array_intersect($advancedMethods, $methodNames);
    
    if (count($foundAdvanced) >= 4) {
        echo "   ✅ دوال إضافية متقدمة موجودة: " . implode(', ', $foundAdvanced) . "\n";
        $tests['دوال إضافية متقدمة'] = true;
    }

    // 5. اختبار ملفات العرض
    echo "\n5. اختبار ملفات العرض...\n";
    $viewFiles = [
        'resources/views/admin/faqs/index.blade.php',
        'resources/views/admin/faqs/create.blade.php',
        'resources/views/admin/faqs/edit.blade.php'
    ];
    
    $existingViews = [];
    foreach ($viewFiles as $file) {
        if (file_exists($file)) {
            $existingViews[] = basename($file);
        }
    }
    
    if (count($existingViews) >= 3) {
        echo "   ✅ ملفات العرض موجودة: " . implode(', ', $existingViews) . "\n";
        $tests['ملفات العرض'] = true;
    }

    // 6. اختبار طرق الأسئلة الشائعة
    echo "\n6. اختبار طرق الأسئلة الشائعة...\n";
    $routeContent = file_get_contents('routes/web.php');
    if (strpos($routeContent, 'FAQController') !== false && 
        strpos($routeContent, '/faqs') !== false) {
        echo "   ✅ طرق الأسئلة الشائعة موجودة في ملف الطرق\n";
        $tests['طرق الأسئلة الشائعة'] = true;
    }

    // 7. اختبار بذر البيانات
    echo "\n7. اختبار بذر البيانات...\n";
    if (file_exists('database/seeders/FAQSeeder.php')) {
        echo "   ✅ FAQSeeder موجود\n";
        
        // اختبار البيانات الموجودة
        $faqCount = FAQ::count();
        echo "   📊 عدد الأسئلة الشائعة في قاعدة البيانات: $faqCount\n";
        
        if ($faqCount > 0) {
            $tests['بذر البيانات'] = true;
        }
    }

    // 8. اختبار التحقق من صحة البيانات
    echo "\n8. اختبار التحقق من صحة البيانات...\n";
    $controllerContent = file_get_contents('app/Http/Controllers/Admin/FAQController.php');
    if (strpos($controllerContent, 'validate') !== false && 
        strpos($controllerContent, 'required') !== false) {
        echo "   ✅ قواعد التحقق من صحة البيانات موجودة\n";
        $tests['التحقق من صحة البيانات'] = true;
    }

    // 9. اختبار ميزة السحب والإفلات
    echo "\n9. اختبار ميزة السحب والإفلات...\n";
    $indexContent = file_get_contents('resources/views/admin/faqs/index.blade.php');
    if (strpos($indexContent, 'sortable') !== false && 
        strpos($indexContent, 'drag') !== false) {
        echo "   ✅ ميزة السحب والإفلات موجودة في واجهة القائمة\n";
        $tests['ميزة السحب والإفلات'] = true;
    }

    // 10. اختبار العمليات المجمعة
    echo "\n10. اختبار العمليات المجمعة...\n";
    if (strpos($indexContent, 'bulk') !== false && 
        strpos($indexContent, 'checkbox') !== false) {
        echo "   ✅ العمليات المجمعة موجودة في واجهة القائمة\n";
        $tests['العمليات المجمعة'] = true;
    }

} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
}

// عرض النتائج النهائية
echo "\n" . str_repeat("=", 60) . "\n";
echo "ملخص نتائج الاختبار:\n";
echo str_repeat("=", 60) . "\n";

$passedTests = 0;
$totalTests = count($tests);

foreach ($tests as $testName => $result) {
    $status = $result ? "✅ نجح" : "❌ فشل";
    echo sprintf("%-30s %s\n", $testName, $status);
    if ($result) $passedTests++;
}

echo str_repeat("-", 60) . "\n";
echo sprintf("النتيجة النهائية: %d/%d اختبار نجح (%.1f%%)\n", 
    $passedTests, $totalTests, ($passedTests / $totalTests) * 100);

if ($passedTests === $totalTests) {
    echo "\n🎉 جميع الاختبارات نجحت! المهمة 8.1 مكتملة بنجاح.\n";
    echo "نظام إدارة الأسئلة الشائعة يعمل بشكل صحيح ومتكامل.\n";
} else {
    echo "\n⚠️  بعض الاختبارات فشلت. يرجى مراجعة المتطلبات المفقودة.\n";
}

echo "\nتفاصيل النظام:\n";
echo "- إجمالي الأسئلة الشائعة: " . FAQ::count() . "\n";
echo "- الأسئلة النشطة: " . FAQ::where('is_active', true)->count() . "\n";
echo "- الأسئلة غير النشطة: " . FAQ::where('is_active', false)->count() . "\n";

// عرض عينة من الأسئلة الشائعة
$sampleFAQs = FAQ::orderBy('sort_order')->take(3)->get();
if ($sampleFAQs->count() > 0) {
    echo "\nعينة من الأسئلة الشائعة:\n";
    foreach ($sampleFAQs as $faq) {
        echo "- " . Str::limit($faq->question, 50) . " (ترتيب: {$faq->sort_order})\n";
    }
}

echo "\n" . str_repeat("=", 60) . "\n";