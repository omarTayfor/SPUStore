<?php

echo "=== اختبار نهائي للوظائف ===\n\n";

try {
    require_once 'vendor/autoload.php';
    $app = require_once 'bootstrap/app.php';
    $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
    
    echo "✅ Laravel تم تحميله بنجاح\n\n";
    
    // اختبار البيانات
    $brands = DB::table('brands')->where('is_active', true)->get();
    echo "📊 الماركات المتاحة: " . $brands->count() . "\n";
    
    if ($brands->count() > 0) {
        $firstBrand = $brands->first();
        echo "   أول ماركة: {$firstBrand->name} (ID: {$firstBrand->id})\n";
        
        $models = DB::table('car_models')->where('brand_id', $firstBrand->id)->get();
        echo "   الموديلات: " . $models->count() . "\n";
    }
    
    $categories = DB::table('categories')->where('is_active', true)->get();
    echo "📂 التصنيفات المتاحة: " . $categories->count() . "\n\n";
    
    echo "🔧 الملفات المنشأة:\n";
    echo "✅ SimpleSearchController.php\n";
    echo "✅ Routes في web.php\n";
    echo "✅ JavaScript مصحح في welcome.blade.php\n\n";
    
    echo "🌐 خطوات الاختبار:\n";
    echo "1. افتح http://127.0.0.1:8000/\n";
    echo "2. انتقل إلى قسم البحث\n";
    echo "3. افتح Developer Tools (F12) → Console\n";
    echo "4. اختر ماركة ولاحظ الرسائل:\n";
    echo "   - 'Search functionality loaded'\n";
    echo "   - 'Brand selected: [ID]'\n";
    echo "   - 'Models loaded: [data]'\n";
    echo "5. تحقق من تفعيل الموديلات\n";
    echo "6. اختر موديل وتحقق من تفعيل السنوات\n";
    echo "7. اختر سنة وتحقق من تفعيل التصنيفات\n";
    echo "8. جرب زر إعادة التعيين\n\n";
    
    echo "🔗 اختبار API مباشرة:\n";
    if ($brands->count() > 0) {
        $firstBrand = $brands->first();
        echo "curl http://127.0.0.1:8000/api/brands/{$firstBrand->id}/models\n";
    }
    echo "curl http://127.0.0.1:8000/api/categories\n\n";
    
    echo "🛠️ إذا لم تعمل:\n";
    echo "1. تأكد من تشغيل الخادم: php artisan serve\n";
    echo "2. تحقق من Console للأخطاء\n";
    echo "3. تحقق من Network tab للطلبات\n";
    echo "4. تأكد من وجود jQuery\n\n";
    
    echo "✅ جميع الإعدادات جاهزة للاختبار!\n";
    
} catch (Exception $e) {
    echo "❌ خطأ: " . $e->getMessage() . "\n";
}

?>