<?php

namespace Tests\Feature\Security;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_require_authentication()
    {
        $routes = [
            '/admin/dashboard',
            '/admin/orders',
            '/admin/products',
            '/admin/customers',
            '/admin/coupons',
            '/admin/settings'
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertRedirect(route('login'));
        }
    }

    public function test_admin_routes_require_admin_privileges()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $routes = [
            '/admin/dashboard',
            '/admin/orders',
            '/admin/products',
            '/admin/customers',
            '/admin/coupons',
            '/admin/settings'
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($user)->get($route);
            $response->assertStatus(403);
        }
    }

    public function test_csrf_protection_on_admin_forms()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Test order status update without CSRF token
        $order = Order::factory()->create();
        $response = $this->actingAs($admin)
            ->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'processing'
            ]);

        // With CSRF middleware, this should fail
        $response = $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'processing'
            ]);

        $response->assertStatus(419); // CSRF token mismatch
    }

    public function test_sql_injection_protection()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Attempt SQL injection in search parameter
        $response = $this->actingAs($admin)
            ->get(route('admin.orders.index', [
                'search' => "'; DROP TABLE orders; --"
            ]));

        $response->assertStatus(200);
        // Verify orders table still exists
        $this->assertDatabaseHas('orders', []);
    }

    public function test_xss_protection_in_admin_forms()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $maliciousScript = '<script>alert("XSS")</script>';

        $response = $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => $maliciousScript,
                'description' => 'Test product',
                'price' => 100,
                'stock_quantity' => 10,
                'category_id' => 1,
                'brand_id' => 1
            ]);

        // Check that script tags are escaped in database
        $product = Product::where('name', $maliciousScript)->first();
        if ($product) {
            $this->assertStringNotContainsString('<script>', $product->name);
        }
    }

    public function test_file_upload_security()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Test malicious file upload
        $maliciousFile = \Illuminate\Http\UploadedFile::fake()->create('malicious.php', 100);

        $response = $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Test Product',
                'description' => 'Test',
                'price' => 100,
                'stock_quantity' => 10,
                'category_id' => 1,
                'brand_id' => 1,
                'image' => $maliciousFile
            ]);

        // Should reject non-image files
        $response->assertSessionHasErrors('image');
    }

    public function test_rate_limiting_on_sensitive_operations()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $order = Order::factory()->create();

        // Attempt multiple rapid status updates
        for ($i = 0; $i < 10; $i++) {
            $response = $this->actingAs($admin)
                ->patch(route('admin.orders.update-status', $order), [
                    'status' => 'processing'
                ]);
        }

        // Should eventually hit rate limit
        $response->assertStatus(429);
    }

    public function test_session_security()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        // Check for secure session configuration
        $this->assertTrue(config('session.secure'));
        $this->assertTrue(config('session.http_only'));
        $this->assertEquals('strict', config('session.same_site'));
    }

    public function test_password_requirements_for_admin_users()
    {
        $response = $this->post(route('register'), [
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => '123', // Weak password
            'password_confirmation' => '123',
            'is_admin' => true
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_admin_activity_logging()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $order = Order::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'processing'
            ]);

        // Check that activity was logged
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'order_status_updated',
            'model_type' => Order::class,
            'model_id' => $order->id
        ]);
    }

    public function test_sensitive_data_masking()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create([
            'email' => 'customer@example.com',
            'phone' => '1234567890'
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.customers.show', $customer));

        $response->assertStatus(200);
        // Email should be partially masked in some contexts
        $response->assertSee('cust****@example.com');
    }

    public function test_admin_permissions_are_properly_checked()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $limitedAdmin = User::factory()->create(['is_admin' => true]);
        
        // Assign limited permissions to second admin
        $role = \App\Models\Role::factory()->create([
            'permissions' => ['orders.view'] // Only view orders
        ]);
        $limitedAdmin->roles()->attach($role);

        // Limited admin should not be able to delete orders
        $order = Order::factory()->create();
        $response = $this->actingAs($limitedAdmin)
            ->delete(route('admin.orders.destroy', $order));

        $response->assertStatus(403);
    }
}