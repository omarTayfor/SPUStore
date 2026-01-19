<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'permissions',
        'description',
        'is_active',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get users with this role
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }

    /**
     * Check if role has specific permission
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? []);
    }

    /**
     * Add permission to role
     */
    public function addPermission(string $permission): void
    {
        $permissions = $this->permissions ?? [];
        if (!in_array($permission, $permissions)) {
            $permissions[] = $permission;
            $this->update(['permissions' => $permissions]);
        }
    }

    /**
     * Remove permission from role
     */
    public function removePermission(string $permission): void
    {
        $permissions = $this->permissions ?? [];
        $permissions = array_filter($permissions, fn($p) => $p !== $permission);
        $this->update(['permissions' => array_values($permissions)]);
    }

    /**
     * Get all available permissions
     */
    public static function getAvailablePermissions(): array
    {
        return [
            // Product Management
            'products.view' => 'عرض المنتجات',
            'products.create' => 'إضافة منتجات',
            'products.edit' => 'تعديل المنتجات',
            'products.delete' => 'حذف المنتجات',
            
            // Brand Management
            'brands.view' => 'عرض البراندات',
            'brands.create' => 'إضافة براندات',
            'brands.edit' => 'تعديل البراندات',
            'brands.delete' => 'حذف البراندات',
            
            // Category Management
            'categories.view' => 'عرض الفئات',
            'categories.create' => 'إضافة فئات',
            'categories.edit' => 'تعديل الفئات',
            'categories.delete' => 'حذف الفئات',
            
            // Order Management
            'orders.view' => 'عرض الطلبات',
            'orders.edit' => 'تعديل الطلبات',
            'orders.delete' => 'حذف الطلبات',
            'orders.status' => 'تحديث حالة الطلبات',
            'orders.invoice' => 'طباعة الفواتير',
            
            // Customer Management
            'customers.view' => 'عرض العملاء',
            'customers.edit' => 'تعديل العملاء',
            'customers.delete' => 'حذف العملاء',
            'customers.block' => 'حظر العملاء',
            
            // Payment Methods
            'payment_methods.view' => 'عرض طرق الدفع',
            'payment_methods.create' => 'إضافة طرق دفع',
            'payment_methods.edit' => 'تعديل طرق الدفع',
            'payment_methods.delete' => 'حذف طرق الدفع',
            
            // Shipping Methods
            'shipping_methods.view' => 'عرض طرق الشحن',
            'shipping_methods.create' => 'إضافة طرق شحن',
            'shipping_methods.edit' => 'تعديل طرق الشحن',
            'shipping_methods.delete' => 'حذف طرق الشحن',
            
            // Coupons
            'coupons.view' => 'عرض الكوبونات',
            'coupons.create' => 'إضافة كوبونات',
            'coupons.edit' => 'تعديل الكوبونات',
            'coupons.delete' => 'حذف الكوبونات',
            'coupons.reports' => 'تقارير الكوبونات',
            
            // Pages
            'pages.view' => 'عرض الصفحات',
            'pages.create' => 'إضافة صفحات',
            'pages.edit' => 'تعديل الصفحات',
            'pages.delete' => 'حذف الصفحات',
            
            // FAQs
            'faqs.view' => 'عرض الأسئلة الشائعة',
            'faqs.create' => 'إضافة أسئلة شائعة',
            'faqs.edit' => 'تعديل الأسئلة الشائعة',
            'faqs.delete' => 'حذف الأسئلة الشائعة',
            
            // Settings
            'settings.view' => 'عرض الإعدادات',
            'settings.edit' => 'تعديل الإعدادات',
            
            // Users & Roles
            'users.view' => 'عرض المستخدمين',
            'users.create' => 'إضافة مستخدمين',
            'users.edit' => 'تعديل المستخدمين',
            'users.delete' => 'حذف المستخدمين',
            'roles.view' => 'عرض الأدوار',
            'roles.create' => 'إضافة أدوار',
            'roles.edit' => 'تعديل الأدوار',
            'roles.delete' => 'حذف الأدوار',
            
            // Reports
            'reports.view' => 'عرض التقارير',
            'reports.export' => 'تصدير التقارير',
            
            // Activity Logs
            'activity_logs.view' => 'عرض سجل النشاطات',
        ];
    }

    /**
     * Scope for active roles
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}