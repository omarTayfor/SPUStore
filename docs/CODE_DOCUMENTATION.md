# توثيق الكود - متجر قطع الغيار المستعملة

## نظرة عامة
هذا المشروع هو متجر إلكتروني لبيع قطع الغيار المستعملة مبني باستخدام Laravel 10 مع دعم اللغتين العربية والإنجليزية.

## هيكل المشروع

### المجلدات الرئيسية
```
used-auto-parts-store/
├── app/
│   ├── Console/Commands/     # أوامر Artisan المخصصة
│   ├── Http/Controllers/     # Controllers الرئيسية
│   │   ├── Admin/           # Controllers لوحة التحكم
│   │   └── Auth/            # Controllers المصادقة
│   ├── Models/              # نماذج البيانات
│   ├── Services/            # خدمات منطق الأعمال
│   └── Helpers/             # دوال مساعدة
├── database/
│   ├── migrations/          # ملفات الهجرة
│   └── seeders/            # بيانات تجريبية
├── resources/
│   ├── views/              # ملفات Blade
│   └── lang/               # ملفات الترجمة
└── public/
    ├── css/                # ملفات CSS
    ├── js/                 # ملفات JavaScript
    └── images/             # الصور
```

## النماذج الرئيسية (Models)

### Product Model
```php
class Product extends Model
{
    // الحقول القابلة للتعبئة
    protected $fillable = [
        'name', 'description', 'price', 'sku', 
        'brand_id', 'model_id', 'category_id', 
        'production_years', 'stock_quantity', 'is_active'
    ];
    
    // العلاقات
    public function brand(): BelongsTo        // علاقة مع Brand
    public function model(): BelongsTo        // علاقة مع CarModel
    public function category(): BelongsTo     // علاقة مع Category
    public function images(): HasMany         // علاقة مع ProductImage
}
```

### Brand Model
```php
class Brand extends Model
{
    protected $fillable = ['name', 'slug', 'logo'];
    
    public function models(): HasMany         // موديلات السيارة
    public function products(): HasMany       // المنتجات
}
```

### CarModel Model
```php
class CarModel extends Model
{
    protected $fillable = ['name', 'slug', 'brand_id'];
    
    public function brand(): BelongsTo        // نوع السيارة
    public function products(): HasMany       // المنتجات
}
```

## الخدمات (Services)

### ProductImportService
خدمة استيراد المنتجات من ملفات CSV

```php
class ProductImportService
{
    /**
     * استيراد المنتجات من ملف CSV
     * @param string $filePath مسار الملف
     * @return array نتيجة الاستيراد
     */
    public function importFromCSV(string $filePath): array
    
    /**
     * توليد اسم المنتج
     * @param array $data بيانات المنتج
     * @return string اسم المنتج المولد
     */
    public function generateProductName(array $data): string
    
    /**
     * توليد رمز SKU
     * @param array $data بيانات المنتج
     * @return string رمز SKU المولد
     */
    public function generateSKU(array $data): string
}
```

### CacheService
خدمة إدارة التخزين المؤقت

```php
class CacheService
{
    /**
     * الحصول على البراندات مع التخزين المؤقت
     * @return Collection مجموعة البراندات
     */
    public function getBrands(): Collection
    
    /**
     * الحصول على الفئات مع التخزين المؤقت
     * @return Collection مجموعة الفئات
     */
    public function getCategories(): Collection
    
    /**
     * مسح التخزين المؤقت
     * @param string|null $key مفتاح محدد أو جميع المفاتيح
     */
    public function clearCache(?string $key = null): void
}
```

## Controllers الرئيسية

### HomeController
```php
class HomeController extends Controller
{
    /**
     * عرض الصفحة الرئيسية
     * @return View
     */
    public function index(): View
    {
        // جلب المنتجات الجديدة والشائعة
        // عرض السلايدر والأقسام الرئيسية
    }
}
```

