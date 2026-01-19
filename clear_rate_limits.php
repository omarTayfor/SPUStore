<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Cache;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🧹 Clearing rate limit cache...\n";

try {
    // Clear all cache entries that might be rate limit related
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
        // For other cache drivers, just flush everything
        Cache::flush();
        $cleared = 1;
    }
    
    echo "✅ Cleared {$cleared} cache entries\n";
    echo "✅ Rate limits have been reset\n";
    echo "🔄 You can now make requests without rate limit restrictions\n";
    
} catch (Exception $e) {
    echo "❌ Error clearing cache: " . $e->getMessage() . "\n";
    exit(1);
}