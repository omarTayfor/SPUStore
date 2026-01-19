<?php
/**
 * Database Setup Script
 * Creates database and runs migrations
 */

require_once __DIR__ . '/../vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

class DatabaseSetup
{
    private $host;
    private $username;
    private $password;
    private $database;

    public function __construct()
    {
        $this->host = $_ENV['DB_HOST'] ?? 'localhost';
        $this->username = $_ENV['DB_USERNAME'] ?? 'root';
        $this->password = $_ENV['DB_PASSWORD'] ?? '';
        $this->database = $_ENV['DB_DATABASE'] ?? 'used_auto_parts_store';
    }

    /**
     * Setup complete database
     */
    public function setup(): array
    {
        echo "🚀 Starting Database Setup\n";
        echo str_repeat("=", 40) . "\n\n";

        $steps = [
            'Test MySQL Connection' => 'testConnection',
            'Create Database' => 'createDatabase',
            'Run Migrations' => 'runMigrations',
            'Seed Database' => 'seedDatabase',
            'Verify Setup' => 'verifySetup'
        ];

        $results = [];
        foreach ($steps as $stepName => $method) {
            echo "📋 $stepName...\n";
            try {
                $result = $this->$method();
                echo "✅ $stepName: SUCCESS\n";
                $results[$stepName] = ['status' => 'success', 'data' => $result];
            } catch (Exception $e) {
                echo "❌ $stepName: FAILED - " . $e->getMessage() . "\n";
                $results[$stepName] = ['status' => 'failed', 'error' => $e->getMessage()];
            }
            echo "\n";
        }

        return $results;
    }

    /**
     * Test MySQL connection
     */
    private function testConnection(): array
    {
        $pdo = new PDO(
            "mysql:host={$this->host}",
            $this->username,
            $this->password
        );
        
        $version = $pdo->query('SELECT VERSION()')->fetchColumn();
        echo "  MySQL Version: $version\n";
        
        return ['version' => $version];
    }

    /**
     * Create database if not exists
     */
    private function createDatabase(): array
    {
        $pdo = new PDO(
            "mysql:host={$this->host}",
            $this->username,
            $this->password
        );
        
        // Check if database exists
        $stmt = $pdo->prepare("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?");
        $stmt->execute([$this->database]);
        
        if ($stmt->fetch()) {
            echo "  Database '{$this->database}' already exists\n";
            return ['action' => 'exists'];
        }
        
        // Create database
        $pdo->exec("CREATE DATABASE `{$this->database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "  Database '{$this->database}' created successfully\n";
        
        return ['action' => 'created'];
    }

    /**
     * Run Laravel migrations
     */
    private function runMigrations(): array
    {
        $projectRoot = dirname(__DIR__);
        
        // Change to project directory
        $oldDir = getcwd();
        chdir($projectRoot);
        
        // Run migrations
        $output = [];
        $returnCode = 0;
        exec('php artisan migrate --force 2>&1', $output, $returnCode);
        
        // Return to original directory
        chdir($oldDir);
        
        if ($returnCode !== 0) {
            throw new Exception('Migration failed: ' . implode("\n", $output));
        }
        
        echo "  Migrations completed successfully\n";
        foreach ($output as $line) {
            if (trim($line)) {
                echo "    $line\n";
            }
        }
        
        return ['output' => $output];
    }

    /**
     * Seed database with sample data
     */
    private function seedDatabase(): array
    {
        $projectRoot = dirname(__DIR__);
        
        // Change to project directory
        $oldDir = getcwd();
        chdir($projectRoot);
        
        // Run seeders
        $output = [];
        $returnCode = 0;
        exec('php artisan db:seed --force 2>&1', $output, $returnCode);
        
        // Return to original directory
        chdir($oldDir);
        
        if ($returnCode !== 0) {
            echo "  Warning: Seeding failed, but this is not critical\n";
            foreach ($output as $line) {
                if (trim($line)) {
                    echo "    $line\n";
                }
            }
            return ['status' => 'warning', 'output' => $output];
        }
        
        echo "  Database seeded successfully\n";
        foreach ($output as $line) {
            if (trim($line)) {
                echo "    $line\n";
            }
        }
        
        return ['output' => $output];
    }

    /**
     * Verify database setup
     */
    private function verifySetup(): array
    {
        $pdo = new PDO(
            "mysql:host={$this->host};dbname={$this->database}",
            $this->username,
            $this->password
        );
        
        // Check tables
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "  Tables created: " . count($tables) . "\n";
        
        $expectedTables = [
            'brands', 'car_models', 'categories', 'products', 
            'product_images', 'users', 'migrations'
        ];
        
        $missingTables = [];
        foreach ($expectedTables as $table) {
            if (!in_array($table, $tables)) {
                $missingTables[] = $table;
            }
        }
        
        if (!empty($missingTables)) {
            echo "  Missing tables: " . implode(', ', $missingTables) . "\n";
        }
        
        // Check sample data
        $counts = [];
        foreach (['brands', 'categories', 'products', 'users'] as $table) {
            if (in_array($table, $tables)) {
                $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
                $count = $stmt->fetchColumn();
                $counts[$table] = $count;
                echo "  $table: $count records\n";
            }
        }
        
        return [
            'tables' => $tables,
            'missing_tables' => $missingTables,
            'record_counts' => $counts
        ];
    }

    /**
     * Quick database check
     */
    public function quickCheck(): array
    {
        try {
            $pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->database}",
                $this->username,
                $this->password
            );
            
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            return [
                'status' => 'connected',
                'database' => $this->database,
                'tables_count' => count($tables),
                'tables' => $tables
            ];
        } catch (Exception $e) {
            return [
                'status' => 'failed',
                'error' => $e->getMessage()
            ];
        }
    }
}

