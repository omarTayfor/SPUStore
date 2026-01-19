@extends('layouts.app')

@section('title', __('app.home'))

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-60">
            <div class="col-lg-6">
                <div class="hero-content">
                    <h1 class="display-4 fw-bold mb-4">
                        @if(app()->getLocale() == 'ar')
                            أفضل قطع غيار السيارات المستعملة
                        @else
                            Best Used Auto Parts Store
                        @endif
                    </h1>
                    <p class="lead mb-4">
                        @if(app()->getLocale() == 'ar')
                            جودة عالية وأسعار منافسة مع ضمان شامل على جميع القطع
                        @else
                            High quality and competitive prices with comprehensive warranty on all parts
                        @endif
                    </p>
                    <div class="hero-buttons">
                        <a href="{{ route('products.index') }}" class="btn btn-light btn-lg me-3 mb-2">
                            @if(app()->getLocale() == 'ar')
                                تسوق الآن
                            @else
                                Shop Now
                            @endif
                        </a>
                        <a href="#search-section" class="btn btn-outline-light btn-lg mb-2">
                            @if(app()->getLocale() == 'ar')
                                البحث المتقدم
                            @else
                                Advanced Search
                            @endif
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image">
                    <div class="hero-stats">
                        <div class="stat-item">
                            <h3>1000+</h3>
                            <p>@if(app()->getLocale() == 'ar') منتج @else Products @endif</p>
                        </div>
                        <div class="stat-item">
                            <h3>50+</h3>
                            <p>@if(app()->getLocale() == 'ar') ماركة @else Brands @endif</p>
                        </div>
                        <div class="stat-item">
                            <h3>24/7</h3>
                            <p>@if(app()->getLocale() == 'ar') دعم @else Support @endif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="search-section py-5" id="search-section">
    <div class="container-fluid px-4">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="search-card-wide">
                    <!-- Search Header -->
                    <div class="search-header text-center mb-4">
                        <h3 class="search-title">
                            @if(app()->getLocale() == 'ar')
                                ابحث عن قطع الغيار
                            @else
                                Search for Auto Parts
                            @endif
                        </h3>
                        <p class="search-subtitle">
                            @if(app()->getLocale() == 'ar')
                                اختر مواصفات سيارتك للعثور على القطع المناسبة
                            @else
                                Select your car specifications to find the right parts
                            @endif
                        </p>
                    </div>
                    
                    <!-- Search Form -->
                    <form action="{{ route('products.search') }}" method="GET" class="search-form-wide">
                        <!-- Search Dropdowns in Single Row -->
                        <div class="search-row d-flex flex-wrap justify-content-center align-items-end gap-4 mb-4">
                            <!-- Brand Selection -->
                            <div class="search-item flex-fill">
                                <label class="dropdown-label">
                                    @if(app()->getLocale() == 'ar') الماركة @else Brand @endif
                                </label>
                                <select class="form-select search-select-wide" name="brand_id" id="brand-select">
                                    <option value="">
                                        @if(app()->getLocale() == 'ar') اختر الماركة @else Select Brand @endif
                                    </option>
                                    @if(isset($brands))
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            
                            <!-- Model Selection -->
                            <div class="search-item flex-fill">
                                <label class="dropdown-label">
                                    @if(app()->getLocale() == 'ar') الموديل @else Model @endif
                                </label>
                                <select class="form-select search-select-wide" name="model_id" id="model-select" disabled>
                                    <option value="">
                                        @if(app()->getLocale() == 'ar') اختر الموديل @else Select Model @endif
                                    </option>
                                </select>
                            </div>
                            
                            <!-- Year Selection -->
                            <div class="search-item flex-fill">
                                <label class="dropdown-label">
                                    @if(app()->getLocale() == 'ar') السنة @else Year @endif
                                </label>
                                <select class="form-select search-select-wide" name="year" id="year-select" disabled>
                                    <option value="">
                                        @if(app()->getLocale() == 'ar') اختر السنة @else Select Year @endif
                                    </option>
                                </select>
                            </div>
                            
                            <!-- Category Selection -->
                            <div class="search-item flex-fill">
                                <label class="dropdown-label">
                                    @if(app()->getLocale() == 'ar') التصنيف @else Category @endif
                                </label>
                                <select class="form-select search-select-wide" name="category_id" id="category-select" disabled>
                                    <option value="">
                                        @if(app()->getLocale() == 'ar') اختر التصنيف @else Select Category @endif
                                    </option>
                                </select>
                            </div>
                            
                            <!-- Search Button -->
                            <div class="search-item search-button-container">
                                <button type="submit" class="btn btn-primary btn-search-wide">
                                    <i class="fas fa-search me-2"></i>
                                    @if(app()->getLocale() == 'ar') ابحث @else Search @endif
                                </button>
                            </div>
                            
                            <!-- Reset Button -->
                            <div class="search-item">
                                <button type="button" class="btn btn-outline-secondary btn-reset-wide" id="reset-search">
                                    <i class="fas fa-redo me-2"></i>
                                    @if(app()->getLocale() == 'ar') إعادة تعيين @else Reset @endif
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Products Sections -->
@if(isset($featuredProducts) && $featuredProducts->count() > 0)
<section class="products-section py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="section-title">
                    @if(app()->getLocale() == 'ar') المنتجات المميزة @else Featured Products @endif
                </h2>
                <p class="section-subtitle">
                    @if(app()->getLocale() == 'ar') 
                        أفضل قطع الغيار المختارة خصيصاً لك
                    @else 
                        Best auto parts specially selected for you
                    @endif
                </p>
            </div>
        </div>
        <div class="row">
            @foreach($featuredProducts->take(8) as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    @if(app()->getLocale() == 'ar') عرض الكل @else View All @endif
                </a>
            </div>
        </div>
    </div>
</section>
@endif

@if(isset($latestProducts) && $latestProducts->count() > 0)
<section class="products-section py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="section-title">
                    @if(app()->getLocale() == 'ar') أحدث المنتجات @else Latest Products @endif
                </h2>
                <p class="section-subtitle">
                    @if(app()->getLocale() == 'ar') 
                        أحدث قطع الغيار المضافة إلى متجرنا
                    @else 
                        Latest auto parts added to our store
                    @endif
                </p>
            </div>
        </div>
        <div class="row">
            @foreach($latestProducts->take(8) as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="{{ route('products.index') }}?sort=latest" class="btn btn-primary btn-lg">
                    @if(app()->getLocale() == 'ar') عرض الكل @else View All @endif
                </a>
            </div>
        </div>
    </div>
</section>
@endif

@if(isset($popularProducts) && $popularProducts->count() > 0)
<section class="products-section py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="section-title">
                    @if(app()->getLocale() == 'ar') المنتجات الشائعة @else Popular Products @endif
                </h2>
                <p class="section-subtitle">
                    @if(app()->getLocale() == 'ar') 
                        القطع الأكثر طلباً من عملائنا
                    @else 
                        Most requested parts by our customers
                    @endif
                </p>
            </div>
        </div>
        <div class="row">
            @foreach($popularProducts->take(8) as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="{{ route('products.index') }}?sort=popular" class="btn btn-primary btn-lg">
                    @if(app()->getLocale() == 'ar') عرض الكل @else View All @endif
                </a>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Categories Section -->
<section class="categories-section py-5" style="background: var(--primary-color); color: var(--text-white);">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="section-title" style="color: var(--text-white);">
                    @if(app()->getLocale() == 'ar') تسوق حسب الفئة @else Shop by Category @endif
                </h2>
            </div>
        </div>
        <div class="row">
            @if(isset($categories))
                @foreach($categories->take(6) as $category)
                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <a href="{{ route('products.category', $category->slug) }}" class="category-card">
                        <div class="category-name">{{ $category->name }}</div>
                        <div class="category-count">
                            {{ $category->products_count ?? 0 }} 
                            @if(app()->getLocale() == 'ar') منتج @else products @endif
                        </div>
                    </a>
                </div>
                @endforeach
            @endif
        </div>
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="{{ route('categories.index') }}" class="btn btn-lg" style="background: var(--accent-color); color: var(--text-white); border: none;">
                    @if(app()->getLocale() == 'ar') جميع الفئات @else All Categories @endif
                </a>
            </div>
        </div>
    </div>
</section>

<!-- No Products Fallback -->
@if((!isset($featuredProducts) || $featuredProducts->count() == 0) && 
    (!isset($latestProducts) || $latestProducts->count() == 0) && 
    (!isset($popularProducts) || $popularProducts->count() == 0))
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="no-products-section">
                    <div class="empty-state">
                        <h3 class="mb-3">
                            @if(app()->getLocale() == 'ar') لا توجد منتجات حالياً @else No Products Available @endif
                        </h3>
                        <p class="text-muted mb-4">
                            @if(app()->getLocale() == 'ar')
                                سيتم عرض المنتجات هنا بعد إضافتها من لوحة التحكم
                            @else
                                Products will be displayed here after adding them from the admin panel
                            @endif
                        </p>
                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-lg">
                            @if(app()->getLocale() == 'ar') إضافة منتجات @else Add Products @endif
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif




@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    console.log("Search functionality loaded");
    
    // Brand selection handler
    $("#brand-select").on("change", function() {
        var brandId = $(this).val();
        var modelSelect = $("#model-select");
        var yearSelect = $("#year-select");
        var categorySelect = $("#category-select");
        
        console.log("Brand selected:", brandId);
        
        // Reset dependent dropdowns
        modelSelect.html("<option value=\"\">اختر الموديل</option>").prop("disabled", true);
        yearSelect.html("<option value=\"\">اختر السنة</option>").prop("disabled", true);
        categorySelect.html("<option value=\"\">اختر التصنيف</option>").prop("disabled", true);
        
        if (brandId) {
            modelSelect.prop("disabled", false);
            
            // Load models via AJAX
            $.ajax({
                url: "/api/brands/" + brandId + "/models",
                method: "GET",
                success: function(data) {
                    console.log("Models loaded:", data);
                    modelSelect.html("<option value=\"\">اختر الموديل</option>");
                    
                    if (data && data.length > 0) {
                        $.each(data, function(index, model) {
                            modelSelect.append("<option value=\"" + model.id + "\">" + model.name + "</option>");
                        });
                    }
                },
                error: function() {
                    console.error("Error loading models");
                    // Use a more user-friendly notification instead of alert
                    if (window.MessageManager) {
                        window.MessageManager.error("خطأ في تحميل الموديلات");
                    } else {
                        console.error("خطأ في تحميل الموديلات");
                    }
                }
            });
        }
    });
    
    // Model selection handler
    $("#model-select").on("change", function() {
        var modelId = $(this).val();
        var yearSelect = $("#year-select");
        var categorySelect = $("#category-select");
        
        console.log("Model selected:", modelId);
        
        yearSelect.html("<option value=\"\">اختر السنة</option>").prop("disabled", true);
        categorySelect.html("<option value=\"\">اختر التصنيف</option>").prop("disabled", true);
        
        if (modelId) {
            yearSelect.prop("disabled", false);
            
            // Generate years (simple approach)
            yearSelect.html("<option value=\"\">اختر السنة</option>");
            var currentYear = new Date().getFullYear();
            for (var year = currentYear; year >= 1990; year--) {
                yearSelect.append("<option value=\"" + year + "\">" + year + "</option>");
            }
        }
    });
    
    // Year selection handler
    $("#year-select").on("change", function() {
        var year = $(this).val();
        var categorySelect = $("#category-select");
        
        console.log("Year selected:", year);
        
        if (year) {
            categorySelect.prop("disabled", false);
            
            // Load categories
            $.ajax({
                url: "/api/categories",
                method: "GET",
                success: function(data) {
                    console.log("Categories loaded:", data);
                    categorySelect.html("<option value=\"\">اختر التصنيف</option>");
                    
                    if (data && data.length > 0) {
                        $.each(data, function(index, category) {
                            categorySelect.append("<option value=\"" + category.id + "\">" + category.name + "</option>");
                        });
                    }
                },
                error: function() {
                    console.error("Error loading categories");
                    // Use a more user-friendly notification instead of alert
                    if (window.MessageManager) {
                        window.MessageManager.error("خطأ في تحميل التصنيفات");
                    } else {
                        console.error("خطأ في تحميل التصنيفات");
                    }
                }
            });
        } else {
            categorySelect.prop("disabled", true);
        }
    });
    
    // Reset button handler
    $("#reset-search").on("click", function() {
        console.log("Reset clicked");
        $("#brand-select").val("").trigger("change");
        // Use a more user-friendly notification instead of alert
        if (window.MessageManager) {
            window.MessageManager.success("تم إعادة تعيين البحث");
        } else {
            console.log("تم إعادة تعيين البحث");
        }
    });
});
</script>
@endpush

<!-- Features Section -->
<section class="features-section py-5" style="background: var(--background-color);">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="section-title" style="color: var(--text-color);">
                    @if(app()->getLocale() == 'ar') لماذا تختارنا @else Why Choose Us @endif
                </h2>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-number">01</div>
                    <h5>
                        @if(app()->getLocale() == 'ar') ضمان الجودة @else Quality Guarantee @endif
                    </h5>
                    <p>
                        @if(app()->getLocale() == 'ar') 
                            جميع قطع الغيار مفحوصة ومضمونة
                        @else 
                            All parts are inspected and guaranteed
                        @endif
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-number">02</div>
                    <h5>
                        @if(app()->getLocale() == 'ar') أسعار منافسة @else Competitive Prices @endif
                    </h5>
                    <p>
                        @if(app()->getLocale() == 'ar') 
                            أفضل الأسعار في السوق
                        @else 
                            Best prices in the market
                        @endif
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-number">03</div>
                    <h5>
                        @if(app()->getLocale() == 'ar') خدمة سريعة @else Fast Service @endif
                    </h5>
                    <p>
                        @if(app()->getLocale() == 'ar') 
                            توصيل سريع وخدمة عملاء ممتازة
                        @else 
                            Fast delivery and excellent customer service
                        @endif
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="feature-card">
                    <div class="feature-number">04</div>
                    <h5>
                        @if(app()->getLocale() == 'ar') بائع موثوق @else Trusted Seller @endif
                    </h5>
                    <p>
                        @if(app()->getLocale() == 'ar') 
                            سنوات من الخبرة والثقة
                        @else 
                            Years of experience and trust
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    color: var(--text-white);
    padding: 5rem 0;
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
    animation: float 30s linear infinite;
}

