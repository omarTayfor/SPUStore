<?php

/**
 * Test Product Detail Page Enhancement
 * Tests all the improvements made to the product detail page
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

class ProductDetailEnhancementTest
{
    private $testResults = [];
    private $errors = [];

    public function runAllTests()
    {
        echo "🚀 بدء اختبار تحسينات صفحة تفاصيل المنتج...\n\n";

        $this->testFileStructure();
        $this->testCSSFiles();
        $this->testJavaScriptFiles();
        $this->testBladeTemplate();
        $this->testServiceWorker();
        $this->testResponsiveDesign();
        $this->testAccessibility();
        $this->testPerformance();

        $this->displayResults();
    }

    private function testFileStructure()
    {
        echo "📁 اختبار هيكل الملفات...\n";

        $requiredFiles = [
            'resources/views/products/show.blade.php',
            'public/css/product-detail.css',
            'public/js/product-detail.js',
            'public/js/product-performance.js',
            'public/sw.js'
        ];

        foreach ($requiredFiles as $file) {
            if (file_exists($file)) {
                $this->testResults[] = "✅ الملف موجود: $file";
            } else {
                $this->errors[] = "❌ الملف مفقود: $file";
            }
        }

        echo "   ✅ تم اختبار هيكل الملفات\n\n";
    }

    private function testCSSFiles()
    {
        echo "🎨 اختبار ملفات CSS...\n";

        $cssFile = 'public/css/product-detail.css';
        if (file_exists($cssFile)) {
            $cssContent = file_get_contents($cssFile);
            
            // Test for social media button styles
            $requiredStyles = [
                '.btn-facebook',
                '.btn-twitter',
                '.btn-whatsapp',
                '.btn-telegram',
                '.btn-copy-link',
                '.share-buttons',
                '.product-detail-page',
                '@media (max-width: 768px)'
            ];

            foreach ($requiredStyles as $style) {
                if (strpos($cssContent, $style) !== false) {
                    $this->testResults[] = "✅ تنسيق موجود: $style";
                } else {
                    $this->errors[] = "❌ تنسيق مفقود: $style";
                }
            }

            // Test for fallback icons
            if (strpos($cssContent, 'content: "📘"') !== false) {
                $this->testResults[] = "✅ أيقونات الإيموجي البديلة موجودة";
            } else {
                $this->errors[] = "❌ أيقونات الإيموجي البديلة مفقودة";
            }

        } else {
            $this->errors[] = "❌ ملف CSS الرئيسي مفقود";
        }

        echo "   ✅ تم اختبار ملفات CSS\n\n";
    }

    private function testJavaScriptFiles()
    {
        echo "⚡ اختبار ملفات JavaScript...\n";

        // Test main JavaScript file
        $jsFile = 'public/js/product-detail.js';
        if (file_exists($jsFile)) {
            $jsContent = file_get_contents($jsFile);
            
            $requiredFunctions = [
                'class ProductDetailManager',
                'shareProduct',
                'copyProductLink',
                'addToCart',
                'toggleWishlist',
                'changeMainImage'
            ];

            foreach ($requiredFunctions as $func) {
                if (strpos($jsContent, $func) !== false) {
                    $this->testResults[] = "✅ وظيفة موجودة: $func";
                } else {
                    $this->errors[] = "❌ وظيفة مفقودة: $func";
                }
            }
        }

        // Test performance JavaScript file
        $perfFile = 'public/js/product-performance.js';
        if (file_exists($perfFile)) {
            $perfContent = file_get_contents($perfFile);
            
            if (strpos($perfContent, 'class ProductPerformanceOptimizer') !== false) {
                $this->testResults[] = "✅ محسن الأداء موجود";
            } else {
                $this->errors[] = "❌ محسن الأداء مفقود";
            }
        }

        echo "   ✅ تم اختبار ملفات JavaScript\n\n";
    }

    private function testBladeTemplate()
    {
        echo "🔧 اختبار قالب Blade...\n";

        $templateFile = 'resources/views/products/show.blade.php';
        if (file_exists($templateFile)) {
            $templateContent = file_get_contents($templateFile);
            
            // Test for enhanced structure
            $requiredElements = [
                'breadcrumb-section',
                'share-buttons',
                'btn-facebook',
                'btn-twitter',
                'btn-whatsapp',
                'btn-telegram',
                'btn-copy-link',
                'product-detail-page',
                'main-image-container',
                'thumbnail-image',
                'data-product-id',
                'data-bs-toggle="tooltip"'
            ];

            foreach ($requiredElements as $element) {
                if (strpos($templateContent, $element) !== false) {
                    $this->testResults[] = "✅ عنصر موجود: $element";
                } else {
                    $this->errors[] = "❌ عنصر مفقود: $element";
                }
            }

            // Test for meta tags
            if (strpos($templateContent, '@section(\'meta_description\'') !== false) {
                $this->testResults[] = "✅ Meta tags للـ SEO موجودة";
            } else {
                $this->errors[] = "❌ Meta tags للـ SEO مفقودة";
            }

        } else {
            $this->errors[] = "❌ قالب Blade مفقود";
        }

        echo "   ✅ تم اختبار قالب Blade\n\n";
    }

    private function testServiceWorker()
    {
        echo "🔄 اختبار Service Worker...\n";

        $swFile = 'public/sw.js';
        if (file_exists($swFile)) {
            $swContent = file_get_contents($swFile);
            
            $requiredFeatures = [
                'addEventListener(\'install\'',
                'addEventListener(\'fetch\'',
                'addEventListener(\'activate\'',
                'caches.open',
                'CACHE_NAME'
            ];

            foreach ($requiredFeatures as $feature) {
                if (strpos($swContent, $feature) !== false) {
                    $this->testResults[] = "✅ ميزة Service Worker موجودة: $feature";
                } else {
                    $this->errors[] = "❌ ميزة Service Worker مفقودة: $feature";
                }
            }
        } else {
            $this->errors[] = "❌ ملف Service Worker مفقود";
        }

        echo "   ✅ تم اختبار Service Worker\n\n";
    }

    private function testResponsiveDesign()
    {
        echo "📱 اختبار التصميم المتجاوب...\n";

        $cssFile = 'public/css/product-detail.css';
        if (file_exists($cssFile)) {
            $cssContent = file_get_contents($cssFile);
            
            // Test for responsive breakpoints
            $breakpoints = [
                '@media (max-width: 992px)',
                '@media (max-width: 768px)',
                '@media (max-width: 576px)'
            ];

            foreach ($breakpoints as $breakpoint) {
                if (strpos($cssContent, $breakpoint) !== false) {
                    $this->testResults[] = "✅ نقطة توقف متجاوبة: $breakpoint";
                } else {
                    $this->errors[] = "❌ نقطة توقف متجاوبة مفقودة: $breakpoint";
                }
            }

            // Test for RTL support
            if (strpos($cssContent, '[dir="rtl"]') !== false) {
                $this->testResults[] = "✅ دعم RTL موجود";
            } else {
                $this->errors[] = "❌ دعم RTL مفقود";
            }
        }

        echo "   ✅ تم اختبار التصميم المتجاوب\n\n";
    }

    private function testAccessibility()
    {
        echo "♿ اختبار إمكانية الوصول...\n";

        $templateFile = 'resources/views/products/show.blade.php';
        if (file_exists($templateFile)) {
            $templateContent = file_get_contents($templateFile);
            
            // Test for accessibility features
            $a11yFeatures = [
                'aria-label',
                'aria-labelledby',
                'tabindex',
                'data-bs-toggle="tooltip"',
                'alt=',
                'title='
            ];

            foreach ($a11yFeatures as $feature) {
                if (strpos($templateContent, $feature) !== false) {
                    $this->testResults[] = "✅ ميزة إمكانية الوصول: $feature";
                } else {
                    $this->errors[] = "❌ ميزة إمكانية الوصول مفقودة: $feature";
                }
            }
        }

        $cssFile = 'public/css/product-detail.css';
        if (file_exists($cssFile)) {
            $cssContent = file_get_contents($cssFile);
            
            // Test for focus styles
            if (strpos($cssContent, ':focus') !== false) {
                $this->testResults[] = "✅ تنسيقات التركيز موجودة";
            } else {
                $this->errors[] = "❌ تنسيقات التركيز مفقودة";
            }

            // Test for high contrast support
            if (strpos($cssContent, '@media (prefers-contrast: high)') !== false) {
                $this->testResults[] = "✅ دعم التباين العالي موجود";
            } else {
                $this->errors[] = "❌ دعم التباين العالي مفقود";
            }
        }

        echo "   ✅ تم اختبار إمكانية الوصول\n\n";
    }

    private function testPerformance()
    {
        echo "⚡ اختبار تحسينات الأداء...\n";

        $perfFile = 'public/js/product-performance.js';
        if (file_exists($perfFile)) {
            $perfContent = file_get_contents($perfFile);
            
            $perfFeatures = [
                'setupLazyLoading',
                'preloadCriticalResources',
                'optimizeImages',
                'IntersectionObserver',
                'supportsWebP',
                'measurePerformance'
            ];

            foreach ($perfFeatures as $feature) {
                if (strpos($perfContent, $feature) !== false) {
                    $this->testResults[] = "✅ ميزة أداء: $feature";
                } else {
                    $this->errors[] = "❌ ميزة أداء مفقودة: $feature";
                }
            }
        }

        // Test for CSS optimization
        $cssFile = 'public/css/product-detail.css';
        if (file_exists($cssFile)) {
            $cssContent = file_get_contents($cssFile);
            
            if (strpos($cssContent, '@media print') !== false) {
                $this->testResults[] = "✅ تنسيقات الطباعة موجودة";
            }

            if (strpos($cssContent, '@media (prefers-reduced-motion: reduce)') !== false) {
                $this->testResults[] = "✅ دعم تقليل الحركة موجود";
            }
        }

        echo "   ✅ تم اختبار تحسينات الأداء\n\n";
    }

    private function displayResults()
    {
        echo "📊 نتائج الاختبار:\n";
        echo "================\n\n";

        echo "✅ النجاحات (" . count($this->testResults) . "):\n";
        foreach ($this->testResults as $result) {
            echo "   $result\n";
        }

        if (!empty($this->errors)) {
            echo "\n❌ الأخطاء (" . count($this->errors) . "):\n";
            foreach ($this->errors as $error) {
                echo "   $error\n";
            }
        }

        $totalTests = count($this->testResults) + count($this->errors);
        $successRate = round((count($this->testResults) / $totalTests) * 100, 2);

        echo "\n📈 معدل النجاح: $successRate%\n";

        if (empty($this->errors)) {
            echo "\n🎉 تهانينا! جميع الاختبارات نجحت. صفحة تفاصيل المنتج جاهزة للاستخدام.\n";
        } else {
            echo "\n⚠️  يرجى إصلاح الأخطاء المذكورة أعلاه قبل النشر.\n";
        }

        echo "\n" . str_repeat("=", 50) . "\n";
        echo "تم الانتهاء من اختبار تحسينات صفحة تفاصيل المنتج\n";
        echo str_repeat("=", 50) . "\n";
    }
}

// Run the tests
$tester = new ProductDetailEnhancementTest();
$tester->runAllTests();

?>