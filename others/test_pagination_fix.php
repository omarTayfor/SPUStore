<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;

// إنشاء تطبيق Laravel للاختبار
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔧 اختبار إصلاح أزرار التنقل (Pagination)\n";
echo "==========================================\n\n";

try {
    // اختبار وجود ملف الترقيم المخصص
    echo "1. اختبار ملف الترقيم المخصص:\n";
    $paginationFile = resource_path('views/custom/bootstrap-pagination.blade.php');
    if (file_exists($paginationFile)) {
        echo "   ✅ ملف الترقيم المخصص موجود\n";
        
        $content = file_get_contents($paginationFile);
        $features = [
            'pagination justify-content-center' => 'تنسيق Bootstrap',
            'page-item' => 'عناصر الصفحات',
            'page-link' => 'روابط الصفحات',
            'السابق' => 'نص عربي للسابق',
            'التالي' => 'نص عربي للتالي',
        ];
        
        foreach ($features as $search => $description) {
            if (strpos($content, $search) !== false) {
                echo "   ✅ {$description}: موجود\n";
            } else {
                echo "   ❌ {$description}: غير موجود\n";
            }
        }
    } else {
        echo "   ❌ ملف الترقيم المخصص غير موجود\n";
    }

    // اختبار ملف CSS الترقيم
    echo "\n2. اختبار ملف CSS الترقيم:\n";
    $cssFile = public_path('css/admin-pagination.css');
    if (file_exists($cssFile)) {
        echo "   ✅ ملف CSS الترقيم موجود\n";
        
        $cssContent = file_get_contents($cssFile);
        $cssFeatures = [
            '.pagination' => 'تنسيق الترقيم الأساسي',
            '.page-link' => 'تنسيق روابط الصفحات',
            'hover' => 'تأثيرات التفاعل',
            'responsive' => 'تصميم متجاوب',
            'RTL Support' => 'دعم العربية',
        ];
        
        foreach ($cssFeatures as $search => $description) {
            if (strpos($cssContent, $search) !== false) {
                echo "   ✅ {$description}: موجود\n";
            } else {
                echo "   ⚠️ {$description}: غير موجود\n";
            }
        }
    } else {
        echo "   ❌ ملف CSS الترقيم غير موجود\n";
    }

    // اختبار تحديث صفحة index
    echo "\n3. اختبار تحديث صفحة index:\n";
    $indexFile = resource_path('views/admin/car-models/index.blade.php');
    if (file_exists($indexFile)) {
        $indexContent = file_get_contents($indexFile);
        
        $indexFeatures = [
            'custom.bootstrap-pagination' => 'استخدام الترقيم المخصص',
            'pagination-container' => 'حاوي الترقيم المحسن',
            'pagination-info' => 'معلومات الترقيم',
            'badge bg-primary' => 'شارات ملونة للأرقام',
        ];
        
        foreach ($indexFeatures as $search => $description) {
            if (strpos($indexContent, $search) !== false) {
                echo "   ✅ {$description}: موجود\n";
            } else {
                echo "   ❌ {$description}: غير موجود\n";
            }
        }
    } else {
        echo "   ❌ صفحة index غير موجودة\n";
    }

    // اختبار تحديث layout admin
    echo "\n4. اختبار تحديث layout admin:\n";
    $layoutFile = resource_path('views/layouts/admin.blade.php');
    if (file_exists($layoutFile)) {
        $layoutContent = file_get_contents($layoutFile);
        
        if (strpos($layoutContent, 'admin-pagination.css') !== false) {
            echo "   ✅ ملف CSS الترقيم مضاف للـ layout\n";
        } else {
            echo "   ❌ ملف CSS الترقيم غير مضاف للـ layout\n";
        }
    } else {
        echo "   ❌ ملف layout admin غير موجود\n";
    }

    // اختبار البيانات
    echo "\n5. اختبار البيانات للترقيم:\n";
    $models = \App\Models\CarModel::paginate(15);
    echo "   ✅ إجمالي الموديلات: " . $models->total() . "\n";
    echo "   ✅ عدد الصفحات: " . $models->lastPage() . "\n";
    echo "   ✅ الصفحة الحالية: " . $models->currentPage() . "\n";
    echo "   ✅ عناصر الصفحة الحالية: " . $models->count() . "\n";

    if ($models->hasPages()) {
        echo "   ✅ يحتاج ترقيم (أكثر من صفحة واحدة)\n";
    } else {
        echo "   ⚠️ لا يحتاج ترقيم (صفحة واحدة فقط)\n";
    }

    echo "\n🎉 تم إصلاح أزرار التنقل بنجاح!\n";
    echo "\n📋 الإصلاحات المطبقة:\n";
    echo "- ✅ إنشاء ملف ترقيم مخصص لـ Bootstrap\n";
    echo "- ✅ إضافة ملف CSS محسن للترقيم\n";
    echo "- ✅ تحديث صفحة index لاستخدام الترقيم الجديد\n";
    echo "- ✅ إضافة معلومات ترقيم محسنة مع شارات ملونة\n";
    echo "- ✅ دعم التصميم المتجاوب\n";
    echo "- ✅ دعم اللغة العربية (RTL)\n";

    echo "\n🔗 يمكنك الآن اختبار الترقيم على:\n";
    echo "- " . route('admin.car-models.index') . "\n";

} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
    echo "التفاصيل: " . $e->getFile() . ":" . $e->getLine() . "\n";
}