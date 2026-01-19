<?php

echo "=== اختبار تشخيص الـ Route ===\n\n";

// التحقق من وجود الـ route في ملف web.php
$routesFile = 'routes/web.php';
$content = file_get_contents($routesFile);

echo "=== البحث عن الـ route في الملف ===\n";
if (strpos($content, 'api.models.generations') !== false) {
    echo "✅ Route api.models.generations موجود في الملف\n";
} else {
    echo "❌ Route api.models.generations غير موجود في الملف\n";
}

if (strpos($content, '/models/{model}/generations') !== false) {
    echo "✅ Route path /models/{model}/generations موجود\n";
} else {
    echo "❌ Route path /models/{model}/generations غير موجود\n";
}

if (strpos($content, 'CarModel::findOrFail') !== false) {
    echo "✅ CarModel::findOrFail موجود\n";
} else {
    echo "❌ CarModel::findOrFail غير موجود\n";
}

// التحقق من welcome.blade.php
echo "\n=== البحث في welcome.blade.php ===\n";
$welcomeFile = 'resources/views/welcome.blade.php';
$welcomeContent = file_get_contents($welcomeFile);

if (strpos($welcomeContent, 'api.models.generations') !== false) {
    echo "✅ Route api.models.generations موجود في welcome.blade.php\n";
} else {
    echo "❌ Route api.models.generations غير موجود في welcome.blade.php\n";
}

if (strpos($welcomeContent, 'generation-select') !== false) {
    echo "✅ generation-select element موجود\n";
} else {
    echo "❌ generation-select element غير موجود\n";
}

if (strpos($welcomeContent, 'Model selection change handler') !== false) {
    echo "✅ Model selection change handler موجود\n";
} else {
    echo "❌ Model selection change handler غير موجود\n";
}

// التحقق من CarModel
echo "\n=== البحث في CarModel ===\n";
$carModelFile = 'app/Models/CarModel.php';
$carModelContent = file_get_contents($carModelFile);

if (strpos($carModelContent, 'generations()') !== false) {
    echo "✅ generations() method موجود في CarModel\n";
} else {
    echo "❌ generations() method غير موجود في CarModel\n";
}

if (strpos($carModelContent, 'CarGeneration::class') !== false) {
    echo "✅ CarGeneration::class reference موجود\n";
} else {
    echo "❌ CarGeneration::class reference غير موجود\n";
}

// التحقق من CarGeneration
echo "\n=== البحث في CarGeneration ===\n";
$carGenerationFile = 'app/Models/CarGeneration.php';
if (file_exists($carGenerationFile)) {
    $carGenerationContent = file_get_contents($carGenerationFile);
    echo "✅ CarGeneration model موجود\n";
    
    if (strpos($carGenerationContent, 'generation_years') !== false) {
        echo "✅ generation_years field موجود\n";
    } else {
        echo "❌ generation_years field غير موجود\n";
    }
    
    if (strpos($carGenerationContent, 'generation_display') !== false) {
        echo "✅ generation_display field موجود\n";
    } else {
        echo "❌ generation_display field غير موجود\n";
    }
} else {
    echo "❌ CarGeneration model غير موجود\n";
}

echo "\n=== اقتراحات الحل ===\n";
echo "1. تشغيل: php artisan route:clear\n";
echo "2. تشغيل: php artisan config:clear\n";
echo "3. تشغيل: php artisan cache:clear\n";
echo "4. إعادة تشغيل الخادم\n";

echo "\n=== اكتمل التشخيص ===\n";

?>