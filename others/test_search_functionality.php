<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use App\Http\Controllers\SearchController;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing Search Functionality ===\n\n";

// Test 1: Basic search functionality
echo "1. Testing basic search with 'engine':\n";
$request = new Request(['q' => 'engine']);
$controller = new SearchController();

try {
    $response = $controller->ajax($request);
    $data = json_decode($response->getContent(), true);
    echo "   - Found {$data['pagination']['total']} results\n";
    echo "   - Has results: " . ($data['has_results'] ? 'Yes' : 'No') . "\n";
    if ($data['has_results']) {
        echo "   - First product: " . $data['products'][0]['name'] . "\n";
    }
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 2: Brand filter
echo "2. Testing brand filter:\n";
$firstBrand = Brand::first();
if ($firstBrand) {
    $request = new Request(['brand_id' => $firstBrand->id]);
    try {
        $response = $controller->ajax($request);
        $data = json_decode($response->getContent(), true);
        echo "   - Brand: {$firstBrand->name}\n";
        echo "   - Found {$data['pagination']['total']} results\n";
        echo "   - Has results: " . ($data['has_results'] ? 'Yes' : 'No') . "\n";
    } catch (Exception $e) {
        echo "   - Error: " . $e->getMessage() . "\n";
    }
} else {
    echo "   - No brands found in database\n";
}

echo "\n";

// Test 3: Price range filter
echo "3. Testing price range filter:\n";
$request = new Request(['min_price' => 50, 'max_price' => 200]);
try {
    $response = $controller->ajax($request);
    $data = json_decode($response->getContent(), true);
    echo "   - Price range: $50 - $200\n";
    echo "   - Found {$data['pagination']['total']} results\n";
    echo "   - Has results: " . ($data['has_results'] ? 'Yes' : 'No') . "\n";
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 4: Sorting functionality
echo "4. Testing sorting by price:\n";
$request = new Request(['sort_by' => 'price']);
try {
    $response = $controller->ajax($request);
    $data = json_decode($response->getContent(), true);
    echo "   - Sort by: Price (Low to High)\n";
    echo "   - Found {$data['pagination']['total']} results\n";
    if ($data['has_results'] && count($data['products']) >= 2) {
        $firstPrice = $data['products'][0]['price'];
        $secondPrice = $data['products'][1]['price'];
        echo "   - First product price: $" . number_format($firstPrice, 2) . "\n";
        echo "   - Second product price: $" . number_format($secondPrice, 2) . "\n";
        echo "   - Correctly sorted: " . ($firstPrice <= $secondPrice ? 'Yes' : 'No') . "\n";
    }
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 5: Search suggestions
echo "5. Testing search suggestions:\n";
$request = new Request(['q' => 'en']);
try {
    $response = $controller->suggestions($request);
    $data = json_decode($response->getContent(), true);
    echo "   - Search term: 'en'\n";
    echo "   - Found " . count($data) . " suggestions\n";
    if (count($data) > 0) {
        echo "   - First suggestion: " . $data[0]['text'] . " (Type: " . $data[0]['type'] . ")\n";
    }
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 6: Filter options
echo "6. Testing filter options:\n";
try {
    $view = $controller->index(new Request());
    echo "   - Search page loaded successfully\n";
    echo "   - View name: products.search\n";
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test 7: Database relationships
echo "7. Testing database relationships:\n";
$product = Product::with(['brand', 'model', 'category', 'primaryImage'])->first();
if ($product) {
    echo "   - Product: {$product->name}\n";
    echo "   - Brand: " . ($product->brand ? $product->brand->name : 'None') . "\n";
    echo "   - Model: " . ($product->model ? $product->model->name : 'None') . "\n";
    echo "   - Category: " . ($product->category ? $product->category->name : 'None') . "\n";
    echo "   - Has primary image: " . ($product->primaryImage ? 'Yes' : 'No') . "\n";
} else {
    echo "   - No products found\n";
}

echo "\n=== Search Functionality Test Complete ===\n";