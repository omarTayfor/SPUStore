<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\ProductImportService;

// Test the import service
$importService = new ProductImportService();

// Sample CSV data
$csvData = [
    [
        'brand' => 'Ford',
        'model' => 'Taurus',
        'production_years' => '2013-2019',
        'part_name' => 'Engine',
        'category' => 'Engine Parts',
        'price' => '1500.00',
        'description' => 'Used engine in good condition',
        'stock_quantity' => '1'
    ],
    [
        'brand' => 'Toyota',
        'model' => 'Camry',
        'production_years' => '2015-2020',
        'part_name' => 'Brake Pad',
        'category' => 'Brake System',
        'price' => '85.00',
        'description' => 'Front brake pads set',
        'stock_quantity' => '5'
    ]
];

echo "Testing Product Import Service...\n";
echo "================================\n\n";

// Test product name generation
echo "1. Testing Product Name Generation:\n";
$productName1 = $importService->generateProductName($csvData[0]);
echo "Ford Taurus data -> {$productName1}\n";

$productName2 = $importService->generateProductName($csvData[1]);
echo "Toyota Camry data -> {$productName2}\n\n";

// Test SKU generation
echo "2. Testing SKU Generation:\n";
$sku1 = $importService->generateSKU($csvData[0]);
echo "Ford Taurus data -> {$sku1}\n";

$sku2 = $importService->generateSKU($csvData[1]);
echo "Toyota Camry data -> {$sku2}\n\n";

// Test CSV import
echo "3. Testing CSV Import:\n";
try {
    $results = $importService->importFromCSV($csvData);
    
    echo "Import Results:\n";
    echo "- Success: {$results['success']}\n";
    echo "- Errors: {$results['errors']}\n";
    echo "- Messages:\n";
    
    foreach ($results['messages'] as $message) {
        echo "  * {$message}\n";
    }
    
    echo "\n4. Checking Database:\n";
    
    // Check products
    $products = \App\Models\Product::all();
    echo "Total products in database: " . $products->count() . "\n";
    
    foreach ($products as $product) {
        echo "- {$product->name} (SKU: {$product->sku}, Price: \${$product->price})\n";
    }
    
    // Check brands
    $brands = \App\Models\Brand::all();
    echo "\nTotal brands in database: " . $brands->count() . "\n";
    foreach ($brands as $brand) {
        echo "- {$brand->name}\n";
    }
    
    // Check models
    $models = \App\Models\CarModel::all();
    echo "\nTotal car models in database: " . $models->count() . "\n";
    foreach ($models as $model) {
        echo "- {$model->name} (Brand: {$model->brand->name})\n";
    }
    
    // Check categories
    $categories = \App\Models\Category::all();
    echo "\nTotal categories in database: " . $categories->count() . "\n";
    foreach ($categories as $category) {
        echo "- {$category->name}\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTest completed successfully!\n";