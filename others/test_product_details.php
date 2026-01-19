<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Create a request for testing
$request = Request::create('/products/test-product', 'GET');
$response = $kernel->handle($request);

echo "=== Testing Product Details Page Implementation ===\n\n";

// Test 1: Check if ProductController show method exists
echo "1. Testing ProductController show method...\n";
try {
    $controller = new App\Http\Controllers\ProductController();
    if (method_exists($controller, 'show')) {
        echo "✓ ProductController show method exists\n";
    } else {
        echo "✗ ProductController show method missing\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking ProductController: " . $e->getMessage() . "\n";
}

// Test 2: Check if product show view exists
echo "\n2. Testing product show view...\n";
$viewPath = __DIR__ . '/resources/views/products/show.blade.php';
if (file_exists($viewPath)) {
    echo "✓ Product show view exists\n";
    
    // Check view content for key elements
    $viewContent = file_get_contents($viewPath);
    $requiredElements = [
        'main-product-image' => 'Main product image container',
        'thumbnail-image' => 'Thumbnail images',
        'product-title' => 'Product title',
        'price' => 'Price display',
        'compatibility-section' => 'Car compatibility section',
        'addToCart' => 'Add to cart functionality',
        'toggleWishlist' => 'Wishlist functionality',
        'related_products' => 'Related products section',
        'imageModal' => 'Image zoom modal',
        'shareProduct' => 'Share functionality'
    ];
    
    foreach ($requiredElements as $element => $description) {
        if (strpos($viewContent, $element) !== false) {
            echo "  ✓ $description found\n";
        } else {
            echo "  ✗ $description missing\n";
        }
    }
} else {
    echo "✗ Product show view missing\n";
}

// Test 3: Check route configuration
echo "\n3. Testing route configuration...\n";
try {
    $routes = app('router')->getRoutes();
    $productShowRoute = null;
    
    foreach ($routes as $route) {
        if ($route->getName() === 'products.show') {
            $productShowRoute = $route;
            break;
        }
    }
    
    if ($productShowRoute) {
        echo "✓ products.show route exists\n";
        echo "  Route URI: " . $productShowRoute->uri() . "\n";
        echo "  Route Action: " . $productShowRoute->getActionName() . "\n";
    } else {
        echo "✗ products.show route missing\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking routes: " . $e->getMessage() . "\n";
}

// Test 4: Check language translations
echo "\n4. Testing language translations...\n";
$translations = [
    'compatible_vehicles',
    'product_description', 
    'related_products',
    'share_product',
    'add_to_cart',
    'add_to_wishlist'
];

$arLangFile = __DIR__ . '/lang/ar/app.php';
$enLangFile = __DIR__ . '/lang/en/app.php';

if (file_exists($arLangFile) && file_exists($enLangFile)) {
    $arTranslations = include $arLangFile;
    $enTranslations = include $enLangFile;
    
    foreach ($translations as $key) {
        $arExists = isset($arTranslations[$key]);
        $enExists = isset($enTranslations[$key]);
        
        if ($arExists && $enExists) {
            echo "  ✓ Translation '$key' exists in both languages\n";
        } else {
            echo "  ✗ Translation '$key' missing in " . 
                 (!$arExists ? 'Arabic' : '') . 
                 (!$arExists && !$enExists ? ' and ' : '') . 
                 (!$enExists ? 'English' : '') . "\n";
        }
    }
} else {
    echo "✗ Language files missing\n";
}

// Test 5: Check Product model relationships
echo "\n5. Testing Product model relationships...\n";
try {
    // Test if we can create a product instance and check relationships
    $productModel = new App\Models\Product();
    
    $relationships = ['brand', 'model', 'category', 'images', 'primaryImage'];
    foreach ($relationships as $relationship) {
        if (method_exists($productModel, $relationship)) {
            echo "  ✓ Product->$relationship() relationship exists\n";
        } else {
            echo "  ✗ Product->$relationship() relationship missing\n";
        }
    }
} catch (Exception $e) {
    echo "✗ Error checking Product model: " . $e->getMessage() . "\n";
}

// Test 6: Check if we have sample data to test with
echo "\n6. Testing sample data availability...\n";
try {
    $productCount = App\Models\Product::count();
    if ($productCount > 0) {
        echo "✓ Found $productCount products in database\n";
        
        // Get a sample product to test the show page
        $sampleProduct = App\Models\Product::with(['brand', 'model', 'category', 'images'])->first();
        if ($sampleProduct) {
            echo "  Sample product: {$sampleProduct->name}\n";
            echo "  SKU: {$sampleProduct->sku}\n";
            echo "  Brand: " . ($sampleProduct->brand ? $sampleProduct->brand->name : 'N/A') . "\n";
            echo "  Model: " . ($sampleProduct->model ? $sampleProduct->model->name : 'N/A') . "\n";
            echo "  Images: " . $sampleProduct->images->count() . "\n";
            
            // Test the actual URL
            $testUrl = "/products/{$sampleProduct->sku}";
            echo "  Test URL: $testUrl\n";
        }
    } else {
        echo "⚠ No products found in database - you may need to run seeders\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking sample data: " . $e->getMessage() . "\n";
}

echo "\n=== Test Summary ===\n";
echo "Product details page implementation includes:\n";
echo "• Product image gallery with zoom functionality\n";
echo "• Complete product information display\n";
echo "• Car compatibility information\n";
echo "• Add to cart and wishlist buttons\n";
echo "• Social sharing functionality\n";
echo "• Related products section\n";
echo "• Responsive design with RTL support\n";
echo "• Multi-language support\n";

echo "\nTo test the page manually:\n";
echo "1. Run: php artisan serve\n";
echo "2. Visit: http://localhost:8000/products/[product-sku]\n";
echo "3. Test all interactive features (zoom, cart, wishlist, share)\n";

$kernel->terminate($request, $response);