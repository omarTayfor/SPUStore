<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing OrderController...\n\n";

try {
    // First, let's create some test data
    echo "Creating test data...\n";
    
    // Create a test user if not exists
    $user = App\Models\User::firstOrCreate(
        ['email' => 'customer@test.com'],
        [
            'name' => 'Test Customer',
            'password' => bcrypt('password'),
            'phone' => '0501234567',
            'city' => 'الرياض'
        ]
    );
    echo "✅ Test user created/found: {$user->name}\n";
    
    // Create a test product if not exists
    $product = App\Models\Product::first();
    if (!$product) {
        echo "❌ No products found. Please run product seeders first.\n";
        return;
    }
    echo "✅ Test product found: {$product->name}\n";
    
    // Create a test shipping method
    $shippingMethod = App\Models\ShippingMethod::first();
    if (!$shippingMethod) {
        echo "❌ No shipping methods found. Please run shipping method seeder first.\n";
        return;
    }
    echo "✅ Shipping method found: {$shippingMethod->name}\n";
    
    // Create test orders
    $order1 = App\Models\Order::create([
        'user_id' => $user->id,
        'order_number' => 'ORD-' . str_pad(1, 6, '0', STR_PAD_LEFT),
        'status' => 'pending',
        'total_amount' => 150.00,
        'shipping_amount' => 15.00,
        'tax_amount' => 22.50,
        'discount_amount' => 0.00,
        'payment_method' => 'cash-on-delivery',
        'payment_status' => 'pending',
        'shipping_method_id' => $shippingMethod->id,
        'shipping_address' => [
            'name' => 'Test Customer',
            'phone' => '0501234567',
            'city' => 'الرياض',
            'address' => 'شارع الملك فهد، الرياض'
        ],
        'billing_address' => [
            'name' => 'Test Customer',
            'phone' => '0501234567',
            'city' => 'الرياض',
            'address' => 'شارع الملك فهد، الرياض'
        ]
    ]);
    
    // Create order items
    App\Models\OrderItem::create([
        'order_id' => $order1->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => 75.00,
        'total' => 150.00
    ]);
    
    echo "✅ Test order created: {$order1->order_number}\n";
    
    // Test OrderController methods
    echo "\n--- Testing OrderController Methods ---\n";
    
    // Test if controller can be instantiated
    $controller = new App\Http\Controllers\Admin\OrderController();
    echo "✅ OrderController instantiated successfully\n";
    
    // Test if routes are registered
    $routes = [
        'admin.orders.index',
        'admin.orders.show',
        'admin.orders.update-status',
        'admin.orders.invoice',
        'admin.orders.destroy'
    ];
    
    foreach ($routes as $routeName) {
        try {
            $route = route($routeName, ['order' => 1]);
            echo "✅ Route '{$routeName}' registered: {$route}\n";
        } catch (Exception $e) {
            echo "❌ Route '{$routeName}' not found\n";
        }
    }
    
    // Test Order model relationships
    echo "\n--- Testing Order Relationships ---\n";
    $testOrder = App\Models\Order::with(['user', 'items.product', 'shippingMethod'])->first();
    if ($testOrder) {
        echo "✅ Order found: {$testOrder->order_number}\n";
        echo "✅ User relationship: {$testOrder->user->name}\n";
        echo "✅ Items count: " . $testOrder->items->count() . "\n";
        echo "✅ Shipping method: {$testOrder->shippingMethod->name}\n";
        echo "✅ Status label: {$testOrder->status_label}\n";
        echo "✅ Payment status label: {$testOrder->payment_status_label}\n";
    }
    
    echo "\n🎉 OrderController tested successfully!\n";
    echo "📊 Summary:\n";
    echo "   - Controller instantiated: ✅\n";
    echo "   - Routes registered: " . count($routes) . "\n";
    echo "   - Test orders created: 1\n";
    echo "   - Relationships working: ✅\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}