<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

echo "=== Testing Product Details Page Rendering ===\n\n";

try {
    // Get a sample product
    $product = App\Models\Product::with(['brand', 'model', 'category', 'images'])->first();
    
    if (!$product) {
        echo "✗ No products found in database\n";
        exit(1);
    }
    
    echo "Testing with product: {$product->name}\n";
    echo "SKU: {$product->sku}\n\n";
    
    // Create a request to the product show page
    $request = Request::create("/products/{$product->sku}", 'GET');
    $response = $kernel->handle($request);
    
    echo "Response Status: " . $response->getStatusCode() . "\n";
    
    if ($response->getStatusCode() === 200) {
        echo "✓ Product page loads successfully\n";
        
        $content = $response->getContent();
        
        // Check for key elements in the rendered HTML
        $checks = [
            'product-title' => 'Product title section',
            'main-product-image' => 'Main product image',
            'price' => 'Price display',
            'compatibility-section' => 'Car compatibility section',
            'btn btn-primary' => 'Add to cart button',
            'btn btn-outline-danger' => 'Wishlist button',
            'share-section' => 'Share section',
            'breadcrumb' => 'Breadcrumb navigation',
            'imageModal' => 'Image zoom modal',
            $product->name => 'Product name in content',
            $product->sku => 'Product SKU in content',
            number_format($product->price, 2) => 'Product price in content'
        ];
        
        echo "\nChecking rendered content:\n";
        foreach ($checks as $needle => $description) {
            if (strpos($content, $needle) !== false) {
                echo "  ✓ $description found\n";
            } else {
                echo "  ✗ $description missing\n";
            }
        }
        
        // Check for related products if they exist
        $relatedProductsCount = App\Models\Product::where('brand_id', $product->brand_id)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->count();
            
        if ($relatedProductsCount > 0) {
            if (strpos($content, 'related_products') !== false || strpos($content, 'Related Products') !== false) {
                echo "  ✓ Related products section found\n";
            } else {
                echo "  ✗ Related products section missing\n";
            }
        } else {
            echo "  ℹ No related products available for testing\n";
        }
        
        // Check for responsive design elements
        $responsiveChecks = [
            'col-lg-6' => 'Bootstrap responsive columns',
            'btn-lg' => 'Large buttons for mobile',
            'img-fluid' => 'Responsive images',
            'container' => 'Bootstrap container'
        ];
        
        echo "\nChecking responsive design elements:\n";
        foreach ($responsiveChecks as $needle => $description) {
            if (strpos($content, $needle) !== false) {
                echo "  ✓ $description found\n";
            } else {
                echo "  ✗ $description missing\n";
            }
        }
        
        // Check for RTL support
        if (strpos($content, 'dir=') !== false) {
            echo "  ✓ RTL direction support found\n";
        } else {
            echo "  ✗ RTL direction support missing\n";
        }
        
        // Check for JavaScript functionality
        $jsChecks = [
            'changeMainImage' => 'Image gallery functionality',
            'addToCart' => 'Add to cart functionality',
            'toggleWishlist' => 'Wishlist functionality',
            'shareProduct' => 'Share functionality',
            'copyProductLink' => 'Copy link functionality'
        ];
        
        echo "\nChecking JavaScript functionality:\n";
        foreach ($jsChecks as $needle => $description) {
            if (strpos($content, $needle) !== false) {
                echo "  ✓ $description found\n";
            } else {
                echo "  ✗ $description missing\n";
            }
        }
        
        // Save a sample of the rendered HTML for manual inspection
        $sampleFile = __DIR__ . '/test_product_page_sample.html';
        file_put_contents($sampleFile, $content);
        echo "\n✓ Full rendered HTML saved to: test_product_page_sample.html\n";
        
    } else {
        echo "✗ Product page failed to load\n";
        echo "Response content: " . $response->getContent() . "\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error testing product page: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\n=== Manual Testing Instructions ===\n";
echo "1. Start the Laravel server: php artisan serve\n";
echo "2. Visit: http://localhost:8000/products/{$product->sku}\n";
echo "3. Test the following features:\n";
echo "   • Image gallery and zoom functionality\n";
echo "   • Add to cart button\n";
echo "   • Add to wishlist button\n";
echo "   • Share buttons (Facebook, Twitter, WhatsApp, Copy link)\n";
echo "   • Related products section\n";
echo "   • Responsive design on different screen sizes\n";
echo "   • RTL layout when switching to Arabic\n";

$kernel->terminate($request, $response);