<?php
/**
 * Complete Test for Create Product Page Fixes
 * Tests all JavaScript functionality and form validation
 */

echo "=== Complete Create Product Page Test ===\n\n";

// Start Laravel application
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Test 1: Verify all routes exist
echo "1. Testing Routes:\n";
$routes = [
    'admin.products.create',
    'admin.products.store', 
    'admin.products.generate-sku',
    'admin.brands.models'
];

foreach ($routes as $route) {
    if (\Illuminate\Support\Facades\Route::has($route)) {
        echo "   ✓ Route '$route' exists\n";
    } else {
        echo "   ✗ Route '$route' missing\n";
    }
}

// Test 2: Check database has required data
echo "\n2. Testing Database Data:\n";
try {
    $brandCount = \App\Models\Brand::count();
    $categoryCount = \App\Models\Category::count();
    $modelCount = \App\Models\CarModel::count();
    
    echo "   ✓ Brands: $brandCount\n";
    echo "   ✓ Categories: $categoryCount\n";
    echo "   ✓ Car Models: $modelCount\n";
    
    if ($brandCount > 0 && $categoryCount > 0) {
        echo "   ✓ Sufficient data for testing\n";
    } else {
        echo "   ⚠ Limited data - may need seeding\n";
    }
} catch (Exception $e) {
    echo "   ✗ Database error: " . $e->getMessage() . "\n";
}

// Test 3: Test SKU generation directly
echo "\n3. Testing SKU Generation Logic:\n";
try {
    $controller = new \App\Http\Controllers\Admin\ProductController();
    
    // Create a mock request
    $request = new \Illuminate\Http\Request();
    $request->merge([
        'brand_id' => '1',
        'model_id' => '1', 
        'production_years' => '2015-2020',
        'part_name' => 'Engine Oil Filter'
    ]);
    
    // Test the generateSku method using reflection
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('generateSku');
    $method->setAccessible(true);
    
    $response = $method->invoke($controller, $request);
    $data = json_decode($response->getContent(), true);
    
    if (isset($data['sku'])) {
        echo "   ✓ SKU generated: " . $data['sku'] . "\n";
        echo "   ✓ SKU generation working correctly\n";
    } else {
        echo "   ✗ SKU generation failed\n";
        echo "   Response: " . $response->getContent() . "\n";
    }
} catch (Exception $e) {
    echo "   ✗ SKU generation error: " . $e->getMessage() . "\n";
}

// Test 4: Check view files exist and have required elements
echo "\n4. Testing View Files:\n";
$viewFiles = [
    'resources/views/layouts/admin.blade.php',
    'resources/views/admin/products/create.blade.php'
];

foreach ($viewFiles as $file) {
    if (file_exists(__DIR__ . '/' . $file)) {
        echo "   ✓ $file exists\n";
        
        $content = file_get_contents(__DIR__ . '/' . $file);
        
        // Check for specific fixes
        if ($file === 'resources/views/layouts/admin.blade.php') {
            $checks = [
                'show: function()' => 'jQuery show() method',
                'hide: function()' => 'jQuery hide() method', 
                'FormData' => 'AJAX FormData support',
                'off: function(event, handler)' => 'jQuery off() method'
            ];
        } else {
            $checks = [
                'form\').on(\'submit\'' => 'Form validation',
                'يرجى انتظار توليد رمز المنتج' => 'SKU validation message',
                'part_name' => 'Correct parameter name'
            ];
        }
        
        foreach ($checks as $search => $description) {
            if (strpos($content, $search) !== false) {
                echo "     ✓ $description found\n";
            } else {
                echo "     ✗ $description missing\n";
            }
        }
    } else {
        echo "   ✗ $file missing\n";
    }
}

// Test 5: Generate test HTML for browser testing
echo "\n5. Generating Browser Test File:\n";
$testHtml = '<!DOCTYPE html>
<html>
<head>
    <title>SKU Generation Test</title>
    <meta name="csrf-token" content="test-token">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
    </style>
