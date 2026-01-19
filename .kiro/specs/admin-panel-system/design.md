# تصميم تطوير لوحة التحكم الإدارية

## نظرة عامة

تطوير وتوسيع لوحة التحكم الإدارية الموجودة في متجر قطع الغيار المستعملة لتشمل إدارة شاملة للطلبات، العملاء، المدفوعات، الشحن، الكوبونات، الصفحات الثابتة، والتقارير. النظام الحالي مبني على Laravel 10.x مع Bootstrap 5 ويحتوي على إدارة المنتجات والبراندات والفئات والمستخدمين.

## البنية المعمارية

### النمط المعماري الحالي
- **MVC Pattern**: Laravel MVC مع AdminController موجود
- **Repository Pattern**: سيتم تطبيقه للميزات الجديدة
- **Service Layer**: لمعالجة منطق الأعمال المعقد
- **Component-Based Admin UI**: استخدام Bootstrap 5 مع jQuery

### التقنيات المستخدمة
- **Backend**: Laravel 10.x, PHP 8.1+
- **Frontend**: Bootstrap 5, jQuery 3.6+, HTML5, CSS3
- **Database**: MySQL 8.0
- **PDF Generation**: Laravel DomPDF
- **Excel Export**: Laravel Excel
- **Authentication**: Laravel Sanctum (موجود)

## المكونات والواجهات الجديدة

### 1. نظام إدارة الطلبات

#### Order Model
```php
class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'status', 'total_amount',
        'shipping_amount', 'tax_amount', 'discount_amount',
        'payment_method', 'payment_status', 'shipping_method_id',
        'shipping_address', 'billing_address', 'notes',
        'shipped_at', 'delivered_at'
    ];
    
    // Relations
    public function user(): BelongsTo
    public function items(): HasMany
    public function shippingMethod(): BelongsTo
    public function coupon(): BelongsTo
}
```

#### OrderItem Model
```php
class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'quantity', 
        'price', 'total'
    ];
    
    public function order(): BelongsTo
    public function product(): BelongsTo
}
```

#### OrderController (Admin)
```php
class OrderController extends Controller
{
    public function index(Request $request): View
    public function show(Order $order): View
    public function updateStatus(Request $request, Order $order): RedirectResponse
    public function generateInvoice(Order $order): Response
    public function destroy(Order $order): RedirectResponse
}
```

### 2. نظام إدارة العملاء المحسن

#### Customer Management Enhancement
```php
// إضافة إلى AdminController الموجود
public function customers(Request $request): View
public function showCustomer(User $customer): View
public function updateCustomer(Request $request, User $customer): RedirectResponse
public function toggleCustomerStatus(User $customer): RedirectResponse
public function customerOrders(User $customer): View
```

#### Customer Analytics Service
```php
class CustomerAnalyticsService
{
    public function getCustomerStats(User $customer): array
    public function getTopCustomers(int $limit = 10): Collection
    public function getCustomerOrderHistory(User $customer): Collection
}
```

### 3. نظام إعدادات الدفع

#### PaymentMethod Model
```php
class PaymentMethod extends Model
{
    protected $fillable = [
        'name', 'slug', 'is_active', 'config', 
        'description', 'sort_order'
    ];
    
    protected $casts = [
        'config' => 'array',
        'is_active' => 'boolean'
    ];
}
```

#### PaymentGateway Service
```php
class PaymentGatewayService
{
    public function getActivePaymentMethods(): Collection
    public function processPayment(Order $order, array $paymentData): PaymentResult
    public function refundPayment(Order $order, float $amount): RefundResult
}
```

### 4. نظام إعدادات الشحن

#### ShippingMethod Model
```php
class ShippingMethod extends Model
{
    protected $fillable = [
        'name', 'description', 'base_cost', 'cost_per_kg',
        'estimated_days', 'is_active', 'zones'
    ];
    
    protected $casts = [
        'zones' => 'array',
        'is_active' => 'boolean'
    ];
}
```

#### ShippingZone Model
```php
class ShippingZone extends Model
{
    protected $fillable = [
        'name', 'countries', 'cities', 'shipping_cost'
    ];
    
    protected $casts = [
        'countries' => 'array',
        'cities' => 'array'
    ];
}
```

### 5. نظام الكوبونات والعروض

#### Coupon Model
```php
class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'minimum_amount',
        'usage_limit', 'used_count', 'starts_at', 'expires_at',
        'is_active'
    ];
    
    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean'
    ];
    
    public function isValid(): bool
    public function canBeUsed(): bool
    public function calculateDiscount(float $amount): float
}
```

