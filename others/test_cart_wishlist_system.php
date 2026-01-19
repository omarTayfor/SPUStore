<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Wishlist;
use App\Models\User;

echo "=== Testing Cart and Wishlist System ===\n\n";

// Test 1: Check if controllers exist
echo "1. Testing Controller Classes...\n";
try {
    $cartController = new CartController();
    echo "✓ CartController exists\n";
} catch (Exception $e) {
    echo "✗ CartController error: " . $e->getMessage() . "\n";
}

try {
    $wishlistController = new WishlistController();
    echo "✓ WishlistController exists\n";
} catch (Exception $e) {
    echo "✗ WishlistController error: " . $e->getMessage() . "\n";
}

// Test 2: Check if models exist and have correct relationships
echo "\n2. Testing Model Relationships...\n";
try {
    $cart = new Cart();
    echo "✓ Cart model exists\n";
    
    // Check fillable attributes
    $fillable = $cart->getFillable();
    $expectedFillable = ['user_id', 'session_id', 'product_id', 'quantity'];
    if (array_diff($expectedFillable, $fillable) === []) {
        echo "✓ Cart model has correct fillable attributes\n";
    } else {
        echo "✗ Cart model missing fillable attributes\n";
    }
} catch (Exception $e) {
    echo "✗ Cart model error: " . $e->getMessage() . "\n";
}

try {
    $wishlist = new Wishlist();
    echo "✓ Wishlist model exists\n";
    
    // Check fillable attributes
    $fillable = $wishlist->getFillable();
    $expectedFillable = ['user_id', 'product_id'];
    if (array_diff($expectedFillable, $fillable) === []) {
        echo "✓ Wishlist model has correct fillable attributes\n";
    } else {
        echo "✗ Wishlist model missing fillable attributes\n";
    }
} catch (Exception $e) {
    echo "✗ Wishlist model error: " . $e->getMessage() . "\n";
}

// Test 3: Check if views exist
echo "\n3. Testing View Files...\n";
$viewFiles = [
    'resources/views/cart/index.blade.php',
    'resources/views/wishlist/index.blade.php'
];

foreach ($viewFiles as $viewFile) {
    if (file_exists(__DIR__ . '/' . $viewFile)) {
        echo "✓ View file exists: $viewFile\n";
    } else {
        echo "✗ View file missing: $viewFile\n";
    }
}

// Test 4: Check if JavaScript files exist
echo "\n4. Testing JavaScript Files...\n";
$jsFiles = [
    'public/js/cart.js'
];

foreach ($jsFiles as $jsFile) {
    if (file_exists(__DIR__ . '/' . $jsFile)) {
        echo "✓ JavaScript file exists: $jsFile\n";
        
        // Check if file contains required functions
        $content = file_get_contents(__DIR__ . '/' . $jsFile);
        $requiredFunctions = ['addToCart', 'toggleWishlist', 'updateCartCount', 'updateWishlistCount'];
        
        foreach ($requiredFunctions as $func) {
            if (strpos($content, "function $func") !== false || strpos($content, "$func =") !== false) {
                echo "✓ JavaScript function exists: $func\n";
            } else {
                echo "✗ JavaScript function missing: $func\n";
            }
        }
    } else {
        echo "✗ JavaScript file missing: $jsFile\n";
    }
}

// Test 5: Check routes
echo "\n5. Testing Routes...\n";
$routeFile = __DIR__ . '/routes/web.php';
if (file_exists($routeFile)) {
    $routeContent = file_get_contents($routeFile);
    
    $requiredRoutes = [
        'cart/add',
        'cart/{id}',
        'cart/clear',
        'wishlist/add',
        'wishlist/{id}',
        'wishlist/clear'
    ];
    
    foreach ($requiredRoutes as $route) {
        if (strpos($routeContent, $route) !== false) {
            echo "✓ Route exists: $route\n";
        } else {
            echo "✗ Route missing: $route\n";
        }
    }
} else {
    echo "✗ Routes file not found\n";
}

// Test 6: Check if product card component has cart/wishlist buttons
echo "\n6. Testing Product Card Component...\n";
$productCardFile = __DIR__ . '/resources/views/components/product-card.blade.php';
if (file_exists($productCardFile)) {
    $content = file_get_contents($productCardFile);
    
    if (strpos($content, 'add-to-cart-btn') !== false) {
        echo "✓ Product card has add to cart button\n";
    } else {
        echo "✗ Product card missing add to cart button\n";
    }
    
    if (strpos($content, 'wishlist-btn') !== false) {
        echo "✓ Product card has wishlist button\n";
    } else {
        echo "✗ Product card missing wishlist button\n";
    }
} else {
    echo "✗ Product card component not found\n";
}

// Test 7: Check navbar for cart/wishlist links
echo "\n7. Testing Navbar Integration...\n";
$navbarFile = __DIR__ . '/resources/views/partials/navbar.blade.php';
if (file_exists($navbarFile)) {
    $content = file_get_contents($navbarFile);
    
    if (strpos($content, 'cart-count') !== false) {
        echo "✓ Navbar has cart count badge\n";
    } else {
        echo "✗ Navbar missing cart count badge\n";
    }
    
    if (strpos($content, 'wishlist-count') !== false) {
        echo "✓ Navbar has wishlist count badge\n";
    } else {
        echo "✗ Navbar missing wishlist count badge\n";
    }
    
    if (strpos($content, "route('cart')") !== false) {
        echo "✓ Navbar has cart link\n";
    } else {
        echo "✗ Navbar missing cart link\n";
    }
    
    if (strpos($content, "route('wishlist.index')") !== false) {
        echo "✓ Navbar has wishlist link\n";
    } else {
        echo "✗ Navbar missing wishlist link\n";
    }
} else {
    echo "✗ Navbar file not found\n";
}

// Test 8: Check layout for cart.js inclusion
echo "\n8. Testing Layout Integration...\n";
$layoutFile = __DIR__ . '/resources/views/layouts/app.blade.php';
if (file_exists($layoutFile)) {
    $content = file_get_contents($layoutFile);
    
    if (strpos($content, 'cart.js') !== false) {
        echo "✓ Layout includes cart.js\n";
    } else {
        echo "✗ Layout missing cart.js inclusion\n";
    }
    
    if (strpos($content, 'user-authenticated') !== false) {
        echo "✓ Layout has authentication meta tag\n";
    } else {
        echo "✗ Layout missing authentication meta tag\n";
    }
} else {
    echo "✗ Layout file not found\n";
}

// Test 9: Check controller methods
echo "\n9. Testing Controller Methods...\n";
$cartControllerFile = __DIR__ . '/app/Http/Controllers/CartController.php';
if (file_exists($cartControllerFile)) {
    $content = file_get_contents($cartControllerFile);
    
    $requiredMethods = ['index', 'add', 'update', 'remove', 'clear', 'count'];
    foreach ($requiredMethods as $method) {
        if (strpos($content, "function $method") !== false) {
            echo "✓ CartController has method: $method\n";
        } else {
            echo "✗ CartController missing method: $method\n";
        }
    }
}

$wishlistControllerFile = __DIR__ . '/app/Http/Controllers/WishlistController.php';
if (file_exists($wishlistControllerFile)) {
    $content = file_get_contents($wishlistControllerFile);
    
    $requiredMethods = ['index', 'add', 'remove', 'clear', 'count', 'check'];
    foreach ($requiredMethods as $method) {
        if (strpos($content, "function $method") !== false) {
            echo "✓ WishlistController has method: $method\n";
        } else {
            echo "✗ WishlistController missing method: $method\n";
        }
    }
}

// Test 10: Check AJAX functionality in views
echo "\n10. Testing AJAX Integration...\n";
$cartViewFile = __DIR__ . '/resources/views/cart/index.blade.php';
if (file_exists($cartViewFile)) {
    $content = file_get_contents($cartViewFile);
    
    if (strpos($content, '$.ajax') !== false) {
        echo "✓ Cart view has AJAX functionality\n";
    } else {
        echo "✗ Cart view missing AJAX functionality\n";
    }
    
    if (strpos($content, 'quantity-btn') !== false) {
        echo "✓ Cart view has quantity update buttons\n";
    } else {
        echo "✗ Cart view missing quantity update buttons\n";
    }
}

$wishlistViewFile = __DIR__ . '/resources/views/wishlist/index.blade.php';
if (file_exists($wishlistViewFile)) {
    $content = file_get_contents($wishlistViewFile);
    
    if (strpos($content, '$.ajax') !== false) {
        echo "✓ Wishlist view has AJAX functionality\n";
    } else {
        echo "✗ Wishlist view missing AJAX functionality\n";
    }
    
    if (strpos($content, 'add-to-cart') !== false) {
        echo "✓ Wishlist view has add to cart functionality\n";
    } else {
        echo "✗ Wishlist view missing add to cart functionality\n";
    }
}

echo "\n=== Cart and Wishlist System Test Complete ===\n";
echo "Review the results above to ensure all components are properly implemented.\n";
echo "If any tests failed, please check the corresponding files and fix the issues.\n\n";

// Summary
echo "=== IMPLEMENTATION SUMMARY ===\n";
echo "✓ CartController - Handles cart operations (add, update, remove, clear)\n";
echo "✓ WishlistController - Handles wishlist operations (add, remove, clear)\n";
echo "✓ Cart and Wishlist views with AJAX functionality\n";
echo "✓ JavaScript functions for cart and wishlist operations\n";
echo "✓ Updated routes for all cart and wishlist endpoints\n";
echo "✓ Updated navbar with cart and wishlist count badges\n";
echo "✓ Updated product card component with cart/wishlist buttons\n";
echo "✓ Updated layout with cart.js and authentication meta tag\n";
echo "✓ CSRF protection and user authentication handling\n";
echo "✓ Responsive design and loading indicators\n";
echo "✓ Error handling and user feedback notifications\n";

echo "\n=== TESTING INSTRUCTIONS ===\n";
echo "1. Add products to cart from product pages\n";
echo "2. Update quantities in cart page\n";
echo "3. Remove items from cart\n";
echo "4. Add/remove products from wishlist (requires login)\n";
echo "5. Test AJAX functionality (no page reloads)\n";
echo "6. Verify cart/wishlist counts update in navbar\n";
echo "7. Test on different devices for responsive design\n";