<?php

namespace App\Services;

use App\Models\PaymentMethod;
use App\Models\Order;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Exception;

class PaymentGatewayService
{
    /**
     * Get all active payment methods
     */
    public function getActivePaymentMethods(): Collection
    {
        return PaymentMethod::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get payment methods available for a specific order amount
     */
    public function getAvailablePaymentMethods(float $orderAmount = 0): Collection
    {
        return $this->getActivePaymentMethods()->filter(function ($method) use ($orderAmount) {
            $config = $method->config ?? [];
            
            // Check minimum amount requirement
            if (isset($config['minimum_amount']) && $orderAmount < $config['minimum_amount']) {
                return false;
            }
            
            // Check maximum amount limit
            if (isset($config['maximum_amount']) && $orderAmount > $config['maximum_amount']) {
                return false;
            }
            
            return true;
        });
    }

    /**
     * Validate payment method configuration
     */
    public function validatePaymentMethodConfig(PaymentMethod $paymentMethod): array
    {
        $errors = [];
        $config = $paymentMethod->config ?? [];
        $type = $config['type'] ?? 'cash';

        switch ($type) {
            case 'bank_transfer':
                if (empty($config['bank_name'])) {
                    $errors[] = 'اسم البنك مطلوب';
                }
                if (empty($config['account_number'])) {
                    $errors[] = 'رقم الحساب مطلوب';
                }
                if (empty($config['account_name'])) {
                    $errors[] = 'اسم صاحب الحساب مطلوب';
                }
                break;

            case 'credit_card':
                if (empty($config['gateway_name'])) {
                    $errors[] = 'اسم بوابة الدفع مطلوب';
                }
                if (empty($config['merchant_id'])) {
                    $errors[] = 'معرف التاجر مطلوب';
                }
                if (empty($config['api_key'])) {
                    $errors[] = 'مفتاح API مطلوب';
                }
                break;

            case 'digital_wallet':
                if (empty($config['wallet_provider'])) {
                    $errors[] = 'مزود المحفظة الرقمية مطلوب';
                }
                if (empty($config['app_id'])) {
                    $errors[] = 'معرف التطبيق مطلوب';
                }
                break;
        }

        return $errors;
    }

    /**
     * Get payment statistics for reporting
     */
    public function getPaymentStatistics(string $period = 'month'): array
    {
        $startDate = match($period) {
            'day' => now()->startOfDay(),
            'week' => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'year' => now()->startOfYear(),
            default => now()->startOfMonth()
        };

        $orders = Order::where('created_at', '>=', $startDate)->get();
        
        $stats = [
            'total_transactions' => $orders->count(),
            'successful_payments' => $orders->where('payment_status', 'paid')->count(),
            'pending_payments' => $orders->where('payment_status', 'pending')->count(),
            'failed_payments' => $orders->where('payment_status', 'failed')->count(),
            'refunded_payments' => $orders->where('payment_status', 'refunded')->count(),
            'total_amount' => $orders->sum('total_amount'),
            'successful_amount' => $orders->where('payment_status', 'paid')->sum('total_amount'),
            'payment_methods' => []
        ];

        // Group by payment method
        $paymentMethods = $orders->groupBy('payment_method');
        foreach ($paymentMethods as $method => $methodOrders) {
            $stats['payment_methods'][$method] = [
                'count' => $methodOrders->count(),
                'amount' => $methodOrders->sum('total_amount'),
                'success_rate' => $methodOrders->where('payment_status', 'paid')->count() / $methodOrders->count() * 100
            ];
        }

        return $stats;
    }

    /**
     * Test payment method connectivity
     */
    public function testPaymentMethodConnection(PaymentMethod $paymentMethod): array
    {
        $config = $paymentMethod->config ?? [];
        $type = $config['type'] ?? 'cash';
        
        $result = [
            'success' => false,
            'message' => '',
            'response_time' => 0,
            'details' => []
        ];

        $startTime = microtime(true);

        try {
            switch ($type) {
                case 'credit_card':
                    $result = $this->testCreditCardGateway($config);
                    break;
                    
                case 'digital_wallet':
                    $result = $this->testDigitalWalletConnection($config);
                    break;
                    
                case 'bank_transfer':
                    $result = [
                        'success' => true,
                        'message' => 'التحويل البنكي لا يتطلب اتصال مباشر',
                        'details' => ['type' => 'manual_verification']
                    ];
                    break;
                    
                default:
                    $result = [
                        'success' => true,
                        'message' => 'طريقة الدفع متاحة',
                        'details' => ['type' => 'local_processing']
                    ];
            }
        } catch (Exception $e) {
            $result = [
                'success' => false,
                'message' => 'فشل في الاتصال: ' . $e->getMessage(),
                'details' => ['error' => $e->getMessage()]
            ];
        }

        $result['response_time'] = round((microtime(true) - $startTime) * 1000, 2);
        
        return $result;
    }

    /**
     * Test credit card gateway connection
     */
    private function testCreditCardGateway(array $config): array
    {
        $gateway = $config['gateway_name'] ?? 'default';
        
        // Simulate gateway health check
        $healthCheck = $this->callPaymentGateway($gateway, [
            'test' => true,
            'amount' => 1.00,
            'currency' => 'SAR'
        ]);

        return [
            'success' => $healthCheck['success'] ?? false,
            'message' => $healthCheck['success'] ? 'الاتصال ببوابة الدفع ناجح' : 'فشل في الاتصال ببوابة الدفع',
            'details' => $healthCheck
        ];
    }

    /**
     * Test digital wallet connection
     */
    private function testDigitalWalletConnection(array $config): array
    {
        $provider = $config['wallet_provider'] ?? 'unknown';
        
        // Simulate wallet API health check
        $healthCheck = $this->callWalletAPI($provider, [
            'test' => true,
            'amount' => 1.00
        ]);

        return [
            'success' => $healthCheck['success'] ?? false,
            'message' => $healthCheck['success'] ? 'الاتصال بمزود المحفظة الرقمية ناجح' : 'فشل في الاتصال بمزود المحفظة',
            'details' => $healthCheck
        ];
    }

    /**
     * Get payment method fees
     */
    public function calculatePaymentFees(PaymentMethod $paymentMethod, float $amount): float
    {
        $config = $paymentMethod->config ?? [];
        $fees = 0;

        // Fixed fee
        if (isset($config['fixed_fee'])) {
            $fees += (float) $config['fixed_fee'];
        }

        // Percentage fee
        if (isset($config['percentage_fee'])) {
            $fees += $amount * ((float) $config['percentage_fee'] / 100);
        }

        // Maximum fee cap
        if (isset($config['max_fee']) && $fees > $config['max_fee']) {
            $fees = (float) $config['max_fee'];
        }

        // Minimum fee
        if (isset($config['min_fee']) && $fees < $config['min_fee']) {
            $fees = (float) $config['min_fee'];
        }

        return round($fees, 2);
    }

    /**
     * Process payment for an order
     */
    public function processPayment(Order $order, array $paymentData): PaymentResult
    {
        try {
            $paymentMethod = PaymentMethod::find($paymentData['payment_method_id']);
            
            if (!$paymentMethod || !$paymentMethod->is_active) {
                throw new PaymentException('طريقة الدفع غير متاحة');
            }

            // Update order with payment method
            $order->update([
                'payment_method_id' => $paymentMethod->id,
                'payment_method' => $paymentMethod->name
            ]);

            $result = match($paymentMethod->config['type'] ?? 'cash') {
                'cash' => $this->processCashPayment($order, $paymentData),
                'bank_transfer' => $this->processBankTransferPayment($order, $paymentData),
                'credit_card' => $this->processCreditCardPayment($order, $paymentData),
                'digital_wallet' => $this->processDigitalWalletPayment($order, $paymentData),
                default => $this->processGenericPayment($order, $paymentData)
            };

            // Log successful payment
            Log::info('Payment processed successfully', [
                'order_id' => $order->id,
                'payment_method' => $paymentMethod->name,
                'amount' => $order->total_amount,
                'result' => $result->toArray()
            ]);

            return $result;

        } catch (PaymentException $e) {
            Log::error('Payment processing failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'payment_data' => $paymentData
            ]);
            
            return new PaymentResult(false, $e->getMessage(), null, $e->getCode());
        } catch (Exception $e) {
            Log::error('Unexpected payment error', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return new PaymentResult(false, 'حدث خطأ غير متوقع أثناء معالجة الدفع', null, 500);
        }
    }

    /**
     * Process cash on delivery payment
     */
    private function processCashPayment(Order $order, array $paymentData): PaymentResult
    {
        // Cash payments are always pending until delivery
        $order->update([
            'payment_status' => 'pending'
        ]);

        return new PaymentResult(
            true,
            'تم تأكيد الطلب - سيتم الدفع عند الاستلام',
            [
                'payment_id' => 'CASH_' . $order->id . '_' . time(),
                'payment_method' => 'cash_on_delivery',
                'status' => 'pending'
            ]
        );
    }

    /**
     * Process bank transfer payment
     */
    private function processBankTransferPayment(Order $order, array $paymentData): PaymentResult
    {
        $paymentMethod = $order->paymentMethod;
        $bankConfig = $paymentMethod->config;

        // Bank transfers require manual verification
        $order->update([
            'payment_status' => 'pending',
            'notes' => ($order->notes ?? '') . "\n" . 'تحويل بنكي - في انتظار التحقق'
        ]);

        return new PaymentResult(
            true,
            'تم استلام طلب التحويل البنكي - سيتم التحقق خلال 24 ساعة',
            [
                'payment_id' => 'BANK_' . $order->id . '_' . time(),
                'payment_method' => 'bank_transfer',
                'status' => 'pending',
                'bank_details' => [
                    'bank_name' => $bankConfig['bank_name'] ?? '',
                    'account_number' => $bankConfig['account_number'] ?? '',
                    'account_name' => $bankConfig['account_name'] ?? ''
                ]
            ]
        );
    }

    /**
     * Process credit card payment
     */
    private function processCreditCardPayment(Order $order, array $paymentData): PaymentResult
    {
        $paymentMethod = $order->paymentMethod;
        $gatewayConfig = $paymentMethod->config;

        try {
            // Simulate payment gateway integration
            $gatewayResponse = $this->callPaymentGateway(
                $gatewayConfig['gateway_name'] ?? 'default',
                [
                    'amount' => $order->total_amount,
                    'currency' => 'SAR',
                    'order_id' => $order->id,
                    'card_data' => $paymentData['card_data'] ?? [],
                    'customer' => [
                        'name' => $order->user->name,
                        'email' => $order->user->email
                    ]
                ]
            );

            if ($gatewayResponse['success']) {
                $order->update([
                    'payment_status' => 'paid'
                ]);

                return new PaymentResult(
                    true,
                    'تم الدفع بنجاح',
                    [
                        'payment_id' => $gatewayResponse['transaction_id'],
                        'payment_method' => 'credit_card',
                        'status' => 'paid',
                        'gateway_response' => $gatewayResponse
                    ]
                );
            } else {
                throw new PaymentException($gatewayResponse['error'] ?? 'فشل في معالجة الدفع');
            }

        } catch (Exception $e) {
            $order->update([
                'payment_status' => 'failed'
            ]);

            throw new PaymentException('فشل في معالجة الدفع بالبطاقة: ' . $e->getMessage());
        }
    }

    /**
     * Process digital wallet payment
     */
    private function processDigitalWalletPayment(Order $order, array $paymentData): PaymentResult
    {
        // Simulate digital wallet processing
        $walletType = $paymentData['wallet_type'] ?? 'unknown';
        
        try {
            // Simulate API call to wallet provider
            $walletResponse = $this->callWalletAPI($walletType, [
                'amount' => $order->total_amount,
                'order_id' => $order->id,
                'wallet_id' => $paymentData['wallet_id'] ?? ''
            ]);

            if ($walletResponse['success']) {
                $order->update([
                    'payment_status' => 'paid'
                ]);

                return new PaymentResult(
                    true,
                    'تم الدفع بنجاح عبر المحفظة الرقمية',
                    [
                        'payment_id' => $walletResponse['transaction_id'],
                        'payment_method' => 'digital_wallet',
                        'wallet_type' => $walletType,
                        'status' => 'paid'
                    ]
                );
            } else {
                throw new PaymentException($walletResponse['error'] ?? 'فشل في الدفع عبر المحفظة');
            }

        } catch (Exception $e) {
            $order->update([
                'payment_status' => 'failed'
            ]);

            throw new PaymentException('فشل في الدفع عبر المحفظة الرقمية: ' . $e->getMessage());
        }
    }

    /**
     * Process generic payment method
     */
    private function processGenericPayment(Order $order, array $paymentData): PaymentResult
    {
        // Generic payment processing - mark as pending for manual review
        $order->update([
            'payment_status' => 'pending'
        ]);

        return new PaymentResult(
            true,
            'تم استلام الطلب - سيتم المراجعة والتأكيد',
            [
                'payment_id' => 'GENERIC_' . $order->id . '_' . time(),
                'payment_method' => 'generic',
                'status' => 'pending'
            ]
        );
    }

    /**
     * Refund payment for an order
     */
    public function refundPayment(Order $order, float $amount): RefundResult
    {
        try {
            if (!$order->paymentMethod) {
                throw new PaymentException('لا يمكن العثور على طريقة الدفع للطلب');
            }

            if ($order->payment_status !== 'paid') {
                throw new PaymentException('لا يمكن استرداد طلب غير مدفوع');
            }

            if ($amount > $order->total_amount) {
                throw new PaymentException('مبلغ الاسترداد أكبر من قيمة الطلب');
            }

            $paymentMethod = $order->paymentMethod;
            
            $result = match($paymentMethod->config['type'] ?? 'cash') {
                'credit_card' => $this->refundCreditCardPayment($order, $amount),
                'digital_wallet' => $this->refundDigitalWalletPayment($order, $amount),
                'bank_transfer' => $this->refundBankTransferPayment($order, $amount),
                default => $this->refundGenericPayment($order, $amount)
            };

            // Log successful refund
            Log::info('Refund processed successfully', [
                'order_id' => $order->id,
                'amount' => $amount,
                'payment_method' => $paymentMethod->name,
                'result' => $result->toArray()
            ]);

            return $result;

        } catch (PaymentException $e) {
            Log::error('Refund processing failed', [
                'order_id' => $order->id,
                'amount' => $amount,
                'error' => $e->getMessage()
            ]);
            
            return new RefundResult(false, $e->getMessage(), null, $e->getCode());
        } catch (Exception $e) {
            Log::error('Unexpected refund error', [
                'order_id' => $order->id,
                'amount' => $amount,
                'error' => $e->getMessage()
            ]);
            
            return new RefundResult(false, 'حدث خطأ غير متوقع أثناء معالجة الاسترداد', null, 500);
        }
    }

    /**
     * Refund credit card payment
     */
    private function refundCreditCardPayment(Order $order, float $amount): RefundResult
    {
        $paymentMethod = $order->paymentMethod;
        $gatewayConfig = $paymentMethod->config;

        try {
            // Simulate refund API call
            $refundResponse = $this->callRefundGateway(
                $gatewayConfig['gateway_name'] ?? 'default',
                [
                    'original_transaction_id' => 'CARD_' . $order->id,
                    'amount' => $amount,
                    'reason' => 'Customer refund request'
                ]
            );

            if ($refundResponse['success']) {
                // Update order status if full refund
                if ($amount >= $order->total_amount) {
                    $order->update(['payment_status' => 'refunded']);
                }

                return new RefundResult(
                    true,
                    'تم الاسترداد بنجاح',
                    [
                        'refund_id' => $refundResponse['refund_id'],
                        'amount' => $amount,
                        'status' => 'completed',
                        'estimated_days' => '3-5 أيام عمل'
                    ]
                );
            } else {
                throw new PaymentException($refundResponse['error'] ?? 'فشل في معالجة الاسترداد');
            }

        } catch (Exception $e) {
            throw new PaymentException('فشل في استرداد الدفع بالبطاقة: ' . $e->getMessage());
        }
    }

    /**
     * Refund digital wallet payment
     */
    private function refundDigitalWalletPayment(Order $order, float $amount): RefundResult
    {
        // Simulate wallet refund
        try {
            $refundResponse = $this->callWalletRefundAPI([
                'transaction_id' => 'WALLET_' . $order->id,
                'amount' => $amount
            ]);

            if ($refundResponse['success']) {
                if ($amount >= $order->total_amount) {
                    $order->update(['payment_status' => 'refunded']);
                }

                return new RefundResult(
                    true,
                    'تم الاسترداد إلى المحفظة الرقمية بنجاح',
                    [
                        'refund_id' => $refundResponse['refund_id'],
                        'amount' => $amount,
                        'status' => 'completed'
                    ]
                );
            } else {
                throw new PaymentException('فشل في استرداد المحفظة الرقمية');
            }

        } catch (Exception $e) {
            throw new PaymentException('فشل في الاسترداد للمحفظة الرقمية: ' . $e->getMessage());
        }
    }

    /**
     * Refund bank transfer payment
     */
    private function refundBankTransferPayment(Order $order, float $amount): RefundResult
    {
        // Bank transfer refunds require manual processing
        if ($amount >= $order->total_amount) {
            $order->update(['payment_status' => 'refunded']);
        }

        return new RefundResult(
            true,
            'تم تسجيل طلب الاسترداد - سيتم التحويل خلال 5-7 أيام عمل',
            [
                'refund_id' => 'BANK_REFUND_' . $order->id . '_' . time(),
                'amount' => $amount,
                'status' => 'pending',
                'estimated_days' => '5-7 أيام عمل'
            ]
        );
    }

    /**
     * Refund generic payment
     */
    private function refundGenericPayment(Order $order, float $amount): RefundResult
    {
        if ($amount >= $order->total_amount) {
            $order->update(['payment_status' => 'refunded']);
        }

        return new RefundResult(
            true,
            'تم تسجيل طلب الاسترداد - سيتم المراجعة والمعالجة',
            [
                'refund_id' => 'REFUND_' . $order->id . '_' . time(),
                'amount' => $amount,
                'status' => 'pending'
            ]
        );
    }

    /**
     * Call payment gateway API with retry logic
     */
    private function callPaymentGateway(string $gateway, array $data): array
    {
        $maxRetries = 3;
        $retryDelay = 1; // seconds

        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            try {
                // Simulate different gateway responses
                return match($gateway) {
                    'mada' => $this->simulateMadaGateway($data),
                    'visa' => $this->simulateVisaGateway($data),
                    'mastercard' => $this->simulateMastercardGateway($data),
                    'payfort' => $this->simulatePayfortGateway($data),
                    default => $this->simulateGenericGateway($data)
                };

            } catch (Exception $e) {
                Log::warning("Payment gateway attempt {$attempt} failed", [
                    'gateway' => $gateway,
                    'error' => $e->getMessage(),
                    'attempt' => $attempt
                ]);

                if ($attempt === $maxRetries) {
                    throw $e;
                }

                sleep($retryDelay * $attempt);
            }
        }

        throw new PaymentException('فشل في الاتصال ببوابة الدفع بعد عدة محاولات');
    }

