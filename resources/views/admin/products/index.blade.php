@extends('layouts.admin')

@section('title', 'إدارة المنتجات')

@section('breadcrumb')
    <li class="breadcrumb-item active">المنتجات</li>
@endsection

@section('content')
<!-- Modern Header Section -->
<div class="admin-header-section mb-4">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center">
                <div>
                    <h1 class="admin-title mb-1">إدارة المنتجات</h1>
                    <p class="admin-subtitle text-muted mb-0">إدارة شاملة لجميع منتجات المتجر</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="d-flex gap-2 justify-content-lg-end">
                <a href="{{ route('admin.import.index') }}" class="btn btn-admin btn-admin-success">
                    <i class="fas fa-file-upload me-2"></i>استيراد منتجات
                </a>
                <a href="{{ route('admin.products.display') }}" class="btn btn-admin btn-admin-info">
                    <i class="fas fa-eye me-2"></i>إدارة العرض
                </a>
                <a href="{{ route('admin.products.create') }}" class="btn btn-admin btn-admin-primary">
                    <i class="fas fa-plus me-2"></i>إضافة منتج جديد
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
        <form method="GET" action="{{ route('admin.products.index') }}" id="searchForm">
            <div class="row g-3">
                <!-- Search Input -->
                <div class="col-lg-4 col-md-6">
                    <label class="form-label fw-bold">البحث</label>
                    <div class="input-group">
                        <span class="input-group-text bg-primary text-white">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control form-control-lg" 
                               placeholder="البحث بالاسم أو SKU أو الوصف..." 
                           value="{{ request('search') }}">
                    </div>
        </div>
        
                <!-- Brand Filter -->
                <div class="col-lg-2 col-md-6">
                    <label class="form-label fw-bold">العلامة التجارية</label>
                    <select name="brand_id" class="form-select form-select-lg">
                    <option value="">جميع العلامات</option>
                    @if(isset($brands))
                        @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
        </div>
        
                <!-- Category Filter -->
                <div class="col-lg-2 col-md-6">
                    <label class="form-label fw-bold">الفئة</label>
                    <select name="category_id" class="form-select form-select-lg">
                    <option value="">جميع الفئات</option>
                    @if(isset($categories))
                        @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
        </div>
        
                <!-- Status Filter -->
                <div class="col-lg-2 col-md-6">
                    <label class="form-label fw-bold">الحالة</label>
                    <select name="status" class="form-select form-select-lg">
                    <option value="">جميع الحالات</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                </select>
                </div>
                
                <!-- Stock Filter -->
                <div class="col-lg-2 col-md-6">
                    <label class="form-label fw-bold">المخزون</label>
                    <select name="stock_status" class="form-select form-select-lg">
                        <option value="">جميع المستويات</option>
                        <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>متوفر</option>
                        <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>مخزون منخفض</option>
                        <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>نفد المخزون</option>
                    </select>
                </div>
            </div>
            
            <!-- Advanced Filters Row -->
            <div class="row g-3 mt-2">
                <!-- Sort Options -->
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-bold">الترتيب حسب</label>
                    <select name="sort" class="form-select">
                        <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>تاريخ الإضافة</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>اسم المنتج</option>
                        <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>السعر</option>
                        <option value="stock_quantity" {{ request('sort') == 'stock_quantity' ? 'selected' : '' }}>الكمية</option>
                        <option value="updated_at" {{ request('sort') == 'updated_at' ? 'selected' : '' }}>آخر تحديث</option>
                    </select>
                </div>
                
                <!-- Sort Direction -->
                <div class="col-lg-2 col-md-6">
                    <label class="form-label fw-bold">الاتجاه</label>
                    <select name="direction" class="form-select">
                        <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>تنازلي</option>
                        <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>تصاعدي</option>
                    </select>
                </div>
                
                <!-- Price Range -->
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-bold">نطاق السعر</label>
                    <div class="row g-1">
                        <div class="col-6">
                            <input type="number" name="price_min" class="form-control" 
                                   placeholder="الحد الأدنى" value="{{ request('price_min') }}">
                        </div>
                        <div class="col-6">
                            <input type="number" name="price_max" class="form-control" 
                                   placeholder="الحد الأقصى" value="{{ request('price_max') }}">
                        </div>
            </div>
        </div>
        
                <!-- Action Buttons -->
                <div class="col-lg-4 col-md-6">
                    <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-admin btn-admin-primary flex-fill">
                            <i class="fas fa-search me-2"></i>بحث
                    </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-admin btn-admin-secondary">
                            <i class="fas fa-times me-2"></i>مسح
                    </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Products Management Table -->
