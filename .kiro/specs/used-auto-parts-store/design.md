# تصميم متجر قطع الغيار المستعملة

## نظرة عامة

متجر إلكتروني متكامل لبيع قطع الغيار المستعملة مبني باستخدام Laravel كإطار عمل خلفي، مع jQuery و Bootstrap للواجهة الأمامية. النظام يدعم استيراد المنتجات من ملفات CSV، توليد أسماء المنتجات ديناميكياً، ونظام إدارة شامل مع دعم اللغتين العربية والإنجليزية.

## البنية المعمارية

### النمط المعماري
- **MVC Pattern**: استخدام نمط Model-View-Controller في Laravel
- **Repository Pattern**: لفصل منطق الوصول للبيانات
- **Service Layer**: لمعالجة منطق الأعمال المعقد
- **Component-Based Frontend**: تقسيم الواجهة إلى مكونات قابلة لإعادة الاستخدام

### التقنيات المستخدمة
- **Backend**: Laravel 10.x, PHP 8.1+
- **Frontend**: Bootstrap 5, jQuery 3.6+, HTML5, CSS3
- **Database**: MySQL 8.0
- **File Processing**: Laravel Excel لمعالجة ملفات CSV
- **Authentication**: Laravel Sanctum
- **Localization**: Laravel Localization Package

## المكونات والواجهات

### 1. نظام استيراد وتوليد المنتجات

#### CSV Import Service
```php
class ProductImportService
{
    public function importFromCSV(string $filePath): ImportResult
    public function generateProductName(array $data): string
    public function generateSKU(array $data): string
    public function validateCSVData(array $data): ValidationResult
}
```

#### Product Generator
- **Input**: CSV data (brand, model, production_years, part_name, category)
- **Output**: Generated products with names and SKUs
- **Logic**: 
  - Product Name: "Ford Taurus 2013-2019 Engine 3.5 Cyclone"
  - SKU Generation: FT1319E35C (Ford Taurus 13-19 Engine 3.5 Cyclone)

### 2. نماذج البيانات (Models)

#### Product Model
```php
class Product extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'sku', 'brand_id', 
        'model_id', 'category_id', 'production_years', 
        'stock_quantity', 'is_active', 'images'
    ];
    
    // Relations
    public function brand(): BelongsTo
    public function model(): BelongsTo  
    public function category(): BelongsTo
    public function images(): HasMany
}
```

#### Brand Model
```php
class Brand extends Model
{
    protected $fillable = ['name', 'slug', 'logo'];
    
    public function models(): HasMany
    public function products(): HasMany
}
```

#### CarModel Model
```php
class CarModel extends Model
{
    protected $fillable = ['name', 'slug', 'brand_id'];
    
    public function brand(): BelongsTo
    public function products(): HasMany
}
```

#### Category Model
```php
class Category extends Model
{
    protected $fillable = ['name', 'slug', 'parent_id'];
    
    public function parent(): BelongsTo
    public function children(): HasMany
    public function products(): HasMany
}
```

### 3. Controllers Structure

#### Frontend Controllers
- **HomeController**: الصفحة الرئيسية وعرض المنتجات المميزة
- **ProductController**: عرض المنتجات والفلترة والبحث
- **CartController**: إدارة عربة التسوق
- **WishlistController**: إدارة قائمة المفضلة
- **AuthController**: تسجيل الدخول والتسجيل

#### Admin Controllers
- **AdminProductController**: إدارة المنتجات (CRUD)
- **ImportController**: استيراد المنتجات من CSV
- **AdminDashboardController**: لوحة التحكم الرئيسية

### 4. Database Schema

#### Products Table
```sql
CREATE TABLE products (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    sku VARCHAR(50) UNIQUE NOT NULL,
    brand_id BIGINT,
    model_id BIGINT,
    category_id BIGINT,
    production_years VARCHAR(50),
    stock_quantity INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    INDEX idx_brand_model (brand_id, model_id),
    INDEX idx_category (category_id),
    INDEX idx_sku (sku),
    INDEX idx_active (is_active)
);
```

