<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Coupon;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class AdminPanelTest extends DuskTestCase
{
    use DatabaseMigrations;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create([
            'is_admin' => true,
            'email' => 'admin@test.com',
            'password' => bcrypt('password')
        ]);
    }

    public function test_admin_can_login_and_access_dashboard()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/login')
                    ->type('email', 'admin@test.com')
                    ->type('password', 'password')
                    ->press('Login')
                    ->assertPathIs('/admin/dashboard')
                    ->assertSee('Dashboard')
                    ->assertSee('Total Orders')
                    ->assertSee('Total Customers');
        });
    }

    public function test_admin_can_navigate_through_menu()
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                    ->visit('/admin/dashboard')
                    ->clickLink('Orders')
                    ->assertPathIs('/admin/orders')
                    ->assertSee('Orders Management')
                    ->clickLink('Products')
                    ->assertPathIs('/admin/products')
                    ->assertSee('Products Management')
                    ->clickLink('Customers')
                    ->assertPathIs('/admin/customers')
                    ->assertSee('Customers Management');
        });
    }

    public function test_admin_can_create_new_coupon()
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                    ->visit('/admin/coupons')
                    ->clickLink('Add New Coupon')
                    ->assertPathIs('/admin/coupons/create')
                    ->type('code', 'TESTCOUPON')
                    ->select('type', 'percentage')
                    ->type('value', '20')
                    ->type('minimum_amount', '100')
                    ->type('usage_limit', '50')
                    ->check('is_active')
                    ->press('Create Coupon')
                    ->assertPathIs('/admin/coupons')
                    ->assertSee('Coupon created successfully')
                    ->assertSee('TESTCOUPON');
        });
    }

    public function test_admin_can_update_order_status()
    {
        $order = Order::factory()->create(['status' => 'pending']);

        $this->browse(function (Browser $browser) use ($order) {
            $browser->loginAs($this->admin)
                    ->visit("/admin/orders/{$order->id}")
                    ->assertSee('Order Details')
                    ->assertSee($order->order_number)
                    ->select('status', 'processing')
                    ->press('Update Status')
                    ->assertSee('Order status updated successfully')
                    ->assertSelected('status', 'processing');
        });
    }

    public function test_admin_can_search_and_filter_orders()
    {
        $order1 = Order::factory()->create(['order_number' => 'ORD-001', 'status' => 'pending']);
        $order2 = Order::factory()->create(['order_number' => 'ORD-002', 'status' => 'delivered']);

        $this->browse(function (Browser $browser) use ($order1, $order2) {
            $browser->loginAs($this->admin)
                    ->visit('/admin/orders')
                    ->type('search', 'ORD-001')
                    ->press('Search')
                    ->assertSee('ORD-001')
                    ->assertDontSee('ORD-002')
                    ->select('status_filter', 'delivered')
                    ->press('Filter')
                    ->assertSee('ORD-002')
                    ->assertDontSee('ORD-001');
        });
    }

    public function test_admin_can_manage_product_inventory()
    {
        $product = Product::factory()->create(['stock_quantity' => 10]);

        $this->browse(function (Browser $browser) use ($product) {
            $browser->loginAs($this->admin)
                    ->visit("/admin/products/{$product->id}/edit")
                    ->assertInputValue('stock_quantity', '10')
                    ->clear('stock_quantity')
                    ->type('stock_quantity', '25')
                    ->press('Update Product')
                    ->assertSee('Product updated successfully')
                    ->visit("/admin/products/{$product->id}/edit")
                    ->assertInputValue('stock_quantity', '25');
        });
    }

    public function test_admin_can_view_reports_and_charts()
    {
        Order::factory()->count(5)->create(['status' => 'delivered']);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                    ->visit('/admin/reports')
                    ->assertSee('Sales Reports')
                    ->assertSee('Product Reports')
                    ->assertSee('Customer Reports')
                    ->click('@sales-report-tab')
                    ->waitFor('@sales-chart')
                    ->assertVisible('@sales-chart')
                    ->click('@product-report-tab')
                    ->waitFor('@product-chart')
                    ->assertVisible('@product-chart');
        });
    }

    public function test_admin_can_export_reports()
    {
        Order::factory()->count(3)->create(['status' => 'delivered']);

        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                    ->visit('/admin/reports/sales')
                    ->press('Export to Excel')
                    ->waitForText('Export completed')
                    ->assertSee('Export completed');
        });
    }

    public function test_admin_can_manage_customer_accounts()
    {
        $customer = User::factory()->create(['is_admin' => false, 'is_blocked' => false]);

        $this->browse(function (Browser $browser) use ($customer) {
            $browser->loginAs($this->admin)
                    ->visit('/admin/customers')
                    ->assertSee($customer->name)
                    ->click("@customer-{$customer->id}-actions")
                    ->clickLink('View Details')
                    ->assertPathIs("/admin/customers/{$customer->id}")
                    ->assertSee('Customer Details')
                    ->assertSee($customer->email)
                    ->press('Block Customer')
                    ->acceptDialog()
                    ->assertSee('Customer blocked successfully');
        });
    }

    public function test_admin_can_manage_site_settings()
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->admin)
                    ->visit('/admin/settings')
                    ->assertSee('Site Settings')
                    ->type('site_name', 'Updated Store Name')
                    ->type('site_description', 'Updated store description')
                    ->select('currency', 'USD')
                    ->press('Save Settings')
                    ->assertSee('Settings updated successfully')
                    ->assertInputValue('site_name', 'Updated Store Name');
        });
    }

    public function test_admin_panel_is_responsive()
    {
        $this->browse(function (Browser $browser) {
            // Test mobile view
            $browser->loginAs($this->admin)
                    ->resize(375, 667) // iPhone size
                    ->visit('/admin/dashboard')
                    ->assertVisible('@mobile-menu-toggle')
                    ->click('@mobile-menu-toggle')
                    ->assertVisible('@mobile-sidebar')
                    ->clickLink('Orders')
                    ->assertPathIs('/admin/orders')
                    ->assertVisible('@orders-table');

            // Test tablet view
            $browser->resize(768, 1024) // iPad size
                    ->visit('/admin/dashboard')
                    ->assertVisible('@sidebar')
                    ->assertVisible('@main-content');

            // Test desktop view
            $browser->resize(1920, 1080)
                    ->visit('/admin/dashboard')
                    ->assertVisible('@sidebar')
                    ->assertVisible('@main-content')
                    ->assertVisible('@stats-cards');
        });
    }

    public function test_admin_panel_security_features()
    {
        $regularUser = User::factory()->create(['is_admin' => false]);

        $this->browse(function (Browser $browser) use ($regularUser) {
            // Test that regular users cannot access admin panel
            $browser->loginAs($regularUser)
                    ->visit('/admin/dashboard')
                    ->assertPathIs('/403')
                    ->assertSee('Forbidden');

            // Test CSRF protection
            $browser->loginAs($this->admin)
                    ->visit('/admin/orders')
                    ->assertPresent('input[name="_token"]');
        });
    }
}