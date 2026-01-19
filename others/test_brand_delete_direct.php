<?php

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Boot the application
$app->boot();

echo "=== Testing Brand Delete Direct Access ===\n\n";

try {
    // Test database connection
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=used_auto_parts_store', 'root', '');
    echo "✅ Database connection successful\n";
    
    // Get brands with product counts
    $stmt = $pdo->query("
        SELECT b.*, COUNT(p.id) as products_count 
        FROM brands b 
        LEFT JOIN products p ON b.id = p.brand_id 
        GROUP BY b.id 
        ORDER BY b.name
    ");
    $brands = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "📊 Available brands:\n";
    foreach ($brands as $brand) {
        echo "  - {$brand['name']} (ID: {$brand['id']}) - {$brand['products_count']} products\n";
    }
    
    // Test the admin brands page access
    echo "\n=== Testing Page Access ===\n";
    
    // Create a GET request to the brands index page
    $request = Illuminate\Http\Request::create('/admin/brands', 'GET');
    $request->headers->set('Accept', 'text/html');
    
    try {
        $response = $kernel->handle($request);
        echo "✅ Admin brands page accessible (Status: {$response->getStatusCode()})\n";
        
        // Check if the response contains the delete form
        $content = $response->getContent();
        if (strpos($content, 'method="POST"') !== false && strpos($content, '@method(\'DELETE\')') !== false) {
            echo "✅ Delete forms found in page\n";
        } else {
            echo "❌ Delete forms not found in page\n";
        }
        
        if (strpos($content, 'csrf_token()') !== false || strpos($content, '@csrf') !== false) {
            echo "✅ CSRF tokens found in page\n";
        } else {
            echo "❌ CSRF tokens not found in page\n";
        }
        
    } catch (Exception $e) {
        echo "❌ Error accessing admin brands page: " . $e->getMessage() . "\n";
    }
    
    // Test creating a test brand for deletion
    echo "\n=== Creating Test Brand ===\n";
    
    $testBrandName = 'Test Brand ' . time();
    $stmt = $pdo->prepare("INSERT INTO brands (name, slug, created_at, updated_at) VALUES (?, ?, NOW(), NOW())");
    $stmt->execute([$testBrandName, \Illuminate\Support\Str::slug($testBrandName)]);
    $testBrandId = $pdo->lastInsertId();
    
    echo "✅ Test brand created: $testBrandName (ID: $testBrandId)\n";
    
    // Test the delete functionality using the controller directly
    echo "\n=== Testing Delete Controller ===\n";
    
    $brand = App\Models\Brand::find($testBrandId);
    if ($brand) {
        echo "✅ Test brand found in database\n";
        
        // Create controller instance
        $controller = new App\Http\Controllers\Admin\AdminController();
        
        // Test the destroy method
        try {
            $result = $controller->destroyBrand($brand);
            echo "✅ destroyBrand method executed successfully\n";
            echo "📝 Result type: " . get_class($result) . "\n";
            
            // Check if brand was actually deleted
            $deletedBrand = App\Models\Brand::find($testBrandId);
            if (!$deletedBrand) {
                echo "✅ Brand successfully deleted from database\n";
            } else {
                echo "❌ Brand still exists in database\n";
            }
            
        } catch (Exception $e) {
            echo "❌ Error in destroyBrand method: " . $e->getMessage() . "\n";
        }
    } else {
        echo "❌ Test brand not found\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "📍 File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
}

echo "\n=== Test Complete ===\n";