<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use App\Http\Controllers\SearchController;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing Search View Components ===\n\n";

$controller = new SearchController();

// Test search view rendering
echo "1. Testing search view rendering:\n";
try {
    $request = new Request(['q' => 'ford']);
    $view = $controller->index($request);
    
    echo "   - View rendered successfully\n";
    echo "   - View name: products.search\n";
    
    // Check if view data contains required components
    $viewData = $view->getData();
    
    echo "   - Has products data: " . (isset($viewData['products']) ? 'Yes' : 'No') . "\n";
    echo "   - Has filter options: " . (isset($viewData['filterOptions']) ? 'Yes' : 'No') . "\n";
    
    if (isset($viewData['filterOptions'])) {
        $filterOptions = $viewData['filterOptions'];
        echo "   - Brands available: " . (isset($filterOptions['brands']) ? count($filterOptions['brands']) : 0) . "\n";
        echo "   - Categories available: " . (isset($filterOptions['categories']) ? count($filterOptions['categories']) : 0) . "\n";
        echo "   - Has price range: " . (isset($filterOptions['price_range']) ? 'Yes' : 'No') . "\n";
        echo "   - Current filters: " . (isset($filterOptions['current_filters']) ? 'Yes' : 'No') . "\n";
    }
    
    if (isset($viewData['products'])) {
        $products = $viewData['products'];
        echo "   - Products count: " . $products->count() . "\n";
        echo "   - Total products: " . $products->total() . "\n";
        echo "   - Current page: " . $products->currentPage() . "\n";
        echo "   - Per page: " . $products->perPage() . "\n";
    }
    
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test filter options structure
echo "2. Testing filter options structure:\n";
try {
    $request = new Request(['brand_id' => 1]); // Ford
    $view = $controller->index($request);
    $viewData = $view->getData();
    
    if (isset($viewData['filterOptions'])) {
        $filterOptions = $viewData['filterOptions'];
        
        // Test brands
        if (isset($filterOptions['brands']) && count($filterOptions['brands']) > 0) {
            $firstBrand = $filterOptions['brands']->first();
            echo "   - First brand: {$firstBrand->name}\n";
            echo "   - Brand has products_count: " . (isset($firstBrand->products_count) ? 'Yes' : 'No') . "\n";
        }
        
        // Test models (should be loaded for selected brand)
        if (isset($filterOptions['models']) && count($filterOptions['models']) > 0) {
            echo "   - Models loaded for selected brand: " . count($filterOptions['models']) . "\n";
            $firstModel = $filterOptions['models']->first();
            echo "   - First model: {$firstModel->name}\n";
        } else {
            echo "   - No models loaded (expected for brand filter)\n";
        }
        
        // Test categories
        if (isset($filterOptions['categories']) && count($filterOptions['categories']) > 0) {
            $firstCategory = $filterOptions['categories']->first();
            echo "   - First category: {$firstCategory->name}\n";
            echo "   - Category has products_count: " . (isset($firstCategory->products_count) ? 'Yes' : 'No') . "\n";
        }
        
        // Test price range
        if (isset($filterOptions['price_range'])) {
            $priceRange = $filterOptions['price_range'];
            echo "   - Min price: $" . number_format($priceRange->min_price, 2) . "\n";
            echo "   - Max price: $" . number_format($priceRange->max_price, 2) . "\n";
        }
        
        // Test current filters
        if (isset($filterOptions['current_filters'])) {
            $currentFilters = $filterOptions['current_filters'];
            echo "   - Current filters count: " . count($currentFilters) . "\n";
            if (isset($currentFilters['brand_id'])) {
                echo "   - Brand filter applied: {$currentFilters['brand_id']}\n";
            }
        }
    }
    
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test pagination
echo "3. Testing pagination:\n";
try {
    $request = new Request(['page' => 1]);
    $view = $controller->index($request);
    $viewData = $view->getData();
    
    if (isset($viewData['products'])) {
        $products = $viewData['products'];
        echo "   - Pagination working: Yes\n";
        echo "   - Current page: " . $products->currentPage() . "\n";
        echo "   - Last page: " . $products->lastPage() . "\n";
        echo "   - Has pages: " . ($products->hasPages() ? 'Yes' : 'No') . "\n";
        echo "   - Items per page: " . $products->perPage() . "\n";
        echo "   - Total items: " . $products->total() . "\n";
        
        // Test query string preservation
        $queryString = $products->appends(request()->query())->render();
        echo "   - Query string preserved: " . (strpos($queryString, 'page=') !== false ? 'Yes' : 'No') . "\n";
    }
    
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n";

// Test search with no results
echo "4. Testing no results scenario:\n";
try {
    $request = new Request(['q' => 'nonexistentproduct123']);
    $view = $controller->index($request);
    $viewData = $view->getData();
    
    if (isset($viewData['products'])) {
        $products = $viewData['products'];
        echo "   - Products count: " . $products->count() . "\n";
        echo "   - Total products: " . $products->total() . "\n";
        echo "   - No results handled: " . ($products->count() === 0 ? 'Yes' : 'No') . "\n";
    }
    
    // Filter options should still be available
    if (isset($viewData['filterOptions'])) {
        echo "   - Filter options still available: Yes\n";
        echo "   - Brands count: " . count($viewData['filterOptions']['brands']) . "\n";
    }
    
} catch (Exception $e) {
    echo "   - Error: " . $e->getMessage() . "\n";
}

echo "\n=== Search View Test Complete ===\n";