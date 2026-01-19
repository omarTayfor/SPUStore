@extends('layouts.admin')

@section('title', 'تفاصيل الصفحة: ' . $page->title)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تفاصيل الصفحة: {{ $page->title }}</h3>
                    <div>
                        <a href="{{ route('pages.show', $page->slug) }}" target="_blank" class="btn btn-success me-2">
                            <i class="fas fa-external-link-alt"></i> عرض الصفحة
                        </a>
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Page Content -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">محتوى الصفحة</h5>
                                </div>
                                <div class="card-body">
                                    <div class="page-content">
                                        {!! $page->content !!}
                                    </div>
                                </div>
                            </div>

                            <!-- SEO Preview -->
                            @if($page->meta_description)
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">معاينة نتائج البحث</h5>
                                </div>
                                <div class="card-body">
                                    <div class="search-preview">
                                        <h6 class="text-primary mb-1">{{ $page->title }}</h6>
                                        <div class="text-success small mb-1">{{ route('pages.show', $page->slug) }}</div>
                                        <p class="text-muted small mb-0">{{ $page->meta_description }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <!-- Page Information -->
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">معلومات الصفحة</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>العنوان:</strong><br>
                                        <span>{{ $page->title }}</span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>الرابط المختصر:</strong><br>
                                        <code class="bg-light px-2 py-1 rounded">{{ $page->slug }}</code>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>الحالة:</strong><br>
                                        @if($page->is_active)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check"></i> نشط
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times"></i> غير نشط
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>ترتيب الصفحة:</strong><br>
                                        <span class="badge bg-secondary">{{ $page->sort_order }}</span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>تاريخ الإنشاء:</strong><br>
                                        <small class="text-muted">{{ $page->created_at->format('Y-m-d H:i:s') }}</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>آخر تحديث:</strong><br>
                                        <small class="text-muted">{{ $page->updated_at->format('Y-m-d H:i:s') }}</small>
                                    </div>
                                    
                                    @if($page->meta_description)
                                    <div class="mb-3">
                                        <strong>وصف الصفحة:</strong><br>
                                        <small class="text-muted">{{ $page->meta_description }}</small>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">إجراءات سريعة</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i> تعديل الصفحة
                                        </a>
                                        
                                        <a href="{{ route('pages.show', $page->slug) }}" target="_blank" class="btn btn-success">
                                            <i class="fas fa-external-link-alt"></i> عرض الصفحة
                                        </a>
                                        
                                        <form method="POST" action="{{ route('admin.pages.toggle-status', $page) }}" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-{{ $page->is_active ? 'danger' : 'success' }} w-100">
                                                @if($page->is_active)
                                                    <i class="fas fa-eye-slash"></i> إخفاء الصفحة
                                                @else
                                                    <i class="fas fa-eye"></i> نشر الصفحة
                                                @endif
                                            </button>
                                        </form>
                                        
                                        <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                                            <i class="fas fa-trash"></i> حذف الصفحة
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Page Statistics -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">إحصائيات الصفحة</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <h4 class="text-primary mb-1">{{ strlen(strip_tags($page->content)) }}</h4>
                                                <small class="text-muted">عدد الأحرف</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="text-info mb-1">{{ str_word_count(strip_tags($page->content)) }}</h4>
                                            <small class="text-muted">عدد الكلمات</small>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    
                                    <div class="row text-center">
                                        <div class="col-12">
                                            <small class="text-muted">
                                                وقت القراءة المتوقع: 
                                                <strong>{{ ceil(str_word_count(strip_tags($page->content)) / 200) }} دقيقة</strong>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
                <h5 class="modal-title">تأكيد حذف الصفحة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>تحذير!</strong> أنت على وشك حذف الصفحة "{{ $page->title }}"
                </div>
                <p>هذا الإجراء لا يمكن التراجع عنه. سيتم حذف:</p>
                <ul>
                    <li>محتوى الصفحة بالكامل</li>
                    <li>جميع إعدادات SEO</li>
                    <li>الرابط المختصر</li>
                </ul>
                <p class="mb-0">هل أنت متأكد من المتابعة؟</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" onclick="deletePage()">
                    <i class="fas fa-trash"></i> حذف الصفحة
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="delete-form" action="{{ route('admin.pages.destroy', $page) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('styles')
<style>
.card-header h5 {
    font-size: 1rem;
    font-weight: 600;
}

.page-content {
    line-height: 1.6;
    font-size: 1rem;
}

.page-content h1, .page-content h2, .page-content h3, 
.page-content h4, .page-content h5, .page-content h6 {
    margin-top: 1.5rem;
    margin-bottom: 1rem;
}

.page-content p {
    margin-bottom: 1rem;
}

.page-content img {
    max-width: 100%;
    height: auto;
    border-radius: 0.375rem;
}

.search-preview {
    background-color: #f8f9fa;
    padding: 1rem;
    border-radius: 0.375rem;
    border-left: 4px solid #0d6efd;
}

.badge {
    font-size: 0.75em;
}

code {
    font-size: 0.875em;
}

.border-end {
    border-right: 1px solid #dee2e6 !important;
}
</style>
@endpush

@push('scripts')
<script>
function confirmDelete() {
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function deletePage() {
    document.getElementById('delete-form').submit();
}
</script>
@endpush