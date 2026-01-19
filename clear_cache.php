<?php

echo "=== تنظيف Cache Laravel ===\n\n";

// تشغيل أوامر تنظيف الـ cache
$commands = [
    'php artisan route:clear' => 'تنظيف cache الـ routes',
    'php artisan config:clear' => 'تنظيف cache الإعدادات',
    'php artisan cache:clear' => 'تنظيف cache التطبيق',
    'php artisan view:clear' => 'تنظيف cache الـ views',
    'php artisan optimize:clear' => 'تنظيف جميع أنواع الـ cache'
];

foreach ($commands as $command => $description) {
    echo "تشغيل: $command ($description)\n";
    $output = [];
    $returnCode = 0;
    exec($command . ' 2>&1', $output, $returnCode);
    
    if ($returnCode === 0) {
        echo "✅ نجح: " . implode("\n", $output) . "\n";
    } else {
        echo "❌ فشل: " . implode("\n", $output) . "\n";
    }
    echo "---\n";
}

echo "\n=== اختبار الـ Routes بعد التنظيف ===\n";

// محاولة قراءة قائمة الـ routes
echo "تشغيل: php artisan route:list --name=api.models.generations\n";
$output = [];
exec('php artisan route:list --name=api.models.generations 2>&1', $output);
echo implode("\n", $output) . "\n";

echo "\n=== اكتمل تنظيف الـ Cache ===\n";
echo "يرجى إعادة تشغيل الخادم وتجربة الموقع مرة أخرى\n";

?>