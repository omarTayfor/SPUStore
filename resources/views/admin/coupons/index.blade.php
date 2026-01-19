@extends('layouts.admin')

@section('title', 'إدارة الكوبونات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إدارة الكوبونات</h3>
                    <div>
                        <a href="{{ route('admin.coupons.statistics') }}" class="btn btn-info me-2">
                            <i class="fas fa-chart-bar"></i> الإحصائيات
                        </a>
                        <a href="{{ route('admin.coupons.reports') }}" class="btn btn-warning me-2">
                            <i class="fas fa-file-chart-line"></i> التقارير
                        </a>
                        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> إضافة كوبون جديد
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('admin.coupons.index') }}" class="row g-3">
                                <div class="col-md-3">
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="البحث بكود الكوبون..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-select">
                                        <option value="">جميع الحالات</option>
                                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="validity" class="form-select">
                                        <option value="">جميع الصلاحيات</option>
                                        <option value="valid" {{ request('validity') === 'valid' ? 'selected' : '' }}>صالح</option>
                                        <option value="expired" {{ request('validity') === 'expired' ? 'selected' : '' }}>منتهي الصلاحية</option>
                                        <option value="not_started" {{ request('validity') === 'not_started' ? 'selected' : '' }}>لم يبدأ</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="type" class="form-select">
                                        <option value="">جميع الأنواع</option>
                                        <option value="fixed" {{ request('type') === 'fixed' ? 'selected' : '' }}>مبلغ ثابت</option>
                                        <option value="percentage" {{ request('type') === 'percentage' ? 'selected' : '' }}>نسبة مئوية</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-outline-primary me-2">
                                        <i class="fas fa-search"></i> بحث
                                    </button>
                                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i> إلغاء
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Bulk Actions -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form id="bulk-action-form" method="POST" action="{{ route('admin.coupons.bulk-update-status') }}">
                                @csrf
                                <div class="d-flex align-items-center">
                                    <select id="bulk-action" class="form-select me-2" style="width: auto;">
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

                    <!-- Coupons Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="select-all" class="form-check-input">
                                    </th>
                                    <th>الكود</th>
                                    <th>النوع</th>
                                    <th>القيمة</th>
                                    <th>الحد الأدنى</th>
                                    <th>الاستخدام</th>
                                    <th>الصلاحية</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($coupons as $coupon)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="coupon_ids[]" 
                                               value="{{ $coupon->id }}" class="form-check-input coupon-checkbox">
                                    </td>
                                    <td>
                                        <strong class="text-primary">{{ $coupon->code }}</strong>
                                        @if($coupon->starts_at)
                                            <br><small class="text-muted">
                                                يبدأ: {{ $coupon->starts_at->format('Y-m-d') }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($coupon->type === 'fixed')
                                            <span class="badge bg-success">مبلغ ثابت</span>
                                        @else
                                            <span class="badge bg-info">نسبة مئوية</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>
                                            @if($coupon->type === 'fixed')
                                                {{ number_format($coupon->value, 2) }} ريال
                                            @else
                                                {{ number_format($coupon->value, 1) }}%
                                            @endif
                                        </strong>
                                    </td>
                                    <td>
                                        @if($coupon->minimum_amount > 0)
                                            {{ number_format($coupon->minimum_amount, 2) }} ريال
                                        @else
                                            <span class="text-muted">لا يوجد</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2">{{ $coupon->used_count }}</span>
                                            @if($coupon->usage_limit)
                                                <span class="text-muted">/ {{ $coupon->usage_limit }}</span>
                                                <div class="progress ms-2" style="width: 60px; height: 8px;">
                                                    <div class="progress-bar" role="progressbar" 
                                                         style="width: {{ $coupon->usage_percentage }}%"
                                                         aria-valuenow="{{ $coupon->usage_percentage }}" 
                                                         aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            @else
                                                <span class="text-muted">/ ∞</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($coupon->expires_at)
                                            @if($coupon->expires_at->isPast())
                                                <span class="badge bg-danger">منتهي</span>
                                                <br><small class="text-muted">{{ $coupon->expires_at->format('Y-m-d') }}</small>
                                            @elseif($coupon->expires_at->diffInDays() <= 7)
                                                <span class="badge bg-warning text-dark">ينتهي قريباً</span>
                                                <br><small class="text-muted">{{ $coupon->expires_at->format('Y-m-d') }}</small>
                                            @else
                                                <span class="badge bg-success">صالح</span>
                                                <br><small class="text-muted">{{ $coupon->expires_at->format('Y-m-d') }}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-primary">دائم</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.coupons.toggle-status', $coupon) }}" 
                                              style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $coupon->is_active ? 'btn-success' : 'btn-danger' }}">
                                                {{ $coupon->status_text }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.coupons.show', $coupon) }}" 
                                               class="btn btn-sm btn-info" title="عرض">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.coupons.edit', $coupon) }}" 
                                               class="btn btn-sm btn-warning" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($coupon->used_count == 0)
                                                <button type="button" class="btn btn-sm btn-danger" 
                                                        onclick="confirmDelete({{ $coupon->id }})" title="حذف">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        </div>

                                        <!-- Delete Form -->
                                        <form id="delete-form-{{ $coupon->id }}" 
                                              action="{{ route('admin.coupons.destroy', $coupon) }}" 
                                              method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-ticket-alt fa-3x mb-3"></i>
                                            <p>لا توجد كوبونات مسجلة</p>
                                            <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
                                                إضافة كوبون جديد
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($coupons->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $coupons->links() }}
                    </div>
                    @endif
                </div>
            </div>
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
                هل أنت متأكد من حذف هذا الكوبون؟ لا يمكن التراجع عن هذا الإجراء.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" id="confirm-delete">حذف</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let deleteFormId = null;

function confirmDelete(couponId) {
    deleteFormId = couponId;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.getElementById('confirm-delete').addEventListener('click', function() {
    if (deleteFormId) {
        document.getElementById('delete-form-' + deleteFormId).submit();
    }
});

// Select all functionality
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.coupon-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    updateBulkActionButton();
});

// Individual checkbox change
document.querySelectorAll('.coupon-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateBulkActionButton);
});

function updateBulkActionButton() {
    const checkedBoxes = document.querySelectorAll('.coupon-checkbox:checked');
    const bulkActionButton = document.getElementById('apply-bulk-action');
    const bulkActionSelect = document.getElementById('bulk-action');
    
    bulkActionButton.disabled = checkedBoxes.length === 0 || bulkActionSelect.value === '';
}

// Bulk action select change
document.getElementById('bulk-action').addEventListener('change', updateBulkActionButton);

// Apply bulk action
document.getElementById('apply-bulk-action').addEventListener('click', function() {
    const checkedBoxes = document.querySelectorAll('.coupon-checkbox:checked');
    const bulkAction = document.getElementById('bulk-action').value;
    
    if (checkedBoxes.length === 0 || !bulkAction) {
        return;
    }
    
    const form = document.getElementById('bulk-action-form');
    
    // Add hidden inputs for selected IDs
    checkedBoxes.forEach(checkbox => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'coupon_ids[]';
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