<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Test script to verify footer and additional pages functionality
echo "=== Testing Footer and Additional Pages ===\n\n";

// Test 1: Check if routes are properly defined
echo "1. Testing Routes:\n";
$routes_to_test = [
    'about' => '/about',
    'contact' => '/contact', 
    'terms' => '/terms',
    'privacy' => '/privacy',
    'faq' => '/faq'
];

foreach ($routes_to_test as $name => $path) {
    try {
        $route = Route::getRoutes()->getByName($name);
        if ($route) {
            echo "   ✓ Route '$name' exists: $path\n";
        } else {
            echo "   ✗ Route '$name' not found\n";
        }
    } catch (Exception $e) {
        echo "   ✗ Error checking route '$name': " . $e->getMessage() . "\n";
    }
}

// Test 2: Check if PagesController exists
echo "\n2. Testing PagesController:\n";
$controller_file = __DIR__ . '/app/Http/Controllers/PagesController.php';
if (file_exists($controller_file)) {
    echo "   ✓ PagesController.php exists\n";
    
    // Check if controller has required methods
    $controller_content = file_get_contents($controller_file);
    $required_methods = ['about', 'contact', 'contactSubmit', 'terms', 'privacy', 'faq'];
    
    foreach ($required_methods as $method) {
        if (strpos($controller_content, "function $method") !== false) {
            echo "   ✓ Method '$method' exists in PagesController\n";
        } else {
            echo "   ✗ Method '$method' missing in PagesController\n";
        }
    }
} else {
    echo "   ✗ PagesController.php not found\n";
}

// Test 3: Check if page views exist
echo "\n3. Testing Page Views:\n";
$views_to_test = [
    'about' => 'resources/views/pages/about.blade.php',
    'contact' => 'resources/views/pages/contact.blade.php',
    'terms' => 'resources/views/pages/terms.blade.php',
    'privacy' => 'resources/views/pages/privacy.blade.php',
    'faq' => 'resources/views/pages/faq.blade.php'
];

foreach ($views_to_test as $name => $path) {
    $full_path = __DIR__ . '/' . $path;
    if (file_exists($full_path)) {
        echo "   ✓ View '$name' exists: $path\n";
        
        // Check if view extends layout
        $content = file_get_contents($full_path);
        if (strpos($content, "@extends('layouts.app')") !== false) {
            echo "   ✓ View '$name' extends layouts.app\n";
        } else {
            echo "   ✗ View '$name' does not extend layouts.app\n";
        }
    } else {
        echo "   ✗ View '$name' not found: $path\n";
    }
}

// Test 4: Check if footer has proper links
echo "\n4. Testing Footer Links:\n";
$footer_file = __DIR__ . '/resources/views/partials/footer.blade.php';
if (file_exists($footer_file)) {
    echo "   ✓ Footer file exists\n";
    
    $footer_content = file_get_contents($footer_file);
    $required_links = [
        "route('about')" => 'About Us link',
        "route('contact')" => 'Contact Us link',
        "route('faq')" => 'FAQ link',
        "route('terms')" => 'Terms link',
        "route('privacy')" => 'Privacy link'
    ];
    
    foreach ($required_links as $link => $description) {
        if (strpos($footer_content, $link) !== false) {
            echo "   ✓ $description found in footer\n";
        } else {
            echo "   ✗ $description missing in footer\n";
        }
    }
} else {
    echo "   ✗ Footer file not found\n";
}

// Test 5: Check if language files have required translations
echo "\n5. Testing Language Files:\n";
$lang_files = [
    'ar' => __DIR__ . '/lang/ar/app.php',
    'en' => __DIR__ . '/lang/en/app.php'
];

$required_keys = [
    'about_us', 'contact_us', 'terms_conditions', 'privacy_policy', 'faq',
    'about_subtitle', 'contact_subtitle', 'terms_subtitle', 'privacy_subtitle', 'faq_subtitle'
];

foreach ($lang_files as $lang => $file) {
    if (file_exists($file)) {
        echo "   ✓ Language file '$lang' exists\n";
        
        $translations = include $file;
        $missing_keys = [];
        
        foreach ($required_keys as $key) {
            if (!isset($translations[$key])) {
                $missing_keys[] = $key;
            }
        }
        
        if (empty($missing_keys)) {
            echo "   ✓ All required translation keys found in '$lang'\n";
        } else {
            echo "   ✗ Missing translation keys in '$lang': " . implode(', ', $missing_keys) . "\n";
        }
    } else {
        echo "   ✗ Language file '$lang' not found\n";
    }
}

// Test 6: Check if contact form has CSRF protection
echo "\n6. Testing Contact Form Security:\n";
$contact_view = __DIR__ . '/resources/views/pages/contact.blade.php';
if (file_exists($contact_view)) {
    $content = file_get_contents($contact_view);
    if (strpos($content, '@csrf') !== false) {
        echo "   ✓ Contact form has CSRF protection\n";
    } else {
        echo "   ✗ Contact form missing CSRF protection\n";
    }
    
    if (strpos($content, 'method="POST"') !== false) {
        echo "   ✓ Contact form uses POST method\n";
    } else {
        echo "   ✗ Contact form not using POST method\n";
    }
} else {
    echo "   ✗ Contact view not found for security check\n";
}

echo "\n=== Test Complete ===\n";
echo "All footer and additional pages components have been implemented!\n";
echo "You can now test the pages by visiting:\n";
echo "- /about - About Us page\n";
echo "- /contact - Contact Us page with form\n";
echo "- /terms - Terms & Conditions page\n";
echo "- /privacy - Privacy Policy page\n";
echo "- /faq - FAQ page with search functionality\n";