@extends('layouts.admin')

@section('title', 'إدارة أجيال السيارات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">🚗 أجيال السيارات</h3>
                    <a href="{{ route('admin.car-generations.create') }}" class="btn btn-primary">
                        ➕ إضافة جيل جديد
                    </a>
                </div>

                <div class="card-body">
                    <!-- Search and Filter Form -->
                    <form method="GET" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">البحث</label>
                                <input type="text" name="search" class="form-control" 
                                       placeholder="ابحث في الأجيال..." 
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">البراند</label>
                                <select name="brand_id" class="form-control" id="brandFilter">
                                    <option value="">جميع البراندات</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" 
                                                {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">الموديل</label>
                                <select name="model_id" class="form-control" id="modelFilter">
                                    <option value="">جميع الموديلات</option>
                                    @foreach($models as $model)
                                        <option value="{{ $model->id }}" 
                                                data-brand="{{ $model->brand_id }}"
                                                {{ request('model_id') == $model->id ? 'selected' : '' }}>
                                            {{ $model->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-info">
                                        🔍 بحث
                                    </button>
                                    <a href="{{ route('admin.car-generations.index') }}" class="btn btn-secondary">
                                        ❌ إلغاء
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            ✅ {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            ❌ {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5>📊 إجمالي الأجيال</h5>
                                    <h3>{{ $generations->total() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>🏷️ البراندات</h5>
                                    <h3>{{ $brands->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>📄 الصفحة الحالية</h5>
                                    <h3>{{ $generations->currentPage() }} من {{ $generations->lastPage() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5>🔍 نتائج البحث</h5>
                                    <h3>{{ $generations->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Generations Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th width="8%">الرقم</th>
                                    <th width="20%">البراند</th>
                                    <th width="20%">الموديل</th>
                                    <th width="15%">سنوات الإنتاج</th>
                                    <th width="20%">اسم الجيل</th>
                                    <th width="12%">عدد المنتجات</th>
                                    <th width="15%">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($generations as $generation)
                                    <tr>
                                        <td><strong>#{{ $generation->id }}</strong></td>
                                        <td>
                                            <span class="badge bg-info text-white px-3 py-2">
                                                🏷️ {{ $generation->brand->name }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong class="text-primary">{{ $generation->model->name }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary px-3 py-2">
                                                📅 {{ $generation->generation_years }}
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $generation->generation_display }}</strong>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success px-3 py-2">
                                                📦 {{ $generation->products_count ?? $generation->products()->count() }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.car-generations.show', $generation) }}" 
                                                   class="btn btn-sm btn-info" title="عرض التفاصيل">
                                                    👁️ عرض
                                                </a>
                                                <a href="{{ route('admin.car-generations.edit', $generation) }}" 
                                                   class="btn btn-sm btn-warning" title="تعديل">
                                                    ✏️ تعديل
                                                </a>
                                                <form method="POST" action="{{ route('admin.car-generations.destroy', $generation) }}" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="حذف">
                                                        🗑️ حذف
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <h5>📭 لا توجد أجيال</h5>
                                                <p>لم يتم العثور على أي أجيال تطابق معايير البحث</p>
                                                <a href="{{ route('admin.car-generations.create') }}" class="btn btn-primary">
                                                    ➕ إضافة جيل جديد
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($generations->hasPages())
                        <div class="pagination-container">
                            <div class="pagination-info">
                                📄 عرض 
                                <span class="badge bg-primary">{{ $generations->firstItem() }}</span>
                                إلى 
                                <span class="badge bg-primary">{{ $generations->lastItem() }}</span>
                                من أصل 
                                <span class="badge bg-success">{{ $generations->total() }}</span>
                                جيل
                            </div>
                            <div>
                                {{ $generations->appends(request()->query())->links('custom.bootstrap-pagination') }}
                            </div>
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
// تصفية الموديلات حسب البراند
document.getElementById('brandFilter').addEventListener('change', function() {
    const selectedBrand = this.value;
    const modelSelect = document.getElementById('modelFilter');
    const modelOptions = modelSelect.querySelectorAll('option');
    
    modelOptions.forEach(option => {
        if (option.value === '') {
            option.style.display = 'block';
        } else {
            const brandId = option.getAttribute('data-brand');
            option.style.display = (selectedBrand === '' || brandId === selectedBrand) ? 'block' : 'none';
        }
    });
    
    // إعادة تعيين الموديل المحدد إذا لم يعد متاحاً
    if (selectedBrand !== '' && modelSelect.value !== '') {
        const selectedOption = modelSelect.querySelector(`option[value="${modelSelect.value}"]`);
        if (selectedOption && selectedOption.getAttribute('data-brand') !== selectedBrand) {
            modelSelect.value = '';
        }
    }
});

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
</script>
@endpush