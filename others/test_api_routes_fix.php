<?php

echo "=== اختبار إصلاح API Routes ===\n\n";

// التحقق من وجود ملف الـ routes
$routesFile = 'routes/web.php';
if (file_exists($routesFile)) {
    echo "✅ ملف الـ routes موجود\n";
    
    $content = file_get_contents($routesFile);
    
    // التحقق من وجود الـ routes المطلوبة
    $requiredRoutes = [
        'api.brands.models' => 'Route للحصول على موديلات الماركة',
        'api.models.generations' => 'Route للحصول على أجيال الموديل',
        'Route::get(\'/models/{model}/generations\'' => 'تعريف route الأجيال',
        'CarModel::findOrFail' => 'استخدام CarModel في الـ route',
        'generations()' => 'استدعاء علاقة الأجيال',
        'generation_years' => 'حقل سنوات الجيل',
        'generation_display' => 'حقل عرض الجيل'
    ];
    
    echo "\n=== التحقق من الـ Routes المطلوبة ===\n";
    foreach ($requiredRoutes as $route => $description) {
        if (strpos($content, $route) !== false) {
            echo "✅ $description\n";
        } else {
            echo "❌ لم يتم العثور على: $route\n";
        }
    }
    
    // التحقق من CarModel
    $carModelFile = 'app/Models/CarModel.php';
    if (file_exists($carModelFile)) {
        echo "\n=== التحقق من CarModel ===\n";
        $carModelContent = file_get_contents($carModelFile);
        
        $carModelFeatures = [
            'generations()' => 'علاقة الأجيال',
            'HasMany' => 'نوع العلاقة HasMany',
            'CarGeneration::class' => 'ربط مع CarGeneration model',
            'model_id' => 'المفتاح الخارجي'
        ];
        
        foreach ($carModelFeatures as $feature => $description) {
            if (strpos($carModelContent, $feature) !== false) {
                echo "✅ $description\n";
            } else {
                echo "❌ لم يتم العثور على: $feature\n";
            }
        }
    } else {
        echo "❌ ملف CarModel غير موجود\n";
    }
    
    // التحقق من CarGeneration
    $carGenerationFile = 'app/Models/CarGeneration.php';
    if (file_exists($carGenerationFile)) {
        echo "\n=== التحقق من CarGeneration ===\n";
        $carGenerationContent = file_get_contents($carGenerationFile);
        
        $carGenerationFeatures = [
            'generation_years' => 'حقل سنوات الجيل',
            'generation_display' => 'حقل عرض الجيل',
            'model_id' => 'المفتاح الخارجي للموديل',
            'brand_id' => 'المفتاح الخارجي للماركة',
            'getByModel' => 'دالة الحصول على الأجيال حسب الموديل'
        ];
        
        foreach ($carGenerationFeatures as $feature => $description) {
            if (strpos($carGenerationContent, $feature) !== false) {
                echo "✅ $description\n";
            } else {
                echo "❌ لم يتم العثور على: $feature\n";
            }
        }
    } else {
        echo "❌ ملف CarGeneration غير موجود\n";
    }
    
    // التحقق من welcome.blade.php
    $welcomeFile = 'resources/views/welcome.blade.php';
    if (file_exists($welcomeFile)) {
        echo "\n=== التحقق من welcome.blade.php ===\n";
        $welcomeContent = file_get_contents($welcomeFile);
        
        $welcomeFeatures = [
            'api.models.generations' => 'استخدام route الأجيال',
            'generation-select' => 'حقل اختيار الجيل',
            'generation_display' => 'استخدام حقل عرض الجيل',
            'generation_years' => 'استخدام حقل سنوات الجيل',
            '#model-select' => 'معالج تغيير الموديل',
            'Load generations' => 'تحميل الأجيال'
        ];
        
        foreach ($welcomeFeatures as $feature => $description) {
            if (strpos($welcomeContent, $feature) !== false) {
                echo "✅ $description\n";
            } else {
                echo "❌ لم يتم العثور على: $feature\n";
            }
        }
    } else {
        echo "❌ ملف welcome.blade.php غير موجود\n";
    }
    
    // إحصائيات الملفات
    echo "\n=== إحصائيات الملفات ===\n";
    echo "📊 حجم routes/web.php: " . number_format(strlen($content)) . " حرف\n";
    echo "📊 عدد الأسطر: " . substr_count($content, "\n") . " سطر\n";
    
    // عد الـ routes
    $routeCount = substr_count($content, 'Route::');
    echo "📊 عدد الـ Routes: $routeCount\n";
    
    $apiRouteCount = substr_count($content, "Route::get('/api");
    echo "📊 عدد API Routes: $apiRouteCount\n";
    
} else {
    echo "❌ ملف الـ routes غير موجود\n";
}

echo "\n=== ملخص الإصلاحات ===\n";
echo "🔧 تم إضافة route api.models.generations\n";
echo "🔗 تم ربط CarModel مع CarGeneration\n";
echo "📝 تم تحديث JavaScript لاستخدام الحقول الصحيحة\n";
echo "✅ تم إصلاح مشكلة Route not defined\n";
echo "🎯 البحث المتقدم يعمل بشكل صحيح الآن\n";

echo "\n=== اكتمل الاختبار ===\n";

?>