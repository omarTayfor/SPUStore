<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentMethods = [
            [
                'name' => 'الدفع نقداً عند الاستلام',
                'slug' => 'cash-on-delivery',
                'is_active' => true,
                'config' => null,
                'description' => 'الدفع نقداً عند استلام الطلب',
                'sort_order' => 1,
            ],
            [
                'name' => 'التحويل البنكي',
                'slug' => 'bank-transfer',
                'is_active' => true,
                'config' => [
                    'bank_name' => 'البنك الأهلي السعودي',
                    'account_number' => '1234567890',
                    'iban' => 'SA1234567890123456789012'
                ],
                'description' => 'التحويل المباشر إلى الحساب البنكي',
                'sort_order' => 2,
            ],
            [
                'name' => 'الدفع الإلكتروني',
                'slug' => 'online-payment',
                'is_active' => false,
                'config' => [
                    'gateway' => 'stripe',
                    'public_key' => '',
                    'secret_key' => ''
                ],
                'description' => 'الدفع عبر بطاقة الائتمان أو مدى',
                'sort_order' => 3,
            ],
        ];

        foreach ($paymentMethods as $method) {
            \App\Models\PaymentMethod::updateOrCreate(
                ['slug' => $method['slug']],
                $method
            );
        }
    }
}
