<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Site Settings
            ['key' => 'site_name', 'value' => 'متجر قطع الغيار المستعملة', 'type' => 'string', 'group' => 'site'],
            ['key' => 'site_description', 'value' => 'أفضل متجر لقطع غيار السيارات المستعملة بأسعار مناسبة', 'type' => 'string', 'group' => 'site'],
            ['key' => 'site_logo', 'value' => '/images/logo.png', 'type' => 'string', 'group' => 'site'],
            ['key' => 'site_favicon', 'value' => '/images/favicon.ico', 'type' => 'string', 'group' => 'site'],
            ['key' => 'site_email', 'value' => 'info@autoparts.com', 'type' => 'string', 'group' => 'site'],
            ['key' => 'site_phone', 'value' => '+966501234567', 'type' => 'string', 'group' => 'site'],
            
            // Currency Settings
            ['key' => 'default_currency', 'value' => 'SAR', 'type' => 'string', 'group' => 'currency'],
            ['key' => 'currency_symbol', 'value' => 'ر.س', 'type' => 'string', 'group' => 'currency'],
            ['key' => 'currency_position', 'value' => 'after', 'type' => 'string', 'group' => 'currency'],
            
            // Social Media
            ['key' => 'facebook_url', 'value' => '', 'type' => 'string', 'group' => 'social'],
            ['key' => 'twitter_url', 'value' => '', 'type' => 'string', 'group' => 'social'],
            ['key' => 'instagram_url', 'value' => '', 'type' => 'string', 'group' => 'social'],
            ['key' => 'whatsapp_number', 'value' => '+966501234567', 'type' => 'string', 'group' => 'social'],
            
            // Business Settings
            ['key' => 'tax_rate', 'value' => '15', 'type' => 'number', 'group' => 'business'],
            ['key' => 'free_shipping_threshold', 'value' => '200', 'type' => 'number', 'group' => 'business'],
            ['key' => 'order_prefix', 'value' => 'ORD', 'type' => 'string', 'group' => 'business'],
            
            // Email Settings
            ['key' => 'admin_email', 'value' => 'admin@autoparts.com', 'type' => 'string', 'group' => 'email'],
            ['key' => 'order_notification_email', 'value' => 'orders@autoparts.com', 'type' => 'string', 'group' => 'email'],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