#### CouponService
```php
class CouponService
{
    public function validateCoupon(string $code, float $orderAmount): CouponValidationResult
    public function applyCoupon(Order $order, string $couponCode): bool
    public function getCouponUsageStats(Coupon $coupon): array
    public function getActiveCoupons(): Collection
}
```

### 6. نظام إدارة الصفحات الثابتة

#### Page Model
```php
class Page extends Model
{
    protected $fillable = [
        'title', 'slug', 'content', 'meta_description',
        'is_active', 'sort_order'
    ];
    
    protected $casts = [
        'is_active' => 'boolean'
    ];
    
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
```

#### PageController (Admin)
```php
class PageController extends Controller
{
    public function index(): View
    public function create(): View
    public function store(PageRequest $request): RedirectResponse
    public function edit(Page $page): View
    public function update(PageRequest $request, Page $page): RedirectResponse
    public function destroy(Page $page): RedirectResponse
}
```

### 7. نظام الأسئلة الشائعة

#### FAQ Model
```php
class FAQ extends Model
{
    protected $fillable = [
        'question', 'answer', 'sort_order', 'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean'
    ];
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
```

### 8. نظام الإعدادات العامة

#### Setting Model
```php
class Setting extends Model
{
    protected $fillable = [
        'key', 'value', 'type', 'group'
    ];
    
    public static function get(string $key, $default = null)
    public static function set(string $key, $value): bool
    public static function getGroup(string $group): Collection
}
```

#### SettingService
```php
class SettingService
{
    public function updateSiteSettings(array $settings): bool
    public function uploadLogo(UploadedFile $file): string
    public function getSiteSettings(): array
    public function getCurrencySettings(): array
}
```

### 9. نظام إدارة المستخدمين والصلاحيات المحسن

#### Role Model (إضافة للنظام الموجود)
```php
class Role extends Model
{
    protected $fillable = [
        'name', 'slug', 'permissions'
    ];
    
    protected $casts = [
        'permissions' => 'array'
    ];
}
```

#### ActivityLog Model
```php
class ActivityLog extends Model
{
    protected $fillable = [
        'user_id', 'action', 'model_type', 'model_id',
        'changes', 'ip_address', 'user_agent'
    ];
    
    protected $casts = [
        'changes' => 'array'
    ];
    
    public function user(): BelongsTo
    public function model(): MorphTo
}
```

### 10. نظام التقارير والإحصائيات

#### ReportService
```php
class ReportService
{
    public function getSalesReport(Carbon $startDate, Carbon $endDate): array
    public function getTopSellingProducts(int $limit = 10): Collection
    public function getTopCustomers(int $limit = 10): Collection
    public function getDashboardStats(): array
    public function exportReport(string $type, array $data): string
}
```

#### DashboardController
```php
class DashboardController extends Controller
{
    public function index(): View
    public function salesReport(Request $request): View
    public function exportSalesReport(Request $request): Response
    public function productsReport(): View
    public function customersReport(): View
}
```

## نماذج البيانات

### قاعدة البيانات الجديدة

#### جدول الطلبات (orders)
```sql
CREATE TABLE orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    order_number VARCHAR(50) UNIQUE,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled'),
    total_amount DECIMAL(10,2),
    shipping_amount DECIMAL(8,2) DEFAULT 0,
    tax_amount DECIMAL(8,2) DEFAULT 0,
    discount_amount DECIMAL(8,2) DEFAULT 0,
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'failed', 'refunded'),
    shipping_method_id BIGINT UNSIGNED NULL,
    shipping_address JSON,
    billing_address JSON,
    notes TEXT NULL,
    shipped_at TIMESTAMP NULL,
    delivered_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (shipping_method_id) REFERENCES shipping_methods(id),
    INDEX idx_status (status),
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
);
```

#### جدول عناصر الطلبات (order_items)
```sql
CREATE TABLE order_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED,
    product_id BIGINT UNSIGNED,
    quantity INT UNSIGNED,
    price DECIMAL(8,2),
    total DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id),
    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id)
);
```

#### جدول طرق الدفع (payment_methods)
```sql
CREATE TABLE payment_methods (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    slug VARCHAR(50) UNIQUE,
    is_active BOOLEAN DEFAULT TRUE,
    config JSON NULL,
    description TEXT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_active (is_active),
    INDEX idx_sort_order (sort_order)
);
```

