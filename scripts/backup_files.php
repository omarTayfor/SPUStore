<?php
/**
 * Files Backup Script
 * Creates a backup of important files and directories
 */

class FilesBackup
{
    private $backupDir;
    private $projectRoot;

    public function __construct()
    {
        $this->projectRoot = dirname(__DIR__);
        $this->backupDir = $this->projectRoot . '/storage/backups';
        
        // Create backup directory if it doesn't exist
        if (!is_dir($this->backupDir)) {
            mkdir($this->backupDir, 0755, true);
        }
    }

    /**
     * Create complete files backup
     */
    public function createFullBackup(): array
    {
        try {
            $timestamp = date('Y-m-d_H-i-s');
            $filename = "files_backup_{$timestamp}.zip";
            $filepath = $this->backupDir . '/' . $filename;

            $zip = new ZipArchive();
            if ($zip->open($filepath, ZipArchive::CREATE) !== TRUE) {
                return [
                    'success' => false,
                    'message' => 'Cannot create zip file'
                ];
            }

            // Directories to backup
            $dirsToBackup = [
                'app',
                'config',
                'database',
                'resources',
                'routes',
                'public/css',
                'public/js',
                'public/images',
                'lang',
                'docs'
            ];

            // Files to backup
            $filesToBackup = [
                '.env.example',
                'composer.json',
                'package.json',
                'README.md'
            ];

            $totalFiles = 0;

            // Add directories
            foreach ($dirsToBackup as $dir) {
                $fullPath = $this->projectRoot . '/' . $dir;
                if (is_dir($fullPath)) {
                    $totalFiles += $this->addDirectoryToZip($zip, $fullPath, $dir);
                }
            }

            // Add individual files
            foreach ($filesToBackup as $file) {
                $fullPath = $this->projectRoot . '/' . $file;
                if (file_exists($fullPath)) {
                    $zip->addFile($fullPath, $file);
                    $totalFiles++;
                }
            }

            $zip->close();

            if (file_exists($filepath)) {
                $fileSize = filesize($filepath);
                return [
                    'success' => true,
                    'message' => 'Files backup created successfully',
                    'filename' => $filename,
                    'filepath' => $filepath,
                    'size' => $this->formatBytes($fileSize),
                    'files_count' => $totalFiles,
                    'timestamp' => $timestamp
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to create backup file'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error creating backup: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create uploads backup (images and files)
     */
    public function createUploadsBackup(): array
    {
        try {
            $timestamp = date('Y-m-d_H-i-s');
            $filename = "uploads_backup_{$timestamp}.zip";
            $filepath = $this->backupDir . '/' . $filename;

            $zip = new ZipArchive();
            if ($zip->open($filepath, ZipArchive::CREATE) !== TRUE) {
                return [
                    'success' => false,
                    'message' => 'Cannot create zip file'
                ];
            }

            $totalFiles = 0;

            // Backup uploaded images
            $uploadsDir = $this->projectRoot . '/public/images/products';
            if (is_dir($uploadsDir)) {
                $totalFiles += $this->addDirectoryToZip($zip, $uploadsDir, 'public/images/products');
            }

            // Backup import files
            $importDir = $this->projectRoot . '/import';
            if (is_dir($importDir)) {
                $totalFiles += $this->addDirectoryToZip($zip, $importDir, 'import');
            }

            // Backup storage files (except logs and cache)
            $storageDir = $this->projectRoot . '/storage/app';
            if (is_dir($storageDir)) {
                $totalFiles += $this->addDirectoryToZip($zip, $storageDir, 'storage/app');
            }

            $zip->close();

            if (file_exists($filepath)) {
                $fileSize = filesize($filepath);
                return [
                    'success' => true,
                    'message' => 'Uploads backup created successfully',
                    'filename' => $filename,
                    'filepath' => $filepath,
                    'size' => $this->formatBytes($fileSize),
                    'files_count' => $totalFiles,
                    'timestamp' => $timestamp
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to create backup file'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error creating backup: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Extract backup files
     */
    public function extractBackup(string $backupFile, string $extractTo = null): array
    {
        try {
            $filepath = $this->backupDir . '/' . $backupFile;
            
            if (!file_exists($filepath)) {
                return [
                    'success' => false,
                    'message' => 'Backup file not found'
                ];
            }

            if ($extractTo === null) {
                $extractTo = $this->backupDir . '/extracted_' . date('Y-m-d_H-i-s');
            }

            if (!is_dir($extractTo)) {
                mkdir($extractTo, 0755, true);
            }

            $zip = new ZipArchive();
            if ($zip->open($filepath) === TRUE) {
                $zip->extractTo($extractTo);
                $filesCount = $zip->numFiles;
                $zip->close();

                return [
                    'success' => true,
                    'message' => 'Backup extracted successfully',
                    'extract_path' => $extractTo,
                    'files_count' => $filesCount
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Cannot open backup file'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error extracting backup: ' . $e->getMessage()
            ];
        }
    }

    /**
     * List all backup files
     */
    public function listBackups(): array
    {
        $backups = [];
        $files = glob($this->backupDir . '/*_backup_*.zip');
        
        foreach ($files as $file) {
            $filename = basename($file);
            $backups[] = [
                'filename' => $filename,
                'type' => strpos($filename, 'files_backup') !== false ? 'Full Backup' : 'Uploads Backup',
                'size' => $this->formatBytes(filesize($file)),
                'created' => date('Y-m-d H:i:s', filemtime($file)),
                'path' => $file
            ];
        }

        // Sort by creation time (newest first)
        usort($backups, function($a, $b) {
            return strtotime($b['created']) - strtotime($a['created']);
        });

        return $backups;
    }

    /**
     * Delete old backups
     */
    public function cleanupOldBackups(int $keepCount = 5): array
    {
        $backups = $this->listBackups();
        $deleted = [];

        if (count($backups) > $keepCount) {
            $toDelete = array_slice($backups, $keepCount);
            
            foreach ($toDelete as $backup) {
                if (unlink($backup['path'])) {
                    $deleted[] = $backup['filename'];
                }
            }
        }

        return [
            'deleted_count' => count($deleted),
            'deleted_files' => $deleted,
            'remaining_count' => count($backups) - count($deleted)
        ];
    }

    /**
     * Add directory to zip recursively
     */
    private function addDirectoryToZip(ZipArchive $zip, string $dir, string $zipPath): int
    {
        $filesAdded = 0;
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $filePath = $file->getRealPath();
                $relativePath = $zipPath . '/' . substr($filePath, strlen($dir) + 1);
                
                // Skip certain file types
                $extension = strtolower($file->getExtension());
                if (in_array($extension, ['log', 'cache', 'tmp'])) {
                    continue;
                }
                
                $zip->addFile($filePath, $relativePath);
                $filesAdded++;
            }
        }

        return $filesAdded;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}

// Command line interface
if (php_sapi_name() === 'cli') {
    $backup = new FilesBackup();
    
    $command = $argv[1] ?? 'help';
    
    switch ($command) {
        case 'full':
            echo "Creating full files backup...\n";
            $result = $backup->createFullBackup();
            if ($result['success']) {
                echo "✓ Full backup created successfully!\n";
                echo "  File: {$result['filename']}\n";
                echo "  Size: {$result['size']}\n";
                echo "  Files: {$result['files_count']}\n";
                echo "  Path: {$result['filepath']}\n";
            } else {
                echo "✗ Failed to create backup: {$result['message']}\n";
            }
            break;
            
        case 'uploads':
            echo "Creating uploads backup...\n";
            $result = $backup->createUploadsBackup();
            if ($result['success']) {
                echo "✓ Uploads backup created successfully!\n";
                echo "  File: {$result['filename']}\n";
                echo "  Size: {$result['size']}\n";
                echo "  Files: {$result['files_count']}\n";
                echo "  Path: {$result['filepath']}\n";
            } else {
                echo "✗ Failed to create backup: {$result['message']}\n";
            }
            break;
            
        case 'list':
            echo "Available file backups:\n";
            $backups = $backup->listBackups();
            if (empty($backups)) {
                echo "  No backups found.\n";
            } else {
                foreach ($backups as $b) {
                    echo "  - {$b['filename']} ({$b['type']}) - {$b['size']} - {$b['created']}\n";
                }
            }
            break;
            
        case 'extract':
            if (!isset($argv[2])) {
                echo "Usage: php backup_files.php extract <backup_filename> [extract_path]\n";
                exit(1);
            }
            $filename = $argv[2];
            $extractPath = $argv[3] ?? null;
            echo "Extracting backup: $filename\n";
            $result = $backup->extractBackup($filename, $extractPath);
            if ($result['success']) {
                echo "✓ Backup extracted successfully!\n";
                echo "  Path: {$result['extract_path']}\n";
                echo "  Files: {$result['files_count']}\n";
            } else {
                echo "✗ Failed to extract backup: {$result['message']}\n";
            }
            break;
            
        case 'cleanup':
            $keepCount = isset($argv[2]) ? (int)$argv[2] : 5;
            echo "Cleaning up old file backups (keeping last $keepCount)...\n";
            $result = $backup->cleanupOldBackups($keepCount);
            echo "✓ Deleted {$result['deleted_count']} old backups\n";
            echo "  Remaining backups: {$result['remaining_count']}\n";
            break;
            
        default:
            echo "Files Backup Tool\n";
            echo "Usage: php backup_files.php <command> [options]\n\n";
            echo "Commands:\n";
            echo "  full                Create full files backup\n";
            echo "  uploads             Create uploads backup only\n";
            echo "  list                List all available backups\n";
            echo "  extract <filename>  Extract a backup file\n";
            echo "  cleanup [count]     Delete old backups (default: keep 5)\n";
            echo "  help                Show this help message\n\n";
            echo "Examples:\n";
            echo "  php backup_files.php full\n";
            echo "  php backup_files.php uploads\n";
            echo "  php backup_files.php extract files_backup_2025-01-18_14-30-00.zip\n";
            echo "  php backup_files.php cleanup 3\n";
            break;
    }
}