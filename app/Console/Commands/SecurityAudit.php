<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SecurityService;
use App\Services\DatabaseOptimizationService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class SecurityAudit extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'security:audit 
                            {--permissions : Check file permissions}
                            {--database : Check database security}
                            {--config : Check configuration security}
                            {--logs : Analyze security logs}
                            {--all : Run all security checks}';

    /**
     * The console command description.
     */
    protected $description = 'Perform security audit of the application';

    /**
     * Security service
     */
    protected SecurityService $securityService;

    /**
     * Database optimization service
     */
    protected DatabaseOptimizationService $dbOptimizationService;

    /**
     * Create a new command instance.
     */
    public function __construct(SecurityService $securityService, DatabaseOptimizationService $dbOptimizationService)
    {
        parent::__construct();
        $this->securityService = $securityService;
        $this->dbOptimizationService = $dbOptimizationService;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting security audit...');

        if ($this->option('all') || $this->option('permissions')) {
            $this->checkFilePermissions();
        }

        if ($this->option('all') || $this->option('database')) {
            $this->checkDatabaseSecurity();
        }

        if ($this->option('all') || $this->option('config')) {
            $this->checkConfigurationSecurity();
        }

        if ($this->option('all') || $this->option('logs')) {
            $this->analyzeSecurityLogs();
        }

        if (!$this->option('permissions') && !$this->option('database') && !$this->option('config') && !$this->option('logs') && !$this->option('all')) {
            $this->showHelp();
        }

        $this->info('Security audit completed!');
        return 0;
    }

    /**
     * Check file permissions
     */
    protected function checkFilePermissions(): void
    {
        $this->info('Checking file permissions...');

        $criticalPaths = [
            '.env' => '600',
            'storage' => '755',
            'bootstrap/cache' => '755',
            'config' => '644',
        ];

        foreach ($criticalPaths as $path => $expectedPermission) {
            $fullPath = base_path($path);
            
            if (File::exists($fullPath)) {
                $actualPermission = substr(sprintf('%o', fileperms($fullPath)), -3);
                
                if ($actualPermission === $expectedPermission) {
                    $this->line("  ✓ {$path}: {$actualPermission} (OK)");
                } else {
                    $this->error("  ✗ {$path}: {$actualPermission} (Expected: {$expectedPermission})");
                }
            } else {
                $this->warn("  ? {$path}: File not found");
            }
        }

        // Check for sensitive files in public directory
        $publicSensitiveFiles = ['.env', 'composer.json', 'composer.lock', '.git'];
        
        foreach ($publicSensitiveFiles as $file) {
            if (File::exists(public_path($file))) {
                $this->error("  ✗ Sensitive file found in public directory: {$file}");
            }
        }

        $this->info('File permissions check completed.');
    }

    /**
     * Check database security
     */
    protected function checkDatabaseSecurity(): void
    {
        $this->info('Checking database security...');

        try {
            // Check for default passwords
            $defaultUsers = DB::table('users')
                ->where('email', 'admin@example.com')
                ->orWhere('email', 'test@example.com')
                ->count();

            if ($defaultUsers > 0) {
                $this->error('  ✗ Default test users found in database');
            } else {
                $this->line('  ✓ No default test users found');
            }

            // Check for users with weak passwords (this is a simplified check)
            $weakPasswordUsers = DB::table('users')
                ->where('password', 'LIKE', '%password%')
                ->count();

            if ($weakPasswordUsers > 0) {
                $this->warn("  ! {$weakPasswordUsers} users may have weak passwords");
            } else {
                $this->line('  ✓ No obvious weak passwords detected');
            }

            // Check database indexes for performance
            $stats = $this->dbOptimizationService->getDatabaseStats();
            
            if (isset($stats['index_usage'])) {
                $unusedIndexes = collect($stats['index_usage'])
                    ->where('usage_status', 'Unused')
                    ->count();
                
                if ($unusedIndexes > 0) {
                    $this->warn("  ! {$unusedIndexes} unused database indexes found");
                } else {
                    $this->line('  ✓ Database indexes are being utilized');
                }
            }

        } catch (\Exception $e) {
            $this->error('  ✗ Database security check failed: ' . $e->getMessage());
        }

        $this->info('Database security check completed.');
    }

    /**
     * Check configuration security
     */
    protected function checkConfigurationSecurity(): void
    {
        $this->info('Checking configuration security...');

        // Check APP_DEBUG
        if (config('app.debug') === true) {
            $this->error('  ✗ APP_DEBUG is enabled in production');
        } else {
            $this->line('  ✓ APP_DEBUG is disabled');
        }

        // Check APP_ENV
        if (config('app.env') === 'production') {
            $this->line('  ✓ APP_ENV is set to production');
        } else {
            $this->warn('  ! APP_ENV is not set to production');
        }

        // Check HTTPS configuration
        if (config('app.url') && str_starts_with(config('app.url'), 'https://')) {
            $this->line('  ✓ HTTPS is configured');
        } else {
            $this->warn('  ! HTTPS is not configured in APP_URL');
        }

        // Check session security
        if (config('session.secure') === true) {
            $this->line('  ✓ Secure session cookies enabled');
        } else {
            $this->warn('  ! Secure session cookies not enabled');
        }

        if (config('session.http_only') === true) {
            $this->line('  ✓ HTTP-only session cookies enabled');
        } else {
            $this->error('  ✗ HTTP-only session cookies not enabled');
        }

        // Check database connection encryption
        if (config('database.connections.mysql.options')) {
            $this->line('  ✓ Database connection options configured');
        } else {
            $this->warn('  ! Database connection encryption not explicitly configured');
        }

        $this->info('Configuration security check completed.');
    }

    /**
     * Analyze security logs
     */
    protected function analyzeSecurityLogs(): void
    {
        $this->info('Analyzing security logs...');

        try {
            $stats = $this->securityService->getSecurityStats();

            $this->line("  Failed login attempts today: {$stats['failed_login_attempts_today']}");
            $this->line("  Blocked IPs: {$stats['blocked_ips_count']}");
            $this->line("  Suspicious activities today: {$stats['suspicious_activities_today']}");
            $this->line("  XSS attempts blocked: {$stats['xss_attempts_blocked']}");

            if ($stats['failed_login_attempts_today'] > 50) {
                $this->error('  ✗ High number of failed login attempts detected');
            }

            if ($stats['suspicious_activities_today'] > 10) {
                $this->warn('  ! Suspicious activities detected today');
            }

            if ($stats['xss_attempts_blocked'] > 0) {
                $this->warn('  ! XSS attempts have been blocked today');
            }

        } catch (\Exception $e) {
            $this->error('  ✗ Security log analysis failed: ' . $e->getMessage());
        }

        $this->info('Security log analysis completed.');
    }

    /**
     * Show command help
     */
    protected function showHelp(): void
    {
        $this->warn('Please specify a security check option:');
        $this->line('  --permissions  Check file permissions');
        $this->line('  --database     Check database security');
        $this->line('  --config       Check configuration security');
        $this->line('  --logs         Analyze security logs');
        $this->line('  --all          Run all security checks');
        $this->line('');
        $this->line('Example: php artisan security:audit --all');
    }
}