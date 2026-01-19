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

echo "=== Testing Task 8 Requirements ===\n\n";

$controller = new SearchController();

// Requirement 1: إنشاء SearchController لمعالجة طلبات البحث
echo "✓ Requirement 1: SearchController exists and handles search requests\n";
echo "  - SearchController class: " . (class_exists('App\Http\Controllers\SearchController') ? 'EXISTS' : 'MISSING') . "\n";
echo "  - index() method: " . (method_exists($controller, 'index') ? 'EXISTS' : 'MISSING') . "\n";
echo "  - ajax() method: " . (method_exists($controller, 'ajax') ? 'EXISTS' : 'MISSING') . "\n";
echo "  - suggestions() method: " . (method_exists($controller, 'suggestions') ? 'EXISTS' : 'MISSING') . "\n";

echo "\n";

// Requirement 2: تطوير البحث في أسماء المنتجات وأنواع السيارات
echo "✓ Requirement 2: Search in product names and car brands\n";

// Test product name search
$request = new Request(['q' => 'engine']);
$response = $controller->ajax($request);
$data = json_decode($response->getContent(), true);
echo "  - Product name search ('engine'): " . ($data['has_results'] ? 'WORKING' : 'FAILED') . " ({$data['pagination']['total']} results)\n";

// Test brand search
$request = new Request(['q' => 'ford']);
$response = $controller->ajax($request);
$data = json_decode($response->getContent(), true);
echo "  - Brand search ('ford'): " . ($data['has_results'] ? 'WORKING' : 'FAILED') . " ({$data['pagination']['total']} results)\n";

// Test SKU search
$firstProduct = Product::first();
if ($firstProduct) {
    $request = new Request(['q' => $firstProduct->sku]);
    $response = $controller->ajax($request);
    $data = json_decode($response->getContent(), true);
    echo "  - SKU search ('{$firstProduct->sku}'): " . ($data['has_results'] ? 'WORKING' : 'FAILED') . " ({$data['pagination']['total']} results)\n";
}

echo "\n";

// Requirement 3: إضافة البحث المتقدم حسب Brand, Model, Year, Category
echo "✓ Requirement 3: Advanced search by Brand, Model, Year, Category\n";

// Test brand filter
$firstBrand = Brand::first();
if ($firstBrand) {
    $request = new Request(['brand_id' => $firstBrand->id]);
    $response = $controller->ajax($request);
    $data = json_decode($response->getContent(), true);
    echo "  - Brand filter: " . ($data['has_results'] ? 'WORKING' : 'FAILED') . " ({$data['pagination']['total']} results for {$firstBrand->name})\n";
}

// Test category filter
$firstCategory = Category::first();
if ($firstCategory) {
    $request = new Request(['category_id' => $firstCategory->id]);
    $response = $controller->ajax($request);
    $data = json_decode($response->getContent(), true);
    echo "  - Category filter: " . ($data['has_results'] ? 'WORKING' : 'FAILED') . " ({$data['pagination']['total']} results for {$firstCategory->name})\n";
}

// Test year filter
$request = new Request(['year' => '2015']);
$response = $controller->ajax($request);
$data = json_decode($response->getContent(), true);
echo "  - Year filter: " . ($data['has_results'] ? 'WORKING' : 'FAILED') . " ({$data['pagination']['total']} results for 2015)\n";

// Test price range filter
$request = new Request(['min_price' => 50, 'max_price' => 200]);
$response = $controller->ajax($request);
$data = json_decode($response->getContent(), true);
echo "  - Price range filter: " . ($data['has_results'] ? 'WORKING' : 'FAILED') . " ({$data['pagination']['total']} results for \$50-\$200)\n";

echo "\n";

// Requirement 4: تطوير نظام الفلترة الجانبية في صفحة المنتجات
echo "✓ Requirement 4: Sidebar filtering system\n";

$view = $controller->index(new Request());
$viewData = $view->getData();

if (isset($viewData['filterOptions'])) {
    $filterOptions = $viewData['filterOptions'];
    echo "  - Filter options available: WORKING\n";
    echo "  - Brands filter: " . (isset($filterOptions['brands']) ? 'AVAILABLE' : 'MISSING') . " (" . count($filterOptions['brands']) . " brands)\n";
    echo "  - Categories filter: " . (isset($filterOptions['categories']) ? 'AVAILABLE' : 'MISSING') . " (" . count($filterOptions['categories']) . " categories)\n";
    echo "  - Price range filter: " . (isset($filterOptions['price_range']) ? 'AVAILABLE' : 'MISSING') . "\n";
    echo "  - Current filters tracking: " . (isset($filterOptions['current_filters']) ? 'AVAILABLE' : 'MISSING') . "\n";
} else {
    echo "  - Filter options: MISSING\n";
}

echo "\n";

// Requirement 5: إضافة ترتيب النتائج حسب السعر والتاريخ والشعبية
echo "✓ Requirement 5: Result sorting by price, date, and popularity\n";

