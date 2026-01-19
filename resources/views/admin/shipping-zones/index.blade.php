@extends('layouts.admin')

@section('title', 'إدارة مناطق الشحن')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إدارة مناطق الشحن</h3>
                    <a href="{{ route('admin.shipping-zones.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إضافة منطقة شحن جديدة
                    </a>
                </div>

                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('admin.shipping-zones.index') }}" class="row g-3">
                                <div class="col-md-3">
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="البحث بالاسم أو الدولة..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-select">
                                        <option value="">جميع الحالات</option>
                                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="country" class="form-select">
                                        <option value="">جميع الدول</option>
                                        @foreach($allCountries as $country)
                                            <option value="{{ $country }}" {{ request('country') === $country ? 'selected' : '' }}>
                                                {{ $country }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="sort_by" class="form-select">
                                        <option value="sort_order" {{ request('sort_by') === 'sort_order' ? 'selected' : '' }}>الترتيب</option>
                                        <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>الاسم</option>
                                        <option value="shipping_cost" {{ request('sort_by') === 'shipping_cost' ? 'selected' : '' }}>التكلفة</option>
                                        <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>تاريخ الإنشاء</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-outline-primary me-2">
                                        <i class="fas fa-search"></i> بحث
                                    </button>
                                    <a href="{{ route('admin.shipping-zones.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i> إلغاء
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Bulk Actions -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form id="bulk-action-form" method="POST" action="{{ route('admin.shipping-zones.bulk-update-status') }}">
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

                    <!-- Shipping Zones Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="select-all" class="form-check-input">
                                    </th>
                                    <th>الترتيب</th>
                                    <th>الاسم</th>
                                    <th>الدول</th>
                                    <th>المدن</th>
                                    <th>تكلفة الشحن</th>
                                    <th>طرق الشحن</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody id="sortable-zones">
                                @forelse($shippingZones as $zone)
                                <tr data-zone-id="{{ $zone->id }}">
                                    <td>
                                        <input type="checkbox" name="zone_ids[]" 
                                               value="{{ $zone->id }}" class="form-check-input zone-checkbox">
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $zone->sort_order }}</span>
                                        <i class="fas fa-grip-vertical text-muted ms-2" style="cursor: move;" title="اسحب لإعادة الترتيب"></i>
                                    </td>
                                    <td>
                                        <strong>{{ $zone->name }}</strong>
                                        @if($zone->description)
                                            <br><small class="text-muted">{{ Str::limit($zone->description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($zone->countries && count($zone->countries) > 0)
                                            @foreach(array_slice($zone->countries, 0, 3) as $country)
                                                <span class="badge bg-success me-1 mb-1">{{ $country }}</span>
                                            @endforeach
                                            @if(count($zone->countries) > 3)
                                                <span class="badge bg-light text-dark">+{{ count($zone->countries) - 3 }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">لا توجد دول</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($zone->cities && count($zone->cities) > 0)
                                            @foreach(array_slice($zone->cities, 0, 2) as $city)
                                                <span class="badge bg-info me-1 mb-1">{{ $city }}</span>
                                            @endforeach
                                            @if(count($zone->cities) > 2)
                                                <span class="badge bg-light text-dark">+{{ count($zone->cities) - 2 }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">جميع المدن</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary fs-6">{{ number_format($zone->shipping_cost, 2) }} ريال</span>
                                    </td>
                                    <td>
                                        @if($zone->shippingMethods && $zone->shippingMethods->count() > 0)
                                            <span class="badge bg-warning text-dark">{{ $zone->shippingMethods->count() }} طريقة</span>
                                        @else
                                            <span class="badge bg-light text-dark">لا توجد طرق</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.shipping-zones.toggle-status', $zone) }}" 
                                              style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $zone->is_active ? 'btn-success' : 'btn-danger' }}">
                                                {{ $zone->is_active ? 'نشط' : 'غير نشط' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.shipping-zones.show', $zone) }}" 
                                               class="btn btn-sm btn-info" title="عرض">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.shipping-zones.edit', $zone) }}" 
                                               class="btn btn-sm btn-warning" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" 
                                                    onclick="confirmDelete({{ $zone->id }})" title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Delete Form -->
                                        <form id="delete-form-{{ $zone->id }}" 
                                              action="{{ route('admin.shipping-zones.destroy', $zone) }}" 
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
                                            <i class="fas fa-map-marker-alt fa-3x mb-3"></i>
                                            <p>لا توجد مناطق شحن مسجلة</p>
                                            <a href="{{ route('admin.shipping-zones.create') }}" class="btn btn-primary">
                                                إضافة منطقة شحن جديدة
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($shippingZones->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $shippingZones->links() }}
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
                هل أنت متأكد من حذف منطقة الشحن هذه؟ لا يمكن التراجع عن هذا الإجراء.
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
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
let deleteFormId = null;

function confirmDelete(zoneId) {
    deleteFormId = zoneId;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.getElementById('confirm-delete').addEventListener('click', function() {
    if (deleteFormId) {
        document.getElementById('delete-form-' + deleteFormId).submit();
    }
});

// Select all functionality
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.zone-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    updateBulkActionButton();
});

// Individual checkbox change
document.querySelectorAll('.zone-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateBulkActionButton);
});

function updateBulkActionButton() {
    const checkedBoxes = document.querySelectorAll('.zone-checkbox:checked');
    const bulkActionButton = document.getElementById('apply-bulk-action');
    const bulkActionSelect = document.getElementById('bulk-action');
    
    bulkActionButton.disabled = checkedBoxes.length === 0 || bulkActionSelect.value === '';
}

// Bulk action select change
document.getElementById('bulk-action').addEventListener('change', updateBulkActionButton);

// Apply bulk action
document.getElementById('apply-bulk-action').addEventListener('click', function() {
    const checkedBoxes = document.querySelectorAll('.zone-checkbox:checked');
    const bulkAction = document.getElementById('bulk-action').value;
    
    if (checkedBoxes.length === 0 || !bulkAction) {
        return;
    }
    
    const form = document.getElementById('bulk-action-form');
    
    // Add hidden inputs for selected IDs
    checkedBoxes.forEach(checkbox => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'zone_ids[]';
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

// Sortable functionality for reordering zones
const sortable = Sortable.create(document.getElementById('sortable-zones'), {
    handle: '.fa-grip-vertical',
    animation: 150,
    onEnd: function(evt) {
        const zoneIds = [];
        document.querySelectorAll('#sortable-zones tr[data-zone-id]').forEach(row => {
            zoneIds.push(row.dataset.zoneId);
        });
        
        // Send AJAX request to update sort order
        fetch('{{ route("admin.shipping-zones.update-sort-order") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                zone_ids: zoneIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update sort order badges
                document.querySelectorAll('#sortable-zones tr[data-zone-id]').forEach((row, index) => {
                    const badge = row.querySelector('.badge.bg-secondary');
                    if (badge) {
                        badge.textContent = index + 1;
                    }
                });
            }
        })
        .catch(error => {
            console.error('Error updating sort order:', error);
        });
    }
});
</script>
@endpush