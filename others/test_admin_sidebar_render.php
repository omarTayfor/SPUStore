<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

echo "=== اختبار عرض السايد بار الجديد ===\n\n";

try {
    // إنشاء تطبيق Laravel
    $app = require_once __DIR__ . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    
    // محاكاة طلب لصفحة لوحة التحكم
    $request = Request::create('/admin', 'GET');
    $response = $kernel->handle($request);
    
    if ($response->getStatusCode() === 200) {
        echo "✅ صفحة لوحة التحكم تعمل بشكل صحيح (كود الاستجابة: 200)\n";
        
        $content = $response->getContent();
        
        // التحقق من وجود العناصر الجديدة
        $checks = [
            'nav-section-header' => 'عناوين الأقسام',
            'إدارة المنتجات' => 'قسم إدارة المنتجات',
            'إدارة العملاء' => 'قسم إدارة العملاء',
            'الإعدادات المالية' => 'قسم الإعدادات المالية',
            'أدوات النظام' => 'قسم أدوات النظام',
            'روابط سريعة' => 'قسم الروابط السريعة',
            'text-danger' => 'تنسيق رابط تسجيل الخروج'
        ];
        
        foreach ($checks as $search => $description) {
            if (strpos($content, $search) !== false) {
                echo "✅ $description موجود\n";
            } else {
                echo "❌ $description غير موجود\n";
            }
        }
        
        // التحقق من عدم وجود الأيقونات القديمة
        $oldIcons = ['📊', '📦', '🏷️', '📋', '👥', '💳', '📥', '⚙️', '🌐', '🚪'];
        $iconsFound = 0;
        
        foreach ($oldIcons as $icon) {
            if (strpos($content, $icon) !== false) {
                $iconsFound++;
            }
        }
        
        if ($iconsFound === 0) {
            echo "✅ تم إزالة جميع الأيقونات القديمة\n";
        } else {
            echo "⚠️  لا تزال بعض الأيقونات موجودة ($iconsFound أيقونة)\n";
        }
        
    } else {
        echo "❌ خطأ في تحميل صفحة لوحة التحكم (كود الاستجابة: " . $response->getStatusCode() . ")\n";
        
        // طباعة تفاصيل الخطأ إذا كان متاحاً
        if ($response->getStatusCode() >= 400) {
            echo "تفاصيل الخطأ:\n";
            echo substr($response->getContent(), 0, 500) . "...\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ خطأ في تشغيل الاختبار: " . $e->getMessage() . "\n";
    echo "تفاصيل الخطأ:\n";
    echo $e->getTraceAsString() . "\n";
}

echo "\n=== انتهى الاختبار ===\n";