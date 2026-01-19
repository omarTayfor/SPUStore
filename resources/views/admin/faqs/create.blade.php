@extends('layouts.admin')

@section('title', 'إضافة سؤال شائع جديد')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">إضافة سؤال شائع جديد</h1>
            <p class="text-muted">إضافة سؤال جديد إلى قائمة الأسئلة الشائعة</p>
        </div>
        <div>
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Form -->
        <div class="col-lg-8">
            <form method="POST" action="{{ route('admin.faqs.store') }}" id="faq-form">
                @csrf
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">معلومات السؤال الشائع</h5>
                    </div>
                    <div class="card-body">
                        <!-- Question -->
                        <div class="mb-3">
                            <label for="question" class="form-label">
                                السؤال <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('question') is-invalid @enderror" 
                                      id="question" name="question" rows="3" 
                                      placeholder="اكتب السؤال هنا..." 
                                      maxlength="500" required>{{ old('question') }}</textarea>
                            <div class="form-text">
                                <span id="question-count">0</span> / 500 حرف
                            </div>
                            @error('question')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Answer -->
                        <div class="mb-3">
                            <label for="answer" class="form-label">
                                الجواب <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('answer') is-invalid @enderror" 
                                      id="answer" name="answer" rows="8" 
                                      placeholder="اكتب الجواب هنا..." required>{{ old('answer') }}</textarea>
                            <div class="form-text">يمكنك استخدام HTML للتنسيق</div>
                            @error('answer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Sort Order -->
                        <div class="mb-3">
                            <label for="sort_order" class="form-label">ترتيب العرض</label>
                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                   id="sort_order" name="sort_order" 
                                   value="{{ old('sort_order', $nextSortOrder) }}" 
                                   min="0" max="9999">
                            <div class="form-text">
                                الأسئلة ذات الترتيب الأقل تظهر أولاً. الترتيب المقترح: {{ $nextSortOrder }}
                            </div>
                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card mt-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> حفظ السؤال
                                </button>
                                <button type="button" class="btn btn-outline-info" onclick="previewFAQ()">
                                    <i class="fas fa-eye"></i> معاينة
                                </button>
                            </div>
                            <div>
                                <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> إلغاء
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Publishing Options -->
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">خيارات النشر</h6>
                </div>
                <div class="card-body">
                    <!-- Status -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" 
                                   name="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                نشط (يظهر للزوار)
                            </label>
                        </div>
                        <small class="text-muted">
                            إذا كان غير نشط، لن يظهر السؤال في صفحة الأسئلة الشائعة
                        </small>
                    </div>
                </div>
            </div>

            <!-- Tips -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">نصائح للكتابة</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small">
                        <li class="mb-2">
                            <i class="fas fa-lightbulb text-warning me-2"></i>
                            اكتب السؤال بوضوح وبساطة
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            قدم إجابة شاملة ومفيدة
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-sort-numeric-down text-info me-2"></i>
                            استخدم الترتيب لتنظيم الأسئلة حسب الأهمية
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-code text-primary me-2"></i>
                            يمكنك استخدام HTML في الجواب للتنسيق
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">إجراءات سريعة</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCommonHTML('bold')">
                            <i class="fas fa-bold"></i> نص عريض
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCommonHTML('italic')">
                            <i class="fas fa-italic"></i> نص مائل
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCommonHTML('list')">
                            <i class="fas fa-list"></i> قائمة
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCommonHTML('link')">
                            <i class="fas fa-link"></i> رابط
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">معاينة السؤال الشائع</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="preview-content">
                <!-- Preview content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.form-text {
    font-size: 0.875rem;
}

.card-title {
    font-weight: 600;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

#question-count {
    font-weight: 500;
}

.list-unstyled li {
    display: flex;
    align-items: center;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counter for question
    const questionTextarea = document.getElementById('question');
    const questionCount = document.getElementById('question-count');
    
    function updateQuestionCount() {
        const count = questionTextarea.value.length;
        questionCount.textContent = count;
        
        if (count > 450) {
            questionCount.style.color = '#dc3545';
        } else if (count > 400) {
            questionCount.style.color = '#ffc107';
        } else {
            questionCount.style.color = '#6c757d';
        }
    }
    
    questionTextarea.addEventListener('input', updateQuestionCount);
    updateQuestionCount(); // Initial count
    
    // Form validation
    const form = document.getElementById('faq-form');
    form.addEventListener('submit', function(e) {
        const question = document.getElementById('question').value.trim();
        const answer = document.getElementById('answer').value.trim();
        
        if (!question) {
            e.preventDefault();
            showAlert('danger', 'يرجى إدخال السؤال');
            document.getElementById('question').focus();
            return;
        }
        
        if (!answer) {
            e.preventDefault();
            showAlert('danger', 'يرجى إدخال الجواب');
            document.getElementById('answer').focus();
            return;
        }
        
        if (question.length > 500) {
            e.preventDefault();
            showAlert('danger', 'السؤال يجب أن يكون أقل من 500 حرف');
            document.getElementById('question').focus();
            return;
        }
    });
});

function previewFAQ() {
    const question = document.getElementById('question').value.trim();
    const answer = document.getElementById('answer').value.trim();
    
    if (!question || !answer) {
        showAlert('warning', 'يرجى إدخال السؤال والجواب للمعاينة');
        return;
    }
    
    fetch('{{ route("admin.faqs.preview") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            question: question,
            answer: answer
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('preview-content').innerHTML = data.html;
            const modal = new bootstrap.Modal(document.getElementById('previewModal'));
            modal.show();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'حدث خطأ في المعاينة');
    });
}

function addCommonHTML(type) {
    const answerTextarea = document.getElementById('answer');
    const start = answerTextarea.selectionStart;
    const end = answerTextarea.selectionEnd;
    const selectedText = answerTextarea.value.substring(start, end);
    
    let htmlToInsert = '';
    
    switch (type) {
        case 'bold':
            htmlToInsert = `<strong>${selectedText || 'نص عريض'}</strong>`;
            break;
        case 'italic':
            htmlToInsert = `<em>${selectedText || 'نص مائل'}</em>`;
            break;
        case 'list':
            htmlToInsert = `<ul>\n<li>العنصر الأول</li>\n<li>العنصر الثاني</li>\n<li>العنصر الثالث</li>\n</ul>`;
            break;
        case 'link':
            const url = prompt('أدخل الرابط:');
            if (url) {
                htmlToInsert = `<a href="${url}" target="_blank">${selectedText || 'نص الرابط'}</a>`;
            }
            break;
    }
    
    if (htmlToInsert) {
        const newValue = answerTextarea.value.substring(0, start) + htmlToInsert + answerTextarea.value.substring(end);
        answerTextarea.value = newValue;
        answerTextarea.focus();
        
        // Set cursor position after inserted HTML
        const newCursorPos = start + htmlToInsert.length;
        answerTextarea.setSelectionRange(newCursorPos, newCursorPos);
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