@extends('layouts.admin')

@section('title', 'إدارة الأسئلة الشائعة')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">إدارة الأسئلة الشائعة</h1>
            <p class="text-muted">إدارة وتنظيم الأسئلة الشائعة للموقع</p>
        </div>
        <div>
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة سؤال جديد
            </a>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.faqs.index') }}" class="row g-3">
                <!-- Search -->
                <div class="col-md-4">
                    <label for="search" class="form-label">البحث</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="البحث في الأسئلة والأجوبة...">
                </div>

                <!-- Status Filter -->
                <div class="col-md-3">
                    <label for="status" class="form-label">الحالة</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">جميع الحالات</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>

                <!-- Sort By -->
                <div class="col-md-2">
                    <label for="sort_by" class="form-label">ترتيب حسب</label>
                    <select class="form-select" id="sort_by" name="sort_by">
                        <option value="sort_order" {{ request('sort_by') === 'sort_order' ? 'selected' : '' }}>الترتيب</option>
                        <option value="question" {{ request('sort_by') === 'question' ? 'selected' : '' }}>السؤال</option>
                        <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>تاريخ الإنشاء</option>
                        <option value="updated_at" {{ request('sort_by') === 'updated_at' ? 'selected' : '' }}>تاريخ التحديث</option>
                    </select>
                </div>

                <!-- Sort Direction -->
                <div class="col-md-2">
                    <label for="sort_direction" class="form-label">الاتجاه</label>
                    <select class="form-select" id="sort_direction" name="sort_direction">
                        <option value="asc" {{ request('sort_direction') === 'asc' ? 'selected' : '' }}>تصاعدي</option>
                        <option value="desc" {{ request('sort_direction') === 'desc' ? 'selected' : '' }}>تنازلي</option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="card mb-4" id="bulk-actions" style="display: none;">
        <div class="card-body">
            <form id="bulk-form" method="POST" action="{{ route('admin.faqs.bulk-update-status') }}">
                @csrf
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <span id="selected-count">0</span> عنصر محدد
                    </div>
                    <div class="col-md-6 text-end">
                        <button type="button" class="btn btn-success btn-sm" onclick="bulkUpdateStatus('active')">
                            <i class="fas fa-check"></i> تفعيل المحدد
                        </button>
                        <button type="button" class="btn btn-warning btn-sm" onclick="bulkUpdateStatus('inactive')">
                            <i class="fas fa-times"></i> إلغاء تفعيل المحدد
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="clearSelection()">
                            <i class="fas fa-times"></i> إلغاء التحديد
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- FAQs Table -->
    <div class="card">
        <div class="card-body">
            @if($faqs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="select-all" class="form-check-input">
                                </th>
                                <th width="80">الترتيب</th>
                                <th>السؤال</th>
                                <th width="120">الحالة</th>
                                <th width="150">تاريخ الإنشاء</th>
                                <th width="200">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="sortable-faqs">
                            @foreach($faqs as $faq)
                                <tr data-id="{{ $faq->id }}">
                                    <td>
                                        <input type="checkbox" class="form-check-input faq-checkbox" 
                                               value="{{ $faq->id }}">
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary drag-handle" style="cursor: move;">
                                            <i class="fas fa-grip-vertical"></i> {{ $faq->sort_order }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ Str::limit($faq->question, 80) }}</div>
                                        <small class="text-muted">{{ Str::limit(strip_tags($faq->answer), 100) }}</small>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.faqs.toggle-status', $faq) }}" 
                                              style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $faq->is_active ? 'btn-success' : 'btn-secondary' }}">
                                                <i class="fas fa-{{ $faq->is_active ? 'check' : 'times' }}"></i>
                                                {{ $faq->is_active ? 'نشط' : 'غير نشط' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <small>{{ $faq->created_at->format('Y-m-d H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.faqs.show', $faq) }}" 
                                               class="btn btn-sm btn-outline-info" title="عرض">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.faqs.edit', $faq) }}" 
                                               class="btn btn-sm btn-outline-primary" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" 
                                                    onclick="duplicateFAQ({{ $faq->id }})" title="نسخ">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                                    onclick="deleteFAQ({{ $faq->id }})" title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        عرض {{ $faqs->firstItem() }} إلى {{ $faqs->lastItem() }} من أصل {{ $faqs->total() }} سؤال
                    </div>
                    <div>
                        {{ $faqs->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                    <h5>لا توجد أسئلة شائعة</h5>
                    <p class="text-muted">ابدأ بإضافة أول سؤال شائع</p>
                    <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إضافة سؤال جديد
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
                هل أنت متأكد من حذف هذا السؤال الشائع؟ لا يمكن التراجع عن هذا الإجراء.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form id="delete-form" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">حذف</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.css" rel="stylesheet">
<style>
.drag-handle {
    cursor: move !important;
}

.sortable-ghost {
    opacity: 0.4;
}

.sortable-chosen {
    background-color: #f8f9fa;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}

.btn-group .btn {
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize sortable
    const sortableElement = document.getElementById('sortable-faqs');
    if (sortableElement) {
        new Sortable(sortableElement, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            onEnd: function(evt) {
                updateSortOrder();
            }
        });
    }

    // Select all functionality
    const selectAllCheckbox = document.getElementById('select-all');
    const faqCheckboxes = document.querySelectorAll('.faq-checkbox');
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            faqCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });
    }

    // Individual checkbox functionality
    faqCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateBulkActions();
            
            // Update select all checkbox
            const checkedCount = document.querySelectorAll('.faq-checkbox:checked').length;
            selectAllCheckbox.checked = checkedCount === faqCheckboxes.length;
            selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < faqCheckboxes.length;
        });
    });
});