#### Brands Table
```sql
CREATE TABLE brands (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    logo VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

#### Car Models Table
```sql
CREATE TABLE car_models (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    brand_id BIGINT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    UNIQUE KEY unique_brand_model (brand_id, slug)
);
```

#### Categories Table
```sql
CREATE TABLE categories (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    parent_id BIGINT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

#### Product Images Table
```sql
CREATE TABLE product_images (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    product_id BIGINT,
    image_path VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

#### Shopping Cart Table
```sql
CREATE TABLE shopping_cart (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NULL,
    session_id VARCHAR(255) NULL,
    product_id BIGINT,
    quantity INT NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    INDEX idx_user_session (user_id, session_id)
);
```

#### Wishlist Table
```sql
CREATE TABLE wishlist (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT,
    product_id BIGINT,
    created_at TIMESTAMP,
    
    UNIQUE KEY unique_user_product (user_id, product_id)
);
```

## تصميم الواجهات

### 1. Layout Structure

#### Master Layout (app.blade.php)
```html
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - متجر قطع الغيار</title>
    
    <!-- Bootstrap CSS (RTL/LTR based on language) -->
    @if(app()->getLocale() == 'ar')
        <link href="{{ asset('css/bootstrap.rtl.min.css') }}" rel="stylesheet">
    @else
        <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    @endif
    
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    @include('partials.navbar')
    
    <main>
        @yield('content')
    </main>
    
    @include('partials.footer')
    
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
```

### 2. Navigation Bar Component

#### Navbar Structure
- **Logo**: يسار أو يمين حسب اللغة
- **Main Menu**: الصفحة الرئيسية، قائمة السيارات، من نحن
- **Search Bar**: في المنتصف
- **User Actions**: العربة، تسجيل الدخول، تحويل اللغة

#### Navbar Implementation
```html
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" height="40">
        </a>
        
        <!-- Main Navigation -->
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="{{ route('home') }}">{{ __('Home') }}</a>
            <div class="dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                    {{ __('Car Brands') }}
                </a>
                <ul class="dropdown-menu">
                    @foreach($brands as $brand)
                        <li><a class="dropdown-item" href="{{ route('products.brand', $brand->slug) }}">{{ $brand->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <a class="nav-link" href="{{ route('about') }}">{{ __('About Us') }}</a>
        </div>
        
        <!-- Search Bar -->
        <form class="d-flex mx-3 flex-grow-1" action="{{ route('products.search') }}">
            <input class="form-control" type="search" name="q" placeholder="{{ __('Search for parts...') }}">
            <button class="btn btn-primary" type="submit">{{ __('Search') }}</button>
        </form>
        
        <!-- User Actions -->
        <div class="navbar-nav">
            <a class="nav-link position-relative" href="{{ route('cart') }}">
                <i class="fas fa-shopping-cart"></i>
                <span class="badge bg-danger position-absolute top-0 start-100 translate-middle" id="cart-count">0</span>
            </a>
            
            @auth
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('profile') }}">{{ __('Profile') }}</a></li>
                        <li><a class="dropdown-item" href="{{ route('wishlist') }}">{{ __('Wishlist') }}</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('logout') }}">{{ __('Logout') }}</a></li>
                    </ul>
                </div>
            @else
                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
            @endauth
            
            <a class="nav-link" href="{{ route('locale.switch', app()->getLocale() == 'ar' ? 'en' : 'ar') }}">
                {{ app()->getLocale() == 'ar' ? 'EN' : 'عربي' }}
            </a>
        </div>
    </div>
