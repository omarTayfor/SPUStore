@extends('layouts.admin')

@section('title', 'إضافة موديل جديد')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">➕ إضافة موديل جديد</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.car-models.index') }}" class="btn btn-secondary">
                            ⬅️ العودة للقائمة
                        </a>
                    </div>
                </div>

                <form action="{{ route('admin.car-models.store') }}" method="POST">
                    @csrf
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
                                                    {{ (old('brand_id', $selectedBrandId) == $brand->id) ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('brand_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">اختر البراند الذي ينتمي إليه هذا الموديل</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">
                                        🚗 اسم الموديل <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" id="name" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name') }}" 
                                           placeholder="مثال: Camry, Corolla, Civic, Accord" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        سيتم إنشاء الرابط (slug) تلقائياً من اسم الموديل
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6>ℹ️ معلومات مهمة:</h6>
                                    <ul class="mb-0">
                                        <li>تأكد من اختيار البراند الصحيح قبل إدخال اسم الموديل</li>
                                        <li>لا يمكن أن يكون هناك موديلان بنفس الاسم لنفس البراند</li>
                                        <li>سيتم إنشاء رابط فريد (slug) تلقائياً لكل موديل</li>
                                        <li>يمكن إضافة منتجات لهذا الموديل بعد إنشائه</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                💾 حفظ الموديل
                            </button>
                            <a href="{{ route('admin.car-models.index') }}" class="btn btn-secondary">
                                ❌ إلغاء
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const brandSelect = document.getElementById('brand_id');
    const nameInput = document.getElementById('name');
    
    // Auto-focus on name field when brand is selected
    brandSelect.addEventListener('change', function() {
        if (this.value) {
            nameInput.focus();
        }
    });

    // Auto-focus on name if brand is pre-selected
    if (brandSelect.value) {
        nameInput.focus();
    }
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            if (alert.querySelector('.btn-close')) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    });
});
</script>
@endpush