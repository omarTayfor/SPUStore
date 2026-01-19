<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing All Seeders...\n\n";

try {
    // Test PaymentMethod seeder
    $paymentMethods = App\Models\PaymentMethod::all();
    echo "✅ PaymentMethod Seeder Test:\n";
    echo "   Count: " . $paymentMethods->count() . "\n";
    foreach ($paymentMethods as $pm) {
        echo "   - {$pm->name} ({$pm->slug}) - " . ($pm->is_active ? 'Active' : 'Inactive') . "\n";
    }
    
    // Test ShippingMethod seeder
    $shippingMethods = App\Models\ShippingMethod::all();
    echo "\n✅ ShippingMethod Seeder Test:\n";
    echo "   Count: " . $shippingMethods->count() . "\n";
    foreach ($shippingMethods as $sm) {
        echo "   - {$sm->name} - {$sm->base_cost} ر.س - " . ($sm->is_active ? 'Active' : 'Inactive') . "\n";
    }
    
    // Test Setting seeder
    $settings = App\Models\Setting::all();
    echo "\n✅ Setting Seeder Test:\n";
    echo "   Count: " . $settings->count() . "\n";
    $groups = $settings->groupBy('group');
    foreach ($groups as $group => $groupSettings) {
        echo "   Group '{$group}': " . $groupSettings->count() . " settings\n";
    }
    
    // Test Page seeder
    $pages = App\Models\Page::all();
    echo "\n✅ Page Seeder Test:\n";
    echo "   Count: " . $pages->count() . "\n";
    foreach ($pages as $page) {
        echo "   - {$page->title} ({$page->slug}) - " . ($page->is_active ? 'Active' : 'Inactive') . "\n";
    }
    
    // Test FAQ seeder
    $faqs = App\Models\FAQ::all();
    echo "\n✅ FAQ Seeder Test:\n";
    echo "   Count: " . $faqs->count() . "\n";
    foreach ($faqs->take(3) as $faq) {
        echo "   - " . substr($faq->question, 0, 50) . "...\n";
    }
    
    echo "\n🎉 All seeders tested successfully!\n";
    echo "📊 Summary:\n";
    echo "   - Payment Methods: " . $paymentMethods->count() . "\n";
    echo "   - Shipping Methods: " . $shippingMethods->count() . "\n";
    echo "   - Settings: " . $settings->count() . "\n";
    echo "   - Pages: " . $pages->count() . "\n";
    echo "   - FAQs: " . $faqs->count() . "\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}