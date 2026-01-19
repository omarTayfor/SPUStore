@extends('layouts.admin')

@section('title', 'تعديل الموديل: ' . $carModel->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">✏️ تعديل الموديل: {{ $carModel->name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.car-models.index') }}" class="btn btn-secondary">
                            ⬅️ العودة للقائمة
                        </a>
                    </div>
                </div>

                <form action="{{ route('admin.car-models.update', $carModel) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show">
                                <h6>❌ يرجى تصحيح الأخطاء التالية:</h6>
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="brand_id" class="form-label">
                                        🏷️ البراند <span class="text-danger">*</span>
                                    </label>
                                    <select name="brand_id" id="brand_id" class="form-select @error('brand_id') is-invalid @enderror" required>
                                        <option value="">اختر البراند</option>
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}" 
                                                    {{ (old('brand_id', $carModel->brand_id) == $brand->id) ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('brand_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">البراند الحالي: {{ $carModel->brand->name }}</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">
                                        🚗 اسم الموديل <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" id="name" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $carModel->name) }}" 
                                           placeholder="مثال: Camry, Corolla, Civic" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        🔗 الرابط الحالي: <code>{{ $carModel->slug }}</code>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-warning">
                                    <h6>⚠️ تحذير مهم:</h6>
                                    <ul class="mb-0">
                                        <li>تغيير البراند أو اسم الموديل قد يؤثر على المنتجات المرتبطة</li>
                                        <li>تأكد من صحة البيانات قبل الحفظ</li>
                                        <li>سيتم تحديث الرابط (slug) تلقائياً عند تغيير الاسم</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Model Statistics -->
                        <div class="row mt-4">
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h5>📦 المنتجات المرتبطة</h5>
                                        <h3>{{ $carModel->products()->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h5>📅 الأجيال</h5>
                                        <h3>{{ $carModel->generations()->count() }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h5>📅 تاريخ الإنشاء</h5>
                                        <h3>{{ $carModel->created_at->format('Y-m-d') }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h5>✏️ آخر تحديث</h5>
                                        <h3>{{ $carModel->updated_at->format('Y-m-d') }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                💾 حفظ التغييرات
                            </button>
                            <a href="{{ route('admin.car-models.show', $carModel) }}" class="btn btn-info">
                                👁️ عرض الموديل
                            </a>
                            <a href="{{ route('admin.car-models.index') }}" class="btn btn-secondary">
                                ❌ إلغاء
                            </a>
                        </div>
                    </div>
                </form>

                <!-- Generations Management Section -->
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">📅 إدارة أجيال الموديل</h4>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addGenerationModal">
                            ➕ إضافة جيل جديد
                        </button>
                    </div>
                    <div class="card-body">
                        @if($carModel->generations->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th width="15%">الرقم</th>
                                            <th width="25%">سنوات الإنتاج</th>
                                            <th width="35%">اسم الجيل</th>
                                            <th width="15%">المنتجات</th>
                                            <th width="10%">الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($carModel->generations as $generation)
                                            <tr>
                                                <td><strong>#{{ $generation->id }}</strong></td>
                                                <td>
                                                    <span class="badge bg-secondary px-3 py-2">
                                                        📅 {{ $generation->generation_years }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <strong>{{ $generation->generation_display }}</strong>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info px-3 py-2">
                                                        📦 {{ $generation->products()->count() }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-warning" 
                                                                onclick="editGeneration({{ $generation->id }}, '{{ $generation->generation_years }}', '{{ $generation->generation_display }}')"
                                                                data-bs-toggle="modal" data-bs-target="#editGenerationModal">
                                                            ✏️
                                                        </button>
                                                        @if($generation->products()->count() == 0)
                                                            <form method="POST" action="{{ route('admin.car-generations.destroy', $generation) }}" style="display: inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                                        onclick="return confirm('هل أنت متأكد من حذف هذا الجيل؟')">
                                                                    🗑️
                                                                </button>
                                                            </form>
                                                        @else
                                                            <button type="button" class="btn btn-sm btn-danger" disabled title="لا يمكن حذف جيل مرتبط بمنتجات">
                                                                🗑️
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <div class="text-muted">
                                    <h5>📭 لا توجد أجيال</h5>
                                    <p>لم يتم إضافة أي أجيال لهذا الموديل بعد</p>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGenerationModal">
                                        ➕ إضافة جيل جديد
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Generation Modal -->
<div class="modal fade" id="addGenerationModal" tabindex="-1" aria-labelledby="addGenerationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="addGenerationForm" method="POST" action="{{ route('admin.car-generations.store') }}">
                @csrf
                <input type="hidden" name="brand_id" value="{{ $carModel->brand_id }}">
                <input type="hidden" name="model_id" value="{{ $carModel->id }}">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="addGenerationModalLabel">➕ إضافة جيل جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="add_start_year" class="form-label">سنة البداية <span class="text-danger">*</span></label>
                            <input type="number" name="start_year" id="add_start_year" class="form-control" 
                                   min="1900" max="{{ date('Y') + 5 }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="add_end_year" class="form-label">سنة النهاية <span class="text-danger">*</span></label>
                            <input type="number" name="end_year" id="add_end_year" class="form-control" 
                                   min="1900" max="{{ date('Y') + 5 }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="add_generation_name" class="form-label">اسم الجيل (اختياري)</label>
                        <input type="text" name="generation_name" id="add_generation_name" class="form-control" 
                               placeholder="مثال: الجيل الأول، الجيل المحدث">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">معاينة:</label>
                        <div id="add_generation_preview" class="alert alert-info">
                            سيتم عرض المعاينة بعد إدخال السنوات
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ الجيل</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Generation Modal -->
<div class="modal fade" id="editGenerationModal" tabindex="-1" aria-labelledby="editGenerationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editGenerationForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="brand_id" value="{{ $carModel->brand_id }}">
                <input type="hidden" name="model_id" value="{{ $carModel->id }}">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="editGenerationModalLabel">✏️ تعديل الجيل</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_start_year" class="form-label">سنة البداية <span class="text-danger">*</span></label>
                            <input type="number" name="start_year" id="edit_start_year" class="form-control" 
                                   min="1900" max="{{ date('Y') + 5 }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_end_year" class="form-label">سنة النهاية <span class="text-danger">*</span></label>
                            <input type="number" name="end_year" id="edit_end_year" class="form-control" 
                                   min="1900" max="{{ date('Y') + 5 }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_generation_name" class="form-label">اسم الجيل (اختياري)</label>
                        <input type="text" name="generation_name" id="edit_generation_name" class="form-control" 
                               placeholder="مثال: الجيل الأول، الجيل المحدث">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">معاينة:</label>
                        <div id="edit_generation_preview" class="alert alert-info">
                            سيتم عرض المعاينة بعد إدخال السنوات
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modelName = '{{ $carModel->name }}';
    
    // Add Generation Form
    const addStartYear = document.getElementById('add_start_year');
    const addEndYear = document.getElementById('add_end_year');
    const addGenerationName = document.getElementById('add_generation_name');
    const addPreview = document.getElementById('add_generation_preview');
    
    // Edit Generation Form
    const editStartYear = document.getElementById('edit_start_year');
    const editEndYear = document.getElementById('edit_end_year');
    const editGenerationName = document.getElementById('edit_generation_name');
    const editPreview = document.getElementById('edit_generation_preview');
    
    // Update preview functions
    function updateAddPreview() {
        const startYear = addStartYear.value;
        const endYear = addEndYear.value;
        const generationName = addGenerationName.value.trim();
        
        if (startYear && endYear) {
            const years = `${startYear}-${endYear}`;
            const displayText = generationName ? `${generationName} (${years})` : `${modelName} (${years})`;
            addPreview.innerHTML = `<strong>${displayText}</strong>`;
            addPreview.className = 'alert alert-success';
        } else {
            addPreview.innerHTML = 'سيتم عرض المعاينة بعد إدخال السنوات';
            addPreview.className = 'alert alert-info';
        }
    }
    
    function updateEditPreview() {
        const startYear = editStartYear.value;
        const endYear = editEndYear.value;
        const generationName = editGenerationName.value.trim();
        
        if (startYear && endYear) {
            const years = `${startYear}-${endYear}`;
            const displayText = generationName ? `${generationName} (${years})` : `${modelName} (${years})`;
            editPreview.innerHTML = `<strong>${displayText}</strong>`;
            editPreview.className = 'alert alert-success';
        } else {
            editPreview.innerHTML = 'سيتم عرض المعاينة بعد إدخال السنوات';
            editPreview.className = 'alert alert-info';
        }
    }
    
    // Add event listeners
    [addStartYear, addEndYear, addGenerationName].forEach(element => {
        element.addEventListener('input', updateAddPreview);
        element.addEventListener('change', updateAddPreview);
    });
    
    [editStartYear, editEndYear, editGenerationName].forEach(element => {
        element.addEventListener('input', updateEditPreview);
        element.addEventListener('change', updateEditPreview);
    });
    
    // Year validation
    addStartYear.addEventListener('change', function() {
        if (addEndYear.value && parseInt(this.value) > parseInt(addEndYear.value)) {
            addEndYear.value = this.value;
        }
        addEndYear.min = this.value;
    });
    
    editStartYear.addEventListener('change', function() {
        if (editEndYear.value && parseInt(this.value) > parseInt(editEndYear.value)) {
            editEndYear.value = this.value;
        }
        editEndYear.min = this.value;
    });
});

// Edit generation function
function editGeneration(id, years, display) {
    const yearParts = years.split('-');
    const startYear = yearParts[0];
    const endYear = yearParts[1];
    
    // Extract generation name from display
    const generationName = display.includes('(') ? display.split('(')[0].trim() : '';
    
    // Set form action
    document.getElementById('editGenerationForm').action = `/admin/car-generations/${id}`;
    
    // Fill form fields
    document.getElementById('edit_start_year').value = startYear;
    document.getElementById('edit_end_year').value = endYear;
    document.getElementById('edit_generation_name').value = generationName !== '{{ $carModel->name }}' ? generationName : '';
    
    // Update preview
    const editPreview = document.getElementById('edit_generation_preview');
    editPreview.innerHTML = `<strong>${display}</strong>`;
    editPreview.className = 'alert alert-success';
}
</script>
@endpush