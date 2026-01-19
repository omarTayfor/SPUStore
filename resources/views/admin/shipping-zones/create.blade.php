@extends('layouts.admin')

@section('title', 'إضافة منطقة شحن جديدة')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إضافة منطقة شحن جديدة</h3>
                    <a href="{{ route('admin.shipping-zones.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> العودة للقائمة
                    </a>
                </div>

                <form action="{{ route('admin.shipping-zones.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">اسم المنطقة <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">الوصف</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="shipping_cost" class="form-label">تكلفة الشحن (ريال) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" max="9999.99" 
                                           class="form-control @error('shipping_cost') is-invalid @enderror" 
                                           id="shipping_cost" name="shipping_cost" value="{{ old('shipping_cost') }}" required>
                                    @error('shipping_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">التكلفة الأساسية للشحن في هذه المنطقة</div>
                                </div>

                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">ترتيب العرض</label>
                                    <input type="number" min="0" 
                                           class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">ترتيب ظهور المنطقة (الأقل رقماً يظهر أولاً)</div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" 
                                               name="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            منطقة نشطة
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Geographic Coverage -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">الدول المشمولة <span class="text-danger">*</span></label>
                                    <div id="countries-container">
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control" name="countries[]" 
                                                   placeholder="اسم الدولة" required>
                                            <button type="button" class="btn btn-outline-danger remove-country" disabled>
                                                <i class="fas fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-country">
                                        <i class="fas fa-plus"></i> إضافة دولة
                                    </button>
                                    @error('countries')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">المدن المشمولة (اختياري)</label>
                                    <div id="cities-container">
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control" name="cities[]" 
                                                   placeholder="اسم المدينة">
                                            <button type="button" class="btn btn-outline-danger remove-city" disabled>
                                                <i class="fas fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-city">
                                        <i class="fas fa-plus"></i> إضافة مدينة
                                    </button>
                                    <div class="form-text">إذا تُركت فارغة، ستشمل المنطقة جميع مدن الدول المحددة</div>
                                    @error('cities')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Methods -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-3">طرق الشحن المتاحة</h5>
                                <div class="card">
                                    <div class="card-body">
                                        @if($shippingMethods->count() > 0)
                                            <div class="row">
                                                @foreach($shippingMethods as $method)
                                                <div class="col-md-6 mb-3">
                                                    <div class="card border">
                                                        <div class="card-body">
                                                            <div class="form-check mb-2">
                                                                <input class="form-check-input shipping-method-check" 
                                                                       type="checkbox" 
                                                                       name="shipping_methods[]" 
                                                                       value="{{ $method->id }}" 
                                                                       id="method_{{ $method->id }}">
                                                                <label class="form-check-label" for="method_{{ $method->id }}">
                                                                    <strong>{{ $method->name }}</strong>
                                                                </label>
                                                            </div>
                                                            <div class="mb-2">
                                                                <small class="text-muted">
                                                                    التكلفة الأساسية: {{ number_format($method->base_cost, 2) }} ريال
                                                                    + {{ number_format($method->cost_per_kg, 2) }} ريال/كجم
                                                                </small>
                                                            </div>
                                                            <div class="mb-2">
                                                                <label class="form-label">التكلفة الإضافية لهذه المنطقة (ريال)</label>
                                                                <input type="number" step="0.01" min="0" max="999.99" 
                                                                       class="form-control form-control-sm" 
                                                                       name="additional_costs[]" 
                                                                       value="0" 
                                                                       disabled>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-shipping-fast fa-3x mb-3"></i>
                                                <p>لا توجد طرق شحن متاحة</p>
                                                <a href="{{ route('admin.shipping-methods.create') }}" class="btn btn-primary">
                                                    إضافة طريقة شحن جديدة
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cost Calculator -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-3">حاسبة التكلفة</h5>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="calc_weight" class="form-label">الوزن (كجم)</label>
                                                <input type="number" step="0.1" min="0" class="form-control" 
                                                       id="calc_weight" value="1">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="calc_method" class="form-label">طريقة الشحن</label>
                                                <select class="form-select" id="calc_method">
                                                    <option value="">اختر طريقة الشحن</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">التكلفة الإجمالية</label>
                                                <div class="form-control bg-white" id="calc_result">0.00 ريال</div>
                                            </div>
                                        </div>
                                        
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <div class="alert alert-info">
                                                    <strong>تفاصيل الحساب:</strong>
                                                    <div id="calc_breakdown">
                                                        تكلفة المنطقة: 0.00 ريال
                                                    </div>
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
                            <i class="fas fa-save"></i> حفظ منطقة الشحن
                        </button>
                        <a href="{{ route('admin.shipping-zones.index') }}" class="btn btn-secondary">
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
// Add/Remove Countries
document.getElementById('add-country').addEventListener('click', function() {
    const container = document.getElementById('countries-container');
    const newCountry = `
        <div class="input-group mb-2">
            <input type="text" class="form-control" name="countries[]" placeholder="اسم الدولة" required>
            <button type="button" class="btn btn-outline-danger remove-country">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newCountry);
    updateRemoveButtons();
});

// Add/Remove Cities
document.getElementById('add-city').addEventListener('click', function() {
    const container = document.getElementById('cities-container');
    const newCity = `
        <div class="input-group mb-2">
            <input type="text" class="form-control" name="cities[]" placeholder="اسم المدينة">
            <button type="button" class="btn btn-outline-danger remove-city">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newCity);
    updateRemoveButtons();
});

