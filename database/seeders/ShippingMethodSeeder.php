<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShippingMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shippingMethods = [
            [
                'name' => 'التوصيل المحلي - الرياض',
                'description' => 'التوصيل داخل مدينة الرياض خلال 24 ساعة',
                'base_cost' => 15.00,
                'cost_per_kg' => 2.00,
                'estimated_days' => 1,
                'is_active' => true,
                'zones' => ['الرياض', 'الدرعية', 'الخرج']
            ],
            [
                'name' => 'التوصيل السريع - المنطقة الوسطى',
                'description' => 'التوصيل للمنطقة الوسطى خلال 2-3 أيام',
                'base_cost' => 25.00,
                'cost_per_kg' => 3.00,
                'estimated_days' => 3,
                'is_active' => true,
                'zones' => ['القصيم', 'حائل', 'الأفلاج']
            ],
            [
                'name' => 'التوصيل العادي - جميع المناطق',
                'description' => 'التوصيل لجميع مناطق المملكة خلال 5-7 أيام',
                'base_cost' => 35.00,
                'cost_per_kg' => 4.00,
                'estimated_days' => 7,
                'is_active' => true,
                'zones' => ['جدة', 'مكة', 'الدمام', 'الخبر', 'أبها', 'تبوك', 'جازان']
            ],
            [
                'name' => 'التوصيل الدولي',
                'description' => 'التوصيل للدول المجاورة خلال 10-14 يوم',
                'base_cost' => 100.00,
                'cost_per_kg' => 15.00,
                'estimated_days' => 14,
                'is_active' => false,
                'zones' => ['الكويت', 'الإمارات', 'البحرين', 'قطر', 'عمان']
            ],
        ];

        foreach ($shippingMethods as $method) {
            \App\Models\ShippingMethod::updateOrCreate(
                ['name' => $method['name']],
                $method
            );
        }
    }
}