<div class="card admin-card">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">قائمة المنتجات</h5>
                <small class="text-muted">إجمالي المنتجات: {{ $products->total() ?? 0 }}</small>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-admin btn-admin-info" onclick="toggleView('grid')">
                    <i class="fas fa-th me-1"></i>شبكة
                </button>
                <button class="btn btn-sm btn-admin btn-admin-primary active" onclick="toggleView('table')">
                    <i class="fas fa-table me-1"></i>جدول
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

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Products Table View -->
        <div id="table-view" class="table-responsive">
    <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 50px;">
                            <input type="checkbox" id="selectAll" class="form-check-input">
                        </th>
                        <th class="text-center" style="width: 80px;">الصورة</th>
                        <th>اسم المنتج</th>
                        <th class="text-center" style="width: 120px;">SKU</th>
                        <th class="text-center" style="width: 100px;">العلامة</th>
                        <th class="text-center" style="width: 100px;">الفئة</th>
                        <th class="text-center" style="width: 100px;">السعر</th>
                        <th class="text-center" style="width: 100px;">المخزون</th>
                        <th class="text-center" style="width: 80px;">الحالة</th>
                        <th class="text-center" style="width: 120px;">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($products) && $products->count() > 0)
                @foreach($products as $product)
                            <tr class="product-row" data-product-id="{{ $product->id }}">
                                <td class="text-center">
                                    <input type="checkbox" class="form-check-input product-checkbox" value="{{ $product->id }}">
                                </td>
                                <td class="text-center">
                                    @if($product->images && $product->images->count() > 0)
                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                     alt="{{ $product->name }}" 
                                             class="rounded shadow-sm" 
                                     style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center shadow-sm" 
                                     style="width: 50px; height: 50px;">
                                            <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                                    <div class="d-flex flex-column">
                                        <strong class="text-dark">{{ $product->name }}</strong>
                                        <small class="text-muted">{{ Str::limit($product->description, 60) }}</small>
                                        <div class="d-flex gap-1 mt-1">
                                            @if($product->is_featured)
                                                <span class="badge bg-warning text-dark">مميز</span>
                                            @endif
                                            @if($product->is_bestseller)
                                                <span class="badge bg-danger">الأكثر مبيعاً</span>
                                            @endif
                                            @if($product->is_new_arrival)
                                                <span class="badge bg-success">وصل حديثاً</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <code class="bg-light px-2 py-1 rounded">{{ $product->sku }}</code>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info">{{ $product->brand->name ?? 'غير محدد' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $product->category->name ?? 'غير محدد' }}</span>
                        </td>
                                <td class="text-center">
                                    <div class="fw-bold text-success">{{ number_format($product->price, 2) }} ر.س</div>
                        </td>
                                <td class="text-center">
                                    @if($product->stock_quantity > 10)
                                        <span class="badge bg-success">{{ $product->stock_quantity }}</span>
                                    @elseif($product->stock_quantity > 0)
                                        <span class="badge bg-warning text-dark">{{ $product->stock_quantity }}</span>
                            @else
                                        <span class="badge bg-danger">نفد</span>
                            @endif
                        </td>
                                <td class="text-center">
                                    <div class="form-check form-switch d-flex justify-content-center">
                                        <input class="form-check-input status-toggle" type="checkbox" 
                                               data-product-id="{{ $product->id }}"
                                               {{ $product->is_active ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                           class="btn btn-sm btn-admin btn-admin-warning" title="تعديل">
                                            <i class="fas fa-edit me-1"></i>تعديل
                                        </a>
                                        <button type="button" class="btn btn-sm btn-admin btn-admin-info" 
                                                onclick="viewProduct({{ $product->id }})" title="عرض">
                                            <i class="fas fa-eye me-1"></i>عرض
                                        </button>
                                        <button type="button" class="btn btn-sm btn-admin btn-admin-danger" 
                                                onclick="deleteProduct({{ $product->id }})" title="حذف">
                                            <i class="fas fa-trash me-1"></i>حذف
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                                    <h5 class="text-muted">لا توجد منتجات</h5>
                                    <p class="text-muted">لم يتم العثور على منتجات تطابق معايير البحث</p>
                                    <a href="{{ route('admin.products.create') }}" class="btn btn-admin btn-admin-primary">
                                        <i class="fas fa-plus me-2"></i>إضافة منتج جديد
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Products Grid View -->
        <div id="grid-view" class="d-none p-3">
            <div class="row g-3">
                @if(isset($products) && $products->count() > 0)
                    @foreach($products as $product)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="card product-card h-100">
                                <div class="position-relative">
                                    @if($product->images && $product->images->count() > 0)
                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                             class="card-img-top" style="height: 200px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center" 
                                             style="height: 200px;">
                                            <i class="fas fa-image fa-3x text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="position-absolute top-0 end-0 p-2">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input status-toggle" type="checkbox" 
                                                   data-product-id="{{ $product->id }}"
                                                   {{ $product->is_active ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">{{ $product->name }}</h6>
                                    <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold text-success">{{ number_format($product->price, 2) }} ر.س</span>
                                        <span class="badge bg-info">{{ $product->sku }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-secondary">{{ $product->brand->name ?? 'غير محدد' }}</span>
                                        @if($product->stock_quantity > 10)
                                            <span class="badge bg-success">{{ $product->stock_quantity }}</span>
                                        @elseif($product->stock_quantity > 0)
                                            <span class="badge bg-warning text-dark">{{ $product->stock_quantity }}</span>
                            @else
                                            <span class="badge bg-danger">نفد</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="btn-group w-100" role="group">
                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                           class="btn btn-sm btn-admin btn-admin-warning">
                                            <i class="fas fa-edit me-1"></i>تعديل
                                        </a>
                                        <button type="button" class="btn btn-sm btn-admin btn-admin-info" 
                                                onclick="viewProduct({{ $product->id }})">
                                            <i class="fas fa-eye me-1"></i>عرض
                                        </button>
                                        <button type="button" class="btn btn-sm btn-admin btn-admin-danger" 
                                                onclick="deleteProduct({{ $product->id }})">
                                            <i class="fas fa-trash me-1"></i>حذف
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if(isset($products) && $products->hasPages())
        <div class="card-footer bg-light">
            <div class="row align-items-center">
                <!-- Pagination Info -->
                <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        <div>
                            <div class="fw-bold text-dark">
                                عرض {{ $products->firstItem() ?? 0 }} إلى {{ $products->lastItem() ?? 0 }} من {{ $products->total() }} منتج
                            </div>
                            <small class="text-muted">
                                الصفحة {{ $products->currentPage() }} من {{ $products->lastPage() }}
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination Controls -->
                <div class="col-lg-8 col-md-6">
                    <nav aria-label="تنقل بين الصفحات">
                        <ul class="pagination justify-content-center justify-content-lg-end mb-0">
                            {{-- Previous Page Link --}}
                            @if ($products->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">
                                        <i class="fas fa-chevron-right me-1"></i>
                                        <span class="d-none d-sm-inline">السابق</span>
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $products->previousPageUrl() }}" class="page-link" rel="prev">
                                        <i class="fas fa-chevron-right me-1"></i>
                                        <span class="d-none d-sm-inline">السابق</span>
                                    </a>
                                </li>
                            @endif

                            {{-- Pagination Elements --}}
                            @php
                                $start = max(1, $products->currentPage() - 2);
                                $end = min($products->lastPage(), $products->currentPage() + 2);
                            @endphp

                            @if($start > 1)
                                <li class="page-item">
                                    <a href="{{ $products->url(1) }}" class="page-link">1</a>
                                </li>
                                @if($start > 2)
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                @endif
                            @endif

                            @for ($page = $start; $page <= $end; $page++)
                                @if ($page == $products->currentPage())
                                    <li class="page-item active">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a href="{{ $products->url($page) }}" class="page-link">{{ $page }}</a>
                                    </li>
                                @endif
                            @endfor

                            @if($end < $products->lastPage())
                                @if($end < $products->lastPage() - 1)
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                @endif
                                <li class="page-item">
                                    <a href="{{ $products->url($products->lastPage()) }}" class="page-link">{{ $products->lastPage() }}</a>
                                </li>
                            @endif

                            {{-- Next Page Link --}}
                            @if ($products->hasMorePages())
                                <li class="page-item">
                                    <a href="{{ $products->nextPageUrl() }}" class="page-link" rel="next">
                                        <span class="d-none d-sm-inline me-1">التالي</span>
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link">
                                        <span class="d-none d-sm-inline me-1">التالي</span>
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>
            
            <!-- Quick Jump -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-center">
                        <span class="text-muted me-2">الانتقال إلى:</span>
                        <div class="input-group" style="max-width: 120px;">
                            <input type="number" class="form-control form-control-sm" 
                                   id="pageJumpInput" 
                                   min="1" 
                                   max="{{ $products->lastPage() }}" 
                                   placeholder="رقم الصفحة">
                            <button class="btn btn-sm btn-admin btn-admin-primary" 
                                    type="button" 
                                    id="pageJumpBtn">
                                <i class="fas fa-arrow-left"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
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
    
    // Select all functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const productCheckboxes = document.querySelectorAll('.product-checkbox');
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            productCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });
    }
    
    // Individual checkbox change
    productCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateBulkActions();
            updateSelectAllState();
        });
    });
    
    // Update select all state
    function updateSelectAllState() {
        const checkedCount = document.querySelectorAll('.product-checkbox:checked').length;
        const totalCount = productCheckboxes.length;
        
        if (checkedCount === 0) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = false;
        } else if (checkedCount === totalCount) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = true;
        } else {
            selectAllCheckbox.indeterminate = true;
        }
    }
    
    // Update bulk actions panel
    function updateBulkActions() {
        const checkedCount = document.querySelectorAll('.product-checkbox:checked').length;
        // يمكن إضافة منطق إدارة الإجراءات المتعددة هنا
    }
    
    // Status toggle functionality
    const statusToggles = document.querySelectorAll('.status-toggle');
    statusToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const productId = this.dataset.productId;
            const isActive = this.checked;
            
            // إرسال طلب AJAX لتحديث حالة المنتج
            fetch(`/admin/products/${productId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    is_active: isActive
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('success', data.message);
                } else {
                    showToast('error', data.message || 'حدث خطأ في تحديث حالة المنتج');
                    this.checked = !isActive; // إعادة الحالة السابقة
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('error', 'حدث خطأ في تحديث حالة المنتج');
                this.checked = !isActive; // إعادة الحالة السابقة
            });
        });
    });
    
    // View product function
    window.viewProduct = function(productId) {
        // يمكن إضافة modal لعرض تفاصيل المنتج
        window.open(`/admin/products/${productId}`, '_blank');
    };
    
    // Delete product function
    window.deleteProduct = function(productId) {
        if (confirm('هل أنت متأكد من حذف هذا المنتج؟ لا يمكن التراجع عن هذا الإجراء.')) {
            // إرسال طلب حذف المنتج
            fetch(`/admin/products/${productId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('success', data.message);
                    // إزالة الصف من الجدول
                    const row = document.querySelector(`tr[data-product-id="${productId}"]`);
                    if (row) {
                        row.remove();
                    }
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
            <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'warning'} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'exclamation-triangle'} me-2"></i>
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
        
        // إزالة العنصر بعد إخفاءه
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
    
    // Quick page jump functionality
    const pageJumpInput = document.getElementById('pageJumpInput');
    const pageJumpBtn = document.getElementById('pageJumpBtn');
    
    if (pageJumpInput && pageJumpBtn) {
        // Jump on button click
        pageJumpBtn.addEventListener('click', function() {
            const pageNumber = parseInt(pageJumpInput.value);
            const maxPage = parseInt(pageJumpInput.getAttribute('max'));
            
            if (pageNumber >= 1 && pageNumber <= maxPage) {
                const currentUrl = new URL(window.location);
                currentUrl.searchParams.set('page', pageNumber);
                window.location.href = currentUrl.toString();
            } else {
                showToast('warning', `يرجى إدخال رقم صفحة صحيح بين 1 و ${maxPage}`);
            }
        });
        
        // Jump on Enter key
        pageJumpInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                pageJumpBtn.click();
            }
        });
        
        // Validate input
        pageJumpInput.addEventListener('input', function() {
            const value = parseInt(this.value);
            const maxPage = parseInt(this.getAttribute('max'));
            
            if (value > maxPage) {
                this.value = maxPage;
            } else if (value < 1 && this.value !== '') {
                this.value = 1;
            }
        });
    }
});
</script>
@endpush