<?php
/**
 * Database Backup Script
 * Creates a backup of the MySQL database
 */

require_once __DIR__ . '/../vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

class DatabaseBackup
{
    private $host;
    private $username;
    private $password;
    private $database;
    private $backupDir;

    public function __construct()
    {
        $this->host = $_ENV['DB_HOST'] ?? 'localhost';
        $this->username = $_ENV['DB_USERNAME'] ?? 'root';
        $this->password = $_ENV['DB_PASSWORD'] ?? '';
        $this->database = $_ENV['DB_DATABASE'] ?? 'used_auto_parts';
        $this->backupDir = __DIR__ . '/../storage/backups';
        
        // Create backup directory if it doesn't exist
        if (!is_dir($this->backupDir)) {
            mkdir($this->backupDir, 0755, true);
        }
    }

    /**
     * Create database backup
     */
    public function createBackup(): array
    {
        try {
            $timestamp = date('Y-m-d_H-i-s');
            $filename = "backup_{$this->database}_{$timestamp}.sql";
            $filepath = $this->backupDir . '/' . $filename;

            // Create mysqldump command
            $command = sprintf(
                'mysqldump --host=%s --user=%s --password=%s --single-transaction --routines --triggers %s > %s',
                escapeshellarg($this->host),
                escapeshellarg($this->username),
                escapeshellarg($this->password),
                escapeshellarg($this->database),
                escapeshellarg($filepath)
            );

            // Execute backup command
            $output = [];
            $returnCode = 0;
            exec($command, $output, $returnCode);

            if ($returnCode === 0 && file_exists($filepath)) {
                $fileSize = filesize($filepath);
                return [
                    'success' => true,
                    'message' => 'Backup created successfully',
                    'filename' => $filename,
                    'filepath' => $filepath,
                    'size' => $this->formatBytes($fileSize),
                    'timestamp' => $timestamp
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to create backup',
                    'error' => implode("\n", $output)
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
     * Restore database from backup
     */
    public function restoreBackup(string $backupFile): array
    {
        try {
            $filepath = $this->backupDir . '/' . $backupFile;
            
            if (!file_exists($filepath)) {
                return [
                    'success' => false,
                    'message' => 'Backup file not found'
                ];
            }

            // Create mysql restore command
            $command = sprintf(
                'mysql --host=%s --user=%s --password=%s %s < %s',
                escapeshellarg($this->host),
                escapeshellarg($this->username),
                escapeshellarg($this->password),
                escapeshellarg($this->database),
                escapeshellarg($filepath)
            );

            // Execute restore command
            $output = [];
            $returnCode = 0;
            exec($command, $output, $returnCode);

            if ($returnCode === 0) {
                return [
                    'success' => true,
                    'message' => 'Database restored successfully',
                    'filename' => $backupFile
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to restore database',
                    'error' => implode("\n", $output)
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error restoring backup: ' . $e->getMessage()
            ];
        }
    }

    /**
     * List all backup files
     */
    public function listBackups(): array
    {
        $backups = [];
        $files = glob($this->backupDir . '/backup_*.sql');
        
        foreach ($files as $file) {
            $filename = basename($file);
            $backups[] = [
                'filename' => $filename,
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
     * Delete old backups (keep only last N backups)
     */
    public function cleanupOldBackups(int $keepCount = 10): array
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

    /**
     * Test database connection
     */
    public function testConnection(): array
    {
        try {
            $pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->database}",
                $this->username,
                $this->password
            );
            
            $stmt = $pdo->query('SELECT COUNT(*) as table_count FROM information_schema.tables WHERE table_schema = ?');
            $stmt->execute([$this->database]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'success' => true,
                'message' => 'Database connection successful',
                'table_count' => $result['table_count']
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Database connection failed: ' . $e->getMessage()
            ];
        }
    }
}

// Command line interface
if (php_sapi_name() === 'cli') {
    $backup = new DatabaseBackup();
    
    $command = $argv[1] ?? 'help';
    
    switch ($command) {
        case 'create':
            echo "Creating database backup...\n";
            $result = $backup->createBackup();
            if ($result['success']) {
                echo "✓ Backup created successfully!\n";
                echo "  File: {$result['filename']}\n";
                echo "  Size: {$result['size']}\n";
                echo "  Path: {$result['filepath']}\n";
            } else {
                echo "✗ Failed to create backup: {$result['message']}\n";
                if (isset($result['error'])) {
                    echo "  Error: {$result['error']}\n";
                }
            }
            break;
            
        case 'list':
            echo "Available backups:\n";
            $backups = $backup->listBackups();
            if (empty($backups)) {
                echo "  No backups found.\n";
            } else {
                foreach ($backups as $b) {
                    echo "  - {$b['filename']} ({$b['size']}) - {$b['created']}\n";
                }
            }
            break;
            
        case 'restore':
            if (!isset($argv[2])) {
                echo "Usage: php backup_database.php restore <backup_filename>\n";
                exit(1);
            }
            $filename = $argv[2];
            echo "Restoring database from backup: $filename\n";
            $result = $backup->restoreBackup($filename);
            if ($result['success']) {
                echo "✓ Database restored successfully!\n";
            } else {
                echo "✗ Failed to restore database: {$result['message']}\n";
            }
            break;
            
        case 'cleanup':
            $keepCount = isset($argv[2]) ? (int)$argv[2] : 10;
            echo "Cleaning up old backups (keeping last $keepCount)...\n";
            $result = $backup->cleanupOldBackups($keepCount);
            echo "✓ Deleted {$result['deleted_count']} old backups\n";
            echo "  Remaining backups: {$result['remaining_count']}\n";
            break;
            
        case 'test':
            echo "Testing database connection...\n";
            $result = $backup->testConnection();
            if ($result['success']) {
                echo "✓ {$result['message']}\n";
                echo "  Tables found: {$result['table_count']}\n";
            } else {
                echo "✗ {$result['message']}\n";
            }
            break;
            
        default:
            echo "Database Backup Tool\n";
            echo "Usage: php backup_database.php <command> [options]\n\n";
            echo "Commands:\n";
            echo "  create              Create a new backup\n";
            echo "  list                List all available backups\n";
            echo "  restore <filename>  Restore from a backup file\n";
            echo "  cleanup [count]     Delete old backups (default: keep 10)\n";
            echo "  test                Test database connection\n";
            echo "  help                Show this help message\n\n";
            echo "Examples:\n";
            echo "  php backup_database.php create\n";
            echo "  php backup_database.php restore backup_used_auto_parts_2025-01-18_14-30-00.sql\n";
            echo "  php backup_database.php cleanup 5\n";
            break;
    }
}