    /**
     * Call wallet API
     */
    private function callWalletAPI(string $walletType, array $data): array
    {
        // Simulate wallet API call
        return [
            'success' => true,
            'transaction_id' => 'WALLET_' . time() . '_' . rand(1000, 9999),
            'status' => 'completed'
        ];
    }

    /**
     * Call refund gateway API
     */
    private function callRefundGateway(string $gateway, array $data): array
    {
        // Simulate refund gateway call
        return [
            'success' => true,
            'refund_id' => 'REFUND_' . time() . '_' . rand(1000, 9999),
            'status' => 'completed'
        ];
    }

    /**
     * Call wallet refund API
     */
    private function callWalletRefundAPI(array $data): array
    {
        // Simulate wallet refund API call
        return [
            'success' => true,
            'refund_id' => 'WALLET_REFUND_' . time() . '_' . rand(1000, 9999),
            'status' => 'completed'
        ];
    }

    /**
     * Simulate Mada gateway
     */
    private function simulateMadaGateway(array $data): array
    {
        // Simulate 90% success rate
        if (rand(1, 10) <= 9) {
            return [
                'success' => true,
                'transaction_id' => 'MADA_' . time() . '_' . rand(1000, 9999),
                'status' => 'approved',
                'gateway' => 'mada'
            ];
        } else {
            return [
                'success' => false,
                'error' => 'رفضت البطاقة المعاملة',
                'error_code' => 'CARD_DECLINED'
            ];
        }
    }

