@extends('layouts.admin')

@section('title', 'إدارة الصفحات الثابتة')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إدارة الصفحات الثابتة</h3>
                    <div>
                        <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> إضافة صفحة جديدة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('admin.pages.index') }}" class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="البحث بالعنوان أو الرابط..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3">
                                    <select name="status" class="form-select">
                                        <option value="">جميع الحالات</option>
                                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="sort_by" class="form-select">
                                        <option value="sort_order" {{ request('sort_by') === 'sort_order' ? 'selected' : '' }}>الترتيب</option>
                                        <option value="title" {{ request('sort_by') === 'title' ? 'selected' : '' }}>العنوان</option>
                                        <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>تاريخ الإنشاء</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-outline-primary me-2">
                                        <i class="fas fa-search"></i> بحث
                                    </button>
                                    <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i> إلغاء
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Bulk Actions -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form id="bulk-action-form" method="POST" action="{{ route('admin.pages.bulk-update-status') }}">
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

                    <!-- Pages Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="pages-table">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="select-all" class="form-check-input">
                                    </th>
                                    <th width="50">
                                        <i class="fas fa-arrows-alt" title="اسحب لإعادة الترتيب"></i>
                                    </th>
                                    <th>العنوان</th>
                                    <th>الرابط المختصر</th>
                                    <th>الحالة</th>
                                    <th>الترتيب</th>
                                    <th>تاريخ الإنشاء</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody id="sortable-pages">
                                @forelse($pages as $page)
                                <tr data-id="{{ $page->id }}">
                                    <td>
                                        <input type="checkbox" name="page_ids[]" 
                                               value="{{ $page->id }}" class="form-check-input page-checkbox">
                                    </td>
                                    <td class="text-center">
                                        <i class="fas fa-grip-vertical text-muted drag-handle" style="cursor: move;"></i>
                                    </td>
                                    <td>
                                        <strong class="text-primary">{{ $page->title }}</strong>
                                        @if($page->meta_description)
                                            <br><small class="text-muted">{{ Str::limit($page->meta_description, 60) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <code class="bg-light px-2 py-1 rounded">{{ $page->slug }}</code>
                                        <a href="{{ route('pages.show', $page->slug) }}" 
                                           target="_blank" class="btn btn-sm btn-outline-info ms-1" title="معاينة">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.pages.toggle-status', $page) }}" 
                                              style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $page->is_active ? 'btn-success' : 'btn-danger' }}">
                                                @if($page->is_active)
                                                    <i class="fas fa-check"></i> نشط
                                                @else
                                                    <i class="fas fa-times"></i> غير نشط
                                                @endif
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $page->sort_order }}</span>
                                    </td>
                                    <td>
                                        <small>{{ $page->created_at->format('Y-m-d H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.pages.show', $page) }}" 
                                               class="btn btn-sm btn-info" title="عرض">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.pages.edit', $page) }}" 
                                               class="btn btn-sm btn-warning" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" 
                                                    onclick="confirmDelete({{ $page->id }})" title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Delete Form -->
                                        <form id="delete-form-{{ $page->id }}" 
                                              action="{{ route('admin.pages.destroy', $page) }}" 
                                              method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-file-alt fa-3x mb-3"></i>
                                            <p>لا توجد صفحات مسجلة</p>
                                            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
                                                إضافة صفحة جديدة
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($pages->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $pages->links() }}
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
                هل أنت متأكد من حذف هذه الصفحة؟ لا يمكن التراجع عن هذا الإجراء.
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
.drag-handle {
    cursor: move;
}

.sortable-placeholder {
    background-color: #f8f9fa;
    border: 2px dashed #dee2e6;
    height: 60px;
}

.table th {
    border-top: none;
    font-weight: 600;
}

.badge {
    font-size: 0.75em;
}

.btn-group .btn {
    border-radius: 0.25rem;
}

.btn-group .btn:not(:last-child) {
    margin-right: 2px;
}

code {
    font-size: 0.875em;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
let deleteFormId = null;

function confirmDelete(pageId) {
    deleteFormId = pageId;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.getElementById('confirm-delete').addEventListener('click', function() {
    if (deleteFormId) {
        document.getElementById('delete-form-' + deleteFormId).submit();
    }
});

// Select all functionality
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.page-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    updateBulkActionButton();
});

// Individual checkbox change
document.querySelectorAll('.page-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateBulkActionButton);
});

function updateBulkActionButton() {
    const checkedBoxes = document.querySelectorAll('.page-checkbox:checked');
    const bulkActionButton = document.getElementById('apply-bulk-action');
    const bulkActionSelect = document.getElementById('bulk-action');
    
    bulkActionButton.disabled = checkedBoxes.length === 0 || bulkActionSelect.value === '';
}

// Bulk action select change
document.getElementById('bulk-action').addEventListener('change', updateBulkActionButton);

// Apply bulk action
document.getElementById('apply-bulk-action').addEventListener('click', function() {
    const checkedBoxes = document.querySelectorAll('.page-checkbox:checked');
    const bulkAction = document.getElementById('bulk-action').value;
    
    if (checkedBoxes.length === 0 || !bulkAction) {
        return;
    }
    
    const form = document.getElementById('bulk-action-form');
    
    // Add hidden inputs for selected IDs
    checkedBoxes.forEach(checkbox => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'page_ids[]';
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

// Sortable functionality
document.addEventListener('DOMContentLoaded', function() {
    const sortableElement = document.getElementById('sortable-pages');
    
    if (sortableElement) {
        const sortable = Sortable.create(sortableElement, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sortable-placeholder',
            onEnd: function(evt) {
                // Update sort order
                const pages = [];
                const rows = sortableElement.querySelectorAll('tr[data-id]');
                
                rows.forEach((row, index) => {
                    pages.push({
                        id: row.dataset.id,
                        sort_order: index
                    });
                });
                
                // Send AJAX request to update sort order
                fetch('{{ route("admin.pages.update-sort-order") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        pages: pages
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        showAlert('تم تحديث ترتيب الصفحات بنجاح', 'success');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('حدث خطأ في تحديث الترتيب', 'danger');
                });
            }
        });
    }
});

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container-fluid');
    container.insertBefore(alertDiv, container.firstChild);
    
    // Auto dismiss after 3 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}
</script>
@endpush