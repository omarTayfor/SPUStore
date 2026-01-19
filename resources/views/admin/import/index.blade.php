@extends('layouts.admin')

@section('title', 'استيراد المنتجات')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">المنتجات</a></li>
    <li class="breadcrumb-item active">استيراد المنتجات</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="admin-header-section mb-4">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="d-flex align-items-center">
                            <div>
                                <h1 class="admin-title mb-1">استيراد المنتجات</h1>
                                <p class="admin-subtitle text-muted mb-0">استيراد منتجات بعدد كبير من ملف Excel أو CSV</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="d-flex gap-2 justify-content-lg-end">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-admin btn-admin-secondary">
                                <i class="fas fa-arrow-right me-2"></i>العودة للقائمة
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Card -->
            <div class="card admin-card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-upload me-2"></i>استيراد المنتجات</h5>
                </div>
                <div class="card-body">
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
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>الأخطاء:</h6>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Instructions Card -->
                    <div class="card bg-light mb-4">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>تعليمات الاستيراد</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="fw-bold mb-3">خطوات الاستيراد:</h6>
                                    <ol class="mb-0">
                                        <li>قم بتحميل قالب CSV/Excel من الزر أدناه</li>
                                        <li>املأ بيانات المنتجات في القالب مع مراعاة التنسيق</li>
                                        <li>الحقول المطلوبة: <code>name</code> (أو brand+model+part_name), <code>category</code>, <code>price</code></li>
                                        <li>الحقول الاختيارية: جميع الحقول الأخرى (name_ar, description, description_ar, sale_price, إلخ)</li>
                                        <li>يمكنك استخدام ملف Excel (.xlsx, .xls) أو CSV (.csv, .txt)</li>
                                        <li>الحد الأقصى لحجم الملف: 20 ميجابايت</li>
                                        <li>سيتم توليد SKU تلقائياً إذا لم يتم توفيره</li>
                                    </ol>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-primary">
                                        <div class="card-body text-center">
                                            <h6 class="fw-bold mb-3">تحميل القالب</h6>
                                            <a href="{{ route('admin.import.template') }}" class="btn btn-primary btn-lg w-100">
                                                <i class="fas fa-download me-2"></i>تحميل قالب CSV
                                            </a>
                                            <small class="text-muted d-block mt-2">يحتوي على جميع الحقول المتاحة</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Import Form -->
                    <form action="{{ route('admin.import.process') }}" method="POST" enctype="multipart/form-data" id="importForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="import_file" class="form-label fw-bold">
                                        اختر ملف الاستيراد <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" 
                                           class="form-control form-control-lg @error('import_file') is-invalid @enderror" 
                                           id="import_file" 
                                           name="import_file" 
                                           accept=".csv,.txt,.xlsx,.xls" 
                                           required>
                                    @error('import_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        الحد الأقصى: 20 ميجابايت. الصيغ المدعومة: CSV, TXT, Excel (.xlsx, .xls)
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-success btn-lg w-100" id="submitBtn">
                                            <i class="fas fa-upload me-2"></i>بدء الاستيراد
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Import Results -->
                    @if(session('import_details'))
                        <div class="mt-4">
                            <h5 class="mb-3"><i class="fas fa-list me-2"></i>تفاصيل الاستيراد:</h5>
                            <div class="card">
                                <div class="card-body">
                                    <div style="max-height: 400px; overflow-y: auto; direction: ltr; text-align: left;">
                                        @foreach(session('import_details') as $message)
                                            <div class="mb-2 p-2 rounded {{ strpos($message, 'Error') !== false || strpos($message, 'error') !== false ? 'bg-danger bg-opacity-10 text-danger' : 'bg-success bg-opacity-10 text-success' }}">
                                                @if(strpos($message, 'Error') !== false || strpos($message, 'error') !== false)
                                                    <i class="fas fa-times-circle me-2"></i>
                                                @else
                                                    <i class="fas fa-check-circle me-2"></i>
                                                @endif
                                                {{ $message }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Available Fields Table -->
                    <div class="mt-4">
                        <h5 class="mb-3"><i class="fas fa-table me-2"></i>الحقول المتاحة في القالب:</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 20%;">اسم الحقل</th>
                                        <th style="width: 15%;">النوع</th>
                                        <th style="width: 65%;">الوصف</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>name</code></td>
                                        <td><span class="badge bg-danger">مطلوب*</span></td>
                                        <td>اسم المنتج بالإنجليزية (أو استخدم brand+model+part_name)</td>
                                    </tr>
                                    <tr>
                                        <td><code>name_ar</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>اسم المنتج بالعربية</td>
                                    </tr>
                                    <tr>
                                        <td><code>sku</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>رمز المنتج (سيتم توليده تلقائياً إذا لم يتم توفيره)</td>
                                    </tr>
                                    <tr>
                                        <td><code>description</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>وصف المنتج بالإنجليزية</td>
                                    </tr>
                                    <tr>
                                        <td><code>description_ar</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>وصف المنتج بالعربية</td>
                                    </tr>
                                    <tr>
                                        <td><code>brand</code></td>
                                        <td><span class="badge bg-warning">مطلوب*</span></td>
                                        <td>اسم العلامة التجارية (مطلوب إذا لم يتم توفير name مباشرة)</td>
                                    </tr>
                                    <tr>
                                        <td><code>model</code></td>
                                        <td><span class="badge bg-warning">مطلوب*</span></td>
                                        <td>اسم الموديل (مطلوب إذا لم يتم توفير name مباشرة)</td>
                                    </tr>
                                    <tr>
                                        <td><code>category</code></td>
                                        <td><span class="badge bg-danger">مطلوب*</span></td>
                                        <td>اسم الفئة</td>
                                    </tr>
                                    <tr>
                                        <td><code>price</code></td>
                                        <td><span class="badge bg-danger">مطلوب*</span></td>
                                        <td>السعر الأساسي (رقم عشري)</td>
                                    </tr>
                                    <tr>
                                        <td><code>sale_price</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>سعر التخفيض (رقم عشري)</td>
                                    </tr>
                                    <tr>
                                        <td><code>cost_price</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>سعر التكلفة (رقم عشري)</td>
                                    </tr>
                                    <tr>
                                        <td><code>stock_quantity</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>الكمية المتوفرة (افتراضي: 0)</td>
                                    </tr>
                                    <tr>
                                        <td><code>min_stock_level</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>الحد الأدنى للمخزون (افتراضي: 5)</td>
                                    </tr>
                                    <tr>
                                        <td><code>generation_years</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>سنوات الجيل (مثال: 2013-2019 أو 2016) - سيتم البحث عن الجيل تلقائياً بناءً على الموديل</td>
                                    </tr>
                                    <tr>
                                        <td><code>generation_id</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>معرف الجيل مباشرة (استخدم generation_years بدلاً منه إن أمكن)</td>
                                    </tr>
                                    <tr>
                                        <td><code>is_active</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>منتج نشط (1 أو true أو نعم = نشط، 0 أو false = غير نشط)</td>
                                    </tr>
                                    <tr>
                                        <td><code>is_featured</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>منتج مميز (1 أو true = نعم، 0 أو false = لا)</td>
                                    </tr>
                                    <tr>
                                        <td><code>is_bestseller</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>الأكثر مبيعاً (1 أو true = نعم، 0 أو false = لا)</td>
                                    </tr>
                                    <tr>
                                        <td><code>is_new_arrival</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>وصل حديثاً (1 أو true = نعم، 0 أو false = لا)</td>
                                    </tr>
                                    <tr>
                                        <td><code>show_in_homepage</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>عرض في الصفحة الرئيسية (افتراضي: 1)</td>
                                    </tr>
                                    <tr>
                                        <td><code>show_in_category</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>عرض في صفحات الفئات (افتراضي: 1)</td>
                                    </tr>
                                    <tr>
                                        <td><code>show_in_search</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>عرض في نتائج البحث (افتراضي: 1)</td>
                                    </tr>
                                    <tr>
                                        <td><code>display_order</code></td>
                                        <td><span class="badge bg-secondary">اختياري</span></td>
                                        <td>ترتيب العرض (رقم صحيح، افتراضي: 0)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('import_file');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('importForm');

    // File input validation
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const fileSize = file.size / 1024 / 1024; // Convert to MB
                const fileName = file.name;
                const fileExtension = fileName.split('.').pop().toLowerCase();
                
                if (fileSize > 20) {
                    alert('حجم الملف يجب أن يكون أقل من 20 ميجابايت');
                    this.value = '';
                    return;
                }
                
                const allowedExtensions = ['csv', 'txt', 'xlsx', 'xls'];
                if (!allowedExtensions.includes(fileExtension)) {
                    alert('يرجى اختيار ملف CSV أو Excel');
                    this.value = '';
                    return;
                }

                // Show file info
                const fileInfo = document.getElementById('fileInfo') || document.createElement('div');
                fileInfo.id = 'fileInfo';
                fileInfo.className = 'alert alert-info mt-2';
                fileInfo.innerHTML = `<i class="fas fa-file me-2"></i>تم اختيار: ${fileName} (${fileSize.toFixed(2)} MB)`;
                if (!document.getElementById('fileInfo')) {
                    fileInput.parentElement.appendChild(fileInfo);
                }
            }
        });
    }
    
    // Form submission loading state
    if (form) {
        form.addEventListener('submit', function(e) {
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري الاستيراد...';
            }
        });
    }
});
</script>
@endpush
