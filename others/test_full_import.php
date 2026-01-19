<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\ProductImportService;

// Test importing the full CSV file
$importService = new ProductImportService();

echo "Testing Full CSV Import...\n";
echo "==========================\n\n";

// Read the CSV file
$csvFile = 'import/sample_products.csv';

if (!file_exists($csvFile)) {
    echo "Error: CSV file not found at {$csvFile}\n";
    exit(1);
}

$csvData = [];
if (($handle = fopen($csvFile, 'r')) !== false) {
    // Read header row
    $header = fgetcsv($handle);
    $header = array_map('trim', $header);
    $header = array_map('strtolower', $header);
    
    echo "CSV Headers: " . implode(', ', $header) . "\n\n";
    
    // Read data rows
    while (($row = fgetcsv($handle)) !== false) {
        if (count($row) === count($header)) {
            $csvData[] = array_combine($header, $row);
        }
    }
    
    fclose($handle);
}

echo "Found " . count($csvData) . " products in CSV file\n\n";

// Import the data
try {
    $results = $importService->importFromCSV($csvData);
    
    echo "Import Results:\n";
    echo "- Success: {$results['success']}\n";
    echo "- Errors: {$results['errors']}\n\n";
    
    if (!empty($results['messages'])) {
        echo "Messages:\n";
        foreach ($results['messages'] as $message) {
            echo "  * {$message}\n";
        }
        echo "\n";
    }
    
    // Show database statistics
    echo "Database Statistics:\n";
    echo "- Total Products: " . \App\Models\Product::count() . "\n";
    echo "- Total Brands: " . \App\Models\Brand::count() . "\n";
    echo "- Total Models: " . \App\Models\CarModel::count() . "\n";
    echo "- Total Categories: " . \App\Models\Category::count() . "\n\n";
    
    // Show some sample products
    echo "Sample Products Created:\n";
    $products = \App\Models\Product::with(['brand', 'model', 'category'])->limit(5)->get();
    
    foreach ($products as $product) {
        echo "- {$product->name}\n";
        echo "  SKU: {$product->sku}\n";
        echo "  Brand: {$product->brand->name}\n";
        echo "  Model: {$product->model->name}\n";
        echo "  Category: {$product->category->name}\n";
        echo "  Price: \${$product->price}\n";
        echo "  Stock: {$product->stock_quantity}\n\n";
    }
    
} catch (Exception $e) {
    echo "Error during import: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "Full import test completed!\n";