@extends('layouts.admin')

@section('title', 'تعديل الجيل')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">✏️ تعديل الجيل</h3>
                    <a href="{{ route('admin.car-generations.index') }}" class="btn btn-secondary">
                        ↩️ العودة للقائمة
                    </a>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.car-generations.update', $carGeneration) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Brand Selection -->
                            <div class="col-md-6 mb-3">
                                <label for="brand_id" class="form-label">
                                    🏷️ البراند <span class="text-danger">*</span>
                                </label>
                                <select name="brand_id" id="brand_id" class="form-control @error('brand_id') is-invalid @enderror" required>
                                    <option value="">اختر البراند</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ (old('brand_id', $carGeneration->brand_id) == $brand->id) ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Model Selection -->
                            <div class="col-md-6 mb-3">
                                <label for="model_id" class="form-label">
                                    🚗 الموديل <span class="text-danger">*</span>
                                </label>
                                <select name="model_id" id="model_id" class="form-control @error('model_id') is-invalid @enderror" required>
                                    <option value="">اختر الموديل</option>
                                    @foreach($models as $model)
                                        <option value="{{ $model->id }}" {{ (old('model_id', $carGeneration->model_id) == $model->id) ? 'selected' : '' }}>
                                            {{ $model->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('model_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Start Year -->
                            <div class="col-md-6 mb-3">
                                <label for="start_year" class="form-label">
                                    📅 سنة البداية <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="start_year" id="start_year" 
                                       class="form-control @error('start_year') is-invalid @enderror"
                                       value="{{ old('start_year', $carGeneration->start_year) }}" 
                                       min="1900" max="{{ date('Y') + 5 }}" required>
                                @error('start_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- End Year -->
                            <div class="col-md-6 mb-3">
                                <label for="end_year" class="form-label">
                                    📅 سنة النهاية <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="end_year" id="end_year" 
                                       class="form-control @error('end_year') is-invalid @enderror"
                                       value="{{ old('end_year', $carGeneration->end_year) }}" 
                                       min="1900" max="{{ date('Y') + 5 }}" required>
                                @error('end_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Generation Name -->
                        <div class="mb-3">
                            <label for="generation_name" class="form-label">
                                🏷️ اسم الجيل (اختياري)
                            </label>
                            @php
                                // Extract generation name from display text
                                $generationName = '';
                                if ($carGeneration->generation_display) {
                                    $pattern = '/^(.+?)\s*\(\d{4}-\d{4}\)$/';
                                    if (preg_match($pattern, $carGeneration->generation_display, $matches)) {
                                        $extractedName = trim($matches[1]);
                                        // Only use it if it's different from the model name
                                        if ($extractedName !== $carGeneration->model->name) {
                                            $generationName = $extractedName;
                                        }
                                    }
                                }
                            @endphp
                            <input type="text" name="generation_name" id="generation_name" 
                                   class="form-control @error('generation_name') is-invalid @enderror"
                                   value="{{ old('generation_name', $generationName) }}" 
                                   placeholder="مثال: الجيل الأول، الجيل المحدث، إلخ...">
                            <div class="form-text">
                                إذا تُرك فارغاً، سيتم استخدام اسم الموديل مع سنوات الإنتاج
                            </div>
                            @error('generation_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current Display -->
                        <div class="mb-3">
                            <label class="form-label">📄 النص المعروض حالياً:</label>
                            <div class="alert alert-secondary">
                                <strong>{{ $carGeneration->generation_display }}</strong>
                            </div>
                        </div>

                        <!-- Preview -->
                        <div class="mb-3">
                            <label class="form-label">👁️ معاينة النص الجديد:</label>
                            <div id="generation_preview" class="alert alert-info">
                                سيتم عرض المعاينة بعد تعديل البيانات
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                ✅ حفظ التعديلات
                            </button>
                            <a href="{{ route('admin.car-generations.index') }}" class="btn btn-secondary">
                                ❌ إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const brandSelect = document.getElementById('brand_id');
    const modelSelect = document.getElementById('model_id');
    const startYearInput = document.getElementById('start_year');
    const endYearInput = document.getElementById('end_year');
    const generationNameInput = document.getElementById('generation_name');
    const previewDiv = document.getElementById('generation_preview');

    // Initialize preview
    updatePreview();

    // تحميل الموديلات عند اختيار البراند
    brandSelect.addEventListener('change', function() {
        const brandId = this.value;
        
        if (brandId) {
            modelSelect.disabled = true;
            const currentModelId = modelSelect.value; // Save current selection
            modelSelect.innerHTML = '<option value="">جاري التحميل...</option>';
            
            fetch(`/admin/brands/${brandId}/models`)
                .then(response => response.json())
                .then(models => {
                    modelSelect.innerHTML = '<option value="">اختر الموديل</option>';
                    models.forEach(model => {
                        const selected = model.id == currentModelId ? 'selected' : '';
                        modelSelect.innerHTML += `<option value="${model.id}" ${selected}>${model.name}</option>`;
                    });
                    modelSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    modelSelect.innerHTML = '<option value="">خطأ في التحميل</option>';
                });
        } else {
            modelSelect.innerHTML = '<option value="">اختر الموديل</option>';
            modelSelect.disabled = true;
        }
        
        updatePreview();
    });

    // تحديث المعاينة عند تغيير أي حقل
    [modelSelect, startYearInput, endYearInput, generationNameInput].forEach(element => {
        element.addEventListener('change', updatePreview);
        element.addEventListener('input', updatePreview);
    });

    function updatePreview() {
        const modelText = modelSelect.options[modelSelect.selectedIndex]?.text || '';
        const startYear = startYearInput.value;
        const endYear = endYearInput.value;
        const generationName = generationNameInput.value.trim();
        
        if (modelText && startYear && endYear) {
            const years = `${startYear}-${endYear}`;
            const displayText = generationName ? `${generationName} (${years})` : `${modelText} (${years})`;
            previewDiv.innerHTML = `<strong>${displayText}</strong>`;
            previewDiv.className = 'alert alert-success';
        } else {
            previewDiv.innerHTML = 'سيتم عرض المعاينة بعد اختيار البيانات';
            previewDiv.className = 'alert alert-info';
        }
    }

    // التحقق من أن سنة النهاية أكبر من أو تساوي سنة البداية
    startYearInput.addEventListener('change', function() {
        if (endYearInput.value && parseInt(this.value) > parseInt(endYearInput.value)) {
            endYearInput.value = this.value;
        }
        endYearInput.min = this.value;
        updatePreview();
    });

    endYearInput.addEventListener('change', function() {
        if (startYearInput.value && parseInt(this.value) < parseInt(startYearInput.value)) {
            startYearInput.value = this.value;
        }
        updatePreview();
    });
});
</script>
@endpush