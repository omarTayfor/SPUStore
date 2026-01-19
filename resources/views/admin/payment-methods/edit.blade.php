@extends('layouts.admin')

@section('title', 'تعديل طريقة الدفع - ' . $paymentMethod->name)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">تعديل طريقة الدفع</h4>
                </div>
                <div class="card-body">
                    <!-- Payment Method Info Header -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="payment-icon me-3">
                                    @switch($paymentMethod->slug)
                                        @case('cash')
                                            💵
                                            @break
                                        @case('bank-transfer')
                                            🏦
                                            @break
                                        @case('credit-card')
                                            💳
                                            @break
                                        @case('paypal')
                                            🅿️
                                            @break
                                        @default
                                            💰
                                    @endswitch
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ $paymentMethod->name }}</h5>
                                    <p class="text-muted mb-0">
                                        الحالة: 
                                        @if($paymentMethod->is_active)
                                            <span class="badge badge-success">نشط</span>
                                        @else
                                            <span class="badge badge-danger">غير نشط</span>
                                        @endif
                                        | تاريخ الإنشاء: {{ $paymentMethod->created_at->format('Y-m-d') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.payment-methods.update', $paymentMethod) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">اسم طريقة الدفع <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $paymentMethod->name) }}" 
                                           required
                                           placeholder="مثال: الدفع نقداً عند الاستلام">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">ترتيب العرض</label>
                                    <input type="number" 
                                           class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" 
                                           name="sort_order" 
                                           value="{{ old('sort_order', $paymentMethod->sort_order) }}" 
                                           min="0"
                                           placeholder="0">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">الرقم الأصغر يظهر أولاً</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">الوصف</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="وصف مختصر لطريقة الدفع...">{{ old('description', $paymentMethod->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Payment Method Configuration -->
                        <div class="mb-4">
                            <h5 class="mb-3">إعدادات طريقة الدفع</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="config_type" class="form-label">نوع طريقة الدفع</label>
                                        <select class="form-control" id="config_type" name="config[type]">
                                            <option value="cash" {{ old('config.type', $paymentMethod->config['type'] ?? '') == 'cash' ? 'selected' : '' }}>نقداً عند الاستلام</option>
                                            <option value="bank_transfer" {{ old('config.type', $paymentMethod->config['type'] ?? '') == 'bank_transfer' ? 'selected' : '' }}>تحويل بنكي</option>
                                            <option value="credit_card" {{ old('config.type', $paymentMethod->config['type'] ?? '') == 'credit_card' ? 'selected' : '' }}>بطاقة ائتمان</option>
                                            <option value="digital_wallet" {{ old('config.type', $paymentMethod->config['type'] ?? '') == 'digital_wallet' ? 'selected' : '' }}>محفظة رقمية</option>
                                            <option value="other" {{ old('config.type', $paymentMethod->config['type'] ?? '') == 'other' ? 'selected' : '' }}>أخرى</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="config_fee" class="form-label">رسوم إضافية (ر.س)</label>
                                        <input type="number" 
                                               class="form-control" 
                                               id="config_fee" 
                                               name="config[fee]" 
                                               value="{{ old('config.fee', $paymentMethod->config['fee'] ?? 0) }}" 
                                               min="0" 
                                               step="0.01"
                                               placeholder="0.00">
                                        <small class="form-text text-muted">رسوم إضافية لاستخدام طريقة الدفع</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Transfer Settings -->
                            <div id="bank_transfer_settings" class="config-section" style="display: none;">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">إعدادات التحويل البنكي</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="bank_name" class="form-label">اسم البنك</label>
                                                    <input type="text" 
                                                           class="form-control" 
                                                           id="bank_name" 
                                                           name="config[bank_name]" 
                                                           value="{{ old('config.bank_name', $paymentMethod->config['bank_name'] ?? '') }}"
                                                           placeholder="البنك الأهلي السعودي">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="account_number" class="form-label">رقم الحساب</label>
                                                    <input type="text" 
                                                           class="form-control" 
                                                           id="account_number" 
                                                           name="config[account_number]" 
                                                           value="{{ old('config.account_number', $paymentMethod->config['account_number'] ?? '') }}"
                                                           placeholder="1234567890">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="account_name" class="form-label">اسم صاحب الحساب</label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="account_name" 
                                                   name="config[account_name]" 
                                                   value="{{ old('config.account_name', $paymentMethod->config['account_name'] ?? '') }}"
                                                   placeholder="شركة قطع الغيار المستعملة">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Credit Card Settings -->
                            <div id="credit_card_settings" class="config-section" style="display: none;">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">إعدادات بطاقة الائتمان</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="gateway_name" class="form-label">اسم بوابة الدفع</label>
                                                    <select class="form-control" id="gateway_name" name="config[gateway_name]">
                                                        <option value="mada" {{ old('config.gateway_name', $paymentMethod->config['gateway_name'] ?? '') == 'mada' ? 'selected' : '' }}>مدى</option>
                                                        <option value="visa" {{ old('config.gateway_name', $paymentMethod->config['gateway_name'] ?? '') == 'visa' ? 'selected' : '' }}>فيزا</option>
                                                        <option value="mastercard" {{ old('config.gateway_name', $paymentMethod->config['gateway_name'] ?? '') == 'mastercard' ? 'selected' : '' }}>ماستركارد</option>
                                                        <option value="payfort" {{ old('config.gateway_name', $paymentMethod->config['gateway_name'] ?? '') == 'payfort' ? 'selected' : '' }}>PayFort</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="gateway_fee" class="form-label">رسوم البوابة (%)</label>
                                                    <input type="number" 
                                                           class="form-control" 
                                                           id="gateway_fee" 
                                                           name="config[gateway_fee]" 
                                                           value="{{ old('config.gateway_fee', $paymentMethod->config['gateway_fee'] ?? 2.5) }}" 
                                                           min="0" 
                                                           max="10" 
                                                           step="0.1"
                                                           placeholder="2.5">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1" 
                                       {{ old('is_active', $paymentMethod->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    تفعيل طريقة الدفع
                                </label>
                                <small class="form-text text-muted d-block">إذا كانت مفعلة، ستظهر للعملاء في صفحة الدفع</small>
                            </div>
                        </div>

                        <!-- Usage Statistics -->
                        <div class="mb-4">
                            <div class="alert alert-info">
                                <h6 class="alert-heading">إحصائيات الاستخدام:</h6>
                                <p class="mb-2">
                                    <strong>عدد الطلبات:</strong> {{ $paymentMethod->orders->count() }} طلب
                                </p>
                                <p class="mb-0">
                                    <strong>آخر استخدام:</strong> 
                                    @if($paymentMethod->orders->count() > 0)
                                        {{ $paymentMethod->orders->latest()->first()->created_at->format('Y-m-d H:i') }}
                                    @else
                                        لم يتم الاستخدام بعد
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between">
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> حفظ التغييرات
                                </button>
                                <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> إلغاء
                                </a>
                            </div>
                            <div>
                                <a href="{{ route('admin.payment-methods.show', $paymentMethod) }}" class="btn btn-info">
                                    <i class="fas fa-eye"></i> عرض التفاصيل
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.payment-icon {
    font-size: 2em;
    width: 50px;
    text-align: center;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const configType = document.getElementById('config_type');
    const bankTransferSettings = document.getElementById('bank_transfer_settings');
    const creditCardSettings = document.getElementById('credit_card_settings');
    
    function toggleConfigSections() {
        // Hide all sections first
        document.querySelectorAll('.config-section').forEach(section => {
            section.style.display = 'none';
        });
        
        // Show relevant section
        const selectedType = configType.value;
        if (selectedType === 'bank_transfer') {
            bankTransferSettings.style.display = 'block';
        } else if (selectedType === 'credit_card') {
            creditCardSettings.style.display = 'block';
        }
    }
    
    // Initial toggle
    toggleConfigSections();
    
    // Toggle on change
    configType.addEventListener('change', toggleConfigSections);
});
</script>
@endpush