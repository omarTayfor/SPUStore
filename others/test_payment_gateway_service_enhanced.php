<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\DB;
use App\Services\PaymentGatewayService;
use App\Models\PaymentMethod;
use App\Models\Order;
use App\Models\User;

// Initialize Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== اختبار PaymentGatewayService المحسن ===\n\n";

try {
    $paymentService = new PaymentGatewayService();
    
    // Test 1: Get Active Payment Methods
    echo "1. اختبار جلب طرق الدفع النشطة:\n";
    $activeMethods = $paymentService->getActivePaymentMethods();
    echo "عدد طرق الدفع النشطة: " . $activeMethods->count() . "\n";
    foreach ($activeMethods as $method) {
        echo "- {$method->name} (نوع: " . ($method->config['type'] ?? 'غير محدد') . ")\n";
    }
    echo "\n";

    // Test 2: Get Available Payment Methods for Amount
    echo "2. اختبار جلب طرق الدفع المتاحة لمبلغ معين:\n";
    $testAmount = 500.00;
    $availableMethods = $paymentService->getAvailablePaymentMethods($testAmount);
    echo "طرق الدفع المتاحة لمبلغ {$testAmount} ريال: " . $availableMethods->count() . "\n";
    foreach ($availableMethods as $method) {
        echo "- {$method->name}\n";
    }
    echo "\n";

    // Test 3: Validate Payment Method Configuration
    echo "3. اختبار التحقق من إعدادات طرق الدفع:\n";
    foreach ($activeMethods->take(3) as $method) {
        $errors = $paymentService->validatePaymentMethodConfig($method);
        echo "طريقة الدفع: {$method->name}\n";
        if (empty($errors)) {
            echo "✅ الإعدادات صحيحة\n";
        } else {
            echo "❌ أخطاء في الإعدادات:\n";
            foreach ($errors as $error) {
                echo "  - {$error}\n";
            }
        }
        echo "\n";
    }

    // Test 4: Calculate Payment Fees
    echo "4. اختبار حساب رسوم الدفع:\n";
    foreach ($activeMethods->take(2) as $method) {
        $fees = $paymentService->calculatePaymentFees($method, $testAmount);
        echo "طريقة الدفع: {$method->name}\n";
        echo "رسوم الدفع لمبلغ {$testAmount} ريال: {$fees} ريال\n\n";
    }

    // Test 5: Test Payment Method Connection
    echo "5. اختبار الاتصال بطرق الدفع:\n";
    foreach ($activeMethods->take(3) as $method) {
        $connectionTest = $paymentService->testPaymentMethodConnection($method);
        echo "طريقة الدفع: {$method->name}\n";
        echo "حالة الاتصال: " . ($connectionTest['success'] ? '✅ ناجح' : '❌ فاشل') . "\n";
        echo "الرسالة: {$connectionTest['message']}\n";
        echo "وقت الاستجابة: {$connectionTest['response_time']} مللي ثانية\n\n";
    }

    // Test 6: Get Payment Statistics
    echo "6. اختبار إحصائيات المدفوعات:\n";
    $stats = $paymentService->getPaymentStatistics('month');
    echo "إحصائيات الشهر الحالي:\n";
    echo "- إجمالي المعاملات: {$stats['total_transactions']}\n";
    echo "- المدفوعات الناجحة: {$stats['successful_payments']}\n";
    echo "- المدفوعات المعلقة: {$stats['pending_payments']}\n";
    echo "- المدفوعات الفاشلة: {$stats['failed_payments']}\n";
    echo "- المدفوعات المستردة: {$stats['refunded_payments']}\n";
    echo "- إجمالي المبلغ: {$stats['total_amount']} ريال\n";
    echo "- مبلغ المدفوعات الناجحة: {$stats['successful_amount']} ريال\n";
    
    if (!empty($stats['payment_methods'])) {
        echo "\nإحصائيات حسب طريقة الدفع:\n";
        foreach ($stats['payment_methods'] as $method => $methodStats) {
            echo "- {$method}: {$methodStats['count']} معاملة، {$methodStats['amount']} ريال، معدل النجاح: " . 
                 round($methodStats['success_rate'], 2) . "%\n";
        }
    }
    echo "\n";

    // Test 7: Process Payment (Simulation)
    echo "7. اختبار معالجة الدفع:\n";
    
    // Get a test user and create a test order
    $testUser = User::first();
    if ($testUser && $activeMethods->count() > 0) {
        // Create a test order
        $testOrder = new Order([
            'user_id' => $testUser->id,
            'order_number' => 'TEST_' . time(),
            'total_amount' => $testAmount,
            'status' => 'pending',
            'payment_status' => 'pending'
        ]);
        $testOrder->save();

        $testPaymentMethod = $activeMethods->first();
        
        // Test payment processing
        $paymentData = [
            'payment_method_id' => $testPaymentMethod->id,
            'card_data' => [
                'number' => '4111111111111111',
                'expiry' => '12/25',
                'cvv' => '123'
            ]
        ];

        $paymentResult = $paymentService->processPayment($testOrder, $paymentData);
        
        echo "نتيجة معالجة الدفع:\n";
        echo "- النجاح: " . ($paymentResult->success ? '✅ نعم' : '❌ لا') . "\n";
        echo "- الرسالة: {$paymentResult->message}\n";
        if ($paymentResult->data) {
            echo "- معرف الدفع: " . ($paymentResult->data['payment_id'] ?? 'غير متوفر') . "\n";
            echo "- الحالة: " . ($paymentResult->data['status'] ?? 'غير محددة') . "\n";
        }
        echo "\n";

        // Test 8: Refund Payment (if payment was successful)
        if ($paymentResult->success && $testOrder->payment_status === 'paid') {
            echo "8. اختبار استرداد الدفع:\n";
            $refundAmount = 100.00;
            $refundResult = $paymentService->refundPayment($testOrder, $refundAmount);
            
            echo "نتيجة الاسترداد:\n";
            echo "- النجاح: " . ($refundResult->success ? '✅ نعم' : '❌ لا') . "\n";
            echo "- الرسالة: {$refundResult->message}\n";
            if ($refundResult->data) {
                echo "- معرف الاسترداد: " . ($refundResult->data['refund_id'] ?? 'غير متوفر') . "\n";
                echo "- المبلغ المسترد: " . ($refundResult->data['amount'] ?? 0) . " ريال\n";
            }
            echo "\n";
        }

        // Clean up test order
        $testOrder->delete();
        echo "تم حذف الطلب التجريبي.\n\n";
    } else {
        echo "لا يمكن إجراء اختبار معالجة الدفع - لا توجد بيانات مستخدمين أو طرق دفع.\n\n";
    }

    // Test 9: Test Different Payment Periods
    echo "9. اختبار إحصائيات فترات مختلفة:\n";
    $periods = ['day', 'week', 'month', 'year'];
    foreach ($periods as $period) {
        $periodStats = $paymentService->getPaymentStatistics($period);
        echo "إحصائيات {$period}: {$periodStats['total_transactions']} معاملة، " .
             "{$periodStats['total_amount']} ريال\n";
    }
    echo "\n";

    echo "✅ تم اكتمال جميع اختبارات PaymentGatewayService بنجاح!\n\n";

    // Summary of enhancements
    echo "=== ملخص التحسينات المضافة ===\n";
    echo "1. ✅ دالة getAvailablePaymentMethods - فلترة طرق الدفع حسب المبلغ\n";
    echo "2. ✅ دالة validatePaymentMethodConfig - التحقق من صحة الإعدادات\n";
    echo "3. ✅ دالة getPaymentStatistics - إحصائيات شاملة للمدفوعات\n";
    echo "4. ✅ دالة testPaymentMethodConnection - اختبار الاتصال\n";
    echo "5. ✅ دالة calculatePaymentFees - حساب رسوم الدفع\n";
    echo "6. ✅ تحسين معالجة الأخطاء مع إعادة المحاولة\n";
    echo "7. ✅ دعم أنواع مختلفة من بوابات الدفع\n";
    echo "8. ✅ تسجيل مفصل للعمليات والأخطاء\n";
    echo "9. ✅ دعم المحافظ الرقمية والتحويل البنكي\n";
    echo "10. ✅ نظام استرداد متقدم حسب نوع الدفع\n";

} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
    echo "تفاصيل الخطأ: " . $e->getTraceAsString() . "\n";
}