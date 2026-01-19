<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing direct route access:\n";

// Test if the product exists
$product = App\Models\Product::where('sku', 'FT0510HR')->first();
if ($product) {
    echo "✓ Product exists: {$product->name} (ID: {$product->id})\n";
} else {
    echo "✗ Product not found\n";
    exit(1);
}

// Test route generation
try {
    $url = route('products.show', $product);
    echo "✓ Route URL generated: {$url}\n";
} catch (Exception $e) {
    echo "✗ Route generation failed: " . $e->getMessage() . "\n";
}

// Test controller directly
try {
    $cacheService = new App\Services\CacheService();
    $controller = new App\Http\Controllers\ProductController($cacheService);
    
    echo "✓ Controller instantiated\n";
    
    $result = $controller->show($product);
    echo "✓ Controller method executed successfully\n";
    echo "Result type: " . get_class($result) . "\n";
    
    // Check if view data is correct
    $viewData = $result->getData();
    if (isset($viewData['product'])) {
        echo "✓ Product data passed to view: " . $viewData['product']->name . "\n";
    } else {
        echo "✗ Product data missing from view\n";
    }
    
} catch (Exception $e) {
    echo "✗ Controller test failed: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "\nDone.\n";