.min-vh-60 {
    min-height: 60vh;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-buttons .btn {
    min-width: 150px;
}

.hero-stats {
    display: flex;
    justify-content: space-around;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2rem;
    margin-top: 2rem;
}

.stat-item {
    text-align: center;
}

.stat-item h3 {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
    color: var(--text-white);
}

.stat-item p {
    margin: 0;
    opacity: 0.9;
    color: var(--text-white);
}

/* Search Section */
.search-section {
    background: linear-gradient(135deg, var(--background-color) 0%, var(--background-light) 100%);
    position: relative;
}

.search-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="0.5" fill="rgba(0,123,255,0.05)"/></svg>') repeat;
    opacity: 0.3;
}

.search-card-wide {
    background: var(--card-background);
    border-radius: 20px;
    padding: 2.5rem 3rem;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    border: 1px solid var(--border-color);
    margin: 0 auto;
    max-width: 1400px;
    position: relative;
    z-index: 2;
}

.search-header {
    margin-bottom: 2rem;
}

.search-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-color);
    line-height: 1.3;
    margin-bottom: 0.75rem;
}

.search-subtitle {
    font-size: 1.1rem;
    color: var(--text-muted);
    margin: 0;
    line-height: 1.5;
}

.search-form-wide {
    position: relative;
}

