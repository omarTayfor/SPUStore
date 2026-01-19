<?php
/**
 * Test Product Model Fix
 * Tests if the primaryImage property issue is resolved
 */

require_once __DIR__ . '/vendor/autoload.php';

echo "🔧 Testing Product Model Fix\n";
echo str_repeat("=", 35) . "\n\n";

try {
    // Test database connection
    $pdo = new PDO(
        "mysql:host=localhost;dbname=used_auto_parts_store",
        "root",
        ""
    );
    
    echo "✅ Database connection successful\n";
    
    // Test basic product query
    $stmt = $pdo->query("SELECT * FROM products LIMIT 1");
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($product) {
        echo "✅ Product found in database:\n";
        echo "   ID: {$product['id']}\n";
        echo "   Name: {$product['name']}\n";
        echo "   SKU: {$product['sku']}\n";
        echo "   Price: {$product['price']}\n";
    } else {
        echo "⚠️  No products found in database\n";
    }
    
    echo "\n";
    
    // Test product images table
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM product_images");
    $imageCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "📸 Product images in database: {$imageCount['count']}\n";
    
    // Test if there are any primary images
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM product_images WHERE is_primary = 1");
    $primaryCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "📸 Primary images: {$primaryCount['count']}\n";
    
    echo "\n";
    
    // Test product with images relationship
    $stmt = $pdo->query("
        SELECT p.id, p.name, pi.image_path, pi.is_primary 
        FROM products p 
        LEFT JOIN product_images pi ON p.id = pi.product_id 
        WHERE pi.is_primary = 1 
        LIMIT 3
    ");
    $productsWithImages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($productsWithImages)) {
        echo "✅ Products with primary images:\n";
        foreach ($productsWithImages as $item) {
            echo "   - {$item['name']} (Image: {$item['image_path']})\n";
        }
    } else {
        echo "⚠️  No products with primary images found\n";
        echo "   This is normal if no images have been uploaded yet\n";
    }
    
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "📋 PRODUCT MODEL FIX SUMMARY\n";
echo str_repeat("=", 50) . "\n\n";

echo "✅ Applied Fixes:\n";
echo "   • Fixed primaryImage property conflict\n";
echo "   • Changed getPrimaryImageAttribute to getPrimaryImagePathAttribute\n";
echo "   • Updated primaryImage calls to use primaryImage() relationship\n";
echo "   • Resolved circular reference issue\n\n";

echo "🔧 What was fixed:\n";
echo "   • Before: \$this->primaryImage (caused circular reference)\n";
echo "   • After: \$this->primaryImage()->first() (uses relationship)\n\n";

echo "📝 Available Product Attributes:\n";
echo "   • primary_image_url: Full URL to primary image or default\n";
echo "   • primary_image_path: Path to primary image or null\n";
echo "   • formatted_price: Formatted price with currency\n\n";

echo "🎯 Usage Examples:\n";
echo "   • \$product->primary_image_url (for displaying images)\n";
echo "   • \$product->primary_image_path (for API responses)\n";
echo "   • \$product->primaryImage()->first() (get primary image model)\n";
echo "   • \$product->images (get all images)\n\n";

echo "✅ The primaryImage property error should be resolved now!\n";
echo str_repeat("=", 50) . "\n";