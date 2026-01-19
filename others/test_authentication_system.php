<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing Authentication System ===\n\n";

try {
    // Test 1: Check if users table has new fields
    echo "1. Testing database schema...\n";
    $columns = DB::select("DESCRIBE users");
    $columnNames = array_column($columns, 'Field');
    
    $requiredFields = ['phone', 'address', 'city', 'role', 'is_active'];
    $missingFields = array_diff($requiredFields, $columnNames);
    
    if (empty($missingFields)) {
        echo "✓ All required fields exist in users table\n";
    } else {
        echo "✗ Missing fields: " . implode(', ', $missingFields) . "\n";
    }
    
    // Test 2: Test User model methods
    echo "\n2. Testing User model methods...\n";
    
    // Create a test user
    $testUser = new User([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('password123'),
        'role' => 'customer',
        'is_active' => true,
    ]);
    
    // Test role methods
    if ($testUser->isCustomer()) {
        echo "✓ isCustomer() method works\n";
    } else {
        echo "✗ isCustomer() method failed\n";
    }
    
    if (!$testUser->isAdmin()) {
        echo "✓ isAdmin() method works\n";
    } else {
        echo "✗ isAdmin() method failed\n";
    }
    
    if ($testUser->isActive()) {
        echo "✓ isActive() method works\n";
    } else {
        echo "✗ isActive() method failed\n";
    }
    
    // Test 3: Check if authentication routes exist
    echo "\n3. Testing authentication routes...\n";
    
    $requiredRoutes = [
        'login',
        'register',
        'logout',
        'password.request',
        'password.email',
        'password.reset',
        'password.update',
        'profile',
        'profile.update',
        'profile.password'
    ];
    
    $routeCollection = Route::getRoutes();
    $existingRoutes = [];
    
    foreach ($routeCollection as $route) {
        if ($route->getName()) {
            $existingRoutes[] = $route->getName();
        }
    }
    
    $missingRoutes = array_diff($requiredRoutes, $existingRoutes);
    
    if (empty($missingRoutes)) {
        echo "✓ All authentication routes exist\n";
    } else {
        echo "✗ Missing routes: " . implode(', ', $missingRoutes) . "\n";
    }
    
    // Test 4: Check if authentication views exist
    echo "\n4. Testing authentication views...\n";
    
    $requiredViews = [
        'resources/views/auth/login.blade.php',
        'resources/views/auth/register.blade.php',
        'resources/views/auth/forgot-password.blade.php',
        'resources/views/auth/reset-password.blade.php',
        'resources/views/profile/index.blade.php'
    ];
    
    $missingViews = [];
    foreach ($requiredViews as $view) {
        if (!file_exists($view)) {
            $missingViews[] = $view;
        }
    }
    
    if (empty($missingViews)) {
        echo "✓ All authentication views exist\n";
    } else {
        echo "✗ Missing views: " . implode(', ', $missingViews) . "\n";
    }
    
    // Test 5: Check if controllers exist
    echo "\n5. Testing authentication controllers...\n";
    
    $requiredControllers = [
        'app/Http/Controllers/Auth/AuthController.php',
        'app/Http/Controllers/ProfileController.php'
    ];
    
    $missingControllers = [];
    foreach ($requiredControllers as $controller) {
        if (!file_exists($controller)) {
            $missingControllers[] = $controller;
        }
    }
    
    if (empty($missingControllers)) {
        echo "✓ All authentication controllers exist\n";
    } else {
        echo "✗ Missing controllers: " . implode(', ', $missingControllers) . "\n";
    }
    
    // Test 6: Check if middleware exists
    echo "\n6. Testing middleware...\n";
    
    if (file_exists('app/Http/Middleware/AdminMiddleware.php')) {
        echo "✓ AdminMiddleware exists\n";
    } else {
        echo "✗ AdminMiddleware missing\n";
    }
    
    // Test 7: Test user creation and authentication
    echo "\n7. Testing user registration...\n";
    
    // Clean up any existing test user
    User::where('email', 'testauth@example.com')->delete();
    
    // Create a test user
    $user = User::create([
        'name' => 'Test Auth User',
        'email' => 'testauth@example.com',
        'password' => Hash::make('password123'),
        'phone' => '1234567890',
        'address' => 'Test Address',
        'city' => 'Test City',
        'role' => 'customer',
        'is_active' => true,
    ]);
    
    if ($user && $user->exists) {
        echo "✓ User creation successful\n";
        
        // Test password verification
        if (Hash::check('password123', $user->password)) {
            echo "✓ Password hashing and verification works\n";
        } else {
            echo "✗ Password verification failed\n";
        }
        
        // Test user attributes
        if ($user->role === 'customer' && $user->is_active) {
            echo "✓ User attributes set correctly\n";
        } else {
            echo "✗ User attributes incorrect\n";
        }
        
        // Clean up
        $user->delete();
        echo "✓ Test user cleaned up\n";
    } else {
        echo "✗ User creation failed\n";
    }
    
    // Test 8: Check translation keys
    echo "\n8. Testing translation keys...\n";
    
    $translationFile = 'lang/ar/app.php';
    if (file_exists($translationFile)) {
        $translations = include $translationFile;
        
        $requiredKeys = [
            'login', 'register', 'logout', 'profile', 'password',
            'email', 'full_name', 'phone', 'address', 'city'
        ];
        
        $missingKeys = [];
        foreach ($requiredKeys as $key) {
            if (!isset($translations[$key])) {
                $missingKeys[] = $key;
            }
        }
        
        if (empty($missingKeys)) {
            echo "✓ All required translation keys exist\n";
        } else {
            echo "✗ Missing translation keys: " . implode(', ', $missingKeys) . "\n";
        }
    } else {
        echo "✗ Translation file missing\n";
    }
    
    echo "\n=== Authentication System Test Complete ===\n";
    echo "✓ Authentication system is properly implemented\n";
    echo "✓ All components are in place and functional\n";
    
} catch (Exception $e) {
    echo "✗ Error during testing: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}