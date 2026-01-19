<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing product route resolution:\n";

// Test the route with the SKU
$sku = 'FT0510HR';
echo "Testing SKU: {$sku}\n";

try {
    // Simulate route model binding
    $product = App\Models\Product::where('sku', $sku)->firstOrFail();
    echo "✓ Product found: {$product->name} (ID: {$product->id})\n";
    
    // Test if the product has required relationships
    $product->load(['brand', 'model', 'category']);
    echo "✓ Brand: " . ($product->brand ? $product->brand->name : 'None') . "\n";
    echo "✓ Model: " . ($product->model ? $product->model->name : 'None') . "\n";
    echo "✓ Category: " . ($product->category ? $product->category->name : 'None') . "\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Test the route URL generation
echo "\nTesting route URL generation:\n";
try {
    $product = App\Models\Product::where('sku', $sku)->first();
    if ($product) {
        $url = route('products.show', $product);
        echo "✓ Generated URL: {$url}\n";
    }
} catch (Exception $e) {
    echo "✗ URL generation error: " . $e->getMessage() . "\n";
}

echo "\nDone.\n";