function updateSortOrder() {
    const rows = document.querySelectorAll('#sortable-faqs tr');
    const faqIds = Array.from(rows).map(row => row.dataset.id);
    
    fetch('{{ route("admin.faqs.update-sort-order") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            faq_ids: faqIds
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update sort order numbers in the UI
            rows.forEach((row, index) => {
                const badge = row.querySelector('.drag-handle');
                badge.innerHTML = `<i class="fas fa-grip-vertical"></i> ${index + 1}`;
            });
            
            showAlert('success', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'حدث خطأ في تحديث الترتيب');
    });
}

function updateBulkActions() {
    const checkedBoxes = document.querySelectorAll('.faq-checkbox:checked');
    const bulkActions = document.getElementById('bulk-actions');
    const selectedCount = document.getElementById('selected-count');
    
    if (checkedBoxes.length > 0) {
        bulkActions.style.display = 'block';
        selectedCount.textContent = checkedBoxes.length;
    } else {
        bulkActions.style.display = 'none';
    }
}

function bulkUpdateStatus(status) {
    const checkedBoxes = document.querySelectorAll('.faq-checkbox:checked');
    const faqIds = Array.from(checkedBoxes).map(cb => cb.value);
    
    if (faqIds.length === 0) {
        showAlert('warning', 'يرجى تحديد عنصر واحد على الأقل');
        return;
    }
    
    const form = document.getElementById('bulk-form');
    
    // Add hidden inputs
    faqIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'faq_ids[]';
        input.value = id;
        form.appendChild(input);
    });
    
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = status;
    form.appendChild(statusInput);
    
    form.submit();
}

function clearSelection() {
    document.querySelectorAll('.faq-checkbox').forEach(cb => cb.checked = false);
    document.getElementById('select-all').checked = false;
    document.getElementById('select-all').indeterminate = false;
    updateBulkActions();
}

function deleteFAQ(faqId) {
    const deleteForm = document.getElementById('delete-form');
    deleteForm.action = `/admin/faqs/${faqId}`;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function duplicateFAQ(faqId) {
    if (confirm('هل تريد نسخ هذا السؤال الشائع؟')) {
        window.location.href = `/admin/faqs/${faqId}/duplicate`;
    }
}

function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.querySelector('.container-fluid').insertBefore(alertDiv, document.querySelector('.container-fluid').firstChild);
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}
</script>
@endpush