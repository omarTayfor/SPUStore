@extends('layouts.admin')

@section('title', 'معاينة نظام الألوان')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.color-schemes.index') }}">أنظمة الألوان</a></li>
    <li class="breadcrumb-item active">معاينة {{ $colorScheme->name }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h4><i class="fas fa-eye me-2"></i>معاينة نظام الألوان: {{ $colorScheme->name }}</h4>
                <p class="text-muted mb-0">{{ $colorScheme->description }}</p>
            </div>
            <div class="admin-card-body">
                <!-- Live Preview -->
                <div id="livePreview" class="preview-container">
                    <!-- Preview content will be generated here -->
                </div>
                
                <!-- Color Palette -->
                <div class="mt-4">
                    <h5><i class="fas fa-palette me-2"></i>لوحة الألوان</h5>
                    <div class="color-palette">
                        <div class="color-group">
                            <h6>الألوان الأساسية</h6>
                            <div class="color-row">
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['primary'] }}" title="اللون الأساسي">
                                    <span class="color-label">Primary</span>
                                </div>
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['primary_light'] }}" title="اللون الأساسي الفاتح">
                                    <span class="color-label">Primary Light</span>
                                </div>
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['primary_dark'] }}" title="اللون الأساسي الداكن">
                                    <span class="color-label">Primary Dark</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="color-group">
                            <h6>ألوان الخلفية</h6>
                            <div class="color-row">
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['background'] }}" title="لون الخلفية الأساسي">
                                    <span class="color-label">Background</span>
                                </div>
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['secondary'] }}" title="اللون الثانوي">
                                    <span class="color-label">Secondary</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="color-group">
                            <h6>الألوان المميزة</h6>
                            <div class="color-row">
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['accent'] }}" title="اللون المميز">
                                    <span class="color-label">Accent</span>
                                </div>
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['accent_light'] }}" title="اللون المميز الفاتح">
                                    <span class="color-label">Accent Light</span>
                                </div>
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['accent_dark'] }}" title="اللون المميز الداكن">
                                    <span class="color-label">Accent Dark</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="color-group">
                            <h6>ألوان الحالة</h6>
                            <div class="color-row">
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['success'] }}" title="لون النجاح">
                                    <span class="color-label">Success</span>
                                </div>
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['warning'] }}" title="لون التحذير">
                                    <span class="color-label">Warning</span>
                                </div>
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['danger'] }}" title="لون الخطر">
                                    <span class="color-label">Danger</span>
                                </div>
                                <div class="color-item" style="background-color: {{ $colorScheme->colors['info'] }}" title="لون المعلومات">
                                    <span class="color-label">Info</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Scheme Info -->
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <h5><i class="fas fa-info-circle me-2"></i>معلومات النظام</h5>
            </div>
            <div class="admin-card-body">
                <div class="scheme-info">
                    <div class="info-item">
                        <strong>الاسم:</strong>
                        <span>{{ $colorScheme->name }}</span>
                    </div>
                    <div class="info-item">
                        <strong>الوصف:</strong>
                        <span>{{ $colorScheme->description ?? 'لا يوجد وصف' }}</span>
                    </div>
                    <div class="info-item">
                        <strong>الحالة:</strong>
                        <span class="badge {{ $colorScheme->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $colorScheme->is_active ? 'نشط' : 'غير نشط' }}
                        </span>
                    </div>
                    <div class="info-item">
                        <strong>النوع:</strong>
                        <span class="badge {{ $colorScheme->is_default ? 'bg-primary' : 'bg-info' }}">
                            {{ $colorScheme->is_default ? 'افتراضي' : 'مخصص' }}
                        </span>
                    </div>
                    <div class="info-item">
                        <strong>تاريخ الإنشاء:</strong>
                        <span>{{ $colorScheme->created_at->format('Y-m-d H:i') }}</span>
                    </div>
                    <div class="info-item">
                        <strong>آخر تحديث:</strong>
                        <span>{{ $colorScheme->updated_at->format('Y-m-d H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-cogs me-2"></i>الإجراءات</h5>
            </div>
            <div class="admin-card-body">
                <div class="d-grid gap-2">
                    @if(!$colorScheme->is_active)
                        <form method="POST" action="{{ route('admin.color-schemes.set-active', $colorScheme) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="admin-btn admin-btn-primary w-100">
                                <i class="fas fa-check me-2"></i>تفعيل النظام
                            </button>
                        </form>
                    @endif
                    
                    <a href="{{ route('admin.color-schemes.edit', $colorScheme) }}" class="admin-btn admin-btn-outline w-100">
                        <i class="fas fa-edit me-2"></i>تعديل النظام
                    </a>
                    
                    <button type="button" class="admin-btn admin-btn-outline w-100" onclick="validateColors()">
                        <i class="fas fa-check-circle me-2"></i>التحقق من الألوان
                    </button>
                    
                    <button type="button" class="admin-btn admin-btn-outline w-100" onclick="generateCSS()">
                        <i class="fas fa-code me-2"></i>عرض CSS
                    </button>
                    
                    <a href="{{ route('admin.color-schemes.index') }}" class="admin-btn admin-btn-secondary w-100">
                        <i class="fas fa-arrow-right me-2"></i>العودة للقائمة
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS Modal -->
<div class="modal fade" id="cssModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">CSS المولد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <pre id="cssContent" class="bg-light p-3 rounded"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="admin-btn admin-btn-outline" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="admin-btn admin-btn-primary" onclick="copyCSS()">نسخ CSS</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.preview-container {
    min-height: 400px;
    background: var(--background-color);
    border-radius: 8px;
    padding: 2rem;
    border: 1px solid var(--border-color);
}

.color-palette {
    display: grid;
    gap: 2rem;
}

.color-group h6 {
    color: var(--primary-color);
    margin-bottom: 1rem;
    font-weight: 600;
}

.color-row {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.color-item {
    width: 120px;
    height: 80px;
    border-radius: 8px;
    border: 2px solid var(--border-color);
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: transform 0.2s ease;
}

.color-item:hover {
    transform: scale(1.05);
    box-shadow: var(--shadow);
}

.color-label {
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 500;
}

.scheme-info {
    display: grid;
    gap: 1rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border-light);
}

.info-item:last-child {
    border-bottom: none;
}

.preview-element {
    margin-bottom: 1.5rem;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: var(--shadow-sm);
}

.preview-button {
    padding: 0.75rem 1.5rem;
    border-radius: 6px;
    border: none;
    margin: 0.5rem;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
}

.preview-button:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

.preview-text {
    margin: 0.5rem 0;
    line-height: 1.6;
}
</style>
@endpush

@push('scripts')
<script>
// Generate live preview
function generatePreview() {
    const colors = @json($colorScheme->colors);
    
    const preview = document.getElementById('livePreview');
    preview.innerHTML = `
        <div class="preview-element" style="background-color: ${colors.primary}; color: white;">
            <h2 style="color: white; margin: 0 0 1rem 0;">عنوان رئيسي</h2>
            <p style="color: white; margin: 0;">هذا مثال على النص على الخلفية الأساسية</p>
        </div>
        
        <div class="preview-element" style="background-color: ${colors.accent}; color: ${colors.text};">
            <h3 style="color: ${colors.text}; margin: 0 0 1rem 0;">عنوان مميز</h3>
            <p style="color: ${colors.text}; margin: 0;">هذا مثال على النص على الخلفية المميزة</p>
        </div>
        
        <div class="preview-element" style="background-color: ${colors.secondary}; color: ${colors.text};">
            <h4 style="color: ${colors.text}; margin: 0 0 1rem 0;">عنوان ثانوي</h4>
            <p style="color: ${colors.text}; margin: 0;">هذا مثال على النص على الخلفية الثانوية</p>
        </div>
        
        <div class="preview-element" style="background-color: ${colors.background}; color: ${colors.text}; border: 1px solid ${colors.border};">
            <h5 style="color: ${colors.text}; margin: 0 0 1rem 0;">عنوان عادي</h5>
            <p style="color: ${colors.text}; margin: 0;">هذا مثال على النص العادي</p>
        </div>
        
        <div style="margin-top: 2rem;">
            <button class="preview-button" style="background-color: ${colors.primary}; color: white;">زر أساسي</button>
            <button class="preview-button" style="background-color: ${colors.accent}; color: ${colors.text};">زر مميز</button>
            <button class="preview-button" style="background-color: ${colors.success}; color: white;">نجاح</button>
            <button class="preview-button" style="background-color: ${colors.warning}; color: ${colors.text};">تحذير</button>
            <button class="preview-button" style="background-color: ${colors.danger}; color: white;">خطر</button>
            <button class="preview-button" style="background-color: ${colors.info}; color: white;">معلومات</button>
        </div>
        
        <div style="margin-top: 2rem; padding: 1rem; background-color: ${colors.secondary}; border-radius: 8px;">
            <h6 style="color: ${colors.text}; margin: 0 0 1rem 0;">ألوان النصوص</h6>
            <p style="color: ${colors.text}; margin: 0.5rem 0;">نص أساسي</p>
            <p style="color: ${colors.text_light}; margin: 0.5rem 0;">نص فاتح</p>
            <p style="color: ${colors.text_muted}; margin: 0.5rem 0;">نص خافت</p>
        </div>
    `;
}

// Validate colors
function validateColors() {
    const colors = @json($colorScheme->colors);
    
    // Basic validation
    const errors = [];
    
    if (!colors.primary) errors.push('اللون الأساسي مطلوب');
    if (!colors.background) errors.push('لون الخلفية مطلوب');
    if (!colors.text) errors.push('لون النص مطلوب');
    if (!colors.accent) errors.push('اللون المميز مطلوب');
    if (!colors.secondary) errors.push('اللون الثانوي مطلوب');
    
    // Check hex format
    Object.keys(colors).forEach(key => {
        if (colors[key] && !/^#[0-9A-Fa-f]{6}$/.test(colors[key])) {
            errors.push(`اللون '${key}' له تنسيق غير صحيح`);
        }
    });
    
    if (errors.length > 0) {
        alert('أخطاء في التحقق:\n' + errors.join('\n'));
    } else {
        alert('جميع الألوان صحيحة!');
    }
}

// Generate CSS
function generateCSS() {
    const colors = @json($colorScheme->colors);
    
    let css = `/* ========================================\n`;
    css += `   Dynamic Color Scheme: {{ $colorScheme->name }}\n`;
    css += `   Generated: ${new Date().toISOString()}\n`;
    css += `   ======================================== */\n\n`;
    
    css += `:root {\n`;
    css += `    /* Primary Colors */\n`;
    css += `    --primary-color: ${colors.primary};\n`;
    css += `    --primary-light: ${colors.primary_light};\n`;
    css += `    --primary-dark: ${colors.primary_dark};\n\n`;
    
    css += `    /* Background Colors */\n`;
    css += `    --background-color: ${colors.background};\n`;
    css += `    --secondary-color: ${colors.secondary};\n\n`;
    
    css += `    /* Text Colors */\n`;
    css += `    --text-color: ${colors.text};\n`;
    css += `    --text-light: ${colors.text_light};\n`;
    css += `    --text-muted: ${colors.text_muted};\n`;
    css += `    --text-white: ${colors.text_white};\n\n`;
    
    css += `    /* Accent Colors */\n`;
    css += `    --accent-color: ${colors.accent};\n`;
    css += `    --accent-light: ${colors.accent_light};\n`;
    css += `    --accent-dark: ${colors.accent_dark};\n\n`;
    
    css += `    /* Status Colors */\n`;
    css += `    --success-color: ${colors.success};\n`;
    css += `    --warning-color: ${colors.warning};\n`;
    css += `    --danger-color: ${colors.danger};\n`;
    css += `    --info-color: ${colors.info};\n\n`;
    
    css += `    /* Border Colors */\n`;
    css += `    --border-color: ${colors.border};\n`;
    css += `    --border-light: ${colors.border_light};\n`;
    css += `}\n`;
    
    document.getElementById('cssContent').textContent = css;
    new bootstrap.Modal(document.getElementById('cssModal')).show();
}

// Copy CSS to clipboard
function copyCSS() {
    const cssContent = document.getElementById('cssContent').textContent;
    navigator.clipboard.writeText(cssContent).then(() => {
        alert('تم نسخ CSS بنجاح!');
    }).catch(() => {
        alert('فشل في نسخ CSS');
    });
}

// Initialize preview on page load
document.addEventListener('DOMContentLoaded', function() {
    generatePreview();
});
</script>
@endpush
