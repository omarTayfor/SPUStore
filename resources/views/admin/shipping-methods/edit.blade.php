@extends('layouts.admin')

@section('title', 'تعديل طريقة الشحن')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تعديل طريقة الشحن: {{ $shippingMethod->name }}</h3>
                    <div>
                        <a href="{{ route('admin.shipping-methods.show', $shippingMethod) }}" class="btn btn-info me-2">
                            <i class="fas fa-eye"></i> عرض
                        </a>
                        <a href="{{ route('admin.shipping-methods.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                    </div>
                </div>

                <form action="{{ route('admin.shipping-methods.update', $shippingMethod) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">اسم طريقة الشحن <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $shippingMethod->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">الوصف</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="3">{{ old('description', $shippingMethod->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" 
                                               name="is_active" {{ old('is_active', $shippingMethod->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            طريقة شحن نشطة
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Cost Information -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="base_cost" class="form-label">التكلفة الأساسية (ريال) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" max="9999.99" 
                                           class="form-control @error('base_cost') is-invalid @enderror" 
                                           id="base_cost" name="base_cost" value="{{ old('base_cost', $shippingMethod->base_cost) }}" required>
                                    @error('base_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">التكلفة الثابتة لطريقة الشحن</div>
                                </div>

                                <div class="mb-3">
                                    <label for="cost_per_kg" class="form-label">تكلفة الكيلوجرام (ريال) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" max="999.99" 
                                           class="form-control @error('cost_per_kg') is-invalid @enderror" 
                                           id="cost_per_kg" name="cost_per_kg" value="{{ old('cost_per_kg', $shippingMethod->cost_per_kg) }}" required>
                                    @error('cost_per_kg')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">التكلفة الإضافية لكل كيلوجرام</div>
                                </div>

                                <div class="mb-3">
                                    <label for="estimated_days" class="form-label">المدة المتوقعة (أيام) <span class="text-danger">*</span></label>
                                    <input type="number" min="1" max="365" 
                                           class="form-control @error('estimated_days') is-invalid @enderror" 
                                           id="estimated_days" name="estimated_days" value="{{ old('estimated_days', $shippingMethod->estimated_days) }}" required>
                                    @error('estimated_days')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">المدة المتوقعة للتوصيل بالأيام</div>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Zones -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-3">مناطق الشحن</h5>
                                <div class="card">
                                    <div class="card-body">
                                        <div id="zones-container">
                                            <!-- Existing zones will be loaded here -->
                                        </div>
                                        <button type="button" class="btn btn-outline-primary" id="add-zone">
                                            <i class="fas fa-plus"></i> إضافة منطقة جديدة
                                        </button>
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
                                                <label for="calc_zone" class="form-label">المنطقة</label>
                                                <select class="form-select" id="calc_zone">
                                                    <option value="">بدون منطقة محددة</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">التكلفة الإجمالية</label>
                                                <div class="form-control bg-white" id="calc_result">0.00 ريال</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> حفظ التغييرات
                        </button>
                        <a href="{{ route('admin.shipping-methods.show', $shippingMethod) }}" class="btn btn-info">
                            <i class="fas fa-eye"></i> عرض
                        </a>
                        <a href="{{ route('admin.shipping-methods.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Zone Template -->
<template id="zone-template">
    <div class="zone-item border rounded p-3 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">منطقة شحن</h6>
            <button type="button" class="btn btn-sm btn-danger remove-zone">
                <i class="fas fa-trash"></i> حذف
            </button>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">اسم المنطقة <span class="text-danger">*</span></label>
                    <input type="text" class="form-control zone-name" name="zones[INDEX][name]" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">التكلفة الإضافية (ريال)</label>
                    <input type="number" step="0.01" min="0" class="form-control zone-cost" 
                           name="zones[INDEX][additional_cost]" value="0">
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">الدول <span class="text-danger">*</span></label>
                    <div class="countries-container">
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" name="zones[INDEX][countries][]" 
                                   placeholder="اسم الدولة" required>
                            <button type="button" class="btn btn-outline-danger remove-country">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary add-country">
                        <i class="fas fa-plus"></i> إضافة دولة
                    </button>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">المدن (اختياري)</label>
                    <div class="cities-container">
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" name="zones[INDEX][cities][]" 
                                   placeholder="اسم المدينة">
                            <button type="button" class="btn btn-outline-danger remove-city">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary add-city">
                        <i class="fas fa-plus"></i> إضافة مدينة
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
let zoneIndex = 0;
const existingZones = @json(old('zones', $shippingMethod->zones ?? []));

// Load existing zones
document.addEventListener('DOMContentLoaded', function() {
    if (existingZones && existingZones.length > 0) {
        existingZones.forEach((zone, index) => {
            addZone(zone, index);
        });
        zoneIndex = existingZones.length;
    }
    updateCostCalculator();
});

// Add new zone
document.getElementById('add-zone').addEventListener('click', function() {
    addZone(null, zoneIndex);
    zoneIndex++;
});

// Add zone function
function addZone(zoneData = null, index = 0) {
    const template = document.getElementById('zone-template');
    const clone = template.content.cloneNode(true);
    
    // Replace INDEX with actual index
    let html = clone.querySelector('.zone-item').outerHTML.replace(/INDEX/g, index);
    document.getElementById('zones-container').insertAdjacentHTML('beforeend', html);
    
    const zoneElement = document.getElementById('zones-container').lastElementChild;
    
    // Fill existing data if provided
    if (zoneData) {
        zoneElement.querySelector('.zone-name').value = zoneData.name || '';
        zoneElement.querySelector('.zone-cost').value = zoneData.additional_cost || 0;
        
        // Add countries
        const countriesContainer = zoneElement.querySelector('.countries-container');
        countriesContainer.innerHTML = '';
        if (zoneData.countries && zoneData.countries.length > 0) {
            zoneData.countries.forEach(country => {
                const countryHtml = `
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="zones[${index}][countries][]" 
                               value="${country}" placeholder="اسم الدولة" required>
                        <button type="button" class="btn btn-outline-danger remove-country">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                `;
                countriesContainer.insertAdjacentHTML('beforeend', countryHtml);
            });
        } else {
            // Add empty country field
            const countryHtml = `
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="zones[${index}][countries][]" 
                           placeholder="اسم الدولة" required>
                    <button type="button" class="btn btn-outline-danger remove-country">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            `;
            countriesContainer.insertAdjacentHTML('beforeend', countryHtml);
        }
        
        // Add cities
        const citiesContainer = zoneElement.querySelector('.cities-container');
        citiesContainer.innerHTML = '';
        if (zoneData.cities && zoneData.cities.length > 0) {
            zoneData.cities.forEach(city => {
                const cityHtml = `
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="zones[${index}][cities][]" 
                               value="${city}" placeholder="اسم المدينة">
                        <button type="button" class="btn btn-outline-danger remove-city">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                `;
                citiesContainer.insertAdjacentHTML('beforeend', cityHtml);
            });
        } else {
            // Add empty city field
            const cityHtml = `
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="zones[${index}][cities][]" 
                           placeholder="اسم المدينة">
                    <button type="button" class="btn btn-outline-danger remove-city">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            `;
            citiesContainer.insertAdjacentHTML('beforeend', cityHtml);
        }
    }
    
    // Add event listeners to the new zone
    addZoneEventListeners(index);
    updateCostCalculator();
}

// Add event listeners to a zone
function addZoneEventListeners(index) {
    const zoneElement = document.querySelector(`[name="zones[${index}][name]"]`).closest('.zone-item');
    
    // Remove zone
    zoneElement.querySelector('.remove-zone').addEventListener('click', function() {
        zoneElement.remove();
        updateCostCalculator();
    });
    
    // Add country
    zoneElement.querySelector('.add-country').addEventListener('click', function() {
        const container = zoneElement.querySelector('.countries-container');
        const newCountry = `
            <div class="input-group mb-2">
                <input type="text" class="form-control" name="zones[${index}][countries][]" 
                       placeholder="اسم الدولة" required>
                <button type="button" class="btn btn-outline-danger remove-country">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', newCountry);
        
        // Add remove event to new country
        container.lastElementChild.querySelector('.remove-country').addEventListener('click', function() {
            this.closest('.input-group').remove();
        });
    });
    
    // Add city
    zoneElement.querySelector('.add-city').addEventListener('click', function() {
        const container = zoneElement.querySelector('.cities-container');
        const newCity = `
            <div class="input-group mb-2">
                <input type="text" class="form-control" name="zones[${index}][cities][]" 
                       placeholder="اسم المدينة">
                <button type="button" class="btn btn-outline-danger remove-city">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', newCity);
        
        // Add remove event to new city
        container.lastElementChild.querySelector('.remove-city').addEventListener('click', function() {
            this.closest('.input-group').remove();
        });
    });
    
    // Remove existing countries/cities
    zoneElement.querySelectorAll('.remove-country').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.input-group').remove();
        });
    });
    
    zoneElement.querySelectorAll('.remove-city').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.input-group').remove();
        });
    });
    
    // Update calculator when zone name changes
    zoneElement.querySelector('.zone-name').addEventListener('input', updateCostCalculator);
    zoneElement.querySelector('.zone-cost').addEventListener('input', calculateCost);
}

