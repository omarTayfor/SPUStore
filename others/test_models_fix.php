<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

use Illuminate\Http\Request;

echo "=== Testing Models Loading Fix ===\n\n";

// Test different brand IDs
$testBrands = [1, 2, 3]; // Ford, Toyota, Honda

foreach ($testBrands as $brandId) {
    echo "Testing Brand ID: $brandId\n";
    
    // Test the admin route
    $request = Request::create("/admin/brands/{$brandId}/models", 'GET');
    
    try {
        $response = $kernel->handle($request);
        
        echo "Status: " . $response->getStatusCode() . "\n";
        
        if ($response->getStatusCode() === 200) {
            $models = json_decode($response->getContent(), true);
            echo "Models found: " . count($models) . "\n";
            
            foreach ($models as $model) {
                echo "  - {$model['name']} (ID: {$model['id']})\n";
            }
        } else {
            echo "Error: " . $response->getContent() . "\n";
        }
        
    } catch (Exception $e) {
        echo "Exception: " . $e->getMessage() . "\n";
    }
    
    echo "\n" . str_repeat('-', 40) . "\n\n";
}

echo "=== Test Complete ===\n";