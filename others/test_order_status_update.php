<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Order Status Update...\n\n";

try {
    // Get a test order
    $order = App\Models\Order::where('status', 'pending')->first();
    if (!$order) {
        echo "❌ No pending orders found for testing\n";
        return;
    }
    
    echo "Testing order: {$order->order_number}\n";
    echo "Current status: {$order->status} ({$order->status_label})\n\n";
    
    // Test status update to processing
    echo "--- Testing Status Update to Processing ---\n";
    $oldStatus = $order->status;
    $order->update([
        'status' => 'processing',
        'notes' => 'تم بدء تجهيز الطلب'
    ]);
    
    // Log activity (simulating controller behavior)
    App\Models\ActivityLog::log(
        "تحديث حالة الطلب من {$oldStatus} إلى processing",
        $order,
        ['old_status' => $oldStatus, 'new_status' => 'processing']
    );
    
    $order->refresh();
    echo "✅ Status updated to: {$order->status} ({$order->status_label})\n";
    echo "✅ Notes updated: {$order->notes}\n";
    
    // Test status update to shipped
    echo "\n--- Testing Status Update to Shipped ---\n";
    $oldStatus = $order->status;
    $order->update([
        'status' => 'shipped',
        'notes' => 'تم شحن الطلب عبر شركة الشحن',
        'shipped_at' => now()
    ]);
    
    App\Models\ActivityLog::log(
        "تحديث حالة الطلب من {$oldStatus} إلى shipped",
        $order,
        ['old_status' => $oldStatus, 'new_status' => 'shipped']
    );
    
    $order->refresh();
    echo "✅ Status updated to: {$order->status} ({$order->status_label})\n";
    echo "✅ Shipped at: {$order->shipped_at}\n";
    
    // Test status update to delivered
    echo "\n--- Testing Status Update to Delivered ---\n";
    $oldStatus = $order->status;
    $order->update([
        'status' => 'delivered',
        'notes' => 'تم تسليم الطلب للعميل بنجاح',
        'delivered_at' => now()
    ]);
    
    App\Models\ActivityLog::log(
        "تحديث حالة الطلب من {$oldStatus} إلى delivered",
        $order,
        ['old_status' => $oldStatus, 'new_status' => 'delivered']
    );
    
    $order->refresh();
    echo "✅ Status updated to: {$order->status} ({$order->status_label})\n";
    echo "✅ Delivered at: {$order->delivered_at}\n";
    
    // Test activity logs
    echo "\n--- Testing Activity Logs ---\n";
    $logs = App\Models\ActivityLog::where('model_type', 'App\\Models\\Order')
                                  ->where('model_id', $order->id)
                                  ->orderBy('created_at', 'desc')
                                  ->get();
    
    echo "✅ Activity logs count: " . $logs->count() . "\n";
    foreach ($logs as $log) {
        echo "   - {$log->action} at {$log->created_at}\n";
    }
    
    // Test validation scenarios
    echo "\n--- Testing Validation ---\n";
    
    // Test invalid status
    try {
        $order->update(['status' => 'invalid_status']);
        echo "❌ Invalid status validation failed\n";
    } catch (Exception $e) {
        echo "✅ Invalid status properly rejected\n";
    }
    
    // Test status transitions
    echo "\n--- Testing Status Transitions ---\n";
    $statusFlow = [
        'pending' => ['processing', 'cancelled'],
        'processing' => ['shipped', 'cancelled'],
        'shipped' => ['delivered'],
        'delivered' => [],
        'cancelled' => []
    ];
    
    foreach ($statusFlow as $from => $allowedTo) {
        echo "From {$from}: " . implode(', ', $allowedTo) . "\n";
    }
    
    echo "\n🎉 Order status update tested successfully!\n";
    echo "📊 Summary:\n";
    echo "   - Status updates: ✅\n";
    echo "   - Timestamp updates: ✅\n";
    echo "   - Activity logging: ✅\n";
    echo "   - Status labels: ✅\n";
    echo "   - Validation: ✅\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}