@extends('layouts.admin')

@section('title', 'الإعدادات العامة')

@section('breadcrumb')
    <li class="breadcrumb-item active">الإعدادات</li>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="admin-form">
            <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" id="settingsForm">
                @csrf
                @method('PUT')
                
                <!-- Site Information -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-globe me-2"></i>معلومات الموقع</h4>
        </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="site_name" class="admin-form-label">اسم الموقع</label>
                            <input type="text" id="site_name" name="site_name" class="admin-form-control @error('site_name') is-invalid @enderror" 
                                   value="{{ old('site_name', $flattenedSettings['site_name'] ?? '') }}">
                            @error('site_name')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
        </div>
    </div>

                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="site_email" class="admin-form-label">البريد الإلكتروني</label>
                            <input type="email" id="site_email" name="site_email" class="admin-form-control @error('site_email') is-invalid @enderror" 
                                   value="{{ old('site_email', $flattenedSettings['site_email'] ?? '') }}">
                            @error('site_email')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
        </div>
                
                    <div class="col-12">
                        <div class="admin-form-group">
                            <label for="site_description" class="admin-form-label">وصف الموقع</label>
                            <textarea id="site_description" name="site_description" class="admin-form-control @error('site_description') is-invalid @enderror" 
                                      rows="3">{{ old('site_description', $flattenedSettings['site_description'] ?? '') }}</textarea>
                            @error('site_description')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                </div>
                </div>
                    
                            <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="site_phone" class="admin-form-label">رقم الهاتف</label>
                            <input type="text" id="site_phone" name="site_phone" class="admin-form-control @error('site_phone') is-invalid @enderror" 
                                   value="{{ old('site_phone', $flattenedSettings['site_phone'] ?? '') }}">
                            @error('site_phone')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                                </div>
                            </div>
                    
                            <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="site_address" class="admin-form-label">العنوان</label>
                            <input type="text" id="site_address" name="site_address" class="admin-form-control @error('site_address') is-invalid @enderror" 
                                   value="{{ old('site_address', $flattenedSettings['site_address'] ?? '') }}">
                            @error('site_address')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                            </div>
                        </div>
                    </div>

                <!-- Currency Settings -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-dollar-sign me-2"></i>إعدادات العملة</h4>
                    </div>
                    
                            <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="currency_code" class="admin-form-label">رمز العملة *</label>
                            <select id="currency_code" name="currency_code" class="admin-form-control @error('currency_code') is-invalid @enderror" required>
                                <option value="SAR" {{ old('currency_code', $flattenedSettings['currency_code'] ?? 'SAR') == 'SAR' ? 'selected' : '' }}>ريال سعودي (SAR)</option>
                                <option value="USD" {{ old('currency_code', $flattenedSettings['currency_code'] ?? '') == 'USD' ? 'selected' : '' }}>دولار أمريكي (USD)</option>
                                <option value="EUR" {{ old('currency_code', $flattenedSettings['currency_code'] ?? '') == 'EUR' ? 'selected' : '' }}>يورو (EUR)</option>
                                <option value="AED" {{ old('currency_code', $flattenedSettings['currency_code'] ?? '') == 'AED' ? 'selected' : '' }}>درهم إماراتي (AED)</option>
                            </select>
                            @error('currency_code')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                                </div>
                            </div>
                    
                            <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="currency_symbol" class="admin-form-label">رمز العملة *</label>
                            <input type="text" id="currency_symbol" name="currency_symbol" class="admin-form-control @error('currency_symbol') is-invalid @enderror" 
                                   value="{{ old('currency_symbol', $flattenedSettings['currency_symbol'] ?? 'ر.س') }}" required>
                            @error('currency_symbol')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                                </div>
                            </div>
                
                <!-- Social Media Links -->
                <div class="row mb-4">
                            <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-share-alt me-2"></i>روابط وسائل التواصل الاجتماعي</h4>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="facebook_url" class="admin-form-label">فيسبوك</label>
                            <input type="url" id="facebook_url" name="facebook_url" class="admin-form-control @error('facebook_url') is-invalid @enderror" 
                                   value="{{ old('facebook_url', $flattenedSettings['facebook_url'] ?? '') }}" placeholder="https://facebook.com/yourpage">
                            @error('facebook_url')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                                </div>
                            </div>
                    
                    <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="twitter_url" class="admin-form-label">تويتر</label>
                            <input type="url" id="twitter_url" name="twitter_url" class="admin-form-control @error('twitter_url') is-invalid @enderror" 
                                   value="{{ old('twitter_url', $flattenedSettings['twitter_url'] ?? '') }}" placeholder="https://twitter.com/yourhandle">
                            @error('twitter_url')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                            <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="instagram_url" class="admin-form-label">إنستغرام</label>
                            <input type="url" id="instagram_url" name="instagram_url" class="admin-form-control @error('instagram_url') is-invalid @enderror" 
                                   value="{{ old('instagram_url', $flattenedSettings['instagram_url'] ?? '') }}" placeholder="https://instagram.com/yourhandle">
                            @error('instagram_url')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                                </div>
                            </div>
                    
                            <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="youtube_url" class="admin-form-label">يوتيوب</label>
                            <input type="url" id="youtube_url" name="youtube_url" class="admin-form-control @error('youtube_url') is-invalid @enderror" 
                                   value="{{ old('youtube_url', $flattenedSettings['youtube_url'] ?? '') }}" placeholder="https://youtube.com/channel/yourchannel">
                            @error('youtube_url')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                                </div>
                            </div>
                        </div>
                
                <!-- Images -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3"><i class="fas fa-images me-2"></i>الصور</h4>
                    </div>

                            <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="logo" class="admin-form-label">شعار الموقع</label>
                            @if(isset($flattenedSettings['site_logo']) && $flattenedSettings['site_logo'])
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $flattenedSettings['site_logo']) }}" alt="Current Logo" class="img-fluid" style="max-height: 60px;">
                                    <small class="text-muted d-block">الشعار الحالي</small>
                                </div>
                            @elseif(isset($flattenedSettings['logo']) && $flattenedSettings['logo'])
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $flattenedSettings['logo']) }}" alt="Current Logo" class="img-fluid" style="max-height: 60px;">
                                    <small class="text-muted d-block">الشعار الحالي</small>
                                </div>
                            @endif
                            <input type="file" id="logo" name="logo" class="admin-form-control @error('logo') is-invalid @enderror" 
                                   accept="image/*">
                            @error('logo')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                            <div class="admin-form-text">الحد الأقصى: 2MB، الأنواع المدعومة: JPG, PNG, GIF</div>
                                </div>
                            </div>
                    
                            <div class="col-md-6">
                        <div class="admin-form-group">
                            <label for="favicon" class="admin-form-label">أيقونة الموقع</label>
                            @if(isset($flattenedSettings['site_favicon']) && $flattenedSettings['site_favicon'])
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $flattenedSettings['site_favicon']) }}" alt="Current Favicon" class="img-fluid" style="max-height: 32px;">
                                    <small class="text-muted d-block">الأيقونة الحالية</small>
                                </div>
                            @endif
                            <input type="file" id="favicon" name="favicon" class="admin-form-control @error('favicon') is-invalid @enderror" 
                                   accept="image/*">
                            @error('favicon')
                                <div class="admin-form-text text-danger">{{ $message }}</div>
                            @enderror
                            <div class="admin-form-text">الحد الأقصى: 512KB، الأنواع المدعومة: ICO, PNG</div>
                            </div>
                        </div>
                    </div>

                <!-- Submit Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.dashboard') }}" class="admin-btn admin-btn-outline">
                        <i class="fas fa-arrow-right me-2"></i>إلغاء
                    </a>
                    <div>
                        <button type="button" class="admin-btn admin-btn-outline me-2" onclick="clearCache()">
                            <i class="fas fa-broom me-2"></i>مسح الذاكرة المؤقتة
                        </button>
                        <button type="submit" class="admin-btn admin-btn-primary">
                            <i class="fas fa-save me-2"></i>حفظ الإعدادات
                        </button>
                                </div>
                            </div>
            </form>
                                </div>
                            </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Current Settings Preview -->
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <h5><i class="fas fa-eye me-2"></i>معاينة الإعدادات الحالية</h5>
            </div>
            <div class="admin-card-body">
                <div class="text-center mb-3">
                    @if(isset($flattenedSettings['site_logo']) && $flattenedSettings['site_logo'])
                        <img src="{{ asset('storage/' . $flattenedSettings['site_logo']) }}" alt="Logo" class="img-fluid mb-2" style="max-height: 60px;">
                    @elseif(isset($flattenedSettings['logo']) && $flattenedSettings['logo'])
                        <img src="{{ asset('storage/' . $flattenedSettings['logo']) }}" alt="Logo" class="img-fluid mb-2" style="max-height: 60px;">
                    @else
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center mb-2" style="height: 60px;">
                            <i class="fas fa-image text-white"></i>
                        </div>
                    @endif
                    <h5>{{ $flattenedSettings['site_name'] ?? 'اسم الموقع' }}</h5>
                    <p class="text-muted">{{ $flattenedSettings['site_description'] ?? 'وصف الموقع' }}</p>
                </div>
                
                <div class="row text-center">
                    <div class="col-6">
                        <div class="admin-badge admin-badge-primary">{{ $flattenedSettings['currency_code'] ?? 'SAR' }}</div>
                        <small class="text-muted d-block">العملة</small>
                                </div>
                    <div class="col-6">
                        <div class="admin-badge admin-badge-success">{{ $flattenedSettings['currency_symbol'] ?? 'ر.س' }}</div>
                        <small class="text-muted d-block">الرمز</small>
                            </div>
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
                    <button type="button" class="admin-btn admin-btn-outline" onclick="exportSettings()">
                        <i class="fas fa-download me-2"></i>تصدير الإعدادات
                    </button>
                    <button type="button" class="admin-btn admin-btn-outline" onclick="importSettings()">
                        <i class="fas fa-upload me-2"></i>استيراد الإعدادات
                    </button>
                </div>
                </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function clearCache() {
    if (confirm('هل أنت متأكد من مسح الذاكرة المؤقتة؟')) {
        fetch('{{ route("admin.settings.clear-cache") }}', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('تم مسح الذاكرة المؤقتة بنجاح');
            } else {
                alert('حدث خطأ أثناء مسح الذاكرة المؤقتة');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('حدث خطأ أثناء مسح الذاكرة المؤقتة');
        });
    }
}

