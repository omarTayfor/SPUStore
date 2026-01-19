@extends('layouts.admin')

@section('title', 'إدارة طرق الشحن')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">إدارة طرق الشحن</h1>
            <p class="text-muted mb-0">إدارة وتكوين طرق الشحن المتاحة للعملاء</p>
        </div>
        <div>
            <a href="{{ route('admin.shipping-methods.create') }}" class="btn btn-primary px-4">
                إضافة طريقة شحن جديدة
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body">
                    <div class="text-center">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">إجمالي طرق الشحن</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $shippingMethods->total() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-success shadow h-100">
                <div class="card-body">
                    <div class="text-center">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">طرق الشحن النشطة</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $shippingMethods->where('is_active', true)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-warning shadow h-100">
                <div class="card-body">
                    <div class="text-center">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">طرق الشحن غير النشطة</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $shippingMethods->where('is_active', false)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-info shadow h-100">
                <div class="card-body">
                    <div class="text-center">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">متوسط التكلفة</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($shippingMethods->avg('base_cost') ?? 0, 2) }} ر.س</div>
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
            <form method="GET" action="{{ route('admin.shipping-methods.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">البحث</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="البحث بالاسم..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">الحالة</label>
                    <select name="status" class="form-select">
                        <option value="">جميع الحالات</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">ترتيب حسب</label>
                    <select name="sort_by" class="form-select">
                        <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>الاسم</option>
                        <option value="base_cost" {{ request('sort_by') === 'base_cost' ? 'selected' : '' }}>التكلفة</option>
                        <option value="estimated_days" {{ request('sort_by') === 'estimated_days' ? 'selected' : '' }}>المدة</option>
                        <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>تاريخ الإنشاء</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">الاتجاه</label>
                    <select name="sort_order" class="form-select">
                        <option value="asc" {{ request('sort_order') === 'asc' ? 'selected' : '' }}>تصاعدي</option>
                        <option value="desc" {{ request('sort_order') === 'desc' ? 'selected' : '' }}>تنازلي</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-3">
                            بحث
                        </button>
                        <a href="{{ route('admin.shipping-methods.index') }}" class="btn btn-secondary px-3">
                            إعادة تعيين
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Shipping Methods Table -->
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">قائمة طرق الشحن</h6>
            <!-- Bulk Actions -->
            <div>
                <form id="bulk-action-form" method="POST" action="{{ route('admin.shipping-methods.bulk-update-status') }}">
                    @csrf
                    <div class="d-flex align-items-center gap-2">
                        <select id="bulk-action" class="form-select" style="width: auto;">
                            <option value="">إجراءات مجمعة</option>
                            <option value="activate">تفعيل المحدد</option>
                            <option value="deactivate">إلغاء تفعيل المحدد</option>
                        </select>
                        <button type="button" id="apply-bulk-action" class="btn btn-outline-primary" disabled>
                            تطبيق
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body p-0">
            @if($shippingMethods->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="px-4 py-3" width="50">
                                    <input type="checkbox" id="select-all" class="form-check-input">
                                </th>
                                <th class="px-4 py-3">الاسم</th>
                                <th class="px-4 py-3">الوصف</th>
                                <th class="px-4 py-3">التكلفة الأساسية</th>
                                <th class="px-4 py-3">تكلفة/كجم</th>
                                <th class="px-4 py-3">المدة المتوقعة</th>
                                <th class="px-4 py-3">المناطق</th>
                                <th class="px-4 py-3">الحالة</th>
                                <th class="px-4 py-3">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shippingMethods as $method)
                            <tr class="border-bottom">
                                <td class="px-4 py-3">
                                    <input type="checkbox" name="shipping_method_ids[]" 
                                           value="{{ $method->id }}" class="form-check-input method-checkbox">
                                </td>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="shipping-icon me-3">🚚</div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">{{ $method->name }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <small class="text-muted">{{ Str::limit($method->description, 50) }}</small>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="badge bg-info fs-6">{{ number_format($method->base_cost, 2) }} ر.س</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="badge bg-secondary fs-6">{{ number_format($method->cost_per_kg, 2) }} ر.س</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="badge bg-warning text-dark fs-6">{{ $method->estimated_days }} يوم</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($method->zones && count($method->zones) > 0)
                                        <span class="badge bg-success fs-6">{{ count($method->zones) }} منطقة</span>
                                    @else
                                        <span class="badge bg-light text-dark border fs-6">لا توجد مناطق</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('admin.shipping-methods.toggle-status', $method) }}" 
                                          style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $method->is_active ? 'btn-success' : 'btn-danger' }}">
                                            {{ $method->is_active ? 'نشط' : 'غير نشط' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.shipping-methods.show', $method) }}" 
                                           class="btn btn-sm btn-outline-info px-2" title="عرض">
                                            عرض
                                        </a>
                                        <a href="{{ route('admin.shipping-methods.edit', $method) }}" 
                                           class="btn btn-sm btn-outline-warning px-2" title="تعديل">
                                            تعديل
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger px-2" 
                                                onclick="confirmDelete({{ $method->id }})" title="حذف">
                                            حذف
                                        </button>
                                    </div>

                                    <!-- Delete Form -->
                                    <form id="delete-form-{{ $method->id }}" 
                                          action="{{ route('admin.shipping-methods.destroy', $method) }}" 
                                          method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="mb-4">
                                        <div class="display-1 text-muted">🚚</div>
                                    </div>
                                    <h5 class="text-muted mb-3">لا توجد طرق شحن مسجلة</h5>
                                    <p class="text-muted">لم يتم العثور على أي طرق شحن مطابقة لمعايير البحث.</p>
                                    <a href="{{ route('admin.shipping-methods.create') }}" class="btn btn-primary mt-3">
                                        إضافة طريقة شحن جديدة
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($shippingMethods->hasPages())
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            عرض {{ $shippingMethods->firstItem() }} إلى {{ $shippingMethods->lastItem() }} من أصل {{ $shippingMethods->total() }} طريقة شحن
                        </div>
                        <div>
                            {{ $shippingMethods->links('custom.pagination') }}
                        </div>
                    </div>
                </div>
                @endif
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <div class="display-1 text-muted">🚚</div>
                    </div>
                    <h5 class="text-muted mb-3">لا توجد طرق شحن</h5>
                    <p class="text-muted">لم يتم العثور على أي طرق شحن مطابقة لمعايير البحث.</p>
                    <a href="{{ route('admin.shipping-methods.create') }}" class="btn btn-primary mt-3">
                        إضافة طريقة شحن جديدة
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                هل أنت متأكد من حذف طريقة الشحن هذه؟ لا يمكن التراجع عن هذا الإجراء.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" id="confirm-delete">حذف</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.shipping-icon {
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

@push('scripts')
<script>
let deleteFormId = null;

function confirmDelete(methodId) {
    deleteFormId = methodId;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.getElementById('confirm-delete').addEventListener('click', function() {
    if (deleteFormId) {
        document.getElementById('delete-form-' + deleteFormId).submit();
    }
});

// Select all functionality
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.method-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    updateBulkActionButton();
});

// Individual checkbox change
document.querySelectorAll('.method-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateBulkActionButton);
});

function updateBulkActionButton() {
    const checkedBoxes = document.querySelectorAll('.method-checkbox:checked');
    const bulkActionButton = document.getElementById('apply-bulk-action');
    const bulkActionSelect = document.getElementById('bulk-action');
    
    bulkActionButton.disabled = checkedBoxes.length === 0 || bulkActionSelect.value === '';
}

// Bulk action select change
document.getElementById('bulk-action').addEventListener('change', updateBulkActionButton);

// Apply bulk action
document.getElementById('apply-bulk-action').addEventListener('click', function() {
    const checkedBoxes = document.querySelectorAll('.method-checkbox:checked');
    const bulkAction = document.getElementById('bulk-action').value;
    
    if (checkedBoxes.length === 0 || !bulkAction) {
        return;
    }
    
    const form = document.getElementById('bulk-action-form');
    
    // Add hidden inputs for selected IDs
    checkedBoxes.forEach(checkbox => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'shipping_method_ids[]';
        input.value = checkbox.value;
        form.appendChild(input);
    });
    
    // Add status input
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = bulkAction === 'activate' ? '1' : '0';
    form.appendChild(statusInput);
    
    form.submit();
});
</script>
@endpush