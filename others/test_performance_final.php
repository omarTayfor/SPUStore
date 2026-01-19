<?php
/**
 * Performance Testing Script
 * Tests website performance and load times
 */

class PerformanceTest
{
    private $baseUrl;
    private $results = [];

    public function __construct($baseUrl = 'http://localhost:8000')
    {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    /**
     * Run performance tests
     */
    public function runPerformanceTests(): array
    {
        echo "⚡ Starting Performance Tests\n";
        echo str_repeat("=", 40) . "\n\n";

        $tests = [
            'Page Load Times' => 'testPageLoadTimes',
            'Database Performance' => 'testDatabasePerformance',
            'File System Performance' => 'testFileSystemPerformance',
            'Memory Usage' => 'testMemoryUsage',
            'Image Optimization' => 'testImageOptimization',
            'CSS/JS Optimization' => 'testAssetOptimization'
        ];

        foreach ($tests as $testName => $method) {
            echo "🔍 Testing: $testName\n";
            echo str_repeat("-", 25) . "\n";
            
            try {
                $this->$method();
                echo "✅ $testName: PASSED\n\n";
            } catch (Exception $e) {
                echo "❌ $testName: FAILED - " . $e->getMessage() . "\n\n";
            }
        }

        return $this->generatePerformanceReport();
    }

    /**
     * Test page load times
     */
    private function testPageLoadTimes(): void
    {
        $pages = [
            '/' => 'Home Page',
            '/products' => 'Products Page',
            '/search?q=engine' => 'Search Results',
            '/login' => 'Login Page',
            '/about' => 'About Page'
        ];

        $totalTime = 0;
        $pageCount = 0;

        foreach ($pages as $url => $name) {
            $startTime = microtime(true);
            $response = $this->makeRequest($url);
            $loadTime = microtime(true) - $startTime;
            
            $totalTime += $loadTime;
            $pageCount++;
            
            $status = $loadTime < 2.0 ? '✅' : ($loadTime < 5.0 ? '⚠️' : '❌');
            echo "  $status $name: " . round($loadTime, 3) . "s\n";
            
            $this->results['page_load_times'][$name] = $loadTime;
        }

        $avgTime = $totalTime / $pageCount;
        echo "  📊 Average Load Time: " . round($avgTime, 3) . "s\n";
        $this->results['average_load_time'] = $avgTime;
    }

    /**
     * Test database performance
     */
    private function testDatabasePerformance(): void
    {
        try {
            $pdo = new PDO(
                "mysql:host=" . ($_ENV['DB_HOST'] ?? 'localhost') . ";dbname=" . ($_ENV['DB_DATABASE'] ?? 'used_auto_parts'),
                $_ENV['DB_USERNAME'] ?? 'root',
                $_ENV['DB_PASSWORD'] ?? ''
            );

            // Test simple query
            $start = microtime(true);
            $stmt = $pdo->query("SELECT COUNT(*) FROM products");
            $simpleQueryTime = microtime(true) - $start;
            echo "  ✅ Simple Query: " . round($simpleQueryTime * 1000, 2) . "ms\n";

            // Test complex query with joins
            $start = microtime(true);
            $stmt = $pdo->query("
                SELECT p.name, b.name as brand, m.name as model, c.name as category
                FROM products p
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN car_models m ON p.model_id = m.id
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1
                LIMIT 50
            ");
            $complexQueryTime = microtime(true) - $start;
            echo "  ✅ Complex Query: " . round($complexQueryTime * 1000, 2) . "ms\n";

            // Test search query
            $start = microtime(true);
            $stmt = $pdo->prepare("
                SELECT p.* FROM products p
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE p.name LIKE ? OR b.name LIKE ?
                LIMIT 20
            ");
            $stmt->execute(['%engine%', '%engine%']);
            $searchQueryTime = microtime(true) - $start;
            echo "  ✅ Search Query: " . round($searchQueryTime * 1000, 2) . "ms\n";

            // Check for slow queries
            if ($complexQueryTime > 0.1) {
                echo "  ⚠️  Complex queries may need optimization\n";
            }

            $this->results['database_performance'] = [
                'simple_query' => $simpleQueryTime,
                'complex_query' => $complexQueryTime,
                'search_query' => $searchQueryTime
            ];

        } catch (Exception $e) {
            echo "  ❌ Database connection failed: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Test file system performance
     */
    private function testFileSystemPerformance(): void
    {
        $testDir = __DIR__ . '/storage/temp_test';
        if (!is_dir($testDir)) {
            mkdir($testDir, 0755, true);
        }

        // Test file write performance
        $start = microtime(true);
        $testData = str_repeat('Test data ', 1000);
        for ($i = 0; $i < 10; $i++) {
            file_put_contents($testDir . "/test_$i.txt", $testData);
        }
        $writeTime = microtime(true) - $start;
        echo "  ✅ File Write (10 files): " . round($writeTime * 1000, 2) . "ms\n";

        // Test file read performance
        $start = microtime(true);
        for ($i = 0; $i < 10; $i++) {
            $content = file_get_contents($testDir . "/test_$i.txt");
        }
        $readTime = microtime(true) - $start;
        echo "  ✅ File Read (10 files): " . round($readTime * 1000, 2) . "ms\n";

        // Clean up test files
        for ($i = 0; $i < 10; $i++) {
            unlink($testDir . "/test_$i.txt");
        }
        rmdir($testDir);

        $this->results['file_system_performance'] = [
            'write_time' => $writeTime,
            'read_time' => $readTime
        ];
    }

    /**
     * Test memory usage
     */
    private function testMemoryUsage(): void
    {
        $initialMemory = memory_get_usage(true);
        $peakMemory = memory_get_peak_usage(true);
        
        echo "  📊 Current Memory Usage: " . $this->formatBytes($initialMemory) . "\n";
        echo "  📊 Peak Memory Usage: " . $this->formatBytes($peakMemory) . "\n";
        
        $memoryLimit = ini_get('memory_limit');
        echo "  📊 Memory Limit: $memoryLimit\n";
        
        // Test memory usage during operations
        $testArray = [];
        $start = memory_get_usage(true);
        
        // Simulate loading products
        for ($i = 0; $i < 1000; $i++) {
            $testArray[] = [
                'id' => $i,
                'name' => 'Product ' . $i,
                'description' => str_repeat('Description ', 10),
                'price' => rand(100, 1000)
            ];
        }
        
        $memoryUsed = memory_get_usage(true) - $start;
        echo "  📊 Memory for 1000 products: " . $this->formatBytes($memoryUsed) . "\n";
        
        unset($testArray);
        
        $this->results['memory_usage'] = [
            'initial' => $initialMemory,
            'peak' => $peakMemory,
            'limit' => $memoryLimit,
            'test_operation' => $memoryUsed
        ];
    }

    /**
     * Test image optimization
     */
    private function testImageOptimization(): void
    {
        $imageDir = __DIR__ . '/public/images';
        $totalSize = 0;
        $imageCount = 0;
        $largeImages = 0;
        $unoptimizedImages = 0;

        if (is_dir($imageDir)) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($imageDir, RecursiveDirectoryIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $extension = strtolower($file->getExtension());
                    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                        $size = $file->getSize();
                        $totalSize += $size;
                        $imageCount++;

                        if ($size > 1024 * 1024) { // 1MB
                            $largeImages++;
                        }

                        if ($size > 500 * 1024 && $extension !== 'webp') { // 500KB and not WebP
                            $unoptimizedImages++;
                        }
                    }
                }
            }

            echo "  📊 Total Images: $imageCount\n";
            echo "  📊 Total Size: " . $this->formatBytes($totalSize) . "\n";
            
            if ($imageCount > 0) {
                $avgSize = $totalSize / $imageCount;
                echo "  📊 Average Size: " . $this->formatBytes($avgSize) . "\n";
            }

            if ($largeImages > 0) {
                echo "  ⚠️  Large Images (>1MB): $largeImages\n";
            } else {
                echo "  ✅ No oversized images found\n";
            }

            if ($unoptimizedImages > 0) {
                echo "  ⚠️  Potentially unoptimized images: $unoptimizedImages\n";
            } else {
                echo "  ✅ Images appear optimized\n";
            }

        } else {
            echo "  ⚠️  Images directory not found\n";
        }

        $this->results['image_optimization'] = [
            'total_images' => $imageCount,
            'total_size' => $totalSize,
            'large_images' => $largeImages,
            'unoptimized_images' => $unoptimizedImages
        ];
    }

    /**
     * Test CSS/JS optimization
     */
    private function testAssetOptimization(): void
    {
        $cssFiles = glob(__DIR__ . '/public/css/*.css');
        $jsFiles = glob(__DIR__ . '/public/js/*.js');
        
        $totalCssSize = 0;
        $totalJsSize = 0;
        $minifiedCss = 0;
        $minifiedJs = 0;

        // Check CSS files
        foreach ($cssFiles as $file) {
            $size = filesize($file);
            $totalCssSize += $size;
            
            $content = file_get_contents($file);
            if (strpos($content, '/*') === false && strlen($content) > 0) {
                $minifiedCss++;
            }
        }

        // Check JS files
        foreach ($jsFiles as $file) {
            $size = filesize($file);
            $totalJsSize += $size;
            
            $content = file_get_contents($file);
            if (strpos($content, '//') === false && strpos($content, '/*') === false && strlen($content) > 0) {
                $minifiedJs++;
            }
        }

        echo "  📊 CSS Files: " . count($cssFiles) . " (" . $this->formatBytes($totalCssSize) . ")\n";
        echo "  📊 JS Files: " . count($jsFiles) . " (" . $this->formatBytes($totalJsSize) . ")\n";
        
        if ($minifiedCss > 0) {
            echo "  ✅ Minified CSS files: $minifiedCss\n";
        }
        
        if ($minifiedJs > 0) {
            echo "  ✅ Minified JS files: $minifiedJs\n";
        }

        // Check for gzip compression
        $testFile = __DIR__ . '/public/css/app.css';
        if (file_exists($testFile)) {
            $originalSize = filesize($testFile);
            $compressed = gzencode(file_get_contents($testFile));
            $compressedSize = strlen($compressed);
            $compressionRatio = ($originalSize - $compressedSize) / $originalSize * 100;
            
            echo "  📊 Gzip Compression Ratio: " . round($compressionRatio, 1) . "%\n";
        }

        $this->results['asset_optimization'] = [
            'css_files' => count($cssFiles),
            'js_files' => count($jsFiles),
            'css_size' => $totalCssSize,
            'js_size' => $totalJsSize,
            'minified_css' => $minifiedCss,
            'minified_js' => $minifiedJs
        ];
    }

    /**
     * Make HTTP request
     */
    private function makeRequest(string $url): string|false
    {
        $fullUrl = $this->baseUrl . $url;
        
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 30,
                'ignore_errors' => true
            ]
        ]);

