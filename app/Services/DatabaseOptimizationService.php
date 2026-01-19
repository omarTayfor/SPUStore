<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class DatabaseOptimizationService
{
    /**
     * Add missing database indexes for better performance
     */
    public function addOptimizationIndexes(): array
    {
        $results = [];

        try {
            // Products table indexes
            if (!$this->indexExists('products', 'idx_products_active_stock')) {
                Schema::table('products', function (Blueprint $table) {
                    $table->index(['is_active', 'stock_quantity'], 'idx_products_active_stock');
                });
                $results[] = 'Added index idx_products_active_stock to products table';
            }

            if (!$this->indexExists('products', 'idx_products_category_brand')) {
                Schema::table('products', function (Blueprint $table) {
                    $table->index(['category_id', 'brand_id'], 'idx_products_category_brand');
                });
                $results[] = 'Added index idx_products_category_brand to products table';
            }

            if (!$this->indexExists('products', 'idx_products_price_range')) {
                Schema::table('products', function (Blueprint $table) {
                    $table->index(['price', 'is_active'], 'idx_products_price_range');
                });
                $results[] = 'Added index idx_products_price_range to products table';
            }

            // Users table indexes
            if (!$this->indexExists('users', 'idx_users_email_verified')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->index(['email', 'email_verified_at'], 'idx_users_email_verified');
                });
                $results[] = 'Added index idx_users_email_verified to users table';
            }

            if (!$this->indexExists('users', 'idx_users_created_at')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->index('created_at', 'idx_users_created_at');
                });
                $results[] = 'Added index idx_users_created_at to users table';
            }

            // Categories table indexes
            if (!$this->indexExists('categories', 'idx_categories_active_sort')) {
                Schema::table('categories', function (Blueprint $table) {
                    $table->index(['is_active', 'sort_order'], 'idx_categories_active_sort');
                });
                $results[] = 'Added index idx_categories_active_sort to categories table';
            }

            // Brands table indexes
            if (!$this->indexExists('brands', 'idx_brands_active_name')) {
                Schema::table('brands', function (Blueprint $table) {
                    $table->index(['is_active', 'name'], 'idx_brands_active_name');
                });
                $results[] = 'Added index idx_brands_active_name to brands table';
            }

        } catch (\Exception $e) {
            $results[] = 'Error adding indexes: ' . $e->getMessage();
        }

        return $results;
    }

    /**
     * Optimize database tables
     */
    public function optimizeTables(): array
    {
        $results = [];
        $tables = ['products', 'categories', 'brands', 'users'];

        foreach ($tables as $table) {
            try {
                DB::statement("OPTIMIZE TABLE {$table}");
                $results[] = "Optimized table: {$table}";
            } catch (\Exception $e) {
                $results[] = "Error optimizing table {$table}: " . $e->getMessage();
            }
        }

        return $results;
    }

    /**
     * Analyze slow queries and provide recommendations
     */
    public function analyzeSlowQueries(): array
    {
        $recommendations = [];

        try {
            // Enable slow query log analysis
            $slowQueries = DB::select("
                SELECT sql_text, exec_count, avg_timer_wait/1000000000 as avg_time_seconds
                FROM performance_schema.events_statements_summary_by_digest 
                WHERE avg_timer_wait > 1000000000 
                ORDER BY avg_timer_wait DESC 
                LIMIT 10
            ");

            foreach ($slowQueries as $query) {
                $recommendations[] = [
                    'query' => substr($query->sql_text, 0, 100) . '...',
                    'avg_time' => round($query->avg_time_seconds, 3) . 's',
                    'exec_count' => $query->exec_count,
                    'recommendation' => $this->getQueryRecommendation($query->sql_text)
                ];
            }

        } catch (\Exception $e) {
            $recommendations[] = [
                'error' => 'Could not analyze slow queries: ' . $e->getMessage()
            ];
        }

        return $recommendations;
    }

    /**
     * Get database statistics
     */
    public function getDatabaseStats(): array
    {
        try {
            $stats = [];

            // Table sizes
            $tableSizes = DB::select("
                SELECT 
                    table_name,
                    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb,
                    table_rows
                FROM information_schema.tables 
                WHERE table_schema = DATABASE()
                ORDER BY (data_length + index_length) DESC
            ");

            $stats['table_sizes'] = $tableSizes;

            // Index usage
            $indexUsage = DB::select("
                SELECT 
                    table_name,
                    index_name,
                    cardinality,
                    CASE 
                        WHEN cardinality = 0 THEN 'Unused'
                        WHEN cardinality < 10 THEN 'Low Usage'
                        ELSE 'Good Usage'
                    END as usage_status
                FROM information_schema.statistics 
                WHERE table_schema = DATABASE()
                AND index_name != 'PRIMARY'
                ORDER BY table_name, cardinality DESC
            ");

            $stats['index_usage'] = $indexUsage;

            return $stats;

        } catch (\Exception $e) {
            return ['error' => 'Could not get database stats: ' . $e->getMessage()];
        }
    }

    /**
     * Clean up old data
     */
    public function cleanupOldData(): array
    {
        $results = [];

        try {
            // Clean up old activity logs (older than 6 months)
            if (Schema::hasTable('activity_logs')) {
                $deleted = DB::table('activity_logs')
                    ->where('created_at', '<', now()->subMonths(6))
                    ->delete();
                $results[] = "Deleted {$deleted} old activity log entries";
            }

            // Clean up old sessions (older than 30 days)
            if (Schema::hasTable('sessions')) {
                $deleted = DB::table('sessions')
                    ->where('last_activity', '<', now()->subDays(30)->timestamp)
                    ->delete();
                $results[] = "Deleted {$deleted} old session entries";
            }

            // Clean up failed jobs (older than 7 days)
            if (Schema::hasTable('failed_jobs')) {
                $deleted = DB::table('failed_jobs')
                    ->where('failed_at', '<', now()->subDays(7))
                    ->delete();
                $results[] = "Deleted {$deleted} old failed job entries";
            }

        } catch (\Exception $e) {
            $results[] = 'Error during cleanup: ' . $e->getMessage();
        }

        return $results;
    }

    /**
     * Check if index exists on table
     */
    private function indexExists(string $table, string $indexName): bool
    {
        try {
            $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);
            return count($indexes) > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get query optimization recommendation
     */
    private function getQueryRecommendation(string $query): string
    {
        $query = strtolower($query);

        if (strpos($query, 'select') !== false && strpos($query, 'where') === false) {
            return 'Consider adding WHERE clause to limit results';
        }

        if (strpos($query, 'order by') !== false && strpos($query, 'limit') === false) {
            return 'Consider adding LIMIT clause when using ORDER BY';
        }

        if (strpos($query, 'like') !== false) {
            return 'Consider using full-text search instead of LIKE for better performance';
        }

        if (strpos($query, 'join') !== false) {
            return 'Ensure proper indexes exist on JOIN columns';
        }

        return 'Review query structure and add appropriate indexes';
    }
}