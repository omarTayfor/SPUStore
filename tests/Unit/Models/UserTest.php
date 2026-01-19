<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_many_orders()
    {
        $user = User::factory()->create();
        Order::factory()->count(3)->create(['user_id' => $user->id]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $user->orders);
        $this->assertCount(3, $user->orders);
    }

    public function test_user_belongs_to_many_roles()
    {
        $user = User::factory()->create();
        $role = Role::factory()->create();
        
        $user->roles()->attach($role);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $user->roles);
        $this->assertCount(1, $user->roles);
        $this->assertEquals($role->id, $user->roles->first()->id);
    }

    public function test_user_can_check_if_blocked()
    {
        $user = User::factory()->create(['is_blocked' => false]);
        $this->assertFalse($user->isBlocked());

        $user->update(['is_blocked' => true]);
        $this->assertTrue($user->isBlocked());
    }

    public function test_user_can_check_if_admin()
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->assertFalse($user->isAdmin());

        $user->update(['is_admin' => true]);
        $this->assertTrue($user->isAdmin());
    }

    public function test_user_can_get_total_orders_count()
    {
        $user = User::factory()->create();
        Order::factory()->count(5)->create(['user_id' => $user->id]);

        $this->assertEquals(5, $user->getTotalOrdersCount());
    }

    public function test_user_can_get_total_spent_amount()
    {
        $user = User::factory()->create();
        Order::factory()->create(['user_id' => $user->id, 'total_amount' => 100.00]);
        Order::factory()->create(['user_id' => $user->id, 'total_amount' => 150.00]);

        $this->assertEquals(250.00, $user->getTotalSpentAmount());
    }

    public function test_user_active_scope()
    {
        User::factory()->create(['is_blocked' => false]);
        User::factory()->create(['is_blocked' => true]);

        $activeUsers = User::active()->get();
        $this->assertCount(1, $activeUsers);
    }

    public function test_user_blocked_scope()
    {
        User::factory()->create(['is_blocked' => false]);
        User::factory()->create(['is_blocked' => true]);

        $blockedUsers = User::blocked()->get();
        $this->assertCount(1, $blockedUsers);
    }

    public function test_user_customers_scope()
    {
        User::factory()->create(['is_admin' => false]);
        User::factory()->create(['is_admin' => true]);

        $customers = User::customers()->get();
        $this->assertCount(1, $customers);
    }

    public function test_user_has_permission()
    {
        $user = User::factory()->create();
        $role = Role::factory()->create([
            'permissions' => ['orders.view', 'products.create']
        ]);
        
        $user->roles()->attach($role);

        $this->assertTrue($user->hasPermission('orders.view'));
        $this->assertTrue($user->hasPermission('products.create'));
        $this->assertFalse($user->hasPermission('users.delete'));
    }
}