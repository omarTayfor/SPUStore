<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use App\Http\Controllers\SearchController;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing Search API Endpoints ===\n\n";

$controller = new SearchController();

// Test AJAX search endpoint
echo "1. Testing AJAX search endpoint:\n";
$request = new Request(['q' => 'ford', 'sort_by' => 'price']);
try {
    $response = $controller->ajax($request);
    $data = json_decode($response->getContent(), true);
    
    echo "   - Status: Success\n";
    echo "   - Total results: {$data['pagination']['total']}\n";
    echo "   - Current page: {$data['pagination']['current_page']}\n";
    echo "   - Per page: {$data['pagination']['per_page']}\n";
    echo "   - Has results: " . ($data['has_results'] ? 'Yes' : 'No') . "\n";
    
    if ($data['has_results']) {
        $product = $data['products'][0];
        echo "   - First product name: {$product['name']}\n";
        echo "   - First product price: $" . number_format($product['price'], 2) . "\n";
        echo "   - First product SKU: {$product['sku']}\n";
        echo "   - Brand: " . ($product['brand'] ? $product['brand']['name'] : 'None') . "\n";
    }
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test suggestions endpoint
echo "2. Testing suggestions endpoint:\n";
$request = new Request(['q' => 'ford']);
try {
    $response = $controller->suggestions($request);
    $data = json_decode($response->getContent(), true);
    
    echo "   - Status: Success\n";
    echo "   - Number of suggestions: " . count($data) . "\n";
    
    foreach ($data as $index => $suggestion) {
        echo "   - Suggestion " . ($index + 1) . ": {$suggestion['text']} (Type: {$suggestion['type']})\n";
    }
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test complex search with multiple filters
echo "3. Testing complex search with multiple filters:\n";
$request = new Request([
    'q' => 'engine',
    'brand_id' => 1, // Ford
    'min_price' => 50,
    'max_price' => 300,
    'sort_by' => 'price_desc',
    'in_stock' => '1'
]);

try {
    $response = $controller->ajax($request);
    $data = json_decode($response->getContent(), true);
    
    echo "   - Search term: 'engine'\n";
    echo "   - Brand filter: Ford (ID: 1)\n";
    echo "   - Price range: $50 - $300\n";
    echo "   - Sort by: Price (High to Low)\n";
    echo "   - In stock only: Yes\n";
    echo "   - Results found: {$data['pagination']['total']}\n";
    echo "   - Has results: " . ($data['has_results'] ? 'Yes' : 'No') . "\n";
    
    if ($data['has_results'] && count($data['products']) >= 2) {
        $firstPrice = $data['products'][0]['price'];
        $lastPrice = end($data['products'])['price'];
        echo "   - Highest price: $" . number_format($firstPrice, 2) . "\n";
        echo "   - Lowest price: $" . number_format($lastPrice, 2) . "\n";
        echo "   - Correctly sorted (desc): " . ($firstPrice >= $lastPrice ? 'Yes' : 'No') . "\n";
    }
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test empty search
echo "4. Testing empty search (no results):\n";
$request = new Request(['q' => 'nonexistentpart12345']);
try {
    $response = $controller->ajax($request);
    $data = json_decode($response->getContent(), true);
    
    echo "   - Search term: 'nonexistentpart12345'\n";
    echo "   - Results found: {$data['pagination']['total']}\n";
    echo "   - Has results: " . ($data['has_results'] ? 'Yes' : 'No') . "\n";
    echo "   - Response structure valid: " . (isset($data['products']) && isset($data['pagination']) ? 'Yes' : 'No') . "\n";
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test year filter
echo "5. Testing year filter:\n";
$request = new Request(['year' => '2015']);
try {
    $response = $controller->ajax($request);
    $data = json_decode($response->getContent(), true);
    
    echo "   - Year filter: 2015\n";
    echo "   - Results found: {$data['pagination']['total']}\n";
    echo "   - Has results: " . ($data['has_results'] ? 'Yes' : 'No') . "\n";
    
    if ($data['has_results']) {
        $product = $data['products'][0];
        echo "   - First product: {$product['name']}\n";
        echo "   - Production years: {$product['production_years']}\n";
        echo "   - Contains 2015: " . (strpos($product['production_years'], '2015') !== false ? 'Yes' : 'No') . "\n";
    }
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n=== Search API Test Complete ===\n";