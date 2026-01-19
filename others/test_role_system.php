<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing Role and Permission System ===\n\n";

try {
    // Test 1: Check if Role model exists and works
    echo "1. Testing Role Model...\n";
    $roleCount = \App\Models\Role::count();
    echo "   - Total roles in database: $roleCount\n";
    
    if ($roleCount > 0) {
        $roles = \App\Models\Role::all();
        foreach ($roles as $role) {
            echo "   - Role: {$role->name} ({$role->slug}) - Permissions: " . count($role->permissions ?? []) . "\n";
        }
    }
    
    // Test 2: Check available permissions
    echo "\n2. Testing Available Permissions...\n";
    $availablePermissions = \App\Models\Role::getAvailablePermissions();
    echo "   - Total available permissions: " . count($availablePermissions) . "\n";
    echo "   - Sample permissions:\n";
    $samplePermissions = array_slice($availablePermissions, 0, 5, true);
    foreach ($samplePermissions as $key => $label) {
        echo "     * $key: $label\n";
    }
    
    // Test 3: Test User-Role relationship
    echo "\n3. Testing User-Role Relationship...\n";
    $adminUsers = \App\Models\User::where('role', 'admin')->get();
    echo "   - Admin users found: " . $adminUsers->count() . "\n";
    
    if ($adminUsers->count() > 0) {
        $firstAdmin = $adminUsers->first();
        echo "   - First admin: {$firstAdmin->name} ({$firstAdmin->email})\n";
        echo "   - Admin roles: " . $firstAdmin->roles()->count() . "\n";
        
        // Test assigning a role
        $superAdminRole = \App\Models\Role::where('slug', 'super-admin')->first();
        if ($superAdminRole) {
            $firstAdmin->assignRole('super-admin');
            echo "   - Assigned super-admin role to {$firstAdmin->name}\n";
            echo "   - User now has super-admin role: " . ($firstAdmin->hasRole('super-admin') ? 'Yes' : 'No') . "\n";
            echo "   - User has products.view permission: " . ($firstAdmin->hasPermission('products.view') ? 'Yes' : 'No') . "\n";
        }
    }
    
    // Test 4: Test Role permissions
    echo "\n4. Testing Role Permissions...\n";
    $superAdminRole = \App\Models\Role::where('slug', 'super-admin')->first();
    if ($superAdminRole) {
        echo "   - Super Admin role permissions: " . count($superAdminRole->permissions ?? []) . "\n";
        echo "   - Has products.view permission: " . ($superAdminRole->hasPermission('products.view') ? 'Yes' : 'No') . "\n";
        echo "   - Has orders.view permission: " . ($superAdminRole->hasPermission('orders.view') ? 'Yes' : 'No') . "\n";
    }
    
    // Test 5: Test middleware functionality
    echo "\n5. Testing Middleware...\n";
    echo "   - CheckPermission middleware class exists: " . (class_exists(\App\Http\Middleware\CheckPermission::class) ? 'Yes' : 'No') . "\n";
    
    // Test 6: Test controller
    echo "\n6. Testing RoleController...\n";
    echo "   - RoleController class exists: " . (class_exists(\App\Http\Controllers\Admin\RoleController::class) ? 'Yes' : 'No') . "\n";
    
    // Test 7: Test views
    echo "\n7. Testing Views...\n";
    $viewPaths = [
        'admin.roles.index',
        'admin.roles.create',
        'admin.roles.edit',
        'admin.roles.show'
    ];
    
    foreach ($viewPaths as $viewPath) {
        $viewFile = str_replace('.', '/', $viewPath) . '.blade.php';
        $fullPath = resource_path("views/$viewFile");
        echo "   - View $viewPath exists: " . (file_exists($fullPath) ? 'Yes' : 'No') . "\n";
    }
    
    echo "\n=== Role System Test Completed Successfully! ===\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}