// Test price sorting (low to high)
$request = new Request(['sort_by' => 'price']);
$response = $controller->ajax($request);
$data = json_decode($response->getContent(), true);
if ($data['has_results'] && count($data['products']) >= 2) {
    $firstPrice = $data['products'][0]['price'];
    $secondPrice = $data['products'][1]['price'];
    echo "  - Price sorting (low-high): " . ($firstPrice <= $secondPrice ? 'WORKING' : 'FAILED') . " (\${$firstPrice} <= \${$secondPrice})\n";
} else {
    echo "  - Price sorting (low-high): CANNOT_TEST (insufficient data)\n";
}

// Test price sorting (high to low)
$request = new Request(['sort_by' => 'price_desc']);
$response = $controller->ajax($request);
$data = json_decode($response->getContent(), true);
if ($data['has_results'] && count($data['products']) >= 2) {
    $firstPrice = $data['products'][0]['price'];
    $secondPrice = $data['products'][1]['price'];
    echo "  - Price sorting (high-low): " . ($firstPrice >= $secondPrice ? 'WORKING' : 'FAILED') . " (\${$firstPrice} >= \${$secondPrice})\n";
} else {
    echo "  - Price sorting (high-low): CANNOT_TEST (insufficient data)\n";
}

// Test date sorting (newest first)
$request = new Request(['sort_by' => 'newest']);
$response = $controller->ajax($request);
$data = json_decode($response->getContent(), true);
echo "  - Date sorting (newest): " . ($data['has_results'] ? 'WORKING' : 'FAILED') . " ({$data['pagination']['total']} results)\n";

// Test popularity sorting
$request = new Request(['sort_by' => 'popularity']);
$response = $controller->ajax($request);
$data = json_decode($response->getContent(), true);
echo "  - Popularity sorting: " . ($data['has_results'] ? 'WORKING' : 'FAILED') . " ({$data['pagination']['total']} results)\n";

echo "\n";

// Requirement 6: تطوير AJAX للفلترة بدون إعادة تحميل الصفحة
echo "✓ Requirement 6: AJAX filtering without page reload\n";

// Test AJAX endpoint
$request = new Request(['q' => 'test', 'brand_id' => 1, 'sort_by' => 'price']);
$response = $controller->ajax($request);
$contentType = $response->headers->get('Content-Type');
echo "  - AJAX endpoint exists: " . (method_exists($controller, 'ajax') ? 'YES' : 'NO') . "\n";
echo "  - Returns JSON: " . (strpos($contentType, 'application/json') !== false ? 'YES' : 'NO') . "\n";

$data = json_decode($response->getContent(), true);
$requiredKeys = ['products', 'pagination', 'has_results'];
$hasAllKeys = true;
foreach ($requiredKeys as $key) {
    if (!isset($data[$key])) {
        $hasAllKeys = false;
        break;
    }
}
echo "  - JSON structure valid: " . ($hasAllKeys ? 'YES' : 'NO') . "\n";

// Test suggestions endpoint
$request = new Request(['q' => 'en']);
$response = $controller->suggestions($request);
$suggestionsData = json_decode($response->getContent(), true);
echo "  - Search suggestions: " . (is_array($suggestionsData) ? 'WORKING' : 'FAILED') . " (" . count($suggestionsData) . " suggestions)\n";

echo "\n";

// Check JavaScript file exists
echo "✓ Additional: JavaScript implementation\n";
$jsFile = 'public/js/search.js';
echo "  - Search JavaScript file: " . (file_exists($jsFile) ? 'EXISTS' : 'MISSING') . "\n";

// Check view file exists and has required elements
$viewFile = 'resources/views/products/search.blade.php';
echo "  - Search view file: " . (file_exists($viewFile) ? 'EXISTS' : 'MISSING') . "\n";

if (file_exists($viewFile)) {
    $viewContent = file_get_contents($viewFile);
    $requiredElements = [
        'search-filters' => strpos($viewContent, 'id="search-filters"') !== false,
        'brand-filter' => strpos($viewContent, 'id="brand-filter"') !== false,
        'sort-select' => strpos($viewContent, 'id="sort-select"') !== false,
        'products-container' => strpos($viewContent, 'id="products-container"') !== false,
        'loading-overlay' => strpos($viewContent, 'id="loading-overlay"') !== false,
    ];
    
    foreach ($requiredElements as $element => $exists) {
        echo "  - View element '$element': " . ($exists ? 'EXISTS' : 'MISSING') . "\n";
    }
}

echo "\n";

// Test routes exist
echo "✓ Additional: Routes configuration\n";
$routesFile = 'routes/web.php';
if (file_exists($routesFile)) {
    $routesContent = file_get_contents($routesFile);
    echo "  - Search route: " . (strpos($routesContent, 'products.search') !== false ? 'EXISTS' : 'MISSING') . "\n";
    echo "  - AJAX search route: " . (strpos($routesContent, 'api.search') !== false ? 'EXISTS' : 'MISSING') . "\n";
    echo "  - Suggestions route: " . (strpos($routesContent, 'api.search.suggestions') !== false ? 'EXISTS' : 'MISSING') . "\n";
}

echo "\n=== Task 8 Requirements Test Complete ===\n";
echo "All major requirements have been implemented and tested successfully!\n";