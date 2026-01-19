@extends('layouts.admin')

@section('title', 'إدارة طرق الدفع')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">إدارة طرق الدفع</h1>
            <p class="text-muted mb-0">إدارة وتكوين طرق الدفع المتاحة للعملاء</p>
        </div>
        <div>
            <a href="{{ route('admin.payment-methods.create') }}" class="btn btn-primary px-4">
                إضافة طريقة دفع جديدة
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body">
                    <div class="text-center">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">إجمالي طرق الدفع</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $paymentMethods->total() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-success shadow h-100">
                <div class="card-body">
                    <div class="text-center">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">طرق الدفع النشطة</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $paymentMethods->where('is_active', true)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-warning shadow h-100">
                <div class="card-body">
                    <div class="text-center">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">طرق الدفع غير النشطة</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $paymentMethods->where('is_active', false)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-info shadow h-100">
                <div class="card-body">
                    <div class="text-center">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">الطلبات المدفوعة</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $paymentMethods->sum('orders_count') ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">البحث والتصفية</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.payment-methods.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">البحث</label>
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           placeholder="البحث بالاسم أو الوصف..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">الحالة</label>
                    <select name="status" class="form-control">
                        <option value="">جميع الحالات</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">ترتيب حسب</label>
                    <select name="sort" class="form-control">
                        <option value="sort_order" {{ request('sort') == 'sort_order' ? 'selected' : '' }}>الترتيب</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>الاسم</option>
                        <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>تاريخ الإنشاء</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">الاتجاه</label>
                    <select name="direction" class="form-control">
                        <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>تصاعدي</option>
                        <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>تنازلي</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-3">
                            بحث
                        </button>
                        <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-secondary px-3">
                            إعادة تعيين
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Payment Methods Table -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">قائمة طرق الدفع</h6>
        </div>
        <div class="card-body p-0">
            @if($paymentMethods->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="px-4 py-3">الترتيب</th>
                                <th class="px-4 py-3">اسم طريقة الدفع</th>
                                <th class="px-4 py-3">الوصف</th>
                                <th class="px-4 py-3">الحالة</th>
                                <th class="px-4 py-3">عدد الطلبات</th>
                                <th class="px-4 py-3">تاريخ الإنشاء</th>
                                <th class="px-4 py-3">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($paymentMethods as $paymentMethod)
                                <tr class="border-bottom">
                                    <td class="px-4 py-3">
                                        <span class="badge bg-secondary fs-6">{{ $paymentMethod->sort_order }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="payment-icon me-3">
                                                @switch($paymentMethod->slug)
                                                    @case('cash')
                                                        💵
                                                        @break
                                                    @case('bank-transfer')
                                                        🏦
                                                        @break
                                                    @case('credit-card')
                                                        💳
                                                        @break
                                                    @case('paypal')
                                                        🅿️
                                                        @break
                                                    @default
                                                        💰
                                                @endswitch
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fw-bold">{{ $paymentMethod->name }}</h6>
                                                <small class="text-muted">{{ $paymentMethod->slug }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <small class="text-muted">
                                            {{ Str::limit($paymentMethod->description ?? 'لا يوجد وصف', 50) }}
                                        </small>
                                    </td>
                                    <td class="px-4 py-3">
                                        <form action="{{ route('admin.payment-methods.toggle-status', $paymentMethod) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-sm {{ $paymentMethod->is_active ? 'btn-success' : 'btn-danger' }}"
                                                    onclick="return confirm('هل تريد تغيير حالة طريقة الدفع؟')">
                                                @if($paymentMethod->is_active)
                                                    نشط
                                                @else
                                                    غير نشط
                                                @endif
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="badge bg-info fs-6">
                                            {{ $paymentMethod->orders_count ?? 0 }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <small class="text-muted">
                                            {{ $paymentMethod->created_at->format('Y-m-d') }}
                                        </small>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('admin.payment-methods.show', $paymentMethod) }}" 
                                               class="btn btn-sm btn-outline-info px-2" 
                                               title="عرض التفاصيل">
                                                عرض
                                            </a>
                                            <a href="{{ route('admin.payment-methods.edit', $paymentMethod) }}" 
                                               class="btn btn-sm btn-outline-warning px-2" 
                                               title="تعديل">
                                                تعديل
                                            </a>
                                            <form action="{{ route('admin.payment-methods.destroy', $paymentMethod) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('هل أنت متأكد من حذف طريقة الدفع؟')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger px-2" 
                                                        title="حذف">
                                                    حذف
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            عرض {{ $paymentMethods->firstItem() }} إلى {{ $paymentMethods->lastItem() }} من أصل {{ $paymentMethods->total() }} طريقة دفع
                        </div>
                        <div>
                            {{ $paymentMethods->links('custom.pagination') }}
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <div class="display-1 text-muted">💳</div>
                    </div>
                    <h5 class="text-muted mb-3">لا توجد طرق دفع</h5>
                    <p class="text-muted">لم يتم العثور على أي طرق دفع مطابقة لمعايير البحث.</p>
                    <a href="{{ route('admin.payment-methods.create') }}" class="btn btn-primary mt-3">
                        إضافة طريقة دفع جديدة
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.payment-icon {
    font-size: 1.5em;
    width: 35px;
    text-align: center;
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
}

.table tbody tr:hover {
    background-color: rgba(52, 152, 219, 0.04);
}

.btn-outline-info:hover {
    background-color: #17a2b8;
    border-color: #17a2b8;
    color: white;
}

.btn-outline-warning:hover {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.text-gray-800 {
    color: #5a5c69 !important;
}

.text-xs {
    font-size: 0.7rem;
}

.font-weight-bold {
    font-weight: 700 !important;
}
</style>
@endpush