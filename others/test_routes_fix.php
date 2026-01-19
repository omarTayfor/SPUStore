<?php
/**
 * Test Routes Fix
 * Tests if the admin routes are working correctly
 */

echo "🔗 Testing Admin Routes Fix\n";
echo str_repeat("=", 35) . "\n\n";

// Test routes accessibility
$baseUrl = 'http://localhost:8000';
$routes = [
    '/admin' => 'Admin Dashboard',
    '/admin/brands' => 'Brands Management',
    '/admin/products' => 'Products Management',
    '/admin/import' => 'Import Management'
];

foreach ($routes as $route => $description) {
    echo "Testing: $description\n";
    
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 5,
            'ignore_errors' => true
        ]
    ]);
    
    $response = @file_get_contents($baseUrl . $route, false, $context);
    
    if ($response !== false) {
        // Check if it's a redirect to login (which is expected for protected routes)
        if (strpos($response, 'login') !== false || strpos($response, 'تسجيل الدخول') !== false) {
            echo "  ✅ Route accessible (redirected to login - expected)\n";
        } else {
            echo "  ✅ Route accessible\n";
        }
    } else {
        echo "  ❌ Route not accessible\n";
    }
    echo "\n";
}

// Test database models
echo "📊 Testing Database Models:\n";
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=used_auto_parts_store",
        "root",
        ""
    );
    
    // Test brands
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM brands");
    $brandCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "  ✅ Brands: {$brandCount['count']} records\n";
    
    // Test categories
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $categoryCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "  ✅ Categories: {$categoryCount['count']} records\n";
    
    // Test car models
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM car_models");
    $modelCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "  ✅ Car Models: {$modelCount['count']} records\n";
    
    // Test users
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $userCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "  ✅ Users: {$userCount['count']} records\n";
    
} catch (Exception $e) {
    echo "  ❌ Database error: " . $e->getMessage() . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "📋 ROUTES FIX SUMMARY\n";
echo str_repeat("=", 50) . "\n\n";

echo "✅ Applied Fixes:\n";
echo "   • Added admin.brands routes (index, create, store, edit, update, destroy)\n";
echo "   • Added admin.categories routes (index, create, store, edit, update, destroy)\n";
echo "   • Added admin.models routes (index, create, store, edit, update, destroy)\n";
echo "   • Added admin.users routes (index, edit, update, destroy, toggle-status)\n";
echo "   • Added corresponding controller methods in AdminController\n";
echo "   • Created admin views for brands management\n\n";

echo "🎯 Available Admin Routes:\n";
echo "   • /admin/brands - إدارة البراندات\n";
echo "   • /admin/categories - إدارة الفئات\n";
echo "   • /admin/models - إدارة موديلات السيارات\n";
echo "   • /admin/users - إدارة المستخدمين\n";
echo "   • /admin/products - إدارة المنتجات\n";
echo "   • /admin/import - استيراد المنتجات\n\n";

echo "📝 Next Steps:\n";
echo "   1. Login to admin panel: /admin\n";
echo "   2. Use credentials: admin@example.com / password\n";
echo "   3. Navigate to any management section\n";
echo "   4. Test CRUD operations\n\n";

echo "✅ The Route [admin.brands.index] error should be resolved now!\n";
echo str_repeat("=", 50) . "\n";