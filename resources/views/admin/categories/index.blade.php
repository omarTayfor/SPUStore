@extends('layouts.admin')

@section('title', 'إدارة الفئات')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="admin-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">📋 إدارة الفئات</h2>
                <p class="text-muted mb-0">تنظيم وإدارة فئات المنتجات والفئات الفرعية</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-admin btn-admin-primary">
                <i class="fas fa-plus me-2"></i>إضافة فئة جديدة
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
                                           placeholder="البحث في الفئات..." 
                                           value="{{ request('search') }}">
                                    <button class="btn btn-admin btn-admin-primary" type="submit">
                                        <i class="fas fa-search me-1"></i>بحث
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-4 text-end">
                            @if(request('search'))
                                <a href="{{ route('admin.categories.index') }}" class="btn btn-admin btn-admin-secondary">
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

                    @if(session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <span class="me-2">⚠️</span>
                            {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Categories Table -->
                    <div class="table-responsive">
                        <table class="table table-admin table-hover">
                            <thead>
                                <tr>
                                    <th>📋 اسم الفئة</th>
                                    <th class="text-center">🏗️ الفئة الأب</th>
                                    <th class="text-center">📦 عدد المنتجات</th>
                                    <th class="text-center">🏷️ فئات فرعية</th>
                                    <th class="text-center">📅 تاريخ الإنشاء</th>
                                    <th class="text-center">⚙️ الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $category)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong class="d-block">{{ $category->name }}</strong>
                                                <small class="text-muted">{{ $category->slug }}</small>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($category->parent)
                                                <span class="badge badge-admin bg-info">{{ $category->parent->name }}</span>
                                            @else
                                                <span class="text-muted">
                                                    <span class="me-1">🏠</span>
                                                    فئة رئيسية
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($category->products_count > 0)
                                                <span class="badge badge-admin bg-primary">{{ $category->products_count }}</span>
                                                <small class="text-muted d-block">سيتم نقلها عند الحذف</small>
                                            @else
                                                <span class="badge badge-admin bg-light text-dark">0</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @php $subcategoryCount = $category->children()->count() @endphp
                                            @if($subcategoryCount > 0)
                                                <span class="badge badge-admin bg-secondary">{{ $subcategoryCount }}</span>
                                                <small class="text-muted d-block">سيتم نقلها عند الحذف</small>
                                            @else
                                                <span class="badge badge-admin bg-light text-dark">0</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <small>{{ $category->created_at->format('Y-m-d') }}</small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.categories.edit', $category) }}" 
                                                   class="btn btn-sm btn-admin btn-admin-warning"
                                                   title="تعديل الفئة">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <!-- Direct form approach for better CSRF handling -->
                                                <form method="POST" 
                                                      action="{{ route('admin.categories.destroy', $category) }}" 
                                                      class="d-inline category-delete-form"
                                                      data-category-name="{{ $category->name }}"
                                                      data-products="{{ $category->products_count }}"
                                                      data-subcategories="{{ $category->children()->count() }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-admin btn-admin-danger"
                                                            title="حذف الفئة">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="empty-state">
                                                <div style="font-size: 4em; margin-bottom: 1rem;">📋</div>
                                                <h5 class="text-muted mb-3">لا توجد فئات</h5>
                                                <p class="text-muted mb-4">ابدأ بإضافة فئة جديدة لتنظيم منتجاتك</p>
                                                <a href="{{ route('admin.categories.create') }}" class="btn btn-admin btn-admin-primary">
                                                    <i class="fas fa-plus me-2"></i>إضافة فئة جديدة
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Enhanced Pagination -->
                    @if($categories->hasPages())
                        <div class="mt-4">
                            {{ $categories->links('custom.pagination') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>


</div>
@endsection

@push('scripts')
<script>
function confirmCategoryDelete(productCount, subcategoryCount, categoryName) {
    let message = `هل أنت متأكد من حذف فئة "${categoryName}"؟`;
    let warnings = [];
    
    if (productCount > 0) {
        warnings.push(`سيتم نقل ${productCount} منتج إلى فئة "غير مصنف"`);
    }
    
    if (subcategoryCount > 0) {
        warnings.push(`سيتم نقل ${subcategoryCount} فئة فرعية إلى الفئة الأب أو جعلها فئات رئيسية`);
    }
    
    if (warnings.length > 0) {
        message += '\n\nتحذير:\n' + warnings.join('\n');
    }
    
    return confirm(message);
}

// Simple, direct form submission without complex CSRF handling
document.addEventListener('DOMContentLoaded', function() {
    const deleteForms = document.querySelectorAll('.category-delete-form');
    
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const categoryName = this.getAttribute('data-category-name');
            const productCount = parseInt(this.getAttribute('data-products') || '0');
            const subcategoryCount = parseInt(this.getAttribute('data-subcategories') || '0');
            
            // Get confirmation first
            if (!confirmCategoryDelete(productCount, subcategoryCount, categoryName)) {
                e.preventDefault();
                return false;
            }
            
            // Show loading state
            const submitButton = this.querySelector('button[type="submit"]');
            const originalContent = submitButton.innerHTML;
            submitButton.innerHTML = '<span>⏳</span>';
            submitButton.disabled = true;
            
            // Let the form submit naturally - Laravel will handle CSRF
            return true;
        });
    });
});
</script>
@endpush