@extends('layouts.admin')

@section('title', 'إضافة كوبون جديد')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إضافة كوبون جديد</h3>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> العودة للقائمة
                    </a>
                </div>

                <form action="{{ route('admin.coupons.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="code" class="form-label">كود الكوبون <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('code') is-invalid @enderror" 
                                               id="code" name="code" value="{{ old('code') }}" 
                                               placeholder="مثال: SAVE20" required style="text-transform: uppercase;">
                                        <button type="button" class="btn btn-outline-secondary" id="generate-code">
                                            <i class="fas fa-random"></i> توليد
                                        </button>
                                    </div>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">يجب أن يحتوي على أحرف إنجليزية كبيرة وأرقام فقط</div>
                                </div>

                                <div class="mb-3">
                                    <label for="type" class="form-label">نوع الخصم <span class="text-danger">*</span></label>
                                    <select class="form-select @error('type') is-invalid @enderror" 
                                            id="type" name="type" required>
                                        <option value="">اختر نوع الخصم</option>
                                        <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>مبلغ ثابت (ريال)</option>
                                        <option value="percentage" {{ old('type') === 'percentage' ? 'selected' : '' }}>نسبة مئوية (%)</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="value" class="form-label">قيمة الخصم <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0.01" 
                                               class="form-control @error('value') is-invalid @enderror" 
                                               id="value" name="value" value="{{ old('value') }}" required>
                                        <span class="input-group-text" id="value-unit">ريال</span>
                                    </div>
                                    @error('value')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text" id="value-help">أدخل قيمة الخصم</div>
                                </div>

                                <div class="mb-3">
                                    <label for="minimum_amount" class="form-label">الحد الأدنى للطلب (ريال)</label>
                                    <input type="number" step="0.01" min="0" 
                                           class="form-control @error('minimum_amount') is-invalid @enderror" 
                                           id="minimum_amount" name="minimum_amount" value="{{ old('minimum_amount', 0) }}">
                                    @error('minimum_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">الحد الأدنى لقيمة الطلب لتطبيق الكوبون (0 = لا يوجد حد أدنى)</div>
                                </div>

                                <div class="mb-3">
                                    <label for="usage_limit" class="form-label">حد الاستخدام</label>
                                    <input type="number" min="1" max="10000" 
                                           class="form-control @error('usage_limit') is-invalid @enderror" 
                                           id="usage_limit" name="usage_limit" value="{{ old('usage_limit') }}" 
                                           placeholder="اتركه فارغاً للاستخدام اللامحدود">
                                    @error('usage_limit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">عدد المرات المسموح بها لاستخدام الكوبون</div>
                                </div>
                            </div>

                            <!-- Date and Status Settings -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="starts_at" class="form-label">تاريخ البداية</label>
                                    <input type="date" class="form-control @error('starts_at') is-invalid @enderror" 
                                           id="starts_at" name="starts_at" value="{{ old('starts_at') }}" 
                                           min="{{ date('Y-m-d') }}">
                                    @error('starts_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">اتركه فارغاً للبدء فوراً</div>
                                </div>

                                <div class="mb-3">
                                    <label for="expires_at" class="form-label">تاريخ الانتهاء</label>
                                    <input type="date" class="form-control @error('expires_at') is-invalid @enderror" 
                                           id="expires_at" name="expires_at" value="{{ old('expires_at') }}" 
                                           min="{{ date('Y-m-d') }}">
                                    @error('expires_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">اتركه فارغاً للاستخدام الدائم</div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" 
                                               name="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            كوبون نشط
                                        </label>
                                    </div>
                                    <div class="form-text">يمكن إلغاء تفعيل الكوبون مؤقتاً دون حذفه</div>
                                </div>

                                <!-- Coupon Preview -->
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">معاينة الكوبون</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="coupon-preview">
                                            <div class="text-center">
                                                <div class="coupon-code bg-primary text-white p-2 rounded mb-2">
                                                    <strong id="preview-code">كود الكوبون</strong>
                                                </div>
                                                <div id="preview-discount" class="text-success">
                                                    <strong>خصم: --</strong>
                                                </div>
                                                <div id="preview-minimum" class="text-muted small">
                                                    الحد الأدنى: --
                                                </div>
                                                <div id="preview-validity" class="text-info small">
                                                    الصلاحية: --
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Discount Calculator -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-3">حاسبة الخصم</h5>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="calc_amount" class="form-label">قيمة الطلب (ريال)</label>
                                                <input type="number" step="0.01" min="0" class="form-control" 
                                                       id="calc_amount" value="100">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">قيمة الخصم</label>
                                                <div class="form-control bg-white" id="calc_discount">0.00 ريال</div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">المبلغ النهائي</label>
                                                <div class="form-control bg-white" id="calc_final">100.00 ريال</div>
                                            </div>
                                        </div>
                                        
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <div class="alert alert-info" id="calc_status">
                                                    أدخل تفاصيل الكوبون لحساب الخصم
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> حفظ الكوبون
                        </button>
                        <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Generate random coupon code
document.getElementById('generate-code').addEventListener('click', function() {
    fetch('{{ route("admin.coupons.generate-code") }}')
        .then(response => response.json())
        .then(data => {
            document.getElementById('code').value = data.code;
            updatePreview();
        })
        .catch(error => {
            console.error('Error generating code:', error);
        });
});

// Update value unit based on type
document.getElementById('type').addEventListener('change', function() {
    const valueUnit = document.getElementById('value-unit');
    const valueHelp = document.getElementById('value-help');
    const valueInput = document.getElementById('value');
    
    if (this.value === 'percentage') {
        valueUnit.textContent = '%';
        valueHelp.textContent = 'أدخل نسبة الخصم (مثال: 20 للحصول على خصم 20%)';
        valueInput.max = '100';
    } else {
        valueUnit.textContent = 'ريال';
        valueHelp.textContent = 'أدخل مبلغ الخصم بالريال';
        valueInput.removeAttribute('max');
    }
    
    updatePreview();
    calculateDiscount();
});

// Update preview when inputs change
document.querySelectorAll('#code, #type, #value, #minimum_amount, #starts_at, #expires_at').forEach(input => {
    input.addEventListener('input', updatePreview);
});

// Update preview
function updatePreview() {
    const code = document.getElementById('code').value || 'كود الكوبون';
    const type = document.getElementById('type').value;
    const value = document.getElementById('value').value;
    const minimumAmount = document.getElementById('minimum_amount').value;
    const startsAt = document.getElementById('starts_at').value;
    const expiresAt = document.getElementById('expires_at').value;
    
    document.getElementById('preview-code').textContent = code;
    
    // Update discount display
    let discountText = 'خصم: --';
    if (type && value) {
        if (type === 'percentage') {
            discountText = `خصم: ${value}%`;
        } else {
            discountText = `خصم: ${value} ريال`;
        }
    }
    document.getElementById('preview-discount').innerHTML = `<strong>${discountText}</strong>`;
    
    // Update minimum amount
    const minimumText = minimumAmount && minimumAmount > 0 ? 
        `الحد الأدنى: ${minimumAmount} ريال` : 'لا يوجد حد أدنى';
    document.getElementById('preview-minimum').textContent = minimumText;
    
    // Update validity
    let validityText = 'صالح دائماً';
    if (startsAt || expiresAt) {
        const startText = startsAt ? `من ${startsAt}` : '';
        const endText = expiresAt ? `حتى ${expiresAt}` : '';
        validityText = `${startText} ${endText}`.trim();
    }
    document.getElementById('preview-validity').textContent = `الصلاحية: ${validityText}`;
    
    calculateDiscount();
}

// Calculate discount
function calculateDiscount() {
    const type = document.getElementById('type').value;
    const value = parseFloat(document.getElementById('value').value) || 0;
    const minimumAmount = parseFloat(document.getElementById('minimum_amount').value) || 0;
    const orderAmount = parseFloat(document.getElementById('calc_amount').value) || 0;
    
    let discount = 0;
    let status = '';
    
    if (!type || !value) {
        status = 'أدخل نوع وقيمة الخصم';
    } else if (orderAmount < minimumAmount) {
        status = `الطلب أقل من الحد الأدنى (${minimumAmount} ريال)`;
    } else {
        if (type === 'percentage') {
            discount = (orderAmount * value) / 100;
        } else {
            discount = Math.min(value, orderAmount);
        }
        status = 'الكوبون صالح للتطبيق';
    }
    
    const finalAmount = Math.max(0, orderAmount - discount);
    
    document.getElementById('calc_discount').textContent = discount.toFixed(2) + ' ريال';
    document.getElementById('calc_final').textContent = finalAmount.toFixed(2) + ' ريال';
    document.getElementById('calc_status').textContent = status;
    document.getElementById('calc_status').className = 
        `alert ${discount > 0 ? 'alert-success' : 'alert-info'}`;
}

// Update calculation when amount changes
document.getElementById('calc_amount').addEventListener('input', calculateDiscount);

// Convert code to uppercase
document.getElementById('code').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});

// Validate dates
document.getElementById('starts_at').addEventListener('change', function() {
    const expiresAt = document.getElementById('expires_at');
    if (this.value) {
        expiresAt.min = this.value;
    }
});

// Initial preview update
updatePreview();
</script>
@endpush