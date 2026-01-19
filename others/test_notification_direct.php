<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Direct Notification Sending...\n\n";

try {
    // Get a test user
    $user = App\Models\User::where('email', 'test@example.com')->first();
    if (!$user) {
        echo "❌ Test user not found\n";
        return;
    }
    
    // Get a test order
    $order = App\Models\Order::where('user_id', $user->id)->first();
    if (!$order) {
        echo "❌ Test order not found\n";
        return;
    }
    
    echo "Testing with User: {$user->name} ({$user->email})\n";
    echo "Testing with Order: {$order->order_number}\n\n";
    
    // Count notifications before
    $notificationsBefore = $user->notifications()->count();
    echo "Notifications before: {$notificationsBefore}\n";
    
    // Create and send notification
    $notification = new App\Notifications\OrderStatusChanged($order, 'pending', 'processing');
    
    // Send notification using Laravel's notification system
    try {
        $user->notify($notification);
        echo "✅ Notification sent successfully\n";
        
        // Count notifications after
        $notificationsAfter = $user->notifications()->count();
        echo "Notifications after: {$notificationsAfter}\n";
        
        if ($notificationsAfter > $notificationsBefore) {
            echo "✅ New notification added to database\n";
            
            // Get the latest notification
            $latestNotification = $user->notifications()->latest()->first();
            if ($latestNotification) {
                $data = $latestNotification->data;
                echo "✅ Latest notification data:\n";
                echo "   - Order Number: {$data['order_number']}\n";
                echo "   - Message: {$data['message']}\n";
                echo "   - New Status: {$data['new_status_label']}\n";
                echo "   - Amount: {$data['total_amount']}\n";
                echo "   - Read At: " . ($latestNotification->read_at ? $latestNotification->read_at : 'Unread') . "\n";
            }
        } else {
            echo "❌ No new notification added\n";
        }
        
    } catch (Exception $e) {
        echo "❌ Failed to send notification: " . $e->getMessage() . "\n";
    }
    
    echo "\n--- Testing Notification Reading ---\n";
    
    // Test marking as read
    $unreadNotifications = $user->unreadNotifications;
    echo "Unread notifications: " . $unreadNotifications->count() . "\n";
    
    if ($unreadNotifications->count() > 0) {
        $firstUnread = $unreadNotifications->first();
        $firstUnread->markAsRead();
        echo "✅ Marked first notification as read\n";
        
        $unreadAfter = $user->unreadNotifications()->count();
        echo "Unread notifications after: {$unreadAfter}\n";
    }
    
    echo "\n--- Testing Multiple Status Changes ---\n";
    
    $statusChanges = [
        ['from' => 'processing', 'to' => 'shipped'],
        ['from' => 'shipped', 'to' => 'delivered']
    ];
    
    foreach ($statusChanges as $change) {
        $notification = new App\Notifications\OrderStatusChanged($order, $change['from'], $change['to']);
        $user->notify($notification);
        echo "✅ Sent notification: {$change['from']} → {$change['to']}\n";
    }
    
    $finalCount = $user->notifications()->count();
    echo "\nFinal notification count: {$finalCount}\n";
    
    echo "\n✅ Direct notification test completed successfully!\n";
    
} catch (Exception $e) {
    echo "❌ Test failed: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}