// Remove country/city functionality
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-country')) {
        e.target.closest('.input-group').remove();
        updateRemoveButtons();
    }
    if (e.target.closest('.remove-city')) {
        e.target.closest('.input-group').remove();
        updateRemoveButtons();
    }
});

function updateRemoveButtons() {
    const countryButtons = document.querySelectorAll('.remove-country');
    const cityButtons = document.querySelectorAll('.remove-city');
    
    countryButtons.forEach((btn, index) => {
        btn.disabled = countryButtons.length === 1;
    });
    
    cityButtons.forEach((btn, index) => {
        btn.disabled = cityButtons.length === 1;
    });
}

// Shipping method selection
document.querySelectorAll('.shipping-method-check').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const additionalCostInput = this.closest('.card-body').querySelector('input[name="additional_costs[]"]');
        additionalCostInput.disabled = !this.checked;
        
        updateCalculator();
    });
});

// Update calculator when shipping methods change
function updateCalculator() {
    const methodSelect = document.getElementById('calc_method');
    const currentValue = methodSelect.value;
    
    // Clear existing options
    methodSelect.innerHTML = '<option value="">اختر طريقة الشحن</option>';
    
    // Add selected methods
    document.querySelectorAll('.shipping-method-check:checked').forEach(checkbox => {
        const methodCard = checkbox.closest('.card-body');
        const methodName = methodCard.querySelector('label').textContent.trim();
        const methodId = checkbox.value;
        
        const option = document.createElement('option');
        option.value = methodId;
        option.textContent = methodName;
        option.dataset.methodId = methodId;
        
        if (methodId === currentValue) {
            option.selected = true;
        }
        
        methodSelect.appendChild(option);
    });
    
    calculateCost();
}

// Calculate shipping cost
function calculateCost() {
    const zoneCost = parseFloat(document.getElementById('shipping_cost').value) || 0;
    const weight = parseFloat(document.getElementById('calc_weight').value) || 0;
    const selectedMethodId = document.getElementById('calc_method').value;
    
    let totalCost = zoneCost;
    let breakdown = `تكلفة المنطقة: ${zoneCost.toFixed(2)} ريال`;
    
    if (selectedMethodId) {
        // Find the selected method data
        const methodCheckbox = document.querySelector(`input[value="${selectedMethodId}"]`);
        if (methodCheckbox && methodCheckbox.checked) {
            const methodCard = methodCheckbox.closest('.card-body');
            const additionalCost = parseFloat(methodCard.querySelector('input[name="additional_costs[]"]').value) || 0;
            
            // Get method base costs from the label text (this is a simplified approach)
            const methodData = @json($shippingMethods->keyBy('id'));
            if (methodData[selectedMethodId]) {
                const method = methodData[selectedMethodId];
                const methodBaseCost = method.base_cost + (weight * method.cost_per_kg);
                totalCost = methodBaseCost + additionalCost;
                
                breakdown = `التكلفة الأساسية: ${method.base_cost.toFixed(2)} ريال<br>`;
                if (weight > 0) {
                    breakdown += `تكلفة الوزن (${weight} كجم × ${method.cost_per_kg.toFixed(2)}): ${(weight * method.cost_per_kg).toFixed(2)} ريال<br>`;
                }
                if (additionalCost > 0) {
                    breakdown += `التكلفة الإضافية للمنطقة: ${additionalCost.toFixed(2)} ريال<br>`;
                }
                breakdown += `<strong>الإجمالي: ${totalCost.toFixed(2)} ريال</strong>`;
            }
        }
    }
    
    document.getElementById('calc_result').textContent = totalCost.toFixed(2) + ' ريال';
    document.getElementById('calc_breakdown').innerHTML = breakdown;
}

// Add event listeners for cost calculation
document.getElementById('shipping_cost').addEventListener('input', calculateCost);
document.getElementById('calc_weight').addEventListener('input', calculateCost);
document.getElementById('calc_method').addEventListener('change', calculateCost);

// Listen for additional cost changes
document.addEventListener('input', function(e) {
    if (e.target.name === 'additional_costs[]') {
        calculateCost();
    }
});

// Initial setup
updateRemoveButtons();
calculateCost();
</script>
@endpush