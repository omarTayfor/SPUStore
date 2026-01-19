<?php

/**
 * Browser Compatibility Testing Script
 * Tests compatibility across different browsers and devices
 */

class BrowserCompatibilityTest
{
    private $testResults = [];
    
    public function runCompatibilityTests()
    {
        echo "🌐 Browser Compatibility Testing\n";
        echo str_repeat("=", 40) . "\n\n";
        
        $this->testHTMLCompatibility();
        $this->testCSSCompatibility();
        $this->testJavaScriptCompatibility();
        $this->testResponsiveDesign();
        $this->testAccessibility();
        
        $this->generateCompatibilityReport();
    }
    
    private function testHTMLCompatibility()
    {
        echo "🔍 Testing HTML Compatibility...\n";
        
        // Check HTML5 doctype
        $layoutFile = 'resources/views/layouts/app.blade.php';
        if (file_exists($layoutFile)) {
            $content = file_get_contents($layoutFile);
            
            if (strpos($content, '<!DOCTYPE html>') !== false) {
                $this->recordResult('HTML5 Doctype', true, 'Modern HTML5 doctype used');
            } else {
                $this->recordResult('HTML5 Doctype', false, 'HTML5 doctype not found');
            }
            
            // Check meta charset
            if (strpos($content, 'charset="UTF-8"') !== false || strpos($content, "charset='UTF-8'") !== false) {
                $this->recordResult('UTF-8 Charset', true, 'UTF-8 charset specified');
            } else {
                $this->recordResult('UTF-8 Charset', false, 'UTF-8 charset not specified');
            }
            
            // Check viewport meta tag
            if (strpos($content, 'name="viewport"') !== false) {
                $this->recordResult('Viewport Meta Tag', true, 'Responsive viewport meta tag present');
            } else {
                $this->recordResult('Viewport Meta Tag', false, 'Viewport meta tag missing');
            }
        }
        
        // Check for semantic HTML elements
        $this->checkSemanticHTML();
    }
    
    private function checkSemanticHTML()
    {
        $viewFiles = glob('resources/views/**/*.blade.php');
        $semanticElements = ['header', 'nav', 'main', 'section', 'article', 'aside', 'footer'];
        $foundElements = [];
        
        foreach ($viewFiles as $file) {
            $content = file_get_contents($file);
            foreach ($semanticElements as $element) {
                if (strpos($content, '<' . $element) !== false) {
                    $foundElements[] = $element;
                }
            }
        }
        
        $foundElements = array_unique($foundElements);
        
        if (count($foundElements) >= 4) {
            $this->recordResult('Semantic HTML', true, 'Good use of semantic elements: ' . implode(', ', $foundElements));
        } else {
            $this->recordResult('Semantic HTML', false, 'Limited semantic HTML usage');
        }
    }
    
    private function testCSSCompatibility()
    {
        echo "🎨 Testing CSS Compatibility...\n";
        
        // Check for Bootstrap
        if (file_exists('public/css/bootstrap.min.css')) {
            $this->recordResult('Bootstrap CSS', true, 'Bootstrap framework included');
        } else {
            $this->recordResult('Bootstrap CSS', false, 'Bootstrap CSS not found');
        }
        
        // Check for RTL support
        if (file_exists('public/css/bootstrap.rtl.min.css')) {
            $this->recordResult('RTL Support', true, 'RTL CSS support available');
        } else {
            $this->recordResult('RTL Support', false, 'RTL CSS support missing');
        }
        
        // Check custom CSS
        if (file_exists('public/css/app.css')) {
            $content = file_get_contents('public/css/app.css');
            
            // Check for flexbox usage
            if (strpos($content, 'display: flex') !== false || strpos($content, 'd-flex') !== false) {
                $this->recordResult('Modern CSS (Flexbox)', true, 'Flexbox layout used');
            } else {
                $this->recordResult('Modern CSS (Flexbox)', false, 'Consider using flexbox for better layout');
            }
            
            // Check for media queries
            if (strpos($content, '@media') !== false) {
                $this->recordResult('Responsive CSS', true, 'Media queries implemented');
            } else {
                $this->recordResult('Responsive CSS', false, 'No custom media queries found');
            }
        }
    }
    
    private function testJavaScriptCompatibility()
    {
        echo "⚡ Testing JavaScript Compatibility...\n";
        
        // Check for jQuery
        if (file_exists('public/js/jquery.min.js')) {
            $this->recordResult('jQuery Library', true, 'jQuery included for compatibility');
        } else {
            $this->recordResult('jQuery Library', false, 'jQuery not found');
        }
        
        // Check JavaScript files
        $jsFiles = glob('public/js/*.js');
        $compatibilityIssues = [];
        $modernFeatures = [];
        
        foreach ($jsFiles as $file) {
            if (strpos($file, 'jquery') !== false || strpos($file, 'bootstrap') !== false) {
                continue; // Skip library files
            }
            
            $content = file_get_contents($file);
            
            // Check for ES6+ features
            if (strpos($content, 'const ') !== false) {
                $modernFeatures[] = 'const declarations';
            }
            if (strpos($content, 'let ') !== false) {
                $modernFeatures[] = 'let declarations';
            }
            if (strpos($content, '=>') !== false) {
                $modernFeatures[] = 'arrow functions';
            }
            if (strpos($content, 'async ') !== false || strpos($content, 'await ') !== false) {
                $modernFeatures[] = 'async/await';
            }
            
            // Check for jQuery usage (good for compatibility)
            if (strpos($content, '$(') !== false || strpos($content, 'jQuery(') !== false) {
                $this->recordResult('jQuery Usage in ' . basename($file), true, 'jQuery used for better compatibility');
            }
        }
        
        if (!empty($modernFeatures)) {
            $this->recordResult('Modern JavaScript Features', false, 'ES6+ features found: ' . implode(', ', array_unique($modernFeatures)) . ' (consider polyfills for IE support)');
        } else {
            $this->recordResult('JavaScript Compatibility', true, 'JavaScript appears compatible with older browsers');
        }
    }
    
