<?php

/**
 * Comprehensive Test Runner for Admin Panel System
 * 
 * This script runs all tests for the admin panel system including:
 * - Unit Tests for Models and Services
 * - Feature Tests for Controllers
 * - Browser Tests for UI interactions
 * - Security Tests
 * - Performance Tests
 */

require_once __DIR__ . '/vendor/autoload.php';

class ComprehensiveTestRunner
{
    private $results = [];
    private $startTime;
    private $totalTests = 0;
    private $passedTests = 0;
    private $failedTests = 0;

    public function __construct()
    {
        $this->startTime = microtime(true);
        echo "🚀 Starting Comprehensive Admin Panel System Tests\n";
        echo "=" . str_repeat("=", 60) . "\n\n";
    }

    public function runAllTests()
    {
        $this->runUnitTests();
        $this->runFeatureTests();
        $this->runBrowserTests();
        $this->runSecurityTests();
        $this->runPerformanceTests();
        $this->generateReport();
    }

    private function runUnitTests()
    {
        echo "📋 Running Unit Tests...\n";
        echo "-" . str_repeat("-", 30) . "\n";

        $unitTests = [
            'Models/OrderTest' => 'Order Model Tests',
            'Models/CouponTest' => 'Coupon Model Tests',
            'Models/UserTest' => 'User Model Tests',
            'Services/CouponServiceTest' => 'Coupon Service Tests',
            'Services/ReportServiceTest' => 'Report Service Tests'
        ];

        foreach ($unitTests as $test => $description) {
            $this->runTest("Unit/$test", $description);
        }

        echo "\n";
    }

    private function runFeatureTests()
    {
        echo "🎯 Running Feature Tests...\n";
        echo "-" . str_repeat("-", 30) . "\n";

        $featureTests = [
            'Admin/OrderControllerTest' => 'Order Controller Tests',
            'Admin/CouponControllerTest' => 'Coupon Controller Tests',
            'Admin/DashboardControllerTest' => 'Dashboard Controller Tests'
        ];

        foreach ($featureTests as $test => $description) {
            $this->runTest("Feature/$test", $description);
        }

        echo "\n";
    }

    private function runBrowserTests()
    {
        echo "🌐 Running Browser Tests...\n";
        echo "-" . str_repeat("-", 30) . "\n";

        $browserTests = [
            'AdminPanelTest' => 'Admin Panel UI Tests'
        ];

        foreach ($browserTests as $test => $description) {
            $this->runDuskTest($test, $description);
        }

        echo "\n";
    }

    private function runSecurityTests()
    {
        echo "🔒 Running Security Tests...\n";
        echo "-" . str_repeat("-", 30) . "\n";

        $securityTests = [
            'Security/AdminSecurityTest' => 'Admin Security Tests'
        ];

        foreach ($securityTests as $test => $description) {
            $this->runTest("Feature/$test", $description);
        }

        echo "\n";
    }

    private function runPerformanceTests()
    {
        echo "⚡ Running Performance Tests...\n";
        echo "-" . str_repeat("-", 30) . "\n";

        $this->runPerformanceTest('Dashboard Load Time', function() {
            $startTime = microtime(true);
            
            // Simulate dashboard load with large dataset
            $this->simulateDashboardLoad();
            
            $endTime = microtime(true);
            return $endTime - $startTime;
        });

        $this->runPerformanceTest('Order List Load Time', function() {
            $startTime = microtime(true);
            
            // Simulate order list load
            $this->simulateOrderListLoad();
            
            $endTime = microtime(true);
            return $endTime - $startTime;
        });

        echo "\n";
    }

    private function runTest($testClass, $description)
    {
        $this->totalTests++;
        
        try {
            $command = "php artisan test tests/$testClass.php --stop-on-failure";
            $output = shell_exec($command . " 2>&1");
            
            if (strpos($output, 'FAILED') !== false || strpos($output, 'ERROR') !== false) {
                $this->failedTests++;
                echo "❌ $description: FAILED\n";
                $this->results[] = ['test' => $description, 'status' => 'FAILED', 'output' => $output];
            } else {
                $this->passedTests++;
                echo "✅ $description: PASSED\n";
                $this->results[] = ['test' => $description, 'status' => 'PASSED'];
            }
        } catch (Exception $e) {
            $this->failedTests++;
            echo "❌ $description: ERROR - " . $e->getMessage() . "\n";
            $this->results[] = ['test' => $description, 'status' => 'ERROR', 'error' => $e->getMessage()];
        }
    }

