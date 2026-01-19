@extends('layouts.admin')

@section('title', 'تعديل نظام الألوان')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.color-schemes.index') }}">أنظمة الألوان</a></li>
    <li class="breadcrumb-item active">تعديل {{ $colorScheme->name }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="admin-form">
            <form method="POST" action="{{ route('admin.color-schemes.update', $colorScheme) }}" id="colorSchemeForm">
                @csrf
                @method('PUT')
                
                <!-- Basic Information -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-info-circle me-2"></i>المعلومات الأساسية</h4>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="name" class="admin-form-label">اسم النظام *</label>
                            <input type="text" id="name" name="name" class="admin-form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $colorScheme->name) }}" required>
                            @error('name')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label class="admin-form-label">الإعدادات</label>
                            <div class="form-check">
                                <input type="checkbox" id="set_as_active" name="set_as_active" value="1" 
                                       class="form-check-input" {{ old('set_as_active', $colorScheme->is_active) ? 'checked' : '' }}>
                                <label for="set_as_active" class="form-check-label">تفعيل النظام فوراً</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <div class="admin-form-group">
                            <label for="description" class="admin-form-label">الوصف</label>
                            <textarea id="description" name="description" class="admin-form-control @error('description') is-invalid @enderror" 
                                      rows="3">{{ old('description', $colorScheme->description) }}</textarea>
                            @error('description')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Primary Colors -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-palette me-2"></i>الألوان الأساسية</h4>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="admin-form-group">
                            <label for="primary" class="admin-form-label">اللون الأساسي *</label>
                            <div class="color-input-group">
                                <input type="color" id="primary" name="colors[primary]" 
                                       class="color-picker @error('colors.primary') is-invalid @enderror" 
                                       value="{{ old('colors.primary', $colorScheme->colors['primary']) }}" required>
                                <input type="text" class="color-text" value="{{ old('colors.primary', $colorScheme->colors['primary']) }}" 
                                       onchange="updateColorPicker('primary', this.value)">
                            </div>
                            @error('colors.primary')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="admin-form-group">
                            <label for="primary_light" class="admin-form-label">اللون الأساسي الفاتح</label>
                            <div class="color-input-group">
                                <input type="color" id="primary_light" name="colors[primary_light]" 
                                       class="color-picker" value="{{ old('colors.primary_light', $colorScheme->colors['primary_light']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.primary_light', $colorScheme->colors['primary_light']) }}" 
                                       onchange="updateColorPicker('primary_light', this.value)">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="admin-form-group">
                            <label for="primary_dark" class="admin-form-label">اللون الأساسي الداكن</label>
                            <div class="color-input-group">
                                <input type="color" id="primary_dark" name="colors[primary_dark]" 
                                       class="color-picker" value="{{ old('colors.primary_dark', $colorScheme->colors['primary_dark']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.primary_dark', $colorScheme->colors['primary_dark']) }}" 
                                       onchange="updateColorPicker('primary_dark', this.value)">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Background Colors -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-square me-2"></i>ألوان الخلفية</h4>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="background" class="admin-form-label">لون الخلفية الأساسي *</label>
                            <div class="color-input-group">
                                <input type="color" id="background" name="colors[background]" 
                                       class="color-picker @error('colors.background') is-invalid @enderror" 
                                       value="{{ old('colors.background', $colorScheme->colors['background']) }}" required>
                                <input type="text" class="color-text" value="{{ old('colors.background', $colorScheme->colors['background']) }}" 
                                       onchange="updateColorPicker('background', this.value)">
                            </div>
                            @error('colors.background')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="secondary" class="admin-form-label">اللون الثانوي *</label>
                            <div class="color-input-group">
                                <input type="color" id="secondary" name="colors[secondary]" 
                                       class="color-picker @error('colors.secondary') is-invalid @enderror" 
                                       value="{{ old('colors.secondary', $colorScheme->colors['secondary']) }}" required>
                                <input type="text" class="color-text" value="{{ old('colors.secondary', $colorScheme->colors['secondary']) }}" 
                                       onchange="updateColorPicker('secondary', this.value)">
                            </div>
                            @error('colors.secondary')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Text Colors -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-font me-2"></i>ألوان النصوص</h4>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="admin-form-group">
                            <label for="text" class="admin-form-label">لون النص الأساسي *</label>
                            <div class="color-input-group">
                                <input type="color" id="text" name="colors[text]" 
                                       class="color-picker @error('colors.text') is-invalid @enderror" 
                                       value="{{ old('colors.text', $colorScheme->colors['text']) }}" required>
                                <input type="text" class="color-text" value="{{ old('colors.text', $colorScheme->colors['text']) }}" 
                                       onchange="updateColorPicker('text', this.value)">
                            </div>
                            @error('colors.text')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="admin-form-group">
                            <label for="text_light" class="admin-form-label">لون النص الفاتح</label>
                            <div class="color-input-group">
                                <input type="color" id="text_light" name="colors[text_light]" 
                                       class="color-picker" value="{{ old('colors.text_light', $colorScheme->colors['text_light']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.text_light', $colorScheme->colors['text_light']) }}" 
                                       onchange="updateColorPicker('text_light', this.value)">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="admin-form-group">
                            <label for="text_muted" class="admin-form-label">لون النص الخافت</label>
                            <div class="color-input-group">
                                <input type="color" id="text_muted" name="colors[text_muted]" 
                                       class="color-picker" value="{{ old('colors.text_muted', $colorScheme->colors['text_muted']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.text_muted', $colorScheme->colors['text_muted']) }}" 
                                       onchange="updateColorPicker('text_muted', this.value)">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="admin-form-group">
                            <label for="text_white" class="admin-form-label">لون النص الأبيض</label>
                            <div class="color-input-group">
                                <input type="color" id="text_white" name="colors[text_white]" 
                                       class="color-picker" value="{{ old('colors.text_white', $colorScheme->colors['text_white']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.text_white', $colorScheme->colors['text_white']) }}" 
                                       onchange="updateColorPicker('text_white', this.value)">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Accent Colors -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-star me-2"></i>الألوان المميزة</h4>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="admin-form-group">
                            <label for="accent" class="admin-form-label">اللون المميز *</label>
                            <div class="color-input-group">
                                <input type="color" id="accent" name="colors[accent]" 
                                       class="color-picker @error('colors.accent') is-invalid @enderror" 
                                       value="{{ old('colors.accent', $colorScheme->colors['accent']) }}" required>
                                <input type="text" class="color-text" value="{{ old('colors.accent', $colorScheme->colors['accent']) }}" 
                                       onchange="updateColorPicker('accent', this.value)">
                            </div>
                            @error('colors.accent')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="admin-form-group">
                            <label for="accent_light" class="admin-form-label">اللون المميز الفاتح</label>
                            <div class="color-input-group">
                                <input type="color" id="accent_light" name="colors[accent_light]" 
                                       class="color-picker" value="{{ old('colors.accent_light', $colorScheme->colors['accent_light']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.accent_light', $colorScheme->colors['accent_light']) }}" 
                                       onchange="updateColorPicker('accent_light', this.value)">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="admin-form-group">
                            <label for="accent_dark" class="admin-form-label">اللون المميز الداكن</label>
                            <div class="color-input-group">
                                <input type="color" id="accent_dark" name="colors[accent_dark]" 
                                       class="color-picker" value="{{ old('colors.accent_dark', $colorScheme->colors['accent_dark']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.accent_dark', $colorScheme->colors['accent_dark']) }}" 
                                       onchange="updateColorPicker('accent_dark', this.value)">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Status Colors -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-info-circle me-2"></i>ألوان الحالة</h4>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="admin-form-group">
                            <label for="success" class="admin-form-label">لون النجاح</label>
                            <div class="color-input-group">
                                <input type="color" id="success" name="colors[success]" 
                                       class="color-picker" value="{{ old('colors.success', $colorScheme->colors['success']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.success', $colorScheme->colors['success']) }}" 
                                       onchange="updateColorPicker('success', this.value)">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="admin-form-group">
                            <label for="warning" class="admin-form-label">لون التحذير</label>
                            <div class="color-input-group">
                                <input type="color" id="warning" name="colors[warning]" 
                                       class="color-picker" value="{{ old('colors.warning', $colorScheme->colors['warning']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.warning', $colorScheme->colors['warning']) }}" 
                                       onchange="updateColorPicker('warning', this.value)">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="admin-form-group">
                            <label for="danger" class="admin-form-label">لون الخطر</label>
                            <div class="color-input-group">
                                <input type="color" id="danger" name="colors[danger]" 
                                       class="color-picker" value="{{ old('colors.danger', $colorScheme->colors['danger']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.danger', $colorScheme->colors['danger']) }}" 
                                       onchange="updateColorPicker('danger', this.value)">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="admin-form-group">
                            <label for="info" class="admin-form-label">لون المعلومات</label>
                            <div class="color-input-group">
                                <input type="color" id="info" name="colors[info]" 
                                       class="color-picker" value="{{ old('colors.info', $colorScheme->colors['info']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.info', $colorScheme->colors['info']) }}" 
                                       onchange="updateColorPicker('info', this.value)">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Border Colors -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-square me-2"></i>ألوان الحدود</h4>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="border" class="admin-form-label">لون الحدود</label>
                            <div class="color-input-group">
                                <input type="color" id="border" name="colors[border]" 
                                       class="color-picker" value="{{ old('colors.border', $colorScheme->colors['border']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.border', $colorScheme->colors['border']) }}" 
                                       onchange="updateColorPicker('border', this.value)">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="border_light" class="admin-form-label">لون الحدود الفاتح</label>
                            <div class="color-input-group">
                                <input type="color" id="border_light" name="colors[border_light]" 
                                       class="color-picker" value="{{ old('colors.border_light', $colorScheme->colors['border_light']) }}">
                                <input type="text" class="color-text" value="{{ old('colors.border_light', $colorScheme->colors['border_light']) }}" 
                                       onchange="updateColorPicker('border_light', this.value)">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Submit Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.color-schemes.index') }}" class="admin-btn admin-btn-outline">
                        <i class="fas fa-arrow-right me-2"></i>إلغاء
                    </a>
                    <div>
                        <button type="button" class="admin-btn admin-btn-outline me-2" onclick="previewColors()">
                            <i class="fas fa-eye me-2"></i>معاينة
                        </button>
                        <button type="submit" class="admin-btn admin-btn-primary">
                            <i class="fas fa-save me-2"></i>حفظ التغييرات
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Live Preview -->
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <h5><i class="fas fa-eye me-2"></i>معاينة مباشرة</h5>
            </div>
            <div class="admin-card-body">
                <div id="livePreview">
                    <!-- Preview content will be generated here -->
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-bolt me-2"></i>إجراءات سريعة</h5>
            </div>
            <div class="admin-card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="admin-btn admin-btn-outline" onclick="resetToDefaults()">
                        <i class="fas fa-undo me-2"></i>إعادة تعيين للافتراضي
                    </button>
                    <button type="button" class="admin-btn admin-btn-outline" onclick="generateRandomColors()">
                        <i class="fas fa-random me-2"></i>ألوان عشوائية
                    </button>
                    <button type="button" class="admin-btn admin-btn-outline" onclick="validateColors()">
                        <i class="fas fa-check-circle me-2"></i>التحقق من الألوان
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.color-input-group {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.color-picker {
    width: 50px;
    height: 40px;
    border: 2px solid var(--border-color);
    border-radius: 8px;
    cursor: pointer;
}

.color-text {
    flex: 1;
    padding: 0.5rem;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-family: monospace;
    font-size: 0.9rem;
}

.color-text:focus {
    border-color: var(--accent-color);
    outline: none;
}

#livePreview {
    min-height: 200px;
    background: var(--background-color);
    border-radius: 8px;
    padding: 1rem;
    border: 1px solid var(--border-color);
}

.preview-element {
    margin-bottom: 1rem;
    padding: 0.5rem;
    border-radius: 4px;
}

.preview-button {
    padding: 0.5rem 1rem;
    border-radius: 4px;
    border: none;
    margin: 0.25rem;
    cursor: pointer;
}

.preview-text {
    margin: 0.25rem 0;
}
</style>
@endpush

@push('scripts')
<script>
// Update color picker when text input changes
function updateColorPicker(pickerId, colorValue) {
    const picker = document.getElementById(pickerId);
    if (picker && colorValue) {
        picker.value = colorValue;
        updateLivePreview();
    }
}

// Update color text when picker changes
document.addEventListener('DOMContentLoaded', function() {
    const colorPickers = document.querySelectorAll('.color-picker');
    colorPickers.forEach(picker => {
        picker.addEventListener('change', function() {
            const textInput = this.parentElement.querySelector('.color-text');
            if (textInput) {
                textInput.value = this.value;
            }
            updateLivePreview();
        });
    });
    
    // Initial preview update
    updateLivePreview();
});

// Update live preview
function updateLivePreview() {
    const colors = {
        primary: document.getElementById('primary').value,
        accent: document.getElementById('accent').value,
        background: document.getElementById('background').value,
        secondary: document.getElementById('secondary').value,
        text: document.getElementById('text').value,
        success: document.getElementById('success').value,
        warning: document.getElementById('warning').value,
        danger: document.getElementById('danger').value
    };
    
    const preview = document.getElementById('livePreview');
    preview.innerHTML = `
        <div class="preview-element" style="background-color: ${colors.primary}; color: white; padding: 1rem; border-radius: 8px;">
            <h5 style="color: white; margin: 0;">عنوان رئيسي</h5>
            <p style="color: white; margin: 0.5rem 0 0 0;">نص على خلفية أساسية</p>
        </div>
        
        <div class="preview-element" style="background-color: ${colors.accent}; color: ${colors.text}; padding: 1rem; border-radius: 8px;">
            <h6 style="color: ${colors.text}; margin: 0;">عنوان مميز</h6>
            <p style="color: ${colors.text}; margin: 0.5rem 0 0 0;">نص على خلفية مميزة</p>
        </div>
        
        <div class="preview-element" style="background-color: ${colors.secondary}; color: ${colors.text}; padding: 1rem; border-radius: 8px;">
            <p style="color: ${colors.text}; margin: 0;">نص على خلفية ثانوية</p>
        </div>
        
        <div style="margin-top: 1rem;">
            <button class="preview-button" style="background-color: ${colors.primary}; color: white;">زر أساسي</button>
            <button class="preview-button" style="background-color: ${colors.accent}; color: ${colors.text};">زر مميز</button>
            <button class="preview-button" style="background-color: ${colors.success}; color: white;">نجاح</button>
            <button class="preview-button" style="background-color: ${colors.warning}; color: ${colors.text};">تحذير</button>
            <button class="preview-button" style="background-color: ${colors.danger}; color: white;">خطر</button>
        </div>
    `;
}

// Reset to default colors
function resetToDefaults() {
    if (confirm('هل تريد إعادة تعيين جميع الألوان للقيم الافتراضية؟')) {
        const defaultColors = {
            'primary': '#00095b',
            'primary_light': '#1a1a7a',
            'primary_dark': '#00042e',
            'background': '#F8F9FA',
            'secondary': '#E9ECEF',
            'text': '#212529',
            'text_light': '#6c757d',
            'text_muted': '#868e96',
            'text_white': '#ffffff',
            'accent': '#FFC107',
            'accent_light': '#ffd54f',
            'accent_dark': '#ff8f00',
            'success': '#28a745',
            'warning': '#ffc107',
            'danger': '#dc3545',
            'info': '#17a2b8',
            'border': '#dee2e6',
            'border_light': '#e9ecef',
        };
        
        Object.keys(defaultColors).forEach(colorKey => {
            const picker = document.getElementById(colorKey);
            const textInput = document.querySelector(`input[name="colors[${colorKey}]"] + .color-text`);
            
            if (picker) picker.value = defaultColors[colorKey];
            if (textInput) textInput.value = defaultColors[colorKey];
        });
        
        updateLivePreview();
    }
}

// Generate random colors
function generateRandomColors() {
    if (confirm('هل تريد توليد ألوان عشوائية؟')) {
        const colorKeys = ['primary', 'accent', 'success', 'warning', 'danger', 'info'];
        
        colorKeys.forEach(colorKey => {
            const randomColor = '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0');
            const picker = document.getElementById(colorKey);
            const textInput = document.querySelector(`input[name="colors[${colorKey}]"] + .color-text`);
            
            if (picker) picker.value = randomColor;
            if (textInput) textInput.value = randomColor;
        });
        
        updateLivePreview();
    }
}

