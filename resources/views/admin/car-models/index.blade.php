@extends('layouts.admin')

@section('title', 'إدارة موديلات السيارات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">🚗 موديلات السيارات</h3>
                    <a href="{{ route('admin.car-models.create') }}" class="btn btn-primary">
                        ➕ إضافة موديل جديد
                    </a>
                </div>

                <div class="card-body">
                    <!-- Search and Filter Form -->
                    <form method="GET" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">البحث في الموديلات</label>
                                <input type="text" name="search" class="form-control" 
                                       placeholder="ابحث عن موديل أو براند..." 
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">تصفية حسب البراند</label>
                                <select name="brand_id" class="form-control">
                                    <option value="">جميع البراندات</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" 
                                                {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-info">
                                        🔍 بحث
                                    </button>
                                    <a href="{{ route('admin.car-models.index') }}" class="btn btn-secondary">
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
                                    <h5>📊 إجمالي الموديلات</h5>
                                    <h3>{{ $models->total() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>🏷️ البراندات النشطة</h5>
                                    <h3>{{ $brands->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>📄 الصفحة الحالية</h5>
                                    <h3>{{ $models->currentPage() }} من {{ $models->lastPage() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5>🔍 نتائج البحث</h5>
                                    <h3>{{ $models->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Models Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th width="8%">الرقم</th>
                                    <th width="22%">اسم الموديل</th>
                                    <th width="18%">البراند</th>
                                    <th width="10%">الأجيال</th>
                                    <th width="10%">المنتجات</th>
                                    <th width="12%">تاريخ الإنشاء</th>
                                    <th width="20%">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($models as $model)
                                    <tr>
                                        <td><strong>#{{ $model->id }}</strong></td>
                                        <td>
                                            <div>
                                                <strong class="text-primary">{{ $model->name }}</strong>
                                                <br>
                                                <small class="text-muted">🔗 {{ $model->slug }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-white px-3 py-2">
                                                🏷️ {{ $model->brand->name }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary px-3 py-2">
                                                📅 {{ $model->generations_count ?? $model->generations()->count() }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary px-3 py-2">
                                                📦 {{ $model->products_count ?? $model->products()->count() }}
                                            </span>
                                        </td>
                                        <td>
                                            <small>
                                                📅 {{ $model->created_at->format('Y-m-d') }}<br>
                                                🕐 {{ $model->created_at->format('H:i') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.car-models.show', $model) }}" 
                                                   class="btn btn-sm btn-info" title="عرض التفاصيل">
                                                    👁️ عرض
                                                </a>
                                                <a href="{{ route('admin.car-models.edit', $model) }}" 
                                                   class="btn btn-sm btn-warning" title="تعديل">
                                                    ✏️ تعديل
                                                </a>
                                                <form method="POST" action="{{ route('admin.car-models.destroy', $model) }}" style="display: inline;">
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
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <h5>📭 لا توجد موديلات</h5>
                                                <p>لم يتم العثور على أي موديلات تطابق معايير البحث</p>
                                                <a href="{{ route('admin.car-models.create') }}" class="btn btn-primary">
                                                    ➕ إضافة موديل جديد
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($models->hasPages())
                        <div class="pagination-container">
                            <div class="pagination-info">
                                📄 عرض 
                                <span class="badge bg-primary">{{ $models->firstItem() }}</span>
                                إلى 
                                <span class="badge bg-primary">{{ $models->lastItem() }}</span>
                                من أصل 
                                <span class="badge bg-success">{{ $models->total() }}</span>
                                موديل
                            </div>
                            <div>
                                {{ $models->appends(request()->query())->links('custom.bootstrap-pagination') }}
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