#### جدول طرق الشحن (shipping_methods)
```sql
CREATE TABLE shipping_methods (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    description TEXT NULL,
    base_cost DECIMAL(8,2) DEFAULT 0,
    cost_per_kg DECIMAL(6,2) DEFAULT 0,
    estimated_days INT DEFAULT 1,
    is_active BOOLEAN DEFAULT TRUE,
    zones JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_active (is_active)
);
```

#### جدول الكوبونات (coupons)
```sql
CREATE TABLE coupons (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE,
    type ENUM('fixed', 'percentage'),
    value DECIMAL(8,2),
    minimum_amount DECIMAL(8,2) DEFAULT 0,
    usage_limit INT NULL,
    used_count INT DEFAULT 0,
    starts_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_code (code),
    INDEX idx_active (is_active),
    INDEX idx_expires_at (expires_at)
);
```

#### جدول الصفحات (pages)
```sql
CREATE TABLE pages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    slug VARCHAR(200) UNIQUE,
    content LONGTEXT,
    meta_description TEXT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_slug (slug),
    INDEX idx_active (is_active)
);
```

#### جدول الأسئلة الشائعة (faqs)
```sql
CREATE TABLE faqs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question TEXT,
    answer LONGTEXT,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_sort_order (sort_order),
    INDEX idx_active (is_active)
);
```

#### جدول الإعدادات (settings)
```sql
CREATE TABLE settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) UNIQUE,
    value LONGTEXT,
    type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    `group` VARCHAR(50) DEFAULT 'general',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_key (`key`),
    INDEX idx_group (`group`)
);
```

#### جدول سجل النشاطات (activity_logs)
```sql
CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    action VARCHAR(100),
    model_type VARCHAR(100) NULL,
    model_id BIGINT UNSIGNED NULL,
    changes JSON NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_user_id (user_id),
    INDEX idx_model (model_type, model_id),
    INDEX idx_created_at (created_at)
);
```

## معالجة الأخطاء

### استراتيجية معالجة الأخطاء
1. **Validation Errors**: استخدام Laravel Form Requests
2. **Database Errors**: معالجة أخطاء قاعدة البيانات مع رسائل واضحة
3. **File Upload Errors**: التحقق من نوع وحجم الملفات
4. **Payment Gateway Errors**: معالجة أخطاء بوابات الدفع مع إعادة المحاولة
5. **Email Sending Errors**: معالجة أخطاء إرسال البريد الإلكتروني

### Exception Handling
```php
class OrderException extends Exception {}
class PaymentException extends Exception {}
class CouponException extends Exception {}
class ShippingException extends Exception {}
```

## استراتيجية الاختبار

### Unit Tests
- اختبار Models والعلاقات
- اختبار Services ومنطق الأعمال
- اختبار Validation Rules

### Feature Tests
- اختبار Controllers والـ Routes
- اختبار العمليات الكاملة (إنشاء طلب، تطبيق كوبون، إلخ)
- اختبار الصلاحيات والأمان

### Browser Tests (Laravel Dusk)
- اختبار واجهة المستخدم
- اختبار JavaScript interactions
- اختبار العمليات المعقدة end-to-end

### Test Structure
```php
// Feature Test Example
class OrderManagementTest extends TestCase
{
    public function test_admin_can_view_orders_list()
    public function test_admin_can_update_order_status()
    public function test_admin_can_generate_invoice_pdf()
    public function test_order_status_change_sends_notification()
}
```

## الأمان والأداء

### Security Measures
1. **CSRF Protection**: جميع النماذج محمية بـ CSRF tokens
2. **Input Validation**: تنظيف وتحقق من جميع المدخلات
3. **SQL Injection Prevention**: استخدام Eloquent ORM
4. **File Upload Security**: التحقق من نوع وحجم الملفات
5. **Role-Based Access Control**: صلاحيات محددة لكل مستخدم

### Performance Optimization
1. **Database Indexing**: فهرسة الجداول المناسبة
2. **Query Optimization**: استخدام Eager Loading
3. **Caching**: تخزين مؤقت للإعدادات والبيانات الثابتة
4. **File Storage**: تحسين تخزين الملفات والصور
5. **Pagination**: تقسيم البيانات الكبيرة

### Caching Strategy
```php
// Settings Caching
Cache::remember('site_settings', 3600, function () {
    return Setting::getGroup('site');
});

// Reports Caching
Cache::remember("sales_report_{$date}", 1800, function () use ($date) {
    return $this->reportService->getSalesReport($date);
});
```