### ProductController
```php
class ProductController extends Controller
{
    /**
     * عرض جميع المنتجات مع الفلترة
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    
    /**
     * عرض تفاصيل منتج محدد
     * @param Product $product
     * @return View
     */
    public function show(Product $product): View
    
    /**
     * عرض منتجات براند محدد
     * @param string $brandSlug
     * @return View
     */
    public function brand(string $brandSlug): View
}
```

### SearchController
```php
class SearchController extends Controller
{
    /**
     * البحث في المنتجات
     * @param SearchRequest $request
     * @return View|JsonResponse
     */
    public function search(SearchRequest $request)
    
    /**
     * البحث السريع مع AJAX
     * @param Request $request
     * @return JsonResponse
     */
    public function quickSearch(Request $request): JsonResponse
}
```

## JavaScript Functions

### app.js - الوظائف الرئيسية
```javascript
// تحديث عداد العربة
function updateCartCount() {
    // جلب عدد المنتجات في العربة وتحديث العداد
}

// إضافة منتج للعربة
function addToCart(productId, quantity = 1) {
    // إرسال طلب AJAX لإضافة المنتج للعربة
}

// إضافة/حذف من المفضلة
function toggleWishlist(productId) {
    // تبديل حالة المنتج في المفضلة
}

// تحديث الفلاتر
function updateFilters() {
    // تحديث نتائج البحث بناءً على الفلاتر المحددة
}
```

### search.js - وظائف البحث
```javascript
// البحث المباشر
function liveSearch(query) {
    // البحث أثناء الكتابة مع عرض الاقتراحات
}

// تطبيق الفلاتر
function applyFilters() {
    // تطبيق الفلاتر المحددة على نتائج البحث
}
```

## قاعدة البيانات

### الجداول الرئيسية

#### products
- `id`: المعرف الفريد
- `name`: اسم المنتج
- `description`: وصف المنتج
- `price`: السعر
- `sku`: رمز المنتج
- `brand_id`: معرف البراند
- `model_id`: معرف الموديل
- `category_id`: معرف الفئة
- `production_years`: سنوات الإنتاج
- `stock_quantity`: الكمية المتوفرة
- `is_active`: حالة التفعيل

#### brands
- `id`: المعرف الفريد
- `name`: اسم البراند
- `slug`: الرابط المختصر
- `logo`: شعار البراند

#### car_models
- `id`: المعرف الفريد
- `name`: اسم الموديل
- `slug`: الرابط المختصر
- `brand_id`: معرف البراند

#### categories
- `id`: المعرف الفريد
- `name`: اسم الفئة
- `slug`: الرابط المختصر
- `parent_id`: الفئة الأب (للفئات الفرعية)

## الأمان والحماية

### CSRF Protection
جميع النماذج محمية بـ CSRF tokens

### Input Validation
جميع المدخلات يتم التحقق منها باستخدام Form Requests

### XSS Protection
جميع المخرجات يتم تنظيفها باستخدام Blade templates

### SQL Injection Prevention
استخدام Eloquent ORM لمنع SQL injection

## التخزين المؤقت (Caching)

### البيانات المخزنة مؤقتاً
- البراندات والموديلات (60 دقيقة)
- الفئات (60 دقيقة)
- المنتجات الشائعة (30 دقيقة)
- نتائج البحث (15 دقيقة)

### مفاتيح التخزين المؤقت
- `brands`: جميع البراندات
- `categories`: جميع الفئات
- `popular_products`: المنتجات الشائعة
- `search_{hash}`: نتائج البحث

## الترجمة والتدويل

### ملفات الترجمة
- `lang/ar/app.php`: الترجمة العربية
- `lang/en/app.php`: الترجمة الإنجليزية

### استخدام الترجمة
```php
// في Blade templates
{{ __('app.welcome') }}

// في Controllers
__('app.success_message')
```

## معالجة الأخطاء

### أنواع الأخطاء المعالجة
- أخطاء التحقق من صحة البيانات
- أخطاء قاعدة البيانات
- أخطاء رفع الملفات
- أخطاء استيراد CSV

### رسائل الخطأ
جميع رسائل الخطأ مترجمة ومعروضة بشكل واضح للمستخدم