@extends('layouts.admin')

@section('title', 'إدارة العلامات التجارية')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="admin-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">🏷️ إدارة العلامات التجارية</h2>
                <p class="text-muted mb-0">إدارة وتنظيم العلامات التجارية للمنتجات</p>
            </div>
            <a href="{{ route('admin.brands.create') }}" class="btn btn-admin btn-admin-primary">
                <i class="fas fa-plus me-2"></i>إضافة علامة تجارية جديدة
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-admin">
                <div class="card-body p-4">
                    <!-- Search Form -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <form method="GET" class="d-flex">
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control search-box border-start-0" 
                                           placeholder="البحث في العلامات التجارية..." 
                                           value="{{ request('search') }}">
                                    <button class="btn btn-admin btn-admin-primary" type="submit">
                                        <i class="fas fa-search me-1"></i>بحث
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-4 text-end">
                            @if(request('search'))
                                <a href="{{ route('admin.brands.index') }}" class="btn btn-admin btn-admin-secondary">
                                    <i class="fas fa-times me-1"></i>مسح البحث
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <span class="me-2">✅</span>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <span class="me-2">❌</span>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Brands Table -->
                    <div class="table-responsive">
                        <table class="table table-admin table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center">🖼️ الشعار</th>
                                    <th>🏷️ اسم العلامة التجارية</th>
                                    <th class="text-center">📦 عدد المنتجات</th>
                                    <th class="text-center">📊 الحالة</th>
                                    <th class="text-center">📅 تاريخ الإنشاء</th>
                                    <th class="text-center">⚙️ الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($brands as $brand)
                                    <tr>
                                        <td class="text-center">
                                            @if($brand->logo)
                                                <img src="{{ asset('storage/' . $brand->logo) }}" 
                                                     alt="{{ $brand->name }}" 
                                                     class="rounded-circle shadow-sm" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center rounded-circle shadow-sm" 
                                                     style="width: 50px; height: 50px;">
                                                    <span style="font-size: 1.5em;">🖼️</span>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <strong class="d-block">{{ $brand->name }}</strong>
                                                <small class="text-muted">{{ $brand->slug }}</small>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-admin bg-info">{{ $brand->products_count }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($brand->is_active)
                                                <span class="badge badge-admin bg-success">نشط</span>
                                            @else
                                                <span class="badge badge-admin bg-secondary">غير نشط</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <small>{{ $brand->created_at->format('Y-m-d') }}</small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.brands.edit', $brand) }}" 
                                                   class="btn btn-sm btn-admin btn-admin-warning"
                                                   title="تعديل العلامة التجارية">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-admin btn-admin-danger delete-brand-btn"
                                                        title="حذف العلامة التجارية"
                                                        data-brand-id="{{ $brand->id }}"
                                                        data-brand-name="{{ $brand->name }}"
                                                        data-products-count="{{ $brand->products_count }}"
                                                        data-delete-url="{{ route('admin.brands.destroy', $brand) }}">
                                                    <i class="fas fa-trash"></i>
                                                    @if($brand->products_count > 0)
                                                        <small class="ms-1">({{ $brand->products_count }})</small>
                                                    @endif
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="empty-state">
                                                <div style="font-size: 4em; margin-bottom: 1rem;">📦</div>
                                                <h5 class="text-muted mb-3">لا توجد علامات تجارية</h5>
                                                <p class="text-muted mb-4">ابدأ بإضافة علامة تجارية جديدة لمنتجاتك</p>
                                                <a href="{{ route('admin.brands.create') }}" class="btn btn-admin btn-admin-primary">
                                                    <i class="fas fa-plus me-2"></i>إضافة علامة تجارية جديدة
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Enhanced Pagination -->
                    @if($brands->hasPages())
                        <div class="mt-4">
                            {{ $brands->links('custom.pagination') }}
                        </div>
                    @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle delete brand buttons
    const deleteButtons = document.querySelectorAll('.delete-brand-btn');
    
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            const brandId = this.getAttribute('data-brand-id');
            const brandName = this.getAttribute('data-brand-name');
            const productsCount = parseInt(this.getAttribute('data-products-count'));
            const deleteUrl = this.getAttribute('data-delete-url');
            
            // Create confirmation message
            let confirmMessage;
            if (productsCount > 0) {
                confirmMessage = `هذه العلامة التجارية "${brandName}" تحتوي على ${productsCount} منتج. سيتم نقل المنتجات إلى 'بدون علامة تجارية'. هل أنت متأكد من المتابعة؟`;
            } else {
                confirmMessage = `هل أنت متأكد من حذف العلامة التجارية "${brandName}"؟`;
            }
            
            if (confirm(confirmMessage)) {
                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;
                
                // Add CSRF token
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (csrfToken) {
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken.getAttribute('content');
                    form.appendChild(csrfInput);
                }
                
                // Add method override for DELETE
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
                
                // Add form to body and submit
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
    
    console.log('✅ Brand delete handlers initialized');
});
</script>
@endpush