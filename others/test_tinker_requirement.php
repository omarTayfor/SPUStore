<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\ProductImportService;

// Test error handling with invalid CSV data
$importService = new ProductImportService();

echo "Testing Error Handling in CSV Import...\n";
echo "=======================================\n\n";

// Test data with various errors
$invalidCsvData = [
    // Missing brand
    [
        'brand' => '',
        'model' => 'Taurus',
        'production_years' => '2013-2019',
        'part_name' => 'Engine',
        'category' => 'Engine Parts',
        'price' => '1500.00'
    ],
    // Missing model
    [
        'brand' => 'Ford',
        'model' => '',
        'production_years' => '2013-2019',
        'part_name' => 'Engine',
        'category' => 'Engine Parts',
        'price' => '1500.00'
    ],
    // Invalid production years
    [
        'brand' => 'Ford',
        'model' => 'Taurus',
        'production_years' => 'invalid-year',
        'part_name' => 'Engine',
        'category' => 'Engine Parts',
        'price' => '1500.00'
    ],
    // Missing part name
    [
        'brand' => 'Ford',
        'model' => 'Taurus',
        'production_years' => '2013-2019',
        'part_name' => '',
        'category' => 'Engine Parts',
        'price' => '1500.00'
    ],
    // Valid data for comparison
    [
        'brand' => 'Ford',
        'model' => 'Mustang',
        'production_years' => '2015-2020',
        'part_name' => 'Exhaust System',
        'category' => 'Exhaust Parts',
        'price' => '500.00',
        'description' => 'Complete exhaust system',
        'stock_quantity' => '1'
    ]
];

echo "Testing with " . count($invalidCsvData) . " rows (4 invalid, 1 valid)...\n\n";

try {
    $results = $importService->importFromCSV($invalidCsvData);
    
    echo "Import Results:\n";
    echo "- Success: {$results['success']}\n";
    echo "- Errors: {$results['errors']}\n\n";
    
    echo "Detailed Messages:\n";
    foreach ($results['messages'] as $message) {
        if (strpos($message, 'Error') !== false || strpos($message, 'Row') !== false) {
            echo "  ❌ {$message}\n";
        } else {
            echo "  ✅ {$message}\n";
        }
    }
    
    echo "\n";
    
    // Test specific SKU generation scenarios
    echo "Testing SKU Generation Edge Cases:\n";
    echo "==================================\n";
    
    // Test with BMW 3 Series (multi-word model with number)
    $bmwData = [
        'brand' => 'BMW',
        'model' => '3 Series',
        'production_years' => '2015-2019',
        'part_name' => 'Brake Disc',
        'category' => 'Brake System'
    ];
    
    $bmwSku = $importService->generateSKU($bmwData);
    $bmwName = $importService->generateProductName($bmwData);
    
    echo "BMW 3 Series:\n";
    echo "  Name: {$bmwName}\n";
    echo "  SKU: {$bmwSku}\n\n";
    
    // Test with Land Rover Range Rover (multiple words in both brand and model)
    $landRoverData = [
        'brand' => 'Land Rover',
        'model' => 'Range Rover Sport',
        'production_years' => '2010-2015',
        'part_name' => 'Air Suspension',
        'category' => 'Suspension System'
    ];
    
    $lrSku = $importService->generateSKU($landRoverData);
    $lrName = $importService->generateProductName($landRoverData);
    
    echo "Land Rover Range Rover Sport:\n";
    echo "  Name: {$lrName}\n";
    echo "  SKU: {$lrSku}\n\n";
    
    // Test single year format
    $singleYearData = [
        'brand' => 'Tesla',
        'model' => 'Model S',
        'production_years' => '2020',
        'part_name' => 'Battery Pack',
        'category' => 'Electrical System'
    ];
    
    $teslaSku = $importService->generateSKU($singleYearData);
    $teslaName = $importService->generateProductName($singleYearData);
    
    echo "Tesla Model S (single year):\n";
    echo "  Name: {$teslaName}\n";
    echo "  SKU: {$teslaSku}\n\n";
    
} catch (Exception $e) {
    echo "Error during testing: " . $e->getMessage() . "\n";
}

echo "Error handling test completed!\n";