// Update cost calculator zones
function updateCostCalculator() {
    const zoneSelect = document.getElementById('calc_zone');
    const currentValue = zoneSelect.value;
    
    // Clear existing options except first
    zoneSelect.innerHTML = '<option value="">بدون منطقة محددة</option>';
    
    // Add zones
    document.querySelectorAll('.zone-name').forEach(input => {
        if (input.value.trim()) {
            const option = document.createElement('option');
            option.value = input.value;
            option.textContent = input.value;
            if (input.value === currentValue) {
                option.selected = true;
            }
            zoneSelect.appendChild(option);
        }
    });
    
    calculateCost();
}

// Calculate shipping cost
function calculateCost() {
    const baseCost = parseFloat(document.getElementById('base_cost').value) || 0;
    const costPerKg = parseFloat(document.getElementById('cost_per_kg').value) || 0;
    const weight = parseFloat(document.getElementById('calc_weight').value) || 0;
    const selectedZone = document.getElementById('calc_zone').value;
    
    let additionalCost = 0;
    
    // Find additional cost for selected zone
    if (selectedZone) {
        document.querySelectorAll('.zone-item').forEach(zone => {
            const zoneName = zone.querySelector('.zone-name').value;
            if (zoneName === selectedZone) {
                additionalCost = parseFloat(zone.querySelector('.zone-cost').value) || 0;
            }
        });
    }
    
    const totalCost = baseCost + (costPerKg * weight) + additionalCost;
    document.getElementById('calc_result').textContent = totalCost.toFixed(2) + ' ريال';
}

// Add event listeners for cost calculation
document.getElementById('base_cost').addEventListener('input', calculateCost);
document.getElementById('cost_per_kg').addEventListener('input', calculateCost);
document.getElementById('calc_weight').addEventListener('input', calculateCost);
document.getElementById('calc_zone').addEventListener('change', calculateCost);

// Initial calculation
calculateCost();
</script>
@endpush