function resetToDefaults() {
    if (confirm('هل أنت متأكد من إعادة تعيين جميع الإعدادات للقيم الافتراضية؟')) {
        // يمكن إضافة منطق إعادة التعيين هنا
        alert('ميزة إعادة التعيين قيد التطوير');
    }
}

function exportSettings() {
    // يمكن إضافة منطق تصدير الإعدادات هنا
    alert('ميزة تصدير الإعدادات قيد التطوير');
}

function importSettings() {
    // يمكن إضافة منطق استيراد الإعدادات هنا
    alert('ميزة استيراد الإعدادات قيد التطوير');
}

// تحديث معاينة الإعدادات عند تغيير البيانات
document.addEventListener('DOMContentLoaded', function() {
    const inputs = ['site_name', 'site_description', 'currency_code', 'currency_symbol'];
    inputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('input', updatePreview);
        }
    });
    
    // تحديث معاينة الشعار عند تغيير الصورة
    const logoInput = document.getElementById('logo');
    if (logoInput) {
        logoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // التحقق من حجم الملف
                if (file.size > 2 * 1024 * 1024) { // 2MB
                    alert('حجم الملف كبير جداً. الحد الأقصى المسموح هو 2MB');
                    this.value = '';
                    return;
                }
                
                // التحقق من نوع الملف
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('نوع الملف غير مدعوم. الأنواع المدعومة: JPG, PNG, GIF');
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    // تحديث معاينة الشعار في الشريط الجانبي
                    const previewContainer = document.querySelector('.admin-card .text-center');
                    if (previewContainer) {
                        // إخفاء العنصر النائب إذا كان موجوداً
                        const placeholder = previewContainer.querySelector('.bg-secondary');
                        if (placeholder) {
                            placeholder.style.display = 'none';
                        }
                        
                        // البحث عن صورة موجودة أو إنشاء صورة جديدة
                        let previewImg = previewContainer.querySelector('img');
                        if (!previewImg) {
                            previewImg = document.createElement('img');
                            previewImg.className = 'img-fluid mb-2';
                            previewImg.style.maxHeight = '60px';
                            previewImg.style.maxWidth = '150px';
                            previewImg.style.borderRadius = '8px';
                            previewImg.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
                            previewContainer.insertBefore(previewImg, previewContainer.querySelector('h5'));
                        }
                        
                        previewImg.src = e.target.result;
                        previewImg.style.display = 'block';
                    }
                    
                    // تحديث معاينة الشعار في حقل الرفع
                    const formGroup = document.querySelector('.admin-form-group');
                    if (formGroup) {
                        let currentLogoImg = formGroup.querySelector('img');
                        if (!currentLogoImg) {
                            currentLogoImg = document.createElement('img');
                            currentLogoImg.className = 'img-fluid';
                            currentLogoImg.style.maxHeight = '60px';
                            currentLogoImg.style.borderRadius = '8px';
                            currentLogoImg.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
                            currentLogoImg.style.marginBottom = '8px';
                            
                            const label = formGroup.querySelector('label');
                            if (label) {
                                label.insertAdjacentElement('afterend', currentLogoImg);
                            }
                        }
                        currentLogoImg.src = e.target.result;
                        currentLogoImg.style.display = 'block';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }
});

function updatePreview() {
    const siteName = document.getElementById('site_name').value;
    const siteDescription = document.getElementById('site_description').value;
    const currencyCode = document.getElementById('currency_code').value;
    const currencySymbol = document.getElementById('currency_symbol').value;
    
    // تحديث اسم الموقع
    const nameElement = document.querySelector('.admin-card h5');
    if (nameElement && siteName) {
        nameElement.textContent = siteName;
    }
    
    // تحديث وصف الموقع
    const descElement = document.querySelector('.admin-card p');
    if (descElement && siteDescription) {
        descElement.textContent = siteDescription;
    }
    
    // تحديث العملة
    const currencyElements = document.querySelectorAll('.admin-badge');
    if (currencyElements.length >= 2) {
        if (currencyCode) {
            currencyElements[0].textContent = currencyCode;
        }
        if (currencySymbol) {
            currencyElements[1].textContent = currencySymbol;
        }
    }
}
</script>
@endpush