    /**
     * Simulate Visa gateway
     */
    private function simulateVisaGateway(array $data): array
    {
        // Simulate 85% success rate
        if (rand(1, 100) <= 85) {
            return [
                'success' => true,
                'transaction_id' => 'VISA_' . time() . '_' . rand(1000, 9999),
                'status' => 'approved',
                'gateway' => 'visa'
            ];
        } else {
            return [
                'success' => false,
                'error' => 'رصيد غير كافي',
                'error_code' => 'INSUFFICIENT_FUNDS'
            ];
        }
    }

    /**
     * Simulate Mastercard gateway
     */
    private function simulateMastercardGateway(array $data): array
    {
        // Simulate 88% success rate
        if (rand(1, 100) <= 88) {
            return [
                'success' => true,
                'transaction_id' => 'MC_' . time() . '_' . rand(1000, 9999),
                'status' => 'approved',
                'gateway' => 'mastercard'
            ];
        } else {
            return [
                'success' => false,
                'error' => 'انتهت صلاحية البطاقة',
                'error_code' => 'CARD_EXPIRED'
            ];
        }
    }

    /**
     * Simulate PayFort gateway
     */
    private function simulatePayfortGateway(array $data): array
    {
        // Simulate 92% success rate
        if (rand(1, 100) <= 92) {
            return [
                'success' => true,
                'transaction_id' => 'PF_' . time() . '_' . rand(1000, 9999),
                'status' => 'approved',
                'gateway' => 'payfort'
            ];
        } else {
            return [
                'success' => false,
                'error' => 'خطأ في بيانات البطاقة',
                'error_code' => 'INVALID_CARD_DATA'
            ];
        }
    }

