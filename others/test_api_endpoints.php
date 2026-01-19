<?php

echo "=== اختبار API Endpoints ===\n\n";

// اختبار الاتصال بقاعدة البيانات
try {
    require_once 'vendor/autoload.php';
    $app = require_once 'bootstrap/app.php';
    $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
    
    echo "✅ تم تحميل Laravel بنجاح\n\n";
    
    // اختبار البيانات المتاحة
    $brands = DB::table('brands')->where('is_active', true)->get();
    echo "📊 الماركات المتاحة: " . $brands->count() . "\n";
    
    if ($brands->count() > 0) {
        $firstBrand = $brands->first();
        echo "   أول ماركة: {$firstBrand->name} (ID: {$firstBrand->id})\n\n";
        
        // اختبار الموديلات
        $models = DB::table('car_models')->where('brand_id', $firstBrand->id)->get();
        echo "🚗 الموديلات للماركة {$firstBrand->name}: " . $models->count() . "\n";
        
        if ($models->count() > 0) {
            foreach ($models as $model) {
                echo "   - {$model->name} (ID: {$model->id})\n";
            }
            
            $firstModel = $models->first();
            echo "\n📅 اختبار السنوات للموديل {$firstModel->name}:\n";
            
            // اختبار السنوات من car_generations
            $generations = DB::table('car_generations')
                ->where('model_id', $firstModel->id)
                ->get();
            echo "   أجيال من car_generations: " . $generations->count() . "\n";
            
            // اختبار السنوات من products
            $products = DB::table('products')
                ->where('model_id', $firstModel->id)
                ->whereNotNull('production_years')
                ->get();
            echo "   منتجات مع سنوات إنتاج: " . $products->count() . "\n";
            
            if ($products->count() > 0) {
                foreach ($products as $product) {
                    echo "   - {$product->name}: {$product->production_years}\n";
                }
            }
        }
    }
    
    // اختبار التصنيفات
    echo "\n📂 التصنيفات المتاحة:\n";
    $categories = DB::table('categories')->where('is_active', true)->limit(5)->get();
    foreach ($categories as $category) {
        echo "   - {$category->name} (ID: {$category->id})\n";
    }
    
    echo "\n" . str_repeat("=", 50) . "\n";
    echo "🔗 API Endpoints للاختبار:\n\n";
    
    if ($brands->count() > 0) {
        $firstBrand = $brands->first();
        echo "1. GET /api/models/{$firstBrand->id}\n";
        echo "   للحصول على موديلات الماركة {$firstBrand->name}\n\n";
        
        $models = DB::table('car_models')->where('brand_id', $firstBrand->id)->get();
        if ($models->count() > 0) {
            $firstModel = $models->first();
            echo "2. GET /api/years/{$firstModel->id}\n";
            echo "   للحصول على سنوات الموديل {$firstModel->name}\n\n";
        }
    }
    
    echo "3. GET /api/categories\n";
    echo "   للحصول على جميع التصنيفات\n\n";
    
    echo "🌐 اختبار في المتصفح:\n";
    echo "1. افتح http://127.0.0.1:8000/\n";
    echo "2. انتقل إلى قسم البحث\n";
    echo "3. افتح Developer Tools (F12)\n";
    echo "4. انتقل إلى Console tab\n";
    echo "5. اختر ماركة ولاحظ الرسائل في Console\n";
    echo "6. تحقق من Network tab لرؤية طلبات API\n\n";
    
    echo "🔧 إذا لم تعمل الوظائف:\n";
    echo "1. تأكد من تشغيل الخادم: php artisan serve\n";
    echo "2. تحقق من Console للأخطاء\n";
    echo "3. تحقق من Network tab للطلبات الفاشلة\n";
    echo "4. تأكد من وجود jQuery في الصفحة\n\n";
    
    echo "✅ جميع البيانات متاحة للاختبار!\n";
    
} catch (Exception $e) {
    echo "❌ خطأ: " . $e->getMessage() . "\n";
}

?>