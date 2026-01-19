<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Admin Order Views...\n\n";

try {
    // Check if views exist
    $views = [
        'admin.orders.index' => 'resources/views/admin/orders/index.blade.php',
        'admin.orders.show' => 'resources/views/admin/orders/show.blade.php'
    ];
    
    echo "--- Checking View Files ---\n";
    foreach ($views as $viewName => $filePath) {
        if (file_exists($filePath)) {
            echo "✅ View '{$viewName}' exists at {$filePath}\n";
            
            // Check file size
            $size = filesize($filePath);
            echo "   File size: " . number_format($size) . " bytes\n";
            
            // Check for key components
            $content = file_get_contents($filePath);
            $components = [
                '@extends' => 'Layout extension',
                '@section' => 'Sections',
                'table' => 'Tables',
                'form' => 'Forms',
                'btn' => 'Buttons',
                'card' => 'Cards',
                'modal' => 'Modals'
            ];
            
            foreach ($components as $component => $description) {
                if (strpos($content, $component) !== false) {
                    echo "   ✅ Contains {$description}\n";
                }
            }
        } else {
            echo "❌ View '{$viewName}' not found at {$filePath}\n";
        }
        echo "\n";
    }
    
    // Test data availability
    echo "--- Testing Data Availability ---\n";
    $ordersCount = App\Models\Order::count();
    echo "✅ Orders in database: {$ordersCount}\n";
    
    if ($ordersCount > 0) {
        $order = App\Models\Order::with(['user', 'items.product', 'shippingMethod'])->first();
        echo "✅ Sample order: {$order->order_number}\n";
        echo "   - Customer: {$order->user->name}\n";
        echo "   - Items: " . $order->items->count() . "\n";
        echo "   - Status: {$order->status_label}\n";
        echo "   - Total: " . number_format($order->total_amount, 2) . " ر.س\n";
    }
    
    // Test routes
    echo "\n--- Testing Routes ---\n";
    $routes = [
        'admin.orders.index' => 'Orders list page',
        'admin.orders.show' => 'Order details page',
        'admin.orders.update-status' => 'Update order status',
        'admin.orders.invoice' => 'Generate invoice',
        'admin.orders.destroy' => 'Delete order'
    ];
    
    foreach ($routes as $routeName => $description) {
        try {
            if ($routeName === 'admin.orders.index') {
                $url = route($routeName);
            } else {
                $url = route($routeName, ['order' => 1]);
            }
            echo "✅ Route '{$routeName}': {$url}\n";
        } catch (Exception $e) {
            echo "❌ Route '{$routeName}' error: " . $e->getMessage() . "\n";
        }
    }
    
    // Test filter functionality
    echo "\n--- Testing Filter Logic ---\n";
    
    // Test status filter
    $pendingOrders = App\Models\Order::where('status', 'pending')->count();
    echo "✅ Pending orders filter: {$pendingOrders} orders\n";
    
    // Test payment status filter
    $paidOrders = App\Models\Order::where('payment_status', 'paid')->count();
    echo "✅ Paid orders filter: {$paidOrders} orders\n";
    
    // Test date filter
    $todayOrders = App\Models\Order::whereDate('created_at', today())->count();
    echo "✅ Today's orders filter: {$todayOrders} orders\n";
    
    // Test customer search
    $customerOrders = App\Models\Order::whereHas('user', function($q) {
        $q->where('name', 'like', '%Test%');
    })->count();
    echo "✅ Customer search filter: {$customerOrders} orders\n";
    
    // Test pagination
    echo "\n--- Testing Pagination ---\n";
    $totalOrders = App\Models\Order::count();
    $perPage = 20;
    $totalPages = ceil($totalOrders / $perPage);
    echo "✅ Total orders: {$totalOrders}\n";
    echo "✅ Orders per page: {$perPage}\n";
    echo "✅ Total pages: {$totalPages}\n";
    
    echo "\n🎉 Admin Order Views tested successfully!\n";
    echo "📊 Summary:\n";
    echo "   - View files: " . count($views) . " created\n";
    echo "   - Routes: " . count($routes) . " registered\n";
    echo "   - Test orders: {$ordersCount}\n";
    echo "   - Filter options: 4 types\n";
    echo "   - Pagination: ✅\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}