// Command line interface
if (php_sapi_name() === 'cli') {
    $setup = new DatabaseSetup();
    
    $command = $argv[1] ?? 'setup';
    
    switch ($command) {
        case 'setup':
            $results = $setup->setup();
            
            echo "\n" . str_repeat("=", 50) . "\n";
            echo "📊 DATABASE SETUP SUMMARY\n";
            echo str_repeat("=", 50) . "\n\n";
            
            $success = 0;
            $failed = 0;
            
            foreach ($results as $step => $result) {
                $status = $result['status'] === 'success' ? '✅' : '❌';
                echo "$status $step\n";
                
                if ($result['status'] === 'success') {
                    $success++;
                } else {
                    $failed++;
                }
            }
            
            echo "\n✅ Successful steps: $success\n";
            echo "❌ Failed steps: $failed\n";
            
            if ($failed === 0) {
                echo "\n🎉 Database setup completed successfully!\n";
                echo "You can now run the application.\n";
            } else {
                echo "\n🔧 Some steps failed. Please check the errors above.\n";
            }
            break;
            
        case 'check':
            echo "🔍 Quick Database Check\n";
            echo str_repeat("-", 25) . "\n";
            
            $result = $setup->quickCheck();
            
            if ($result['status'] === 'connected') {
                echo "✅ Database connection successful\n";
                echo "  Database: {$result['database']}\n";
                echo "  Tables: {$result['tables_count']}\n";
                
                if (!empty($result['tables'])) {
                    echo "  Table list: " . implode(', ', $result['tables']) . "\n";
                }
            } else {
                echo "❌ Database connection failed\n";
                echo "  Error: {$result['error']}\n";
            }
            break;
            
        default:
            echo "Database Setup Tool\n";
            echo "Usage: php setup_database.php <command>\n\n";
            echo "Commands:\n";
            echo "  setup    Complete database setup (create DB, migrate, seed)\n";
            echo "  check    Quick database connection check\n";
            echo "  help     Show this help message\n";
            break;
    }
}