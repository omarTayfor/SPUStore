@extends('layouts.admin')

@section('title', 'إضافة منتج جديد')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">المنتجات</a></li>
    <li class="breadcrumb-item active">إضافة منتج جديد</li>
@endsection

@section('content')
<!-- Modern Header Section -->
<div class="admin-header-section mb-4">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center">
                <div>
                    <h1 class="admin-title mb-1">إضافة منتج جديد</h1>
                    <p class="admin-subtitle text-muted mb-0">إنشاء منتج جديد في المتجر</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="d-flex gap-2 justify-content-lg-end">
                <a href="{{ route('admin.products.index') }}" class="btn btn-admin btn-admin-secondary">
                    العودة للقائمة
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Product Creation Form -->
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" id="productForm">
            @csrf
            
            <!-- Basic Information Card -->
            <div class="card admin-card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">المعلومات الأساسية</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-bold">اسم المنتج (إنجليزي) <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" 
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="name_ar" class="form-label fw-bold">اسم المنتج (عربي)</label>
                            <input type="text" id="name_ar" name="name_ar" 
                                   class="form-control form-control-lg @error('name_ar') is-invalid @enderror" 
                                   value="{{ old('name_ar') }}" 
                                   placeholder="سيتم عرض هذا الاسم عند اختيار اللغة العربية">
                            @error('name_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">اختياري - إذا لم يتم إدخاله سيتم عرض الاسم الإنجليزي</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="sku" class="form-label fw-bold">رمز المنتج (SKU) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" id="sku" name="sku" 
                                       class="form-control form-control-lg @error('sku') is-invalid @enderror" 
                                       value="{{ old('sku') }}" required>
                                <button type="button" class="btn btn-outline-primary" onclick="generateSKU()">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">سيتم توليد رمز تلقائي إذا ترك فارغاً</div>
                        </div>
                        
                        <div class="col-md-6">
                            <!-- Empty column for layout -->
                        </div>
                        
                        <div class="col-12">
                            <label for="description" class="form-label fw-bold">وصف المنتج (إنجليزي)</label>
                            <textarea id="description" name="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="4" placeholder="اكتب وصفاً مفصلاً للمنتج بالإنجليزية...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label for="description_ar" class="form-label fw-bold">وصف المنتج (عربي)</label>
                            <textarea id="description_ar" name="description_ar" 
                                      class="form-control @error('description_ar') is-invalid @enderror" 
                                      rows="4" placeholder="اكتب وصفاً مفصلاً للمنتج بالعربية...">{{ old('description_ar') }}</textarea>
                            @error('description_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">اختياري - إذا لم يتم إدخاله سيتم عرض الوصف الإنجليزي</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pricing Information Card -->
            <div class="card admin-card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">معلومات التسعير</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="price" class="form-label fw-bold">السعر الأساسي <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">ر.س</span>
                                <input type="number" id="price" name="price" 
                                       class="form-control @error('price') is-invalid @enderror" 
                                       value="{{ old('price') }}" step="0.01" min="0" required>
                            </div>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="sale_price" class="form-label fw-bold">سعر التخفيض</label>
                            <div class="input-group">
                                <span class="input-group-text">ر.س</span>
                                <input type="number" id="sale_price" name="sale_price" 
                                       class="form-control @error('sale_price') is-invalid @enderror" 
                                       value="{{ old('sale_price') }}" step="0.01" min="0">
                            </div>
                            @error('sale_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="cost_price" class="form-label fw-bold">سعر التكلفة</label>
                            <div class="input-group">
                                <span class="input-group-text">ر.س</span>
                                <input type="number" id="cost_price" name="cost_price" 
                                       class="form-control @error('cost_price') is-invalid @enderror" 
                                       value="{{ old('cost_price') }}" step="0.01" min="0">
                            </div>
                            @error('cost_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Inventory Information Card -->
            <div class="card admin-card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">معلومات المخزون</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="stock_quantity" class="form-label fw-bold">الكمية المتوفرة <span class="text-danger">*</span></label>
                            <input type="number" id="stock_quantity" name="stock_quantity" 
                                   class="form-control @error('stock_quantity') is-invalid @enderror" 
                                   value="{{ old('stock_quantity', 0) }}" min="0" required>
                            @error('stock_quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="min_stock_level" class="form-label fw-bold">الحد الأدنى للمخزون</label>
                            <input type="number" id="min_stock_level" name="min_stock_level" 
                                   class="form-control @error('min_stock_level') is-invalid @enderror" 
                                   value="{{ old('min_stock_level', 5) }}" min="0">
                            @error('min_stock_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">سيتم إرسال تنبيه عند وصول المخزون لهذا المستوى</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Category and Brand Card -->
            <div class="card admin-card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">التصنيف والعلامة التجارية</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="brand_id" class="form-label fw-bold">العلامة التجارية <span class="text-danger">*</span></label>
                            <select id="brand_id" name="brand_id" 
                                    class="form-select @error('brand_id') is-invalid @enderror" required>
                                <option value="">اختر العلامة التجارية</option>
                                @if(isset($brands))
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('brand_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-bold">الفئة <span class="text-danger">*</span></label>
                            <select id="category_id" name="category_id" 
                                    class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">اختر الفئة</option>
                                @if(isset($categories))
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Images Upload Card -->
            <div class="card admin-card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">صور المنتج</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="image" class="form-label fw-bold">الصورة الرئيسية</label>
                            <input type="file" id="image" name="image" 
                                   class="form-control @error('image') is-invalid @enderror" 
                                   accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">الحد الأقصى: 2MB، الأنواع المدعومة: JPG, PNG, GIF</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="gallery" class="form-label fw-bold">معرض الصور</label>
                            <input type="file" id="gallery" name="gallery[]" 
                                   class="form-control @error('gallery') is-invalid @enderror" 
                                   accept="image/*" multiple>
                            @error('gallery')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">يمكن اختيار عدة صور للمعرض</div>
                        </div>
                    </div>
                    
                    <!-- Image Preview Area -->
                    <div id="imagePreview" class="mt-3">
                        <div class="row g-2" id="previewContainer"></div>
                    </div>
                </div>
            </div>
            
            <!-- Product Settings Card -->
            <div class="card admin-card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">إعدادات المنتج</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="is_active" name="is_active" value="1" 
                                       class="form-check-input" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label for="is_active" class="form-check-label fw-bold">منتج نشط</label>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="is_featured" name="is_featured" value="1" 
                                       class="form-check-input" {{ old('is_featured') ? 'checked' : '' }}>
                                <label for="is_featured" class="form-check-label fw-bold">منتج مميز</label>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="is_bestseller" name="is_bestseller" value="1" 
                                       class="form-check-input" {{ old('is_bestseller') ? 'checked' : '' }}>
                                <label for="is_bestseller" class="form-check-label fw-bold">الأكثر مبيعاً</label>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="is_new_arrival" name="is_new_arrival" value="1" 
                                       class="form-check-input" {{ old('is_new_arrival') ? 'checked' : '' }}>
                                <label for="is_new_arrival" class="form-check-label fw-bold">وصل حديثاً</label>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="show_in_homepage" name="show_in_homepage" value="1" 
                                       class="form-check-input" {{ old('show_in_homepage', true) ? 'checked' : '' }}>
                                <label for="show_in_homepage" class="form-check-label fw-bold">عرض في الرئيسية</label>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="show_in_search" name="show_in_search" value="1" 
                                       class="form-check-input" {{ old('show_in_search', true) ? 'checked' : '' }}>
                                <label for="show_in_search" class="form-check-label fw-bold">عرض في البحث</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Submit Buttons -->
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-lg">
                    إلغاء
                </a>
                <button type="submit" class="btn btn-success btn-lg">
                    حفظ المنتج
                </button>
            </div>
        </form>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Product Preview Card -->
        <div class="card admin-card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">معاينة المنتج</h5>
            </div>
            <div class="card-body">
                <div id="productPreview">
                    <div class="text-center text-muted">
                        <i class="fas fa-image fa-3x mb-3"></i>
                        <p>ستظهر معاينة المنتج هنا</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions Card -->
        <div class="card admin-card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">إجراءات سريعة</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="generateSKU()">
                        توليد SKU تلقائي
                    </button>
                    <button type="button" class="btn btn-outline-warning" onclick="clearForm()">
                        مسح النموذج
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="duplicateProduct()">
                        نسخ من منتج آخر
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Form Progress Card -->
        <div class="card admin-card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">تقدم النموذج</h5>
            </div>
            <div class="card-body">
                <div class="progress mb-2" style="height: 20px;">
                    <div id="formProgress" class="progress-bar" role="progressbar" style="width: 0%"></div>
                </div>
                <small class="text-muted">اكمل جميع الحقول المطلوبة لحفظ المنتج</small>
            </div>
        </div>
    </div>
</div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="sku" class="admin-form-label">SKU *</label>
                            <div class="input-group">
                                <input type="text" id="sku" name="sku" class="admin-form-control @error('sku') is-invalid @enderror" 
                                       value="{{ old('sku') }}" required>
                                <button type="button" class="admin-btn admin-btn-outline" onclick="generateSKU()">
                                    <i class="fas fa-sync"></i>
                                </button>
                            </div>
                            @error('sku')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <div class="admin-form-group">
                            <label for="description" class="admin-form-label">وصف المنتج</label>
                            <textarea id="description" name="description" class="admin-form-control @error('description') is-invalid @enderror" 
                                      rows="4">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Pricing -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-dollar-sign me-2"></i>التسعير</h4>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="admin-form-group">
                            <label for="price" class="admin-form-label">السعر الأساسي *</label>
                            <input type="number" id="price" name="price" class="admin-form-control @error('price') is-invalid @enderror" 
                                   value="{{ old('price') }}" step="0.01" min="0" required>
                            @error('price')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="admin-form-group">
                            <label for="sale_price" class="admin-form-label">سعر التخفيض</label>
                            <input type="number" id="sale_price" name="sale_price" class="admin-form-control @error('sale_price') is-invalid @enderror" 
                                   value="{{ old('sale_price') }}" step="0.01" min="0">
                            @error('sale_price')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="admin-form-group">
                            <label for="cost_price" class="admin-form-label">سعر التكلفة</label>
                            <input type="number" id="cost_price" name="cost_price" class="admin-form-control @error('cost_price') is-invalid @enderror" 
                                   value="{{ old('cost_price') }}" step="0.01" min="0">
                            @error('cost_price')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Inventory -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-warehouse me-2"></i>المخزون</h4>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="stock_quantity" class="admin-form-label">الكمية المتوفرة *</label>
                            <input type="number" id="stock_quantity" name="stock_quantity" class="admin-form-control @error('stock_quantity') is-invalid @enderror" 
                                   value="{{ old('stock_quantity', 0) }}" min="0" required>
                            @error('stock_quantity')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="min_stock_level" class="admin-form-label">الحد الأدنى للمخزون</label>
                            <input type="number" id="min_stock_level" name="min_stock_level" class="admin-form-control @error('min_stock_level') is-invalid @enderror" 
                                   value="{{ old('min_stock_level', 5) }}" min="0">
                            @error('min_stock_level')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Categories and Brand -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-tags me-2"></i>التصنيف والعلامة التجارية</h4>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="brand_id" class="admin-form-label">العلامة التجارية</label>
                            <select id="brand_id" name="brand_id" class="admin-form-control @error('brand_id') is-invalid @enderror">
                                <option value="">اختر العلامة التجارية</option>
                                @if(isset($brands))
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('brand_id')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="category_id" class="admin-form-label">الفئة</label>
                            <select id="category_id" name="category_id" class="admin-form-control @error('category_id') is-invalid @enderror">
                                <option value="">اختر الفئة</option>
                                @if(isset($categories))
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('category_id')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Images -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-images me-2"></i>الصور</h4>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="image" class="admin-form-label">الصورة الرئيسية</label>
                            <input type="file" id="image" name="image" class="admin-form-control @error('image') is-invalid @enderror" 
                                   accept="image/*">
                            @error('image')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                            <div class="admin-form-text">الحد الأقصى: 2MB، الأنواع المدعومة: JPG, PNG, GIF</div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="gallery" class="admin-form-label">معرض الصور</label>
                            <input type="file" id="gallery" name="gallery[]" class="admin-form-control @error('gallery') is-invalid @enderror" 
                                   accept="image/*" multiple>
                            @error('gallery')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                            <div class="admin-form-text">يمكن اختيار عدة صور</div>
                        </div>
                    </div>
                </div>
                
                <!-- Status and Settings -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-cog me-2"></i>الإعدادات</h4>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-check">
                            <input type="checkbox" id="is_active" name="is_active" value="1" 
                                   class="admin-form-check-input" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label for="is_active" class="admin-form-check-label">منتج نشط</label>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-check">
                            <input type="checkbox" id="is_featured" name="is_featured" value="1" 
                                   class="admin-form-check-input" {{ old('is_featured') ? 'checked' : '' }}>
                            <label for="is_featured" class="admin-form-check-label">منتج مميز</label>
                        </div>
                    </div>
                </div>
                
                <!-- Submit Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.products.index') }}" class="admin-btn admin-btn-outline">
                        <i class="fas fa-arrow-right me-2"></i>إلغاء
                    </a>
                    <button type="submit" class="admin-btn admin-btn-primary">
                        <i class="fas fa-save me-2"></i>حفظ المنتج
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Preview Card -->
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <h5><i class="fas fa-eye me-2"></i>معاينة المنتج</h5>
            </div>
            <div class="admin-card-body">
                <div id="productPreview">
                    <div class="text-center text-muted">
                        <i class="fas fa-image fa-3x mb-3"></i>
                        <p>ستظهر معاينة المنتج هنا</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-bolt me-2"></i>إجراءات سريعة</h5>
            </div>
            <div class="admin-card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="admin-btn admin-btn-outline" onclick="generateSKU()">
                        <i class="fas fa-sync me-2"></i>توليد SKU تلقائي
                    </button>
                    <button type="button" class="admin-btn admin-btn-outline" onclick="clearForm()">
                        <i class="fas fa-eraser me-2"></i>مسح النموذج
                    </button>
                    <button type="button" class="admin-btn admin-btn-outline" onclick="duplicateProduct()">
                        <i class="fas fa-copy me-2"></i>نسخ من منتج آخر
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Generate SKU function
    window.generateSKU = function() {
        const name = document.getElementById('name').value;
        const brand = document.getElementById('brand_id').value;
        
        if (name) {
            const sku = name.replace(/\s+/g, '').substring(0, 3).toUpperCase() + 
                       Date.now().toString().substring(8) + 
                       Math.random().toString(36).substring(2, 5).toUpperCase();
            document.getElementById('sku').value = sku;
            updateFormProgress();
            updatePreview();
        } else {
            showToast('warning', 'يرجى إدخال اسم المنتج أولاً');
        }
    };
    
    // Clear form function
    window.clearForm = function() {
        if (confirm('هل أنت متأكد من مسح جميع البيانات؟')) {
            document.getElementById('productForm').reset();
            updatePreview();
            updateFormProgress();
            showToast('info', 'تم مسح النموذج');
        }
    };
    
    // Duplicate product function
    window.duplicateProduct = function() {
        showToast('info', 'ميزة نسخ المنتج قيد التطوير');
    };
    
    // Update product preview
    function updatePreview() {
        const preview = document.getElementById('productPreview');
        const name = document.getElementById('name').value;
        const price = document.getElementById('price').value;
        const salePrice = document.getElementById('sale_price').value;
        const image = document.getElementById('image').files[0];
        const brand = document.getElementById('brand_id');
        const category = document.getElementById('category_id');
        
        let previewHTML = '<div class="text-center">';
        
        // Image preview
        if (image) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewHTML += `<img src="${e.target.result}" class="img-fluid rounded mb-3 shadow-sm" style="max-height: 200px; width: 100%; object-fit: cover;">`;
                previewHTML += '</div>';
                preview.innerHTML = previewHTML;
            };
            reader.readAsDataURL(image);
        } else {
            previewHTML += '<div class="bg-light rounded mb-3 d-flex align-items-center justify-content-center shadow-sm" style="height: 200px;">';
            previewHTML += '<i class="fas fa-image fa-3x text-muted"></i>';
            previewHTML += '</div>';
        }
        
        // Product name
        if (name) {
            previewHTML += `<h5 class="fw-bold text-dark mb-2">${name}</h5>`;
        }
        
        // Brand and category
        if (brand.value) {
            const brandName = brand.options[brand.selectedIndex].text;
            previewHTML += `<p class="text-muted small mb-1"><i class="fas fa-tag me-1"></i>${brandName}</p>`;
        }
        
        if (category.value) {
            const categoryName = category.options[category.selectedIndex].text;
            previewHTML += `<p class="text-muted small mb-2"><i class="fas fa-folder me-1"></i>${categoryName}</p>`;
        }
        
        // Price
        if (price) {
            if (salePrice && parseFloat(salePrice) < parseFloat(price)) {
                previewHTML += `<div class="mb-2">`;
                previewHTML += `<span class="text-success fw-bold fs-5">${salePrice} ر.س</span>`;
                previewHTML += `<small class="text-muted text-decoration-line-through ms-2">${price} ر.س</small>`;
                previewHTML += `</div>`;
            } else {
                previewHTML += `<p class="text-success fw-bold fs-5 mb-2">${price} ر.س</p>`;
            }
        }
        
        // SKU
        const sku = document.getElementById('sku').value;
        if (sku) {
            previewHTML += `<small class="text-muted"><code>${sku}</code></small>`;
        }
        
        previewHTML += '</div>';
        preview.innerHTML = previewHTML;
    }
    
    // Update form progress
    function updateFormProgress() {
        const requiredFields = ['name', 'sku', 'price', 'stock_quantity', 'brand_id', 'category_id'];
        let completedFields = 0;
        
        requiredFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field && field.value.trim() !== '') {
                completedFields++;
            }
        });
        
        const progress = (completedFields / requiredFields.length) * 100;
        const progressBar = document.getElementById('formProgress');
        progressBar.style.width = progress + '%';
        progressBar.textContent = Math.round(progress) + '%';
        
        // Change color based on progress
        progressBar.className = 'progress-bar';
        if (progress < 50) {
            progressBar.classList.add('bg-danger');
        } else if (progress < 100) {
            progressBar.classList.add('bg-warning');
        } else {
            progressBar.classList.add('bg-success');
        }
    }
    
    // Image preview for gallery
    function handleImagePreview() {
        const galleryInput = document.getElementById('gallery');
        const previewContainer = document.getElementById('previewContainer');
        
        if (galleryInput.files.length > 0) {
            previewContainer.innerHTML = '';
            
            Array.from(galleryInput.files).forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const imageHtml = `
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="card">
                                    <img src="${e.target.result}" class="card-img-top" style="height: 100px; object-fit: cover;">
                                    <div class="card-body p-2">
                                        <small class="text-muted">${file.name}</small>
                                    </div>
                                </div>
                            </div>
                        `;
                        previewContainer.insertAdjacentHTML('beforeend', imageHtml);
                    };
                    reader.readAsDataURL(file);
                }
            });
        } else {
            previewContainer.innerHTML = '<div class="col-12 text-center text-muted"><small>لا توجد صور مختارة</small></div>';
        }
    }
    
    // Event listeners
    const inputs = ['name', 'price', 'sale_price', 'sku', 'stock_quantity', 'brand_id', 'category_id'];
    inputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('input', function() {
                updatePreview();
                updateFormProgress();
            });
            input.addEventListener('change', function() {
                updatePreview();
                updateFormProgress();
            });
        }
    });
    
    // Image inputs
    const imageInput = document.getElementById('image');
    const galleryInput = document.getElementById('gallery');
    
    if (imageInput) {
        imageInput.addEventListener('change', function() {
            updatePreview();
            updateFormProgress();
        });
    }
    
    if (galleryInput) {
        galleryInput.addEventListener('change', handleImagePreview);
    }
    
    // Form validation
    const form = document.getElementById('productForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let hasErrors = false;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    hasErrors = true;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (hasErrors) {
                e.preventDefault();
                showToast('error', 'يرجى ملء جميع الحقول المطلوبة');
                // Scroll to first error
                const firstError = form.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    }
    
    // Toast notification function
    function showToast(type, message) {
        const toastContainer = document.getElementById('toast-container') || createToastContainer();
        const toastId = 'toast-' + Date.now();
        
        const toastHtml = `
            <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : type === 'warning' ? 'warning' : 'info'} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        
        toastContainer.insertAdjacentHTML('beforeend', toastHtml);
        
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
        
        // Remove toast element after it's hidden
        toastElement.addEventListener('hidden.bs.toast', function() {
            this.remove();
        });
    }
    
    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
        return container;
    }
    
    // Initialize
    updatePreview();
    updateFormProgress();
    handleImagePreview();
});
</script>
@endpush