// Validate colors
function validateColors() {
    const colors = {
        primary: document.getElementById('primary').value,
        background: document.getElementById('background').value,
        text: document.getElementById('text').value,
        accent: document.getElementById('accent').value,
        secondary: document.getElementById('secondary').value
    };
    
    // Basic validation
    const errors = [];
    
    if (!colors.primary) errors.push('اللون الأساسي مطلوب');
    if (!colors.background) errors.push('لون الخلفية مطلوب');
    if (!colors.text) errors.push('لون النص مطلوب');
    if (!colors.accent) errors.push('اللون المميز مطلوب');
    if (!colors.secondary) errors.push('اللون الثانوي مطلوب');
    
    if (errors.length > 0) {
        alert('أخطاء في التحقق:\n' + errors.join('\n'));
    } else {
        alert('جميع الألوان صحيحة!');
    }
}

// Preview colors
function previewColors() {
    const form = document.getElementById('colorSchemeForm');
    const formData = new FormData(form);
    const colors = {};
    
    for (let [key, value] of formData.entries()) {
        if (key.startsWith('colors[')) {
            const colorKey = key.match(/colors\[(.*)\]/)[1];
            colors[colorKey] = value;
        }
    }
    
    // Open preview in new window
    const previewWindow = window.open('', '_blank', 'width=800,height=600');
    previewWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>معاينة الألوان</title>
            <style>
                :root {
                    --primary-color: ${colors.primary};
                    --accent-color: ${colors.accent};
                    --background-color: ${colors.background};
                    --secondary-color: ${colors.secondary};
                    --text-color: ${colors.text};
                    --success-color: ${colors.success};
                    --warning-color: ${colors.warning};
                    --danger-color: ${colors.danger};
                }
                body { font-family: Arial, sans-serif; margin: 20px; }
                .preview-section { margin: 20px 0; padding: 20px; border-radius: 8px; }
                .btn { padding: 10px 20px; margin: 5px; border: none; border-radius: 4px; cursor: pointer; }
            </style>
        </head>
        <body>
            <h1>معاينة نظام الألوان</h1>
            
            <div class="preview-section" style="background-color: var(--primary-color); color: white;">
                <h2>قسم أساسي</h2>
                <p>هذا مثال على النص على الخلفية الأساسية</p>
            </div>
            
            <div class="preview-section" style="background-color: var(--accent-color); color: var(--text-color);">
                <h2>قسم مميز</h2>
                <p>هذا مثال على النص على الخلفية المميزة</p>
            </div>
            
            <div class="preview-section" style="background-color: var(--secondary-color); color: var(--text-color);">
                <h2>قسم ثانوي</h2>
                <p>هذا مثال على النص على الخلفية الثانوية</p>
            </div>
            
            <div>
                <button class="btn" style="background-color: var(--primary-color); color: white;">زر أساسي</button>
                <button class="btn" style="background-color: var(--accent-color); color: var(--text-color);">زر مميز</button>
                <button class="btn" style="background-color: var(--success-color); color: white;">نجاح</button>
                <button class="btn" style="background-color: var(--warning-color); color: var(--text-color);">تحذير</button>
                <button class="btn" style="background-color: var(--danger-color); color: white;">خطر</button>
            </div>
        </body>
        </html>
    `);
}
</script>
@endpush
