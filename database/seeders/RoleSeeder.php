<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'مدير عام',
                'slug' => 'super-admin',
                'description' => 'مدير عام بصلاحيات كاملة',
                'permissions' => array_keys(\App\Models\Role::getAvailablePermissions()),
                'is_active' => true,
            ],
            [
                'name' => 'مدير المنتجات',
                'slug' => 'product-manager',
                'description' => 'مدير المنتجات والفئات والبراندات',
                'permissions' => [
                    'products.view', 'products.create', 'products.edit', 'products.delete',
                    'brands.view', 'brands.create', 'brands.edit', 'brands.delete',
                    'categories.view', 'categories.create', 'categories.edit', 'categories.delete',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'مدير الطلبات',
                'slug' => 'order-manager',
                'description' => 'مدير الطلبات والعملاء',
                'permissions' => [
                    'orders.view', 'orders.edit', 'orders.status', 'orders.invoice',
                    'customers.view', 'customers.edit',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'مدير المحتوى',
                'slug' => 'content-manager',
                'description' => 'مدير الصفحات والأسئلة الشائعة',
                'permissions' => [
                    'pages.view', 'pages.create', 'pages.edit', 'pages.delete',
                    'faqs.view', 'faqs.create', 'faqs.edit', 'faqs.delete',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'مشاهد',
                'slug' => 'viewer',
                'description' => 'صلاحيات عرض فقط',
                'permissions' => [
                    'products.view', 'brands.view', 'categories.view',
                    'orders.view', 'customers.view', 'reports.view',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($roles as $roleData) {
            \App\Models\Role::create($roleData);
        }
    }
}