        return @file_get_contents($fullUrl, false, $context);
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
     * Generate performance report
     */
    private function generatePerformanceReport(): array
    {
        echo "\n" . str_repeat("=", 50) . "\n";
        echo "📊 PERFORMANCE REPORT\n";
        echo str_repeat("=", 50) . "\n\n";

        // Overall performance score
        $score = $this->calculatePerformanceScore();
        $grade = $this->getPerformanceGrade($score);
        
        echo "🎯 Overall Performance Score: $score/100 ($grade)\n\n";

        // Recommendations
        echo "💡 RECOMMENDATIONS:\n";
        $this->generateRecommendations();

        echo "\n" . str_repeat("=", 50) . "\n";

        return [
            'score' => $score,
            'grade' => $grade,
            'results' => $this->results,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }

    /**
     * Calculate performance score
     */
    private function calculatePerformanceScore(): int
    {
        $score = 100;

        // Page load time penalty
        if (isset($this->results['average_load_time'])) {
            $avgTime = $this->results['average_load_time'];
            if ($avgTime > 3.0) {
                $score -= 30;
            } elseif ($avgTime > 2.0) {
                $score -= 15;
            } elseif ($avgTime > 1.0) {
                $score -= 5;
            }
        }

        // Database performance penalty
        if (isset($this->results['database_performance']['complex_query'])) {
            $complexTime = $this->results['database_performance']['complex_query'];
            if ($complexTime > 0.2) {
                $score -= 20;
            } elseif ($complexTime > 0.1) {
                $score -= 10;
            }
        }

        // Image optimization penalty
        if (isset($this->results['image_optimization']['large_images'])) {
            $largeImages = $this->results['image_optimization']['large_images'];
            if ($largeImages > 10) {
                $score -= 25;
            } elseif ($largeImages > 5) {
                $score -= 15;
            } elseif ($largeImages > 0) {
                $score -= 5;
            }
        }

        return max(0, $score);
    }

    /**
     * Get performance grade
     */
    private function getPerformanceGrade(int $score): string
    {
        if ($score >= 90) return 'A+';
        if ($score >= 80) return 'A';
        if ($score >= 70) return 'B';
        if ($score >= 60) return 'C';
        if ($score >= 50) return 'D';
        return 'F';
    }

    /**
     * Generate recommendations
     */
    private function generateRecommendations(): void
    {
        $recommendations = [];

        // Page load time recommendations
        if (isset($this->results['average_load_time']) && $this->results['average_load_time'] > 2.0) {
            $recommendations[] = "Optimize page load times (currently " . round($this->results['average_load_time'], 2) . "s)";
            $recommendations[] = "Enable caching mechanisms";
            $recommendations[] = "Optimize database queries";
        }

        // Database recommendations
        if (isset($this->results['database_performance']['complex_query']) && $this->results['database_performance']['complex_query'] > 0.1) {
            $recommendations[] = "Add database indexes for complex queries";
            $recommendations[] = "Consider query optimization";
        }

        // Image recommendations
        if (isset($this->results['image_optimization']['large_images']) && $this->results['image_optimization']['large_images'] > 0) {
            $recommendations[] = "Optimize large images (found " . $this->results['image_optimization']['large_images'] . " images >1MB)";
            $recommendations[] = "Consider using WebP format for better compression";
        }

        // Asset recommendations
        if (isset($this->results['asset_optimization'])) {
            $cssSize = $this->results['asset_optimization']['css_size'];
            $jsSize = $this->results['asset_optimization']['js_size'];
            
            if ($cssSize > 500 * 1024) {
                $recommendations[] = "Minify and compress CSS files";
            }
            
            if ($jsSize > 500 * 1024) {
                $recommendations[] = "Minify and compress JavaScript files";
            }
        }

        // General recommendations
        $recommendations[] = "Enable Gzip compression on web server";
        $recommendations[] = "Use a CDN for static assets";
        $recommendations[] = "Implement browser caching headers";
        $recommendations[] = "Consider using Redis for session and cache storage";

        foreach ($recommendations as $i => $recommendation) {
            echo "  " . ($i + 1) . ". $recommendation\n";
        }
    }
}

// Run the test if called directly
if (php_sapi_name() === 'cli') {
    $baseUrl = $argv[1] ?? 'http://localhost:8000';
    $test = new PerformanceTest($baseUrl);
    $results = $test->runPerformanceTests();
    
    // Save results to file
    $reportFile = __DIR__ . '/storage/performance_report_' . date('Y-m-d_H-i-s') . '.json';
    if (!is_dir(dirname($reportFile))) {
        mkdir(dirname($reportFile), 0755, true);
    }
    file_put_contents($reportFile, json_encode($results, JSON_PRETTY_PRINT));
    
    echo "📄 Performance report saved to: $reportFile\n";
}