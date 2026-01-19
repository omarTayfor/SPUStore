@extends('layouts.admin')

@section('title', 'تعديل الصفحة: ' . $page->title)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تعديل الصفحة: {{ $page->title }}</h3>
                    <div>
                        <a href="{{ route('pages.show', $page->slug) }}" target="_blank" class="btn btn-success me-2">
                            <i class="fas fa-external-link-alt"></i> عرض الصفحة
                        </a>
                        <button type="button" class="btn btn-info me-2" onclick="previewPage()">
                            <i class="fas fa-eye"></i> معاينة
                        </button>
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.pages.update', $page) }}" id="page-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Title -->
                                <div class="mb-3">
                                    <label for="title" class="form-label">عنوان الصفحة <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $page->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Slug -->
                                <div class="mb-3">
                                    <label for="slug" class="form-label">الرابط المختصر</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ url('/') }}/</span>
                                        <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                               id="slug" name="slug" value="{{ old('slug', $page->slug) }}">
                                        <button type="button" class="btn btn-outline-secondary" onclick="generateSlug()">
                                            <i class="fas fa-sync"></i>
                                        </button>
                                    </div>
                                    <small class="form-text text-muted">
                                        يجب أن يحتوي على أحرف إنجليزية صغيرة وأرقام وشرطات فقط
                                    </small>
                                    @error('slug')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Content -->
                                <div class="mb-3">
                                    <label for="content" class="form-label">محتوى الصفحة <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('content') is-invalid @enderror" 
                                              id="content" name="content" rows="15" required>{{ old('content', $page->content) }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Page Info -->
                                <div class="card mb-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">معلومات الصفحة</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <strong>تاريخ الإنشاء:</strong><br>
                                            <small class="text-muted">{{ $page->created_at->format('Y-m-d H:i') }}</small>
                                        </div>
                                        <div class="mb-2">
                                            <strong>آخر تحديث:</strong><br>
                                            <small class="text-muted">{{ $page->updated_at->format('Y-m-d H:i') }}</small>
                                        </div>
                                        <div class="mb-2">
                                            <strong>الحالة الحالية:</strong><br>
                                            @if($page->is_active)
                                                <span class="badge bg-success">نشط</span>
                                            @else
                                                <span class="badge bg-danger">غير نشط</span>
                                            @endif
                                        </div>
                                        <div>
                                            <strong>الرابط:</strong><br>
                                            <a href="{{ route('pages.show', $page->slug) }}" target="_blank" class="text-decoration-none">
                                                <small>{{ route('pages.show', $page->slug) }}</small>
                                                <i class="fas fa-external-link-alt ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Publish Settings -->
                                <div class="card mb-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">إعدادات النشر</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Status -->
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                       id="is_active" name="is_active" value="1" 
                                                       {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    نشر الصفحة
                                                </label>
                                            </div>
                                            <small class="form-text text-muted">
                                                إذا لم تكن محددة، ستكون الصفحة مخفية عن الزوار
                                            </small>
                                        </div>

                                        <!-- Sort Order -->
                                        <div class="mb-3">
                                            <label for="sort_order" class="form-label">ترتيب الصفحة</label>
                                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                                   id="sort_order" name="sort_order" value="{{ old('sort_order', $page->sort_order) }}" 
                                                   min="0" max="9999">
                                            <small class="form-text text-muted">
                                                الرقم الأصغر يظهر أولاً في القوائم
                                            </small>
                                            @error('sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- SEO Settings -->
                                <div class="card mb-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">إعدادات SEO</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Meta Description -->
                                        <div class="mb-3">
                                            <label for="meta_description" class="form-label">وصف الصفحة</label>
                                            <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                                      id="meta_description" name="meta_description" rows="3" 
                                                      maxlength="500" placeholder="وصف مختصر للصفحة يظهر في نتائج البحث">{{ old('meta_description', $page->meta_description) }}</textarea>
                                            <small class="form-text text-muted">
                                                <span id="meta-count">0</span>/500 حرف
                                            </small>
                                            @error('meta_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> حفظ التغييرات
                                            </button>
                                            <button type="button" class="btn btn-outline-info" onclick="previewPage()">
                                                <i class="fas fa-eye"></i> معاينة
                                            </button>
                                            <a href="{{ route('pages.show', $page->slug) }}" target="_blank" class="btn btn-outline-success">
                                                <i class="fas fa-external-link-alt"></i> عرض الصفحة
                                            </a>
                                            <a href="{{ route('admin.pages.show', $page) }}" class="btn btn-outline-info">
                                                <i class="fas fa-info-circle"></i> تفاصيل الصفحة
                                            </a>
                                            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">
                                                <i class="fas fa-times"></i> إلغاء
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">معاينة الصفحة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="preview-content">
                    <!-- Preview content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<style>
.card-header h5 {
    font-size: 1rem;
    font-weight: 600;
}

.form-label {
    font-weight: 500;
}

.text-danger {
    color: #dc3545 !important;
}

.input-group-text {
    background-color: #f8f9fa;
    border-color: #ced4da;
}

#preview-content {
    max-height: 70vh;
    overflow-y: auto;
    padding: 1rem;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    background-color: #fff;
}

.note-editor {
    border: 1px solid #ced4da;
}

.note-editor.note-frame .note-editing-area .note-editable {
    min-height: 300px;
}

.badge {
    font-size: 0.75em;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/lang/summernote-ar-AR.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Summernote rich text editor
    $('#content').summernote({
        height: 300,
        lang: 'ar-AR',
        direction: 'rtl',
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onInit: function() {
                $('.note-editor').addClass('rtl');
            }
        }
    });

    // Meta description character counter
    const metaTextarea = document.getElementById('meta_description');
    const metaCounter = document.getElementById('meta-count');
    
    function updateMetaCounter() {
        const count = metaTextarea.value.length;
        metaCounter.textContent = count;
        
        if (count > 450) {
            metaCounter.style.color = '#dc3545';
        } else if (count > 400) {
            metaCounter.style.color = '#ffc107';
        } else {
            metaCounter.style.color = '#6c757d';
        }
    }
    
    metaTextarea.addEventListener('input', updateMetaCounter);
    updateMetaCounter(); // Initial count
});

function generateSlug() {
    const title = document.getElementById('title').value;
    if (!title) return;
    
    fetch('{{ route("admin.pages.generate-slug") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            title: title,
            current_id: {{ $page->id }}
        })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('slug').value = data.slug;
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function previewPage() {
    const title = document.getElementById('title').value;
    const content = $('#content').summernote('code');
    const metaDescription = document.getElementById('meta_description').value;
    
    if (!title || !content) {
        alert('يرجى إدخال العنوان والمحتوى أولاً');
        return;
    }
    
    const previewContent = `
        <div class="page-preview">
            <h1 class="mb-3">${title}</h1>
            ${metaDescription ? `<p class="text-muted mb-4"><em>${metaDescription}</em></p>` : ''}
            <div class="content">
                ${content}
            </div>
        </div>
    `;
    
    document.getElementById('preview-content').innerHTML = previewContent;
    new bootstrap.Modal(document.getElementById('previewModal')).show();
}

// Form validation
document.getElementById('page-form').addEventListener('submit', function(e) {
    const title = document.getElementById('title').value.trim();
    const content = $('#content').summernote('code').trim();
    
    if (!title) {
        e.preventDefault();
        alert('يرجى إدخال عنوان الصفحة');
        document.getElementById('title').focus();
        return;
    }
    
    if (!content || content === '<p><br></p>') {
        e.preventDefault();
        alert('يرجى إدخال محتوى الصفحة');
        $('#content').summernote('focus');
        return;
    }
});
</script>
@endpush