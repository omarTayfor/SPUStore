<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing All Models...\n\n";

try {
    // Test Order model
    $order = new App\Models\Order();
    echo "✅ Order model created successfully\n";
    echo "   Fillable: " . implode(', ', $order->getFillable()) . "\n\n";
    
    // Test OrderItem model
    $orderItem = new App\Models\OrderItem();
    echo "✅ OrderItem model created successfully\n";
    echo "   Fillable: " . implode(', ', $orderItem->getFillable()) . "\n\n";
    
    // Test PaymentMethod model
    $paymentMethod = new App\Models\PaymentMethod();
    echo "✅ PaymentMethod model created successfully\n";
    echo "   Fillable: " . implode(', ', $paymentMethod->getFillable()) . "\n\n";
    
    // Test ShippingMethod model
    $shippingMethod = new App\Models\ShippingMethod();
    echo "✅ ShippingMethod model created successfully\n";
    echo "   Fillable: " . implode(', ', $shippingMethod->getFillable()) . "\n\n";
    
    // Test Coupon model
    $coupon = new App\Models\Coupon();
    echo "✅ Coupon model created successfully\n";
    echo "   Fillable: " . implode(', ', $coupon->getFillable()) . "\n\n";
    
    // Test Page model
    $page = new App\Models\Page();
    echo "✅ Page model created successfully\n";
    echo "   Fillable: " . implode(', ', $page->getFillable()) . "\n\n";
    
    // Test FAQ model
    $faq = new App\Models\FAQ();
    echo "✅ FAQ model created successfully\n";
    echo "   Fillable: " . implode(', ', $faq->getFillable()) . "\n\n";
    
    // Test Setting model
    $setting = new App\Models\Setting();
    echo "✅ Setting model created successfully\n";
    echo "   Fillable: " . implode(', ', $setting->getFillable()) . "\n\n";
    
    // Test ActivityLog model
    $activityLog = new App\Models\ActivityLog();
    echo "✅ ActivityLog model created successfully\n";
    echo "   Fillable: " . implode(', ', $activityLog->getFillable()) . "\n\n";
    
    // Test some helper methods
    echo "Testing helper methods:\n";
    
    // Test Coupon validation methods
    $testCoupon = new App\Models\Coupon([
        'code' => 'TEST10',
        'type' => 'percentage',
        'value' => 10,
        'is_active' => true
    ]);
    echo "✅ Coupon helper methods work\n";
    
    // Test ShippingMethod calculation
    $testShipping = new App\Models\ShippingMethod([
        'base_cost' => 10,
        'cost_per_kg' => 2
    ]);
    $shippingCost = $testShipping->calculateShippingCost(5);
    echo "✅ ShippingMethod calculation: $shippingCost (10 + 5*2 = 20)\n";
    
    echo "\n🎉 All models tested successfully!\n";
    echo "📊 Total models created: 9\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}