.search-row {
    min-height: 80px;
    align-items: flex-end;
}

.search-item {
    min-width: 180px;
    max-width: 250px;
    position: relative;
}

.search-item.flex-fill {
    flex: 1 1 200px;
}

.search-button-container {
    min-width: 120px;
    flex: 0 0 auto;
}

.dropdown-label {
    display: block;
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--text-color);
    margin-bottom: 0.6rem;
    text-align: left;
    white-space: nowrap;
}

.search-select-wide {
    border: 2px solid var(--border-color);
    border-radius: 12px;
    padding: 0.8rem 1rem;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: var(--card-background);
    width: 100%;
    height: 50px;
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 1rem center;
    background-repeat: no-repeat;
    background-size: 1.2em 1.2em;
    padding-right: 3rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.search-select-wide:focus {
    border-color: var(--accent-color);
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15), 0 4px 12px rgba(0,0,0,0.1);
    outline: none;
    transform: translateY(-1px);
}

.search-select-wide:hover:not(:disabled) {
    border-color: var(--accent-color);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.search-select-wide:disabled {
    background-color: var(--background-light);
    color: var(--text-muted);
    cursor: not-allowed;
    opacity: 0.7;
    border-color: #dee2e6;
    transform: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.btn-search-wide {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    border: none;
    color: var(--text-white);
    padding: 0.8rem 1.5rem;
    font-weight: 600;
    border-radius: 12px;
    transition: all 0.3s ease;
    font-size: 0.95rem;
    height: 50px;
    min-width: 120px;
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
}

.btn-search-wide:hover {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-darker) 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
    color: var(--text-white);
}

.btn-reset-wide {
    border: 2px solid var(--text-muted);
    color: var(--text-muted);
    background: var(--card-background);
    padding: 0.8rem 1.2rem;
    font-weight: 600;
    border-radius: 12px;
    transition: all 0.3s ease;
    font-size: 0.95rem;
    height: 50px;
    min-width: 100px;
}

.btn-reset-wide:hover {
    background-color: var(--text-muted);
    border-color: var(--text-muted);
    color: var(--text-white);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
}

.btn-loading {
    opacity: 0.7;
    pointer-events: none;
}

/* Loading Animation */
.loading-select {
    position: relative;
}

.loading-select::after {
    content: '';
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    width: 16px;
    height: 16px;
    border: 2px solid #dee2e6;
    border-top: 2px solid #007bff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    z-index: 10;
}

@keyframes spin {
    0% { transform: translateY(-50%) rotate(0deg); }
    100% { transform: translateY(-50%) rotate(360deg); }
}

/* Responsive Design */
@media (max-width: 992px) {
    .search-card {
        padding: 2.5rem 2rem;
    }
    
    .search-title {
        font-size: 2rem;
    }
}

@media (max-width: 768px) {
    .search-card {
        padding: 2rem 1.5rem;
        margin: 0 1rem;
        border-radius: 15px;
    }
    
    .search-title {
        font-size: 1.8rem;
    }
    
    .search-subtitle {
        font-size: 1rem;
    }
    
    .search-dropdowns {
        margin-bottom: 2rem;
    }
    
    .dropdown-container {
        margin-bottom: 1rem;
    }
    
    .search-actions .d-flex {
        flex-direction: column;
        gap: 0.75rem !important;
    }
    
    .search-actions .btn {
        width: 100%;
        max-width: 280px;
        margin: 0 auto;
    }
}

@media (max-width: 576px) {
    .search-card {
        padding: 1.5rem 1rem;
        margin: 0 0.5rem;
    }
    
    .search-title {
        font-size: 1.6rem;
    }
    
    .search-subtitle {
        font-size: 0.95rem;
    }
    
    .search-header {
        margin-bottom: 2rem;
    }
    
    .dropdown-label {
        font-size: 0.9rem;
    }
    
    .search-select {
        padding: 0.75rem 0.875rem;
        font-size: 0.95rem;
        height: 48px;
    }
}

/* Features Section */
.features-section {
    background: var(--background-color) !important;
}

.feature-card {
    background: var(--card-background);
    border-radius: 15px;
    padding: 2rem 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid var(--border-color);
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    height: 100%;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    border-color: var(--accent-color);
}

.feature-number {
    width: 60px;
    height: 60px;
    background: var(--primary-color);
    color: var(--text-white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
    margin: 0 auto 1.5rem;
}

.feature-card h5 {
    margin-bottom: 1rem;
    color: var(--text-color);
}

.feature-card p {
    color: var(--text-muted);
    margin: 0;
}

/* Section Titles */
.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    position: relative;
    color: var(--text-color);
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
    border-radius: 2px;
}

.section-subtitle {
    font-size: 1.2rem;
    color: var(--text-muted);
    margin-bottom: 3rem;
}

/* Products Section */
.products-section {
    position: relative;
}

/* Categories Section */
.categories-section {
    background: var(--primary-color) !important;
}

.category-card {
    display: block;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 1.5rem 1rem;
    text-align: center;
    text-decoration: none;
    color: var(--text-white);
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
    height: 100%;
}

.category-card:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-5px);
    border-color: var(--accent-color);
    color: var(--text-white);
    text-decoration: none;
}

.category-name {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--text-white);
}

.category-count {
    font-size: 0.9rem;
    opacity: 0.8;
    color: var(--text-white);
}

/* No Products Section */
.no-products-section {
    padding: 4rem 2rem;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 20px;
    margin: 2rem 0;
}

.empty-state {
    max-width: 500px;
    margin: 0 auto;
}

/* Button Enhancements */
.btn {
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
}

.btn-primary:hover {
    box-shadow: 0 8px 25px rgba(0, 123, 255, 0.3);
}

.btn-light:hover {
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

/* Animations */
@keyframes float {
    0% { transform: translateX(-100px) translateY(-100px); }
    100% { transform: translateX(100px) translateY(100px); }
}

/* RTL Support */
[dir="rtl"] .section-title::after {
    right: 50%;
    left: auto;
    transform: translateX(50%);
}

[dir="rtl"] .hero-buttons .btn {
    margin-left: 0;
    margin-right: 1rem;
}

[dir="rtl"] .hero-buttons .btn:last-child {
    margin-right: 0;
}

[dir="rtl"] .dropdown-label {
    text-align: right;
}

[dir="rtl"] .search-row {
    flex-direction: row-reverse;
}

[dir="rtl"] .search-select-wide {
    background-position: left 1rem center;
    padding-left: 3rem;
    padding-right: 1rem;
}

[dir="rtl"] .btn-search-wide .fas,
[dir="rtl"] .btn-reset-wide .fas {
    margin-left: 0.5rem;
    margin-right: 0;
}

/* Enhanced Interactions */
.search-item {
    transition: all 0.3s ease;
}

.search-item:hover .dropdown-label {
    color: #007bff;
    transform: translateY(-1px);
}

.search-form-wide {
    animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.search-card-wide {
    animation: slideInUp 0.8s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Search Form Enhancements */
.search-form {
    position: relative;
}

.dropdown-container:hover .dropdown-label {
    color: #007bff;
    transition: color 0.2s ease;
}

.search-dropdowns .row {
    align-items: end;
}

.search-dropdowns .col-lg-3,
.search-dropdowns .col-md-6,
.search-dropdowns .col-sm-6 {
    display: flex;
    flex-direction: column;
    min-height: 80px;
}

/* Loading Animation Enhancement */
.loading-select {
    position: relative;
}

.loading-select::after {
    content: '';
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    border: 2px solid #e9ecef;
    border-top: 2px solid #007bff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    z-index: 10;
}

/* Button Loading State */
.btn-loading {
    opacity: 0.7;
    pointer-events: none;
    position: relative;
}

.btn-loading::after {
    content: '';
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    width: 16px;
    height: 16px;
    border: 2px solid transparent;
    border-top: 2px solid currentColor;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

/* Mobile Responsive */
@media (max-width: 1200px) {
    .search-card-wide {
        padding: 2rem 2.5rem;
        max-width: 100%;
    }
    
    .search-row {
        gap: 3rem;
    }
    
    .search-item {
        min-width: 160px;
        max-width: 220px;
    }
}

@media (max-width: 992px) {
    .search-card-wide {
        padding: 2rem;
        margin: 0 1rem;
    }
    
    .search-row {
        gap: 2rem;
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .search-item {
        min-width: 200px;
        max-width: 300px;
        flex: 1 1 45%;
    }
    
    .search-button-container,
    .search-item:last-child {
        flex: 1 1 45%;
        min-width: 150px;
    }
    
    .search-title {
        font-size: 1.8rem;
    }
}

@media (max-width: 768px) {
    .hero-section {
        padding: 3rem 0;
    }
    
    .hero-content h1 {
        font-size: 2rem;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 1rem;
    }
    
    .stat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .stat-item h3 {
        margin: 0;
    }
    
    .search-card-wide {
        padding: 1.5rem 1rem;
        margin: 0 0.5rem;
        border-radius: 15px;
    }
    
    .search-title {
        font-size: 1.5rem;
    }
    
    .search-subtitle {
        font-size: 1rem;
    }
    
    .search-row {
        flex-direction: column;
        gap: 1.5rem;
        align-items: stretch;
    }
    
    .search-item {
        min-width: 100%;
        max-width: 100%;
        flex: 1 1 100%;
    }
    
    .search-select-wide,
    .btn-search-wide,
    .btn-reset-wide {
        height: 48px;
        font-size: 1rem;
    }
    
    .dropdown-label {
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .feature-card {
        margin-bottom: 2rem;
    }
    
    .hero-buttons .btn {
        display: block;
        width: 100%;
        margin-bottom: 1rem;
    }
}

@media (max-width: 576px) {
    .search-section {
        padding: 3rem 0;
    }
    
    .search-card-wide {
        padding: 1.25rem 0.75rem;
        margin: 0 0.25rem;
        border-radius: 12px;
    }
    
    .search-title {
        font-size: 1.3rem;
    }
    
    .search-subtitle {
        font-size: 0.9rem;
    }
    
    .search-header {
        margin-bottom: 1.5rem;
    }
    
    .search-row {
        gap: 1rem;
    }
    
    .dropdown-label {
        font-size: 0.9rem;
        margin-bottom: 0.4rem;
    }
    
    .search-select-wide,
    .btn-search-wide,
    .btn-reset-wide {
        height: 44px;
        font-size: 0.9rem;
        padding: 0.6rem 0.8rem;
    }
    
    .search-select-wide {
        padding-right: 2.5rem;
    }
    
    .btn-search-wide,
    .btn-reset-wide {
        min-width: 100px;
        padding: 0.6rem 1rem;
    }
}

@media (max-width: 576px) {
    .hero-content h1 {
        font-size: 1.5rem;
    }
    
    .section-title {
        font-size: 1.5rem;
    }
    
    .search-card {
        padding: 1.5rem 1rem;
    }
    
    .feature-number {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
    }
}

/* Smooth Scroll */
html {
    scroll-behavior: smooth;
}

/* Loading States */
.loading-placeholder {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Accessibility */
.btn:focus,
.form-control:focus,
.form-select:focus {
    outline: 2px solid #007bff;
    outline-offset: 2px;
}

/* Print Styles */
@media print {
    .hero-section,
    .search-section,
    .features-section {
        background: white !important;
        color: black !important;
    }
    
    .btn {
        border: 1px solid #333 !important;
        background: white !important;
        color: black !important;
    }
}
</style>
@endpush