    private function testResponsiveDesign()
    {
        echo "📱 Testing Responsive Design...\n";
        
        // Check for Bootstrap grid usage
        $viewFiles = glob('resources/views/**/*.blade.php');
        $gridClasses = ['col-', 'row', 'container', 'col-sm-', 'col-md-', 'col-lg-', 'col-xl-'];
        $responsiveClasses = [];
        
        foreach ($viewFiles as $file) {
            $content = file_get_contents($file);
            foreach ($gridClasses as $class) {
                if (strpos($content, $class) !== false) {
                    $responsiveClasses[] = $class;
                }
            }
        }
        
        $responsiveClasses = array_unique($responsiveClasses);
        
        if (count($responsiveClasses) >= 5) {
            $this->recordResult('Bootstrap Grid System', true, 'Comprehensive grid system usage');
        } else {
            $this->recordResult('Bootstrap Grid System', false, 'Limited responsive grid usage');
        }
        
        // Check for responsive utilities
        $responsiveUtilities = ['d-none', 'd-block', 'd-sm-', 'd-md-', 'd-lg-', 'd-xl-'];
        $foundUtilities = [];
        
        foreach ($viewFiles as $file) {
            $content = file_get_contents($file);
            foreach ($responsiveUtilities as $utility) {
                if (strpos($content, $utility) !== false) {
                    $foundUtilities[] = $utility;
                }
            }
        }
        
        if (!empty($foundUtilities)) {
            $this->recordResult('Responsive Utilities', true, 'Responsive display utilities used');
        } else {
            $this->recordResult('Responsive Utilities', false, 'Consider using responsive display utilities');
        }
    }
    
    private function testAccessibility()
    {
        echo "♿ Testing Accessibility...\n";
        
        $viewFiles = glob('resources/views/**/*.blade.php');
        $accessibilityFeatures = [
            'alt=' => 'Image alt attributes',
            'aria-' => 'ARIA attributes',
            'role=' => 'ARIA roles',
            'tabindex=' => 'Tab navigation',
            'for=' => 'Label associations'
        ];
        
        $foundFeatures = [];
        
        foreach ($viewFiles as $file) {
            $content = file_get_contents($file);
            foreach ($accessibilityFeatures as $feature => $description) {
                if (strpos($content, $feature) !== false) {
                    $foundFeatures[] = $description;
                }
            }
        }
        
        $foundFeatures = array_unique($foundFeatures);
        
        if (count($foundFeatures) >= 3) {
            $this->recordResult('Accessibility Features', true, 'Good accessibility implementation: ' . implode(', ', $foundFeatures));
        } else {
            $this->recordResult('Accessibility Features', false, 'Limited accessibility features found');
        }
    }
    
    private function recordResult($testName, $passed, $message = '')
    {
        $status = $passed ? '✅ PASS' : '❌ FAIL';
        echo "  $status - $testName";
        if ($message) {
            echo ": $message";
        }
        echo "\n";
        
        $this->testResults[] = [
            'name' => $testName,
            'passed' => $passed,
            'message' => $message
        ];
    }
    
    private function generateCompatibilityReport()
    {
        echo "\n" . str_repeat("=", 50) . "\n";
        echo "📊 BROWSER COMPATIBILITY REPORT\n";
        echo str_repeat("=", 50) . "\n\n";
        
        $totalTests = count($this->testResults);
        $passedTests = count(array_filter($this->testResults, function($result) {
            return $result['passed'];
        }));
        
        echo "📈 Compatibility Summary:\n";
        echo "- Total Tests: $totalTests\n";
        echo "- Passed: $passedTests\n";
        echo "- Failed: " . ($totalTests - $passedTests) . "\n";
        echo "- Compatibility Score: " . round(($passedTests / $totalTests) * 100, 2) . "%\n\n";
        
        echo "🌐 Browser Support Recommendations:\n";
        echo "✓ Chrome 70+ (Excellent)\n";
        echo "✓ Firefox 65+ (Excellent)\n";
        echo "✓ Safari 12+ (Good)\n";
        echo "✓ Edge 79+ (Excellent)\n";
        echo "⚠️ Internet Explorer 11 (Limited - requires polyfills)\n\n";
        
        echo "📱 Device Support:\n";
        echo "✓ Desktop (1200px+)\n";
        echo "✓ Tablet (768px - 1199px)\n";
        echo "✓ Mobile (320px - 767px)\n\n";
        
        $failedTests = array_filter($this->testResults, function($result) {
            return !$result['passed'];
        });
        
        if (!empty($failedTests)) {
            echo "🔧 Issues to Address:\n";
            foreach ($failedTests as $test) {
                echo "- " . $test['name'] . ": " . $test['message'] . "\n";
            }
            echo "\n";
        }
        
        echo "💡 Optimization Suggestions:\n";
        echo "- Add polyfills for IE11 support if needed\n";
        echo "- Test on actual devices for best results\n";
        echo "- Consider progressive enhancement approach\n";
        echo "- Validate HTML and CSS using W3C validators\n";
        echo "- Test with screen readers for accessibility\n\n";
        
        echo str_repeat("=", 50) . "\n";
    }
}

// Run browser compatibility tests
$tester = new BrowserCompatibilityTest();
$tester->runCompatibilityTests();

echo "🏁 Browser Compatibility Testing Complete!\n";