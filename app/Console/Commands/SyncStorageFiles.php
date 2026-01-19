<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

class SyncStorageFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'storage:sync-files';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync storage files to public directory for logo and favicon access';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('بدء مزامنة ملفات التخزين...');

        // Sync logo files
        $logoPath = Setting::get('site_logo');
        if ($logoPath) {
            $this->syncFile($logoPath, 'الشعار');
        }

        // Sync favicon files
        $faviconPath = Setting::get('site_favicon');
        if ($faviconPath) {
            $this->syncFile($faviconPath, 'الأيقونة');
        }

        // Sync all logos directory
        $this->syncDirectory('logos', 'الشعارات');

        // Sync all favicons directory
        $this->syncDirectory('favicons', 'الأيقونات');

        $this->info('تمت مزامنة ملفات التخزين بنجاح!');
    }

    /**
     * Sync a single file
     */
    private function syncFile(string $path, string $type): void
    {
        $sourcePath = storage_path('app/public/' . $path);
        $publicPath = public_path('storage/' . $path);

        if (file_exists($sourcePath)) {
            // Create directory if it doesn't exist
            $publicDir = dirname($publicPath);
            if (!is_dir($publicDir)) {
                mkdir($publicDir, 0755, true);
            }

            // Copy file
            if (copy($sourcePath, $publicPath)) {
                $this->line("✓ تم مزامنة {$type}: {$path}");
            } else {
                $this->error("✗ فشل في مزامنة {$type}: {$path}");
            }
        } else {
            $this->warn("⚠ الملف غير موجود: {$sourcePath}");
        }
    }

    /**
     * Sync entire directory
     */
    private function syncDirectory(string $dir, string $type): void
    {
        $sourceDir = storage_path('app/public/' . $dir);
        $publicDir = public_path('storage/' . $dir);

        if (is_dir($sourceDir)) {
            // Create public directory if it doesn't exist
            if (!is_dir($publicDir)) {
                mkdir($publicDir, 0755, true);
            }

            // Get all files in directory
            $files = glob($sourceDir . '/*');
            $syncedCount = 0;

            foreach ($files as $file) {
                if (is_file($file)) {
                    $filename = basename($file);
                    $publicFile = $publicDir . '/' . $filename;

                    if (copy($file, $publicFile)) {
                        $syncedCount++;
                    }
                }
            }

            $this->line("✓ تم مزامنة {$syncedCount} ملف من {$type}");
        } else {
            $this->warn("⚠ المجلد غير موجود: {$sourceDir}");
        }
    }
}