    /**
     * Simulate generic gateway
     */
    private function simulateGenericGateway(array $data): array
    {
        // Simulate 80% success rate
        if (rand(1, 10) <= 8) {
            return [
                'success' => true,
                'transaction_id' => 'GEN_' . time() . '_' . rand(1000, 9999),
                'status' => 'approved',
                'gateway' => 'generic'
            ];
        } else {
            return [
                'success' => false,
                'error' => 'خطأ في معالجة الدفع',
                'error_code' => 'PROCESSING_ERROR'
            ];
        }
    }
}

/**
 * Payment Result Class
 */
class PaymentResult
{
    public function __construct(
        public bool $success,
        public string $message,
        public ?array $data = null,
        public int $errorCode = 0
    ) {}

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'message' => $this->message,
            'data' => $this->data,
            'error_code' => $this->errorCode
        ];
    }
}

/**
 * Refund Result Class
 */
class RefundResult
{
    public function __construct(
        public bool $success,
        public string $message,
        public ?array $data = null,
        public int $errorCode = 0
    ) {}

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'message' => $this->message,
            'data' => $this->data,
            'error_code' => $this->errorCode
        ];
    }
}

/**
 * Payment Exception Class
 */
class PaymentException extends Exception
{
    public function __construct(string $message = "", int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}