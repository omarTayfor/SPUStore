<?php

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Create a request for testing
$request = Illuminate\Http\Request::create('/', 'GET');
$response = $kernel->handle($request);

// Boot the application
$app->boot();

echo "=== Testing Brand Delete Functionality ===\n\n";

try {
    // Test database connection
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=used_auto_parts_store', 'root', '');
    echo "✅ Database connection successful\n";
    
    // Check if brands table exists and has data
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM brands");
    $brandCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "📊 Total brands in database: $brandCount\n";
    
    if ($brandCount > 0) {
        // Get a sample brand
        $stmt = $pdo->query("SELECT * FROM brands LIMIT 1");
        $brand = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "🏷️ Sample brand: {$brand['name']} (ID: {$brand['id']})\n";
        
        // Check products count for this brand
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE brand_id = ?");
        $stmt->execute([$brand['id']]);
        $productCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "📦 Products for this brand: $productCount\n";
    }
    
    // Check if the route exists
    echo "\n=== Checking Routes ===\n";
    $routes = app('router')->getRoutes();
    $brandRoutes = [];
    
    foreach ($routes as $route) {
        if (strpos($route->getName() ?? '', 'admin.brands') !== false) {
            $brandRoutes[] = [
                'name' => $route->getName(),
                'uri' => $route->uri(),
                'methods' => implode('|', $route->methods())
            ];
        }
    }
    
    foreach ($brandRoutes as $route) {
        echo "🔗 {$route['name']}: {$route['methods']} {$route['uri']}\n";
    }
    
    // Test the AdminController exists and has the method
    echo "\n=== Checking Controller ===\n";
    if (class_exists('App\Http\Controllers\Admin\AdminController')) {
        echo "✅ AdminController exists\n";
        
        $controller = new App\Http\Controllers\Admin\AdminController();
        if (method_exists($controller, 'destroyBrand')) {
            echo "✅ destroyBrand method exists\n";
        } else {
            echo "❌ destroyBrand method missing\n";
        }
    } else {
        echo "❌ AdminController not found\n";
    }
    
    // Check CSRF token functionality
    echo "\n=== Checking CSRF ===\n";
    if (function_exists('csrf_token')) {
        $token = csrf_token();
        echo "✅ CSRF token generated: " . substr($token, 0, 10) . "...\n";
    } else {
        echo "❌ CSRF token function not available\n";
    }
    
    // Test form submission simulation
    echo "\n=== Testing Form Submission ===\n";
    
    if ($brandCount > 0) {
        // Create a test request to simulate form submission
        $testRequest = new Illuminate\Http\Request();
        $testRequest->setMethod('DELETE');
        $testRequest->headers->set('X-CSRF-TOKEN', csrf_token());
        
        echo "✅ Test DELETE request created\n";
        echo "🔒 CSRF token set in headers\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "📍 File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
}

echo "\n=== Debug Complete ===\n";