@extends('layouts.admin')

@section('title', 'إدارة عرض المنتجات')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">المنتجات</a></li>
    <li class="breadcrumb-item active">إدارة العرض</li>
@endsection

@section('content')
<!-- Modern Header Section -->
<div class="admin-header-section mb-4">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center">
                <div>
                    <h1 class="admin-title mb-1">إدارة عرض المنتجات</h1>
                    <p class="admin-subtitle text-muted mb-0">تحكم في ظهور المنتجات في الأقسام المختلفة</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="d-flex gap-2 justify-content-lg-end">
                <button type="button" class="btn btn-admin btn-admin-success" id="bulk-actions-btn" disabled>
                    إجراءات متعددة
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-admin btn-admin-secondary">
                    إدارة المنتجات
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Advanced Search & Filter Section -->
<div class="card admin-card mb-4">
    <div class="card-header bg-light">
        <div class="d-flex align-items-center">
            <h5 class="mb-0">البحث والفلترة المتقدمة</h5>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.products.display') }}" id="searchForm">
            <div class="row g-3">
                <!-- Search Input -->
                <div class="col-lg-4 col-md-6">
                    <label class="form-label fw-bold">البحث</label>
                    <div class="input-group">
                        <span class="input-group-text bg-primary text-white">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control form-control-lg" 
                               placeholder="اسم المنتج أو SKU..." 
                               value="{{ request('search') }}">
                    </div>
                </div>
                
                <!-- Brand Filter -->
                <div class="col-lg-2 col-md-6">
                    <label class="form-label fw-bold">العلامة التجارية</label>
                    <select name="brand_id" class="form-select form-select-lg">
                        <option value="">جميع العلامات</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Category Filter -->
                <div class="col-lg-2 col-md-6">
                    <label class="form-label fw-bold">التصنيف</label>
                    <select name="category_id" class="form-select form-select-lg">
                        <option value="">جميع التصنيفات</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Display Type Filter -->
                <div class="col-lg-2 col-md-6">
                    <label class="form-label fw-bold">نوع العرض</label>
                    <select name="display_type" class="form-select form-select-lg">
                        <option value="">جميع الأنواع</option>
                        <option value="featured" {{ request('display_type') == 'featured' ? 'selected' : '' }}>منتجات مميزة</option>
                        <option value="bestseller" {{ request('display_type') == 'bestseller' ? 'selected' : '' }}>الأكثر مبيعاً</option>
                        <option value="new_arrival" {{ request('display_type') == 'new_arrival' ? 'selected' : '' }}>وصل حديثاً</option>
                        <option value="homepage" {{ request('display_type') == 'homepage' ? 'selected' : '' }}>الصفحة الرئيسية</option>
                        <option value="category" {{ request('display_type') == 'category' ? 'selected' : '' }}>صفحات الأقسام</option>
                        <option value="search" {{ request('display_type') == 'search' ? 'selected' : '' }}>نتائج البحث</option>
                    </select>
                </div>
                
                <!-- Action Buttons -->
                <div class="col-lg-2 col-md-6">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fas fa-search me-2"></i>بحث
                        </button>
                        <a href="{{ route('admin.products.display') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>مسح
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Products Display Management Table -->
<div class="card admin-card">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">إدارة عرض المنتجات</h5>
                <small class="text-muted">إجمالي المنتجات: {{ $products->total() ?? 0 }}</small>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-primary" onclick="toggleView('grid')">
                    شبكة
                </button>
                <button class="btn btn-sm btn-outline-primary active" onclick="toggleView('table')">
                    جدول
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Bulk Actions Panel -->
        <div id="bulk-actions-panel" class="alert alert-info m-3" style="display: none;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>تم تحديد <span id="selected-count">0</span> منتج</strong>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-success" onclick="bulkAction('show_homepage')">
                        عرض في الرئيسية
                    </button>
                    <button type="button" class="btn btn-sm btn-warning" onclick="bulkAction('set_featured')">
                        تعيين كمميز
                    </button>
                    <button type="button" class="btn btn-sm btn-info" onclick="bulkAction('set_bestseller')">
                        تعيين كأكثر مبيعاً
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" onclick="bulkAction('set_new_arrival')">
                        تعيين كوصل حديثاً
                    </button>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="clearSelection()">
                        إلغاء التحديد
                    </button>
                </div>
            </div>
        </div>

        <!-- Products Table View -->
        <div id="table-view" class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 50px;">
                            <input type="checkbox" id="select-all" class="form-check-input">
                        </th>
                        <th class="text-center" style="width: 80px;">الصورة</th>
                        <th>اسم المنتج</th>
                        <th class="text-center" style="width: 120px;">SKU</th>
                        <th class="text-center" style="width: 80px;">الرئيسية</th>
                        <th class="text-center" style="width: 80px;">الأقسام</th>
                        <th class="text-center" style="width: 80px;">البحث</th>
                        <th class="text-center" style="width: 80px;">مميز</th>
                        <th class="text-center" style="width: 80px;">أكثر مبيعاً</th>
                        <th class="text-center" style="width: 80px;">وصل حديثاً</th>
                        <th class="text-center" style="width: 100px;">ترتيب العرض</th>
                        <th class="text-center" style="width: 120px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr data-product-id="{{ $product->id }}">
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input product-checkbox" value="{{ $product->id }}">
                            </td>
                            <td class="text-center">
                                @if($product->images->count() > 0)
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                         alt="{{ $product->name }}" class="rounded shadow-sm" 
                                         style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded shadow-sm" 
                                         style="width: 40px; height: 40px;">
                                        <span style="font-size: 1.2em;">🖼️</span>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <strong class="d-block">{{ $product->name }}</strong>
                                    <small class="text-muted">{{ $product->brand->name ?? 'بدون علامة' }} - {{ $product->category->name ?? 'بدون فئة' }}</small>
                                </div>
                            </td>
                            <td class="text-center">
                                <code class="bg-light px-2 py-1 rounded">{{ $product->sku }}</code>
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-flex justify-content-center">
                                    <input class="form-check-input display-toggle" type="checkbox" 
                                           data-product-id="{{ $product->id }}" 
                                           data-field="show_in_homepage"
                                           {{ ($product->show_in_homepage ?? true) ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-flex justify-content-center">
                                    <input class="form-check-input display-toggle" type="checkbox" 
                                           data-product-id="{{ $product->id }}" 
                                           data-field="show_in_category"
                                           {{ ($product->show_in_category ?? true) ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-flex justify-content-center">
                                    <input class="form-check-input display-toggle" type="checkbox" 
                                           data-product-id="{{ $product->id }}" 
                                           data-field="show_in_search"
                                           {{ ($product->show_in_search ?? true) ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-flex justify-content-center">
                                    <input class="form-check-input display-toggle" type="checkbox" 
                                           data-product-id="{{ $product->id }}" 
                                           data-field="is_featured"
                                           {{ ($product->is_featured ?? false) ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-flex justify-content-center">
                                    <input class="form-check-input display-toggle" type="checkbox" 
                                           data-product-id="{{ $product->id }}" 
                                           data-field="is_bestseller"
                                           {{ ($product->is_bestseller ?? false) ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-flex justify-content-center">
                                    <input class="form-check-input display-toggle" type="checkbox" 
                                           data-product-id="{{ $product->id }}" 
                                           data-field="is_new_arrival"
                                           {{ ($product->is_new_arrival ?? false) ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-center">
                                <input type="number" class="form-control form-control-sm display-order-input" 
                                       style="width: 80px;" 
                                       data-product-id="{{ $product->id }}"
                                       value="{{ $product->display_order ?? 0 }}" 
                                       min="0">
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('products.show', $product) }}" 
                                       class="btn btn-sm btn-outline-primary" target="_blank" title="عرض المنتج">
                                        عرض
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" 
                                       class="btn btn-sm btn-outline-warning" title="تعديل المنتج">
                                        تعديل
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center py-5">
                                <div class="empty-state">
                                    <div style="font-size: 4em; margin-bottom: 1rem;">🎯</div>
                                    <h5 class="text-muted mb-3">لا توجد منتجات</h5>
                                    <p class="text-muted mb-4">لا توجد منتجات تطابق معايير البحث</p>
                                    <a href="{{ route('admin.products.display') }}" class="btn btn-primary">
                                        عرض جميع المنتجات
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Products Grid View -->
        <div id="grid-view" class="d-none p-3">
            <div class="row g-3">
                @forelse($products as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card product-card h-100">
                            <div class="position-relative">
                                @if($product->images->count() > 0)
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                         class="card-img-top" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                         style="height: 200px;">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif
                                <div class="position-absolute top-0 start-0 p-2">
                                    <input type="checkbox" class="form-check-input product-checkbox" value="{{ $product->id }}">
                                </div>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">{{ $product->name }}</h6>
                                <p class="card-text text-muted small">{{ $product->brand->name ?? 'بدون علامة' }} - {{ $product->category->name ?? 'بدون فئة' }}</p>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-info">{{ $product->sku }}</span>
                                    <span class="fw-bold text-success">{{ number_format($product->price, 2) }} ر.س</span>
                                </div>
                                <div class="row g-2 text-center">
                                    <div class="col-4">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input display-toggle" type="checkbox" 
                                                   data-product-id="{{ $product->id }}" 
                                                   data-field="show_in_homepage"
                                                   {{ ($product->show_in_homepage ?? true) ? 'checked' : '' }}>
                                            <label class="form-check-label small">الرئيسية</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input display-toggle" type="checkbox" 
                                                   data-product-id="{{ $product->id }}" 
                                                   data-field="is_featured"
                                                   {{ ($product->is_featured ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label small">مميز</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input display-toggle" type="checkbox" 
                                                   data-product-id="{{ $product->id }}" 
                                                   data-field="is_bestseller"
                                                   {{ ($product->is_bestseller ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label small">أكثر مبيعاً</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="btn-group w-100" role="group">
                                    <a href="{{ route('products.show', $product) }}" 
                                       class="btn btn-sm btn-outline-primary" target="_blank">
                                        عرض
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" 
                                       class="btn btn-sm btn-outline-warning">
                                        تعديل
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="empty-state">
                            <div style="font-size: 4em; margin-bottom: 1rem;">🎯</div>
                            <h5 class="text-muted mb-3">لا توجد منتجات</h5>
                            <p class="text-muted mb-4">لا توجد منتجات تطابق معايير البحث</p>
                            <a href="{{ route('admin.products.display') }}" class="btn btn-primary">
                                عرض جميع المنتجات
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="card-footer bg-light">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    عرض {{ $products->firstItem() ?? 0 }} إلى {{ $products->lastItem() ?? 0 }} من {{ $products->total() }} منتج
                </div>
                <div>
                    {{ $products->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Toggle view between table and grid
    window.toggleView = function(viewType) {
        const tableView = document.getElementById('table-view');
        const gridView = document.getElementById('grid-view');
        const buttons = document.querySelectorAll('[onclick^="toggleView"]');
        
        buttons.forEach(btn => btn.classList.remove('active'));
        
        if (viewType === 'table') {
            tableView.classList.remove('d-none');
            gridView.classList.add('d-none');
            document.querySelector('[onclick="toggleView(\'table\')"]').classList.add('active');
        } else {
            tableView.classList.add('d-none');
            gridView.classList.remove('d-none');
            document.querySelector('[onclick="toggleView(\'grid\')"]').classList.add('active');
        }
    };
    
    // Handle display toggle switches
    $('.display-toggle').change(function() {
        const productId = $(this).data('product-id');
        const field = $(this).data('field');
        const isChecked = $(this).is(':checked');
        
        const data = {
            [field]: isChecked ? 1 : 0,
            _token: '{{ csrf_token() }}'
        };
        
        $.ajax({
            url: `/admin/products/${productId}/display`,
            method: 'PUT',
            data: data,
            success: function(response) {
                if (response.success) {
                    showToast('success', response.message);
                }
            },
            error: function(xhr) {
                console.error('Error updating display setting:', xhr);
                showToast('error', 'حدث خطأ في تحديث إعدادات العرض');
                // Revert the toggle
                $(this).prop('checked', !isChecked);
            }
        });
    });
    
    // Handle display order input
    let displayOrderTimeout;
    $('.display-order-input').on('input', function() {
        const productId = $(this).data('product-id');
        const displayOrder = $(this).val();
        
        clearTimeout(displayOrderTimeout);
        displayOrderTimeout = setTimeout(function() {
            $.ajax({
                url: `/admin/products/${productId}/display`,
                method: 'PUT',
                data: {
                    display_order: displayOrder,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        showToast('success', 'تم تحديث ترتيب العرض');
                    }
                },
                error: function(xhr) {
                    console.error('Error updating display order:', xhr);
                    showToast('error', 'حدث خطأ في تحديث ترتيب العرض');
                }
            });
        }, 1000);
    });
    
    // Handle select all checkbox
    $('#select-all').change(function() {
        const isChecked = $(this).is(':checked');
        $('.product-checkbox').prop('checked', isChecked);
        updateBulkActionsPanel();
    });
    
    // Handle individual product checkboxes
    $('.product-checkbox').change(function() {
        updateBulkActionsPanel();
        
        // Update select all checkbox
        const totalCheckboxes = $('.product-checkbox').length;
        const checkedCheckboxes = $('.product-checkbox:checked').length;
        $('#select-all').prop('checked', totalCheckboxes === checkedCheckboxes);
    });
    
    // Update bulk actions panel
    function updateBulkActionsPanel() {
        const selectedCount = $('.product-checkbox:checked').length;
        $('#selected-count').text(selectedCount);
        
        if (selectedCount > 0) {
            $('#bulk-actions-panel').show();
            $('#bulk-actions-btn').prop('disabled', false);
        } else {
            $('#bulk-actions-panel').hide();
            $('#bulk-actions-btn').prop('disabled', true);
        }
    }
    
    // Clear selection
    window.clearSelection = function() {
        $('.product-checkbox, #select-all').prop('checked', false);
        updateBulkActionsPanel();
    };
    
    // Bulk actions
    window.bulkAction = function(action) {
        const selectedIds = $('.product-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (selectedIds.length === 0) {
            showToast('warning', 'يرجى تحديد منتج واحد على الأقل');
            return;
        }
        
        if (!confirm(`هل تريد تطبيق هذا الإجراء على ${selectedIds.length} منتج؟`)) {
            return;
        }
        
        $.ajax({
            url: '{{ route("admin.products.display.bulk-update") }}',
            method: 'POST',
            data: {
                product_ids: selectedIds,
                action: action,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    showToast('success', response.message);
                    location.reload();
                }
            },
            error: function(xhr) {
                console.error('Error performing bulk action:', xhr);
                showToast('error', 'حدث خطأ في تنفيذ الإجراء');
            }
        });
    };
    
    // Auto-submit form on filter change
    const filterSelects = document.querySelectorAll('#searchForm select');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            document.getElementById('searchForm').submit();
        });
    });
    
    // Search input with debounce
    const searchInput = document.querySelector('input[name="search"]');
    let searchTimeout;
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (this.value.length >= 3 || this.value.length === 0) {
                    document.getElementById('searchForm').submit();
                }
            }, 500);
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
});
</script>
@endpush