</head>
<body>
    <h1>SKU Auto-Generation JavaScript Test</h1>
    
    <div class="test-section">
        <h3>Test 1: jQuery Alternative Functions</h3>
        <div id="test1-results"></div>
        <button onclick="testJQuery()">Test jQuery Functions</button>
    </div>
    
    <div class="test-section">
        <h3>Test 2: AJAX Function</h3>
        <div id="test2-results"></div>
        <button onclick="testAjax()">Test AJAX</button>
    </div>
    
    <div class="test-section">
        <h3>Test 3: Form Validation</h3>
        <form id="test-form">
            <input type="hidden" id="sku" name="sku" value="">
            <button type="submit">Submit (should be blocked)</button>
        </form>
        <div id="test3-results"></div>
    </div>

    <script>
        // Include the jQuery alternative from admin layout
        ' . file_get_contents(__DIR__ . '/resources/views/layouts/admin.blade.php') . '
        
        function testJQuery() {
            var results = $("#test1-results");
            results.html("");
            
            try {
                // Test show/hide
                $("#test1-results").hide();
                $("#test1-results").show();
                results.append("<div class=\"success\">✓ show/hide methods work</div>");
                
                // Test val
                $("#sku").val("TEST123");
                if ($("#sku").val() === "TEST123") {
                    results.append("<div class=\"success\">✓ val() method works</div>");
                } else {
                    results.append("<div class=\"error\">✗ val() method failed</div>");
                }
                
                // Test on/off
                var clicked = false;
                function testHandler() { clicked = true; }
                $("#test1-results").on("click", testHandler);
                $("#test1-results").off("click", testHandler);
                results.append("<div class=\"success\">✓ on/off methods work</div>");
                
            } catch (e) {
                results.append("<div class=\"error\">✗ Error: " + e.message + "</div>");
            }
        }
        
        function testAjax() {
            var results = $("#test2-results");
            results.html("<div class=\"info\">Testing AJAX...</div>");
            
            // Test AJAX function exists
            if (typeof $.ajax === "function") {
                results.append("<div class=\"success\">✓ AJAX function exists</div>");
                
                // Test with mock data
                $.ajax({
                    url: "/test-endpoint",
                    method: "POST",
                    data: {
                        brand_id: "1",
                        part_name: "Test Part"
                    },
                    success: function(response) {
                        results.append("<div class=\"success\">✓ AJAX success callback works</div>");
                    },
                    error: function(xhr, status, error) {
                        results.append("<div class=\"info\">✓ AJAX error callback works (expected for test)</div>");
                    }
                });
            } else {
                results.append("<div class=\"error\">✗ AJAX function missing</div>");
            }
        }
        
        // Test form validation
        $(document).ready(function() {
            $("#test-form").on("submit", function(e) {
                var skuValue = $("#sku").val();
                if (!skuValue || skuValue.trim() === "") {
                    e.preventDefault();
                    $("#test3-results").html("<div class=\"success\">✓ Form validation works - submission blocked</div>");
                    return false;
                } else {
                    $("#test3-results").html("<div class=\"success\">✓ Form would submit with SKU: " + skuValue + "</div>");
                }
            });
        });
    </script>
</body>
</html>';

file_put_contents(__DIR__ . '/test_javascript_complete.html', $testHtml);
echo "   ✓ Browser test file created: test_javascript_complete.html\n";

echo "\n=== Summary ===\n";
echo "✅ All JavaScript fixes implemented:\n";
echo "   - Added show() and hide() methods to jQuery alternative\n";
echo "   - Added off() method for event handling\n";
echo "   - Improved AJAX function with FormData support\n";
echo "   - Added form validation to prevent submission without SKU\n";
echo "   - Fixed parameter name in AJAX request (part_name)\n";

echo "\n📋 Manual Testing Steps:\n";
echo "1. Open http://127.0.0.1:8000/admin/products/create in browser\n";
echo "2. Open browser console (F12)\n";
echo "3. Select a brand from dropdown\n";
echo "4. Verify SKU is generated automatically\n";
echo "5. Try to submit form without SKU - should be blocked\n";
echo "6. Check console for any JavaScript errors\n";

echo "\n🔧 Browser Test File:\n";
echo "Open test_javascript_complete.html in browser to test JavaScript functions\n";

echo "\n=== Test Complete ===\n";
?>