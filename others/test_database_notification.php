<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Database-Only Notifications...\n\n";

try {
    // Create a custom notification that only uses database channel
    class DatabaseOnlyOrderNotification extends \Illuminate\Notifications\Notification
    {
        protected $order;
        protected $oldStatus;
        protected $newStatus;

        public function __construct($order, $oldStatus, $newStatus)
        {
            $this->order = $order;
            $this->oldStatus = $oldStatus;
            $this->newStatus = $newStatus;
        }

        public function via($notifiable)
        {
            return ['database'];
        }

        public function toDatabase($notifiable)
        {
            $statusLabels = [
                'pending' => 'قيد الانتظار',
                'processing' => 'قيد التجهيز',
                'shipped' => 'تم الشحن',
                'delivered' => 'تم التسليم',
                'cancelled' => 'ملغي'
            ];

            return [
                'order_id' => $this->order->id,
                'order_number' => $this->order->order_number,
                'old_status' => $this->oldStatus,
                'new_status' => $this->newStatus,
                'old_status_label' => $statusLabels[$this->oldStatus] ?? $this->oldStatus,
                'new_status_label' => $statusLabels[$this->newStatus] ?? $this->newStatus,
                'total_amount' => $this->order->total_amount,
                'message' => "تم تحديث حالة طلبك رقم {$this->order->order_number} إلى {$statusLabels[$this->newStatus]}",
                'action_url' => url("/orders/{$this->order->id}")
            ];
        }
    }
    
    // Get test user and order
    $user = App\Models\User::where('email', 'test@example.com')->first();
    $order = App\Models\Order::where('user_id', $user->id)->first();
    
    if (!$user || !$order) {
        echo "❌ Test data not found\n";
        return;
    }
    
    echo "Testing with User: {$user->name}\n";
    echo "Testing with Order: {$order->order_number}\n\n";
    
    // Count notifications before
    $notificationsBefore = DB::table('notifications')->where('notifiable_id', $user->id)->count();
    echo "Database notifications before: {$notificationsBefore}\n";
    
    // Send database-only notification
    $notification = new DatabaseOnlyOrderNotification($order, 'pending', 'processing');
    $user->notify($notification);
    
    echo "✅ Database-only notification sent\n";
    
    // Count notifications after
    $notificationsAfter = DB::table('notifications')->where('notifiable_id', $user->id)->count();
    echo "Database notifications after: {$notificationsAfter}\n";
    
    if ($notificationsAfter > $notificationsBefore) {
        echo "✅ Notification successfully saved to database!\n";
        
        // Get the latest notification
        $latestNotification = DB::table('notifications')
                               ->where('notifiable_id', $user->id)
                               ->orderBy('created_at', 'desc')
                               ->first();
        
        if ($latestNotification) {
            $data = json_decode($latestNotification->data, true);
            echo "\n--- Latest Notification Details ---\n";
            echo "ID: {$latestNotification->id}\n";
            echo "Type: {$latestNotification->type}\n";
            echo "Message: {$data['message']}\n";
            echo "Order Number: {$data['order_number']}\n";
            echo "New Status: {$data['new_status_label']}\n";
            echo "Amount: {$data['total_amount']}\n";
            echo "Created: {$latestNotification->created_at}\n";
            echo "Read At: " . ($latestNotification->read_at ?? 'Unread') . "\n";
        }
    } else {
        echo "❌ Notification not saved to database\n";
    }
    
    echo "\n--- Testing Original OrderStatusChanged Notification ---\n";
    
    // Test the original notification but catch any email errors
    try {
        $originalNotification = new App\Notifications\OrderStatusChanged($order, 'processing', 'shipped');
        
        // Temporarily disable mail to test database only
        config(['mail.default' => 'array']);
        
        $user->notify($originalNotification);
        echo "✅ Original notification sent (with array mail driver)\n";
        
        $finalCount = DB::table('notifications')->where('notifiable_id', $user->id)->count();
        echo "Final notification count: {$finalCount}\n";
        
    } catch (Exception $e) {
        echo "❌ Original notification failed: " . $e->getMessage() . "\n";
    }
    
    echo "\n--- Testing Notification Reading ---\n";
    
    // Test marking notifications as read
    $unreadCount = DB::table('notifications')
                    ->where('notifiable_id', $user->id)
                    ->whereNull('read_at')
                    ->count();
    
    echo "Unread notifications: {$unreadCount}\n";
    
    if ($unreadCount > 0) {
        // Mark first unread as read
        DB::table('notifications')
          ->where('notifiable_id', $user->id)
          ->whereNull('read_at')
          ->limit(1)
          ->update(['read_at' => now()]);
        
        $unreadAfter = DB::table('notifications')
                        ->where('notifiable_id', $user->id)
                        ->whereNull('read_at')
                        ->count();
        
        echo "✅ Marked notification as read\n";
        echo "Unread notifications after: {$unreadAfter}\n";
    }
    
    echo "\n✅ Database notification test completed successfully!\n";
    
} catch (Exception $e) {
    echo "❌ Test failed: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}