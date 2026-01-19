<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Cache;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Clear all cache entries that might be related to rate limiting
    $cleared = 0;
    
    // Get all cache keys (this might not work with all cache drivers)
    if (Cache::getStore() instanceof \Illuminate\Cache\FileStore) {
        $cacheDir = storage_path('framework/cache/data');
        if (is_dir($cacheDir)) {
            $files = glob($cacheDir . '/*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                    $cleared++;
                }
            }
        }
    } else {
        // For other cache drivers, try to flush all
        Cache::flush();
        $cleared = 1;
    }
    
    echo "✅ Rate limit cache cleared successfully!\n";
    echo "📊 Cleared {$cleared} cache entries\n";
    echo "🔄 You can now try registering again\n";
    
} catch (Exception $e) {
    echo "❌ Error clearing cache: " . $e->getMessage() . "\n";
    echo "💡 Try running: php artisan cache:clear\n";
}