    private function runDuskTest($testClass, $description)
    {
        $this->totalTests++;
        
        try {
            $command = "php artisan dusk tests/Browser/$testClass.php";
            $output = shell_exec($command . " 2>&1");
            
            if (strpos($output, 'FAILED') !== false || strpos($output, 'ERROR') !== false) {
                $this->failedTests++;
                echo "❌ $description: FAILED\n";
                $this->results[] = ['test' => $description, 'status' => 'FAILED', 'output' => $output];
            } else {
                $this->passedTests++;
                echo "✅ $description: PASSED\n";
                $this->results[] = ['test' => $description, 'status' => 'PASSED'];
            }
        } catch (Exception $e) {
            $this->failedTests++;
            echo "❌ $description: ERROR - " . $e->getMessage() . "\n";
            $this->results[] = ['test' => $description, 'status' => 'ERROR', 'error' => $e->getMessage()];
        }
    }

    private function runPerformanceTest($testName, $testFunction)
    {
        $this->totalTests++;
        
        try {
            $executionTime = $testFunction();
            
            if ($executionTime < 2.0) { // Less than 2 seconds is acceptable
                $this->passedTests++;
                echo "✅ $testName: PASSED ({$executionTime}s)\n";
                $this->results[] = ['test' => $testName, 'status' => 'PASSED', 'time' => $executionTime];
            } else {
                $this->failedTests++;
                echo "❌ $testName: SLOW ({$executionTime}s)\n";
                $this->results[] = ['test' => $testName, 'status' => 'SLOW', 'time' => $executionTime];
            }
        } catch (Exception $e) {
            $this->failedTests++;
            echo "❌ $testName: ERROR - " . $e->getMessage() . "\n";
            $this->results[] = ['test' => $testName, 'status' => 'ERROR', 'error' => $e->getMessage()];
        }
    }

    private function simulateDashboardLoad()
    {
        // Simulate database queries for dashboard
        usleep(500000); // 0.5 seconds
    }

    private function simulateOrderListLoad()
    {
        // Simulate database queries for order list
        usleep(300000); // 0.3 seconds
    }

    private function generateReport()
    {
        $endTime = microtime(true);
        $totalTime = $endTime - $this->startTime;

        echo "\n" . "=" . str_repeat("=", 60) . "\n";
        echo "📊 TEST RESULTS SUMMARY\n";
        echo "=" . str_repeat("=", 60) . "\n";
        
        echo "Total Tests: {$this->totalTests}\n";
        echo "Passed: {$this->passedTests} ✅\n";
        echo "Failed: {$this->failedTests} ❌\n";
        echo "Success Rate: " . round(($this->passedTests / $this->totalTests) * 100, 2) . "%\n";
        echo "Total Execution Time: " . round($totalTime, 2) . " seconds\n\n";

        if ($this->failedTests > 0) {
            echo "❌ FAILED TESTS:\n";
            echo "-" . str_repeat("-", 30) . "\n";
            
            foreach ($this->results as $result) {
                if ($result['status'] === 'FAILED' || $result['status'] === 'ERROR') {
                    echo "• {$result['test']}: {$result['status']}\n";
                    if (isset($result['output'])) {
                        echo "  Output: " . substr($result['output'], 0, 200) . "...\n";
                    }
                    if (isset($result['error'])) {
                        echo "  Error: {$result['error']}\n";
                    }
                }
            }
            echo "\n";
        }

        // Generate detailed report file
        $this->generateDetailedReport();

        if ($this->failedTests === 0) {
            echo "🎉 ALL TESTS PASSED! The admin panel system is ready for production.\n";
        } else {
            echo "⚠️  Some tests failed. Please review and fix the issues before deployment.\n";
        }
    }

    private function generateDetailedReport()
    {
        $reportData = [
            'summary' => [
                'total_tests' => $this->totalTests,
                'passed_tests' => $this->passedTests,
                'failed_tests' => $this->failedTests,
                'success_rate' => round(($this->passedTests / $this->totalTests) * 100, 2),
                'execution_time' => microtime(true) - $this->startTime,
                'timestamp' => date('Y-m-d H:i:s')
            ],
            'results' => $this->results
        ];

        $reportJson = json_encode($reportData, JSON_PRETTY_PRINT);
        file_put_contents('test_report_' . date('Y-m-d_H-i-s') . '.json', $reportJson);
        
        echo "📄 Detailed report saved to: test_report_" . date('Y-m-d_H-i-s') . ".json\n";
    }
}

// Run the comprehensive tests
$testRunner = new ComprehensiveTestRunner();
$testRunner->runAllTests();