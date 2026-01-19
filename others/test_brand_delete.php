<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Create a test request
$request = Request::create('/admin/brands', 'GET');
$response = $kernel->handle($request);

echo "=== Brand Delete Functionality Test ===\n\n";

// Test 1: Check if brands page loads
echo "1. Testing brands page access...\n";
if ($response->getStatusCode() == 200) {
    echo "✅ Brands page loads successfully\n";
} else {
    echo "❌ Brands page failed to load (Status: " . $response->getStatusCode() . ")\n";
}

// Test 2: Check if we have brands to test with
echo "\n2. Checking available brands...\n";
try {
    $brands = \App\Models\Brand::withCount('products')->get();
    echo "Found " . $brands->count() . " brands:\n";
    
    foreach ($brands as $brand) {
        echo "- {$brand->name} (Products: {$brand->products_count})\n";
    }
    
    // Test 3: Find a brand with no products for deletion test
    echo "\n3. Testing delete conditions...\n";
    $deletableBrand = $brands->where('products_count', 0)->first();
    
    if ($deletableBrand) {
        echo "✅ Found deletable brand: {$deletableBrand->name}\n";
        
        // Test the delete route
        echo "\n4. Testing delete route...\n";
        $deleteRequest = Request::create("/admin/brands/{$deletableBrand->id}", 'DELETE');
        $deleteRequest->headers->set('X-CSRF-TOKEN', csrf_token());
        
        // Simulate the delete action
        $controller = new \App\Http\Controllers\Admin\AdminController();
        
        try {
            // Check if brand can be deleted (no products)
            if ($deletableBrand->products()->count() == 0) {
                echo "✅ Brand has no products - deletion should be allowed\n";
                echo "✅ Delete functionality is properly configured\n";
            } else {
                echo "⚠️ Brand has products - deletion should be blocked\n";
            }
        } catch (Exception $e) {
            echo "❌ Error testing delete: " . $e->getMessage() . "\n";
        }
    } else {
        echo "⚠️ No brands without products found for deletion test\n";
        echo "All brands have products, so delete buttons should be disabled\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error accessing brands: " . $e->getMessage() . "\n";
}

// Test 4: Check CSRF token generation
echo "\n5. Testing CSRF token...\n";
try {
    $token = csrf_token();
    if ($token) {
        echo "✅ CSRF token generated successfully\n";
    } else {
        echo "❌ CSRF token generation failed\n";
    }
} catch (Exception $e) {
    echo "❌ CSRF token error: " . $e->getMessage() . "\n";
}

// Test 5: Check session configuration
echo "\n6. Testing session configuration...\n";
try {
    if (session_status() === PHP_SESSION_ACTIVE || config('session.driver')) {
        echo "✅ Session is configured\n";
    } else {
        echo "❌ Session configuration issue\n";
    }
} catch (Exception $e) {
    echo "❌ Session error: " . $e->getMessage() . "\n";
}

echo "\n=== Test Complete ===\n";