</nav>
```

### 3. Home Page Design

#### Hero Section with Slider
```html
<section class="hero-slider">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('images/slider/slide1.jpg') }}" class="d-block w-100" alt="Slide 1">
                <div class="carousel-caption">
                    <h2>{{ __('Quality Used Auto Parts') }}</h2>
                    <p>{{ __('Find the perfect parts for your car') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
```

#### Advanced Search Bar
```html
<section class="search-section bg-light py-4">
    <div class="container">
        <form class="row g-3" action="{{ route('products.search') }}">
            <div class="col-md-3">
                <select class="form-select" name="brand_id" id="brand-select">
                    <option value="">{{ __('Select Brand') }}</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="model_id" id="model-select">
                    <option value="">{{ __('Select Model') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" name="year" placeholder="{{ __('Production Year') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">{{ __('Search') }}</button>
            </div>
        </form>
    </div>
</section>
```

#### Product Sections
```html
<!-- New Products -->
<section class="products-section py-5">
    <div class="container">
        <h3 class="section-title">{{ __('New Products') }}</h3>
        <div class="row">
            @foreach($newProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>

<!-- Most Popular -->
<section class="products-section py-5 bg-light">
    <div class="container">
        <h3 class="section-title">{{ __('Most Popular') }}</h3>
        <div class="row">
            @foreach($popularProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
```

### 4. Product Card Component

```html
<div class="col-lg-3 col-md-4 col-sm-6 mb-4">
    <div class="card product-card h-100">
        <div class="card-img-top position-relative">
            <img src="{{ $product->primary_image ?? asset('images/no-image.png') }}" 
                 class="img-fluid" alt="{{ $product->name }}">
            <button class="btn btn-sm btn-outline-danger wishlist-btn position-absolute top-0 end-0 m-2">
                <i class="far fa-heart"></i>
            </button>
        </div>
        <div class="card-body d-flex flex-column">
            <h6 class="card-title">{{ $product->name }}</h6>
            <p class="card-text text-muted small">{{ $product->brand->name }} {{ $product->model->name }}</p>
            <div class="mt-auto">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="h5 text-primary mb-0">${{ number_format($product->price, 2) }}</span>
                    <button class="btn btn-sm btn-primary add-to-cart" data-product-id="{{ $product->id }}">
                        {{ __('Add to Cart') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
```

## معالجة الأخطاء

### Error Handling Strategy
1. **Validation Errors**: عرض رسائل خطأ واضحة للمستخدم
2. **Database Errors**: تسجيل الأخطاء وعرض رسائل عامة
3. **File Upload Errors**: التحقق من نوع وحجم الملفات
4. **CSV Import Errors**: تقرير مفصل بالأخطاء والصفوف المرفوضة

### Custom Exception Classes
```php
class ProductImportException extends Exception
{
    protected $errors = [];
    
    public function setErrors(array $errors): void
    public function getErrors(): array
}

class InvalidSKUException extends Exception {}
class ProductNotFoundException extends Exception {}
```

## استراتيجية الاختبار

### Unit Tests
- **Product Model Tests**: اختبار العلاقات والطرق
- **SKU Generation Tests**: اختبار توليد SKU صحيح
- **Import Service Tests**: اختبار استيراد CSV

### Feature Tests
- **Product CRUD Tests**: اختبار عمليات إدارة المنتجات
- **Search Functionality Tests**: اختبار البحث والفلترة
- **Cart Operations Tests**: اختبار عربة التسوق
- **Authentication Tests**: اختبار تسجيل الدخول والتسجيل

### Frontend Tests
- **JavaScript Unit Tests**: اختبار وظائف jQuery
- **UI Component Tests**: اختبار مكونات Bootstrap
- **Responsive Design Tests**: اختبار التصميم المتجاوب

## الأمان والحماية

### Security Measures
1. **CSRF Protection**: حماية من هجمات CSRF
2. **SQL Injection Prevention**: استخدام Eloquent ORM
3. **XSS Protection**: تنظيف المدخلات وتشفير المخرجات
4. **File Upload Security**: التحقق من نوع الملفات
5. **Rate Limiting**: تحديد عدد الطلبات
6. **Input Validation**: التحقق من صحة جميع المدخلات

### Authentication & Authorization
- **Laravel Sanctum**: لإدارة المصادقة
- **Role-Based Access**: أدوار المستخدمين (Admin, Customer)
- **Password Hashing**: تشفير كلمات المرور
- **Session Management**: إدارة جلسات المستخدمين

## الأداء والتحسين

### Performance Optimization
1. **Database Indexing**: فهرسة الجداول المهمة
2. **Query Optimization**: تحسين استعلامات قاعدة البيانات
3. **Caching Strategy**: تخزين مؤقت للبيانات المتكررة
4. **Image Optimization**: ضغط وتحسين الصور
5. **Lazy Loading**: تحميل البيانات عند الحاجة
6. **CDN Integration**: استخدام شبكة توصيل المحتوى

### Caching Implementation
```php
// Cache brands and models
Cache::remember('brands', 3600, function () {
    return Brand::with('models')->get();
});

// Cache popular products
Cache::remember('popular_products', 1800, function () {
    return Product::popular()->limit(8)->get();
});
```