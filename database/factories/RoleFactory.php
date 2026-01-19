<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoleFactory extends Factory
{
    protected $model = Role::class;

    public function definition(): array
    {
        $roleName = $this->faker->randomElement(['Manager', 'Editor', 'Viewer', 'Moderator']);
        
        return [
            'name' => $roleName,
            'slug' => strtolower(str_replace(' ', '_', $roleName)),
            'permissions' => $this->getRandomPermissions(),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Administrator',
            'slug' => 'administrator',
            'permissions' => $this->getAllPermissions()
        ]);
    }

    public function manager(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Manager',
            'slug' => 'manager',
            'permissions' => [
                'orders.view', 'orders.edit', 'orders.delete',
                'products.view', 'products.edit',
                'customers.view', 'customers.edit',
                'reports.view'
            ]
        ]);
    }

    public function editor(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Editor',
            'slug' => 'editor',
            'permissions' => [
                'products.view', 'products.create', 'products.edit',
                'pages.view', 'pages.create', 'pages.edit',
                'faqs.view', 'faqs.create', 'faqs.edit'
            ]
        ]);
    }

    public function viewer(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Viewer',
            'slug' => 'viewer',
            'permissions' => [
                'orders.view',
                'products.view',
                'customers.view',
                'reports.view'
            ]
        ]);
    }

    private function getRandomPermissions(): array
    {
        $allPermissions = $this->getAllPermissions();
        $count = $this->faker->numberBetween(3, count($allPermissions));
        
        return $this->faker->randomElements($allPermissions, $count);
    }

    private function getAllPermissions(): array
    {
        return [
            // Orders
            'orders.view',
            'orders.create',
            'orders.edit',
            'orders.delete',
            
            // Products
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',
            
            // Customers
            'customers.view',
            'customers.create',
            'customers.edit',
            'customers.delete',
            'customers.block',
            
            // Coupons
            'coupons.view',
            'coupons.create',
            'coupons.edit',
            'coupons.delete',
            
            // Pages
            'pages.view',
            'pages.create',
            'pages.edit',
            'pages.delete',
            
            // FAQs
            'faqs.view',
            'faqs.create',
            'faqs.edit',
            'faqs.delete',
            
            // Settings
            'settings.view',
            'settings.edit',
            
            // Reports
            'reports.view',
            'reports.export',
            
            // Users & Roles
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
            
            // System
            'system.maintenance',
            'system.logs',
        ];
    }
}