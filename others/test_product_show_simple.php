<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');

echo "Testing product show route:\n";

// Create a request for the product page
$request = Illuminate\Http\Request::create('/products/FT0510HR', 'GET');

try {
    $response = $kernel->handle($request);
    
    echo "Status Code: " . $response->getStatusCode() . "\n";
    
    if ($response->getStatusCode() === 200) {
        echo "✓ Route works successfully!\n";
        
        // Check if the response contains expected content
        $content = $response->getContent();
        if (strpos($content, 'Headlight Right') !== false) {
            echo "✓ Product name found in response\n";
        } else {
            echo "✗ Product name not found in response\n";
        }
        
        if (strpos($content, 'FT0510HR') !== false) {
            echo "✓ Product SKU found in response\n";
        } else {
            echo "✗ Product SKU not found in response\n";
        }
        
    } else {
        echo "✗ Route failed with status: " . $response->getStatusCode() . "\n";
        
        // Try to get error details
        if ($response->getStatusCode() === 404) {
            echo "404 Error - Product not found or route not matched\n";
        } elseif ($response->getStatusCode() === 500) {
            echo "500 Error - Server error\n";
            // Get the content to see the error
            $content = $response->getContent();
            if (strlen($content) < 1000) {
                echo "Error content: " . $content . "\n";
            }
        }
    }
    
} catch (Exception $e) {
    echo "✗ Exception: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "\nDone.\n";