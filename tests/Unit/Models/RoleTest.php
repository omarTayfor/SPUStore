<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_belongs_to_many_users()
    {
        $role = Role::factory()->create();
        $user = User::factory()->create();
        
        $role->users()->attach($user);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $role->users);
        $this->assertCount(1, $role->users);
        $this->assertEquals($user->id, $role->users->first()->id);
    }

    public function test_role_has_permission()
    {
        $role = Role::factory()->create([
            'permissions' => ['orders.view', 'products.create']
        ]);

        $this->assertTrue($role->hasPermission('orders.view'));
        $this->assertTrue($role->hasPermission('products.create'));
        $this->assertFalse($role->hasPermission('users.delete'));
    }

    public function test_role_can_add_permission()
    {
        $role = Role::factory()->create(['permissions' => ['orders.view']]);

        $role->addPermission('products.create');

        $this->assertTrue($role->hasPermission('orders.view'));
        $this->assertTrue($role->hasPermission('products.create'));
    }

    public function test_role_can_remove_permission()
    {
        $role = Role::factory()->create([
            'permissions' => ['orders.view', 'products.create']
        ]);

        $role->removePermission('products.create');

        $this->assertTrue($role->hasPermission('orders.view'));
        $this->assertFalse($role->hasPermission('products.create'));
    }

    public function test_role_active_scope()
    {
        Role::factory()->create(['is_active' => true]);
        Role::factory()->create(['is_active' => false]);

        $activeRoles = Role::active()->get();
        $this->assertCount(1, $activeRoles);
    }
}