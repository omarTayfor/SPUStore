@extends('layouts.admin')

@section('title', 'تعديل البراند: ' . $brand->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">تعديل البراند: {{ $brand->name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.brands.update', $brand) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">اسم البراند <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $brand->name) }}" 
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        الرابط المختصر الحالي: {{ $brand->slug }}
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" 
                                               class="form-check-input @error('is_active') is-invalid @enderror" 
                                               id="is_active" 
                                               name="is_active" 
                                               value="1"
                                               {{ old('is_active', $brand->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            البراند نشط
                                        </label>
                                        @error('is_active')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            البراندات غير النشطة لن تظهر في الموقع
                                        </small>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">إحصائيات البراند</label>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="info-box bg-info">
                                                <span class="info-box-icon"><i class="fas fa-box"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">عدد المنتجات</span>
                                                    <span class="info-box-number">{{ $brand->products()->count() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="info-box bg-success">
                                                <span class="info-box-icon"><i class="fas fa-car"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">عدد الموديلات</span>
                                                    <span class="info-box-number">{{ $brand->models()->count() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="logo" class="form-label">شعار البراند</label>
                                    <input type="file" 
                                           class="form-control @error('logo') is-invalid @enderror" 
                                           id="logo" 
                                           name="logo" 
                                           accept="image/*">
                                    @error('logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        الصيغ المدعومة: JPG, PNG, GIF (حد أقصى: 2MB)
                                    </small>
                                </div>

                                <!-- Current Logo -->
                                @if($brand->logo)
                                    <div class="mb-3">
                                        <label class="form-label">الشعار الحالي</label>
                                        <div>
                                            <img src="{{ asset('storage/' . $brand->logo) }}" 
                                                 alt="{{ $brand->name }}" 
                                                 class="img-thumbnail" 
                                                 style="max-width: 150px; max-height: 150px;">
                                        </div>
                                    </div>
                                @endif

                                <!-- Logo Preview -->
                                <div id="logo-preview" class="mt-3" style="display: none;">
                                    <label class="form-label">معاينة الشعار الجديد</label>
                                    <div>
                                        <img id="preview-image" src="" alt="معاينة الشعار" 
                                             class="img-thumbnail" style="max-width: 150px; max-height: 150px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> حفظ التغييرات
                        </button>
                        <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('logo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('logo-preview');
    const previewImage = document.getElementById('preview-image');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});
</script>
@endsection