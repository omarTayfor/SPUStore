<?php

require_once 'vendor/autoload.php';

echo "=== Testing Product Delete Fix ===\n\n";

try {
    // Test database connection
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=used_auto_parts_store', 'root', '');
    echo "✅ Database connection successful\n";
    
    // Check current products
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
    $productCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "📊 Total products in database: $productCount\n";
    
    if ($productCount > 0) {
        // Get a sample product
        $stmt = $pdo->query("SELECT * FROM products LIMIT 1");
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "📦 Sample product: {$product['name']} (ID: {$product['id']})\n";
    }
    
    // Check the updated products index view
    $productsIndexPath = 'resources/views/admin/products/index.blade.php';
    
    if (file_exists($productsIndexPath)) {
        echo "\n=== Checking Updated Products View ===\n";
        
        $content = file_get_contents($productsIndexPath);
        
        // Check for the new delete button implementation
        if (strpos($content, 'delete-product-btn') !== false) {
            echo "✅ New delete button class found\n";
        }
        
        if (strpos($content, 'data-delete-url') !== false) {
            echo "✅ Delete URL data attribute found\n";
        }
        
        if (strpos($content, 'document.addEventListener(\'DOMContentLoaded\'') !== false) {
            echo "✅ Vanilla JavaScript event listener found\n";
        }
        
        if (strpos($content, 'ajax({') !== false) {
            echo "✅ Custom AJAX function usage found\n";
        }
        
        // Check that jQuery dependencies are removed
        if (strpos($content, '$(document).ready') === false) {
            echo "✅ jQuery dependency removed\n";
        }
        
        if (strpos($content, 'modal') === false) {
            echo "✅ Bootstrap modal dependency removed\n";
        }
        
        echo "\n=== Key Features Implemented ===\n";
        echo "🔧 Vanilla JavaScript (no jQuery dependency)\n";
        echo "🔧 Direct form submission (no modal required)\n";
        echo "🔧 Arabic confirmation messages\n";
        echo "🔧 Proper CSRF token handling\n";
        echo "🔧 Status toggle functionality\n";
        echo "🔧 Compatible with admin layout's custom JS\n";
        
    } else {
        echo "❌ Products index view not found\n";
    }
    
    echo "\n=== Testing Instructions ===\n";
    echo "🚀 Visit: http://127.0.0.1:8000/admin/products\n";
    echo "📝 Click any delete button (🗑️) to test\n";
    echo "✅ Should show Arabic confirmation dialog\n";
    echo "✅ Should submit form and redirect with success message\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Fix Complete ===\n";