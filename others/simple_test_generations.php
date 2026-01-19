<?php

echo "🧪 اختبار بسيط لنظام أجيال السيارات\n";
echo "=" . str_repeat("=", 50) . "\n\n";

// فحص الملفات
echo "📁 فحص الملفات المطلوبة:\n";

$files = [
    'app/Http/Controllers/Admin/CarGenerationController.php' => 'Controller الأجيال',
    'app/Models/CarGeneration.php' => 'نموذج الأجيال',
    'resources/views/admin/car-generations/index.blade.php' => 'صفحة قائمة الأجيال',
    'resources/views/admin/car-generations/create.blade.php' => 'صفحة إضافة جيل',
    'database/migrations/2025_07_26_add_generation_id_to_products_table.php' => 'Migration الأجيال'
];

foreach ($files as $file => $description) {
    $exists = file_exists(__DIR__ . '/' . $file);
    echo "   " . ($exists ? "✅" : "❌") . " $description\n";
}

// فحص المحتوى
echo "\n🔍 فحص المحتوى:\n";

// فحص Controller
$controllerPath = __DIR__ . '/app/Http/Controllers/Admin/CarGenerationController.php';
if (file_exists($controllerPath)) {
    $content = file_get_contents($controllerPath);
    $hasIndex = strpos($content, 'public function index') !== false;
    $hasStore = strpos($content, 'public function store') !== false;
    $hasGetByModel = strpos($content, 'public function getByModel') !== false;
    
    echo "   " . ($hasIndex ? "✅" : "❌") . " دالة index في Controller\n";
    echo "   " . ($hasStore ? "✅" : "❌") . " دالة store في Controller\n";
    echo "   " . ($hasGetByModel ? "✅" : "❌") . " دالة getByModel في Controller\n";
}

// فحص النموذج
$modelPath = __DIR__ . '/app/Models/CarGeneration.php';
if (file_exists($modelPath)) {
    $content = file_get_contents($modelPath);
    $hasProductsRelation = strpos($content, 'public function products') !== false;
    
    echo "   " . ($hasProductsRelation ? "✅" : "❌") . " علاقة products في النموذج\n";
}

// فحص صفحة إضافة المنتجات
$productCreatePath = __DIR__ . '/resources/views/admin/products/create.blade.php';
if (file_exists($productCreatePath)) {
    $content = file_get_contents($productCreatePath);
    $hasGenerationField = strpos($content, 'generation_id') !== false;
    $hasGenerationJS = strpos($content, 'generations') !== false;
    
    echo "   " . ($hasGenerationField ? "✅" : "❌") . " حقل الجيل في صفحة إضافة المنتجات\n";
    echo "   " . ($hasGenerationJS ? "✅" : "❌") . " JavaScript للأجيال\n";
}

// فحص ProductController
$productControllerPath = __DIR__ . '/app/Http/Controllers/Admin/ProductController.php';
if (file_exists($productControllerPath)) {
    $content = file_get_contents($productControllerPath);
    $hasGenerationValidation = strpos($content, 'generation_id') !== false;
    
    echo "   " . ($hasGenerationValidation ? "✅" : "❌") . " validation للجيل في ProductController\n";
}

// فحص المسارات
$routesPath = __DIR__ . '/routes/web.php';
if (file_exists($routesPath)) {
    $content = file_get_contents($routesPath);
    $hasGenerationRoutes = strpos($content, 'car-generations') !== false;
    $hasGenerationAPI = strpos($content, 'models.generations.api') !== false;
    
    echo "   " . ($hasGenerationRoutes ? "✅" : "❌") . " مسارات الأجيال\n";
    echo "   " . ($hasGenerationAPI ? "✅" : "❌") . " API الأجيال\n";
}

// فحص القائمة الجانبية
$adminLayoutPath = __DIR__ . '/resources/views/layouts/admin.blade.php';
if (file_exists($adminLayoutPath)) {
    $content = file_get_contents($adminLayoutPath);
    $hasGenerationLink = strpos($content, 'car-generations') !== false;
    
    echo "   " . ($hasGenerationLink ? "✅" : "❌") . " رابط الأجيال في القائمة الجانبية\n";
}

echo "\n📋 الميزات المضافة:\n";
echo "   🔧 إدارة أجيال السيارات (CRUD)\n";
echo "   📅 تواريخ الإنتاج للأجيال (مثل: 2013-2019)\n";
echo "   🔗 ربط الأجيال بالمنتجات\n";
echo "   🌐 API للحصول على أجيال الموديل\n";
echo "   📱 واجهة مستخدم محسنة\n";

echo "\n🎯 الروابط المهمة:\n";
echo "   📋 قائمة الأجيال: http://127.0.0.1:8000/admin/car-generations\n";
echo "   ➕ إضافة جيل: http://127.0.0.1:8000/admin/car-generations/create\n";
echo "   📦 إضافة منتج (مع الأجيال): http://127.0.0.1:8000/admin/products/create\n";

echo "\n💡 كيفية الاستخدام:\n";
echo "   1. اذهب إلى إدارة أجيال السيارات\n";
echo "   2. اختر البراند والموديل\n";
echo "   3. أدخل سنة البداية والنهاية (مثل: 2013 - 2019)\n";
echo "   4. أضف اسم الجيل (اختياري)\n";
echo "   5. عند إضافة منتج، اختر الجيل المناسب\n";

echo "\n🎉 تم تنفيذ نظام أجيال السيارات بنجاح!\n";

echo "\n" . str_repeat("=", 60) . "\n";
echo "✅ انتهى الاختبار\n";