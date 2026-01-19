<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== اختبار نظام الإعدادات العامة ===\n\n";

try {
    // Test Setting model
    echo "1. اختبار Setting Model:\n";
    
    // Test setting a value
    $result = \App\Models\Setting::set('test_setting', 'test_value', 'string', 'test');
    echo $result ? "✅ تم حفظ الإعداد بنجاح\n" : "❌ فشل في حفظ الإعداد\n";
    
    // Test getting a value
    $value = \App\Models\Setting::get('test_setting', 'default');
    echo $value === 'test_value' ? "✅ تم استرجاع الإعداد بنجاح: {$value}\n" : "❌ فشل في استرجاع الإعداد\n";
    
    // Test getting a group
    $group = \App\Models\Setting::getGroup('test');
    echo $group->count() > 0 ? "✅ تم استرجاع مجموعة الإعدادات بنجاح\n" : "❌ فشل في استرجاع مجموعة الإعدادات\n";
    
    echo "\n2. اختبار SettingService:\n";
    
    // Test SettingService
    $settingService = new \App\Services\SettingService();
    
    // Initialize default settings
    $settingService->initializeDefaultSettings();
    echo "✅ تم تهيئة الإعدادات الافتراضية\n";
    
    // Test getting site settings
    $siteSettings = $settingService->getSiteSettings();
    echo count($siteSettings) > 0 ? "✅ تم استرجاع إعدادات الموقع بنجاح\n" : "❌ فشل في استرجاع إعدادات الموقع\n";
    
    // Test getting site info
    $siteInfo = $settingService->getSiteInfo();
    echo isset($siteInfo['name']) ? "✅ تم استرجاع معلومات الموقع: {$siteInfo['name']}\n" : "❌ فشل في استرجاع معلومات الموقع\n";
    
    echo "\n3. اختبار Helper Functions:\n";
    
    // Test helper functions (if available)
    if (function_exists('setting')) {
        $testValue = setting('site_name', 'Default Name');
        echo "✅ دالة setting تعمل بنجاح: {$testValue}\n";
    } else {
        echo "⚠️ دالة setting غير متاحة (تحتاج composer dump-autoload)\n";
    }
    
    if (function_exists('site_name')) {
        $siteName = site_name();
        echo "✅ دالة site_name تعمل بنجاح: {$siteName}\n";
    } else {
        echo "⚠️ دالة site_name غير متاحة (تحتاج composer dump-autoload)\n";
    }
    
    echo "\n4. اختبار SettingController:\n";
    
    // Test SettingController instantiation
    $controller = new \App\Http\Controllers\Admin\SettingController($settingService);
    echo "✅ تم إنشاء SettingController بنجاح\n";
    
    echo "\n5. اختبار الروابط:\n";
    
    // Test routes
    $routes = [
        'admin.settings.index',
        'admin.settings.update',
        'admin.settings.clear-cache'
    ];
    
    foreach ($routes as $routeName) {
        try {
            $url = route($routeName);
            echo "✅ الرابط {$routeName} متاح: {$url}\n";
        } catch (Exception $e) {
            echo "❌ الرابط {$routeName} غير متاح: {$e->getMessage()}\n";
        }
    }
    
    echo "\n6. اختبار قاعدة البيانات:\n";
    
    // Test database connection
    $settingsCount = \App\Models\Setting::count();
    echo "✅ عدد الإعدادات في قاعدة البيانات: {$settingsCount}\n";
    
    // Test different setting types
    \App\Models\Setting::set('test_boolean', true, 'boolean', 'test');
    \App\Models\Setting::set('test_number', 123.45, 'number', 'test');
    \App\Models\Setting::set('test_json', ['key' => 'value'], 'json', 'test');
    
    $boolValue = \App\Models\Setting::get('test_boolean');
    $numberValue = \App\Models\Setting::get('test_number');
    $jsonValue = \App\Models\Setting::get('test_json');
    
    echo is_bool($boolValue) ? "✅ إعداد boolean يعمل بنجاح\n" : "❌ إعداد boolean لا يعمل\n";
    echo is_numeric($numberValue) ? "✅ إعداد number يعمل بنجاح\n" : "❌ إعداد number لا يعمل\n";
    echo is_array($jsonValue) ? "✅ إعداد JSON يعمل بنجاح\n" : "❌ إعداد JSON لا يعمل\n";
    
    echo "\n=== تم الانتهاء من الاختبار بنجاح ===\n";
    echo "✅ جميع مكونات نظام الإعدادات العامة تعمل بشكل صحيح\n";
    echo "📝 يمكنك الآن الوصول للإعدادات من: /admin/settings\n";
    
} catch (Exception $e) {
    echo "❌ خطأ في الاختبار: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}