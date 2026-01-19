@extends('layouts.admin')

@section('title', 'تعديل المنتج')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">المنتجات</a></li>
    <li class="breadcrumb-item active">تعديل المنتج</li>
@endsection

@section('content')
<!-- Modern Header Section -->
<div class="admin-header-section mb-4">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center">
                <div>
                    <h1 class="admin-title mb-1">تعديل المنتج</h1>
                    <p class="admin-subtitle text-muted mb-0">{{ $product->name }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="d-flex gap-2 justify-content-lg-end">
                <a href="{{ route('admin.products.index') }}" class="btn btn-admin btn-admin-secondary">
                    العودة للقائمة
                </a>
                <a href="{{ route('products.show', $product) }}" class="btn btn-admin btn-admin-info" target="_blank">
                    عرض المنتج
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Product Edit Form -->
<div class="row">
    <div class="col-lg-8">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf
            @method('PUT')
            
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
                                   value="{{ old('name', $product->getAttributes()['name'] ?? '') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="name_ar" class="form-label fw-bold">اسم المنتج (عربي)</label>
                            <input type="text" id="name_ar" name="name_ar" 
                                   class="form-control form-control-lg @error('name_ar') is-invalid @enderror" 
                                   value="{{ old('name_ar', $product->getAttributes()['name_ar'] ?? '') }}" 
                                   placeholder="سيتم عرض هذا الاسم عند اختيار اللغة العربية">
                            @error('name_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">اختياري - إذا لم يتم إدخاله سيتم عرض الاسم الإنجليزي</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">رمز المنتج (SKU) <span class="text-danger">*</span></label>
                            <div class="card border-primary">
                                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                    <div id="sku-display" class="fw-bold text-primary fs-5">
                                        <span class="text-success">{{ $product->sku }}</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div id="sku-loading" class="spinner-border spinner-border-sm text-primary me-2" style="display: none;" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm" id="regenerate-sku" 
                                                title="إعادة توليد رمز المنتج">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" required>
                            <div class="form-text text-muted">يمكنك إعادة توليد رمز المنتج بالضغط على زر التحديث</div>
                            @error('sku')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <!-- Empty column for layout -->
                        </div>
                        
                        <div class="col-12">
                            <label for="description" class="form-label fw-bold">وصف المنتج (إنجليزي)</label>
                            <textarea id="description" name="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="4" placeholder="اكتب وصفاً مفصلاً للمنتج بالإنجليزية...">{{ old('description', $product->getAttributes()['description'] ?? '') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label for="description_ar" class="form-label fw-bold">وصف المنتج (عربي)</label>
                            <textarea id="description_ar" name="description_ar" 
                                      class="form-control @error('description_ar') is-invalid @enderror" 
                                      rows="4" placeholder="اكتب وصفاً مفصلاً للمنتج بالعربية...">{{ old('description_ar', $product->getAttributes()['description_ar'] ?? '') }}</textarea>
                            @error('description_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">اختياري - إذا لم يتم إدخاله سيتم عرض الوصف الإنجليزي</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Brand and Category Card -->
            <div class="card admin-card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">التصنيف والعلامة التجارية</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="brand_id" class="form-label fw-bold">العلامة التجارية <span class="text-danger">*</span></label>
                            <select id="brand_id" name="brand_id" 
                                    class="form-select @error('brand_id') is-invalid @enderror" required>
                                <option value="">اختر العلامة التجارية</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" 
                                        {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="model_id" class="form-label fw-bold">الموديل</label>
                            <select id="model_id" name="model_id" 
                                    class="form-select @error('model_id') is-invalid @enderror">
                                <option value="">اختر الموديل</option>
                                @if($product->model)
                                    <option value="{{ $product->model->id }}" selected>{{ $product->model->name }}</option>
                                @endif
                            </select>
                            @error('model_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="generation_id" class="form-label fw-bold">الجيل</label>
                            <select id="generation_id" name="generation_id" 
                                    class="form-select @error('generation_id') is-invalid @enderror">
                                <option value="">اختر الجيل</option>
                                @if($product->generation)
                                    <option value="{{ $product->generation->id }}" selected>{{ $product->generation->generation_display }}</option>
                                @endif
                            </select>
                            @error('generation_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-bold">الفئة <span class="text-danger">*</span></label>
                            <select id="category_id" name="category_id" 
                                    class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">اختر الفئة</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                                       value="{{ old('price', $product->price) }}" 
                                       step="0.01" min="0" required>
                            </div>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="stock_quantity" class="form-label fw-bold">الكمية المتوفرة <span class="text-danger">*</span></label>
                            <input type="number" id="stock_quantity" name="stock_quantity" 
                                   class="form-control @error('stock_quantity') is-invalid @enderror" 
                                   value="{{ old('stock_quantity', $product->stock_quantity) }}" 
                                   min="0" required>
                            @error('stock_quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="display_order" class="form-label fw-bold">ترتيب العرض</label>
                            <input type="number" id="display_order" name="display_order" 
                                   class="form-control @error('display_order') is-invalid @enderror" 
                                   value="{{ old('display_order', $product->display_order ?? 0) }}" 
                                   min="0">
                            <div class="form-text">الرقم الأقل يظهر أولاً</div>
                            @error('display_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Images Management Card -->
            <div class="card admin-card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">إدارة الصور</h5>
                </div>
                <div class="card-body">
                    <!-- Existing Images -->
                    @if($product->images->count() > 0)
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">الصور الحالية</h6>
                            <div class="row g-3">
                                @foreach($product->images as $image)
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="card">
                                            <img src="{{ asset('storage/' . $image->image_path) }}" 
                                                 class="card-img-top" style="height: 150px; object-fit: cover;">
                                            <div class="card-body p-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="remove_images[]" value="{{ $image->id }}" 
                                                           id="remove_image_{{ $image->id }}">
                                                    <label class="form-check-label text-danger" for="remove_image_{{ $image->id }}">
                                                        <small>حذف هذه الصورة</small>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Add New Images -->
                    <div class="mb-3">
                        <label for="images" class="form-label fw-bold">إضافة صور جديدة</label>
                        <input type="file" id="images" name="images[]" 
                               class="form-control @error('images.*') is-invalid @enderror" 
                               multiple accept="image/*">
                        <div class="form-text">يمكنك اختيار عدة صور. الحد الأقصى لحجم الصورة: 2MB</div>
                        @error('images.*')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <!-- New Image Preview -->
                        <div id="image-preview" class="mt-3 row"></div>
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
                                       class="form-check-input" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                <label for="is_active" class="form-check-label fw-bold">منتج مفعل</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="show_in_homepage" name="show_in_homepage" value="1" 
                                       class="form-check-input" {{ old('show_in_homepage', $product->show_in_homepage ?? true) ? 'checked' : '' }}>
                                <label for="show_in_homepage" class="form-check-label fw-bold">عرض في الصفحة الرئيسية</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="show_in_category" name="show_in_category" value="1" 
                                       class="form-check-input" {{ old('show_in_category', $product->show_in_category ?? true) ? 'checked' : '' }}>
                                <label for="show_in_category" class="form-check-label fw-bold">عرض في صفحات الأقسام</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="show_in_search" name="show_in_search" value="1" 
                                       class="form-check-input" {{ old('show_in_search', $product->show_in_search ?? true) ? 'checked' : '' }}>
                                <label for="show_in_search" class="form-check-label fw-bold">عرض في نتائج البحث</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="is_featured" name="is_featured" value="1" 
                                       class="form-check-input" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                                <label for="is_featured" class="form-check-label fw-bold">منتج مميز</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="is_bestseller" name="is_bestseller" value="1" 
                                       class="form-check-input" {{ old('is_bestseller', $product->is_bestseller ?? false) ? 'checked' : '' }}>
                                <label for="is_bestseller" class="form-check-label fw-bold">الأكثر مبيعاً</label>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" id="is_new_arrival" name="is_new_arrival" value="1" 
                                       class="form-check-input" {{ old('is_new_arrival', $product->is_new_arrival ?? false) ? 'checked' : '' }}>
                                <label for="is_new_arrival" class="form-check-label fw-bold">وصل حديثاً</label>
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
                <button type="submit" class="btn btn-warning btn-lg">
                    حفظ التغييرات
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
                    <div class="text-center">
                        @if($product->images && $product->images->count() > 0)
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                 class="img-fluid rounded mb-3 shadow-sm" style="max-height: 200px; width: 100%; object-fit: cover;">
                        @else
                            <div class="bg-light rounded mb-3 d-flex align-items-center justify-content-center shadow-sm" style="height: 200px;">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                        <h5 class="fw-bold text-dark mb-2">{{ $product->name }}</h5>
                        @if($product->brand)
                            <p class="text-muted small mb-1"><i class="fas fa-tag me-1"></i>{{ $product->brand->name }}</p>
                        @endif
                        @if($product->category)
                            <p class="text-muted small mb-2"><i class="fas fa-folder me-1"></i>{{ $product->category->name }}</p>
                        @endif
                        <p class="text-success fw-bold fs-5 mb-2">{{ number_format($product->price, 2) }} ر.س</p>
                        <small class="text-muted"><code>{{ $product->sku }}</code></small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Stats Card -->
        <div class="card admin-card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">إحصائيات المنتج</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 text-center">
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <i class="fas fa-box text-primary fa-2x mb-2"></i>
                            <div class="fw-bold">{{ $product->stock_quantity }}</div>
                            <small class="text-muted">الكمية المتوفرة</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <i class="fas fa-calendar text-success fa-2x mb-2"></i>
                            <div class="fw-bold">{{ $product->created_at->format('Y-m-d') }}</div>
                            <small class="text-muted">تاريخ الإضافة</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions Card -->
        <div class="card admin-card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">إجراءات سريعة</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="duplicateProduct()">
                        نسخ المنتج
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="viewProduct()">
                        عرض في المتجر
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="deleteProduct()">
                        حذف المنتج
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Load models when brand is selected
    $('#brand_id').change(function() {
        const brandId = $(this).val();
        const modelSelect = $('#model_id');
        const generationSelect = $('#generation_id');
        
        // Reset dependent fields
        modelSelect.html('<option value="">اختر الموديل</option>');
        generationSelect.html('<option value="">اختر الجيل</option>');
        
        if (brandId) {
            $.ajax({
                url: `/api/brands/${brandId}/models`,
                method: 'GET',
                dataType: 'json',
                success: function(models) {
                    console.log('Models loaded:', models);
                    models.forEach(function(model) {
                        const selected = model.id == {{ $product->model_id ?? 'null' }} ? 'selected' : '';
                        modelSelect.append(`<option value="${model.id}" ${selected}>${model.name}</option>`);
                    });
                    
                    // If there's a selected model, load its generations
                    if ({{ $product->model_id ?? 'null' }}) {
                        modelSelect.trigger('change');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading models:', error);
                    showToast('error', 'حدث خطأ في تحميل موديلات السيارة');
                }
            });
        }
        
        // Generate SKU when brand changes
        generateSkuIfReady();
    });
    
    // Load generations when model is selected
    $('#model_id').change(function() {
        const modelId = $(this).val();
        const generationSelect = $('#generation_id');
        
        // Reset dependent fields
        generationSelect.html('<option value="">اختر الجيل</option>');
        
        if (modelId) {
            // Load generations
            $.ajax({
                url: `/api/models/${modelId}/generations`,
                method: 'GET',
                dataType: 'json',
                success: function(generations) {
                    console.log('Generations loaded:', generations);
                    generations.forEach(function(generation) {
                        const selected = generation.id == {{ $product->generation_id ?? 'null' }} ? 'selected' : '';
                        generationSelect.append(`<option value="${generation.id}" ${selected}>${generation.generation_display}</option>`);
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error loading generations:', error);
                }
            });
        }
        
        // Generate SKU when model changes
        generateSkuIfReady();
    });
    
    // Generate SKU when product name changes (with immediate response)
    $('#name').on('input keyup paste', function() {
        clearTimeout(window.skuTimeout);
        window.skuTimeout = setTimeout(function() { generateSkuIfReady(false); }, 300);
    });
    
    // Generate SKU when generation changes
    $('#generation_id').change(function() {
        generateSkuIfReady(false);
    });
    
    // Regenerate SKU button click
    $('#regenerate-sku').click(function() {
        if (confirm('هل تريد إعادة توليد رمز المنتج؟ سيتم استبدال الرمز الحالي.')) {
            generateSkuIfReady(true);
        }
    });
    
    // Function to generate SKU when required data is available
    function generateSkuIfReady(forceGenerate = false) {
        const brandId = $('#brand_id').val();
        const modelId = $('#model_id').val();
        const generationId = $('#generation_id').val();
        const productName = $('#name').val();
        const skuField = $('#sku');
        const skuDisplay = $('#sku-display');
        const skuLoading = $('#sku-loading');
        
        // Generate SKU if brand is selected and (has product name or forced)
        if (brandId && brandId.trim() !== '' && (forceGenerate || (productName && productName.trim().length > 2))) {
            // Show loading spinner
            $('#sku-loading').show();
            if (forceGenerate) {
                skuDisplay.html('<span class="text-muted">جاري إعادة توليد الرمز...</span>');
            }
            
            console.log('Generating SKU with:', {
                brand_id: brandId,
                model_id: modelId,
                generation_id: generationId,
                part_name: productName || 'Part'
            });
            
            $.ajax({
                url: '{{ route("admin.products.generate-sku") }}',
                method: 'POST',
                data: {
                    brand_id: brandId,
                    model_id: modelId,
                    generation_id: generationId,
                    part_name: productName || 'Part',
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(response) {
                    // Hide loading spinner
                    $('#sku-loading').hide();
                    
                    if (response.sku) {
                        // Update both hidden field and display
                        skuField.val(response.sku);
                        skuDisplay.html(`<span class="text-success">${response.sku}</span>`);
                        console.log('SKU generated successfully:', response.sku);
                        
                        // إزالة رسالة الخطأ إذا كانت موجودة
                        $('.invalid-feedback').hide();
                        
                        // Show success message for forced generation
                        if (forceGenerate) {
                            showToast('success', `تم توليد رمز منتج جديد: ${response.sku}`);
                        }
                    }
                },
                error: function(xhr, status, error) {
                    // Hide loading spinner
                    $('#sku-loading').hide();
                    
                    console.error('Error generating SKU:', error);
                    
                    // Show error in display
                    if (xhr.status === 400) {
                        skuDisplay.html('<span class="text-warning">يرجى إكمال البيانات المطلوبة</span>');
                    } else {
                        skuDisplay.html('<span class="text-danger">حدث خطأ في توليد الرمز</span>');
                    }
                    
                    if (forceGenerate && xhr.status !== 400) {
                        showToast('error', 'حدث خطأ في توليد رمز المنتج');
                    }
                }
            });
        } else {
            // Don't clear existing SKU unless forced
            if (forceGenerate) {
                skuDisplay.html('<span class="text-warning">يرجى إكمال البيانات المطلوبة</span>');
            }
            console.log('SKU generation skipped - insufficient data or not forced');
        }
    }
    
    // Load models on page load if brand is selected
    if ($('#brand_id').val()) {
        $('#brand_id').trigger('change');
    }
    
    // New image preview
    $('#images').change(function() {
        const files = this.files;
        const preview = $('#image-preview');
        preview.empty();
        
        if (files.length > 0) {
            Array.from(files).forEach(function(file, index) {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const imageHtml = `
                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <img src="${e.target.result}" class="card-img-top" style="height: 150px; object-fit: cover;">
                                    <div class="card-body p-2">
                                        <small class="text-muted">${file.name}</small>
                                        <div class="badge bg-success">جديد</div>
                                    </div>
                                </div>
                            </div>
                        `;
                        preview.append(imageHtml);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
    
    // Quick actions functions
    window.duplicateProduct = function() {
        showToast('info', 'ميزة نسخ المنتج قيد التطوير');
    };
    
    window.viewProduct = function() {
        window.open('{{ route("products.show", $product) }}', '_blank');
    };
    
    window.deleteProduct = function() {
        if (confirm('هل أنت متأكد من حذف هذا المنتج؟ لا يمكن التراجع عن هذا الإجراء.')) {
            // إرسال طلب حذف المنتج
            fetch('{{ route("admin.products.destroy", $product) }}', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('success', data.message);
                    // Redirect to products list
                    setTimeout(() => {
                        window.location.href = '{{ route("admin.products.index") }}';
                    }, 2000);
                } else {
                    showToast('error', data.message || 'حدث خطأ في حذف المنتج');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('error', 'حدث خطأ في حذف المنتج');
            });
        }
    };
    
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
});
</script>
@endpush