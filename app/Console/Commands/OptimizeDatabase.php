<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DatabaseOptimizationService;
use App\Services\CacheService;

class OptimizeDatabase extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'db:optimize 
                            {--indexes : Add optimization indexes}
                            {--tables : Optimize database tables}
                            {--cleanup : Clean up old data}
                            {--cache : Warm up caches}
                            {--all : Run all optimizations}';

    /**
     * The console command description.
     */
    protected $description = 'Optimize database performance and clean up old data';

    /**
     * Database optimization service
     */
    protected DatabaseOptimizationService $dbOptimizationService;

    /**
     * Cache service
     */
    protected CacheService $cacheService;

    /**
     * Create a new command instance.
     */
    public function __construct(DatabaseOptimizationService $dbOptimizationService, CacheService $cacheService)
    {
        parent::__construct();
        $this->dbOptimizationService = $dbOptimizationService;
        $this->cacheService = $cacheService;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting database optimization...');

        if ($this->option('all') || $this->option('indexes')) {
            $this->optimizeIndexes();
        }

        if ($this->option('all') || $this->option('tables')) {
            $this->optimizeTables();
        }

        if ($this->option('all') || $this->option('cleanup')) {
            $this->cleanupOldData();
        }

        if ($this->option('all') || $this->option('cache')) {
            $this->warmUpCaches();
        }

        if (!$this->option('indexes') && !$this->option('tables') && !$this->option('cleanup') && !$this->option('cache') && !$this->option('all')) {
            $this->showHelp();
        }

        $this->info('Database optimization completed!');
        return 0;
    }

    /**
     * Add optimization indexes
     */
    protected function optimizeIndexes(): void
    {
        $this->info('Adding optimization indexes...');
        
        $results = $this->dbOptimizationService->addOptimizationIndexes();
        
        foreach ($results as $result) {
            $this->line("  - {$result}");
        }
        
        $this->info('Index optimization completed.');
    }

    /**
     * Optimize database tables
     */
    protected function optimizeTables(): void
    {
        $this->info('Optimizing database tables...');
        
        $results = $this->dbOptimizationService->optimizeTables();
        
        foreach ($results as $result) {
            $this->line("  - {$result}");
        }
        
        $this->info('Table optimization completed.');
    }

    /**
     * Clean up old data
     */
    protected function cleanupOldData(): void
    {
        $this->info('Cleaning up old data...');
        
        if ($this->confirm('This will permanently delete old data. Continue?')) {
            $results = $this->dbOptimizationService->cleanupOldData();
            
            foreach ($results as $result) {
                $this->line("  - {$result}");
            }
            
            $this->info('Data cleanup completed.');
        } else {
            $this->warn('Data cleanup skipped.');
        }
    }

    /**
     * Warm up application caches
     */
    protected function warmUpCaches(): void
    {
        $this->info('Warming up caches...');
        
        $this->cacheService->warmUpCaches();
        
        $this->info('Cache warm-up completed.');
    }

    /**
     * Show command help
     */
    protected function showHelp(): void
    {
        $this->warn('Please specify an optimization option:');
        $this->line('  --indexes  Add optimization indexes');
        $this->line('  --tables   Optimize database tables');
        $this->line('  --cleanup  Clean up old data');
        $this->line('  --cache    Warm up caches');
        $this->line('  --all      Run all optimizations');
        $this->line('');
        $this->line('Example: php artisan db:optimize --all');
    }
}