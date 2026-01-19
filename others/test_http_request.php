<?php

echo "Testing HTTP request to product page:\n";

// Test the URL directly using cURL
$url = 'http://127.0.0.1:8000/products/FT0510HR';
echo "Testing URL: {$url}\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_HEADER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "✗ cURL Error: {$error}\n";
    echo "This might mean the server is not running on 127.0.0.1:8000\n";
    echo "Please start the server with: php artisan serve\n";
} else {
    echo "HTTP Status Code: {$httpCode}\n";
    
    if ($httpCode == 200) {
        echo "✓ Request successful!\n";
        
        // Extract headers and body
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $headers = substr($response, 0, $headerSize);
        $body = substr($response, $headerSize);
        
        // Check if the response contains expected content
        if (strpos($body, 'Headlight Right') !== false) {
            echo "✓ Product name found in response\n";
        } else {
            echo "✗ Product name not found in response\n";
        }
        
        if (strpos($body, 'FT0510HR') !== false) {
            echo "✓ Product SKU found in response\n";
        } else {
            echo "✗ Product SKU not found in response\n";
        }
        
    } else {
        echo "✗ Request failed with HTTP {$httpCode}\n";
        
        // Show first 500 characters of response for debugging
        $preview = substr($response, 0, 500);
        echo "Response preview:\n{$preview}\n";
    }
}

echo "\nDone.\n";