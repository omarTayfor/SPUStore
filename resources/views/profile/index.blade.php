@extends('layouts.app')

@section('title', 'الملف الشخصي')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="profile-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="profile-card">
                    <!-- Profile Header -->
                    <div class="profile-header">
                        <div class="profile-avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <h2 class="profile-name">{{ $user->name }}</h2>
                        <div class="profile-role">
                            @if($user->role === 'admin')
                                👑 مدير النظام
                            @else
                                👤 عميل
                            @endif
                        </div>
                    </div>

                    <div class="p-4">
                        @if (session('success'))
                            <div class="alert alert-success">
                                ✅ {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">
                                ❌ {{ session('error') }}
                            </div>
                        @endif

                        <!-- Profile Stats -->
                        <div class="profile-stats">
                            <div class="stat-card">
                                <div class="stat-number">{{ $user->orders()->count() }}</div>
                                <div class="stat-label">الطلبات</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number">{{ $user->wishlist()->count() }}</div>
                                <div class="stat-label">المفضلة</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number">{{ $user->cart()->count() }}</div>
                                <div class="stat-label">عربة التسوق</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number">{{ \Carbon\Carbon::parse($user->created_at)->diffInDays(now()) }}</div>
                                <div class="stat-label">أيام العضوية</div>
                            </div>
                        </div>

                        <!-- Profile Tabs -->
                        <div class="profile-tabs">
                            <button class="profile-tab active" onclick="showTab('personal')">
                                👤 المعلومات الشخصية
                            </button>
                            <button class="profile-tab" onclick="showTab('password')">
                                🔒 كلمة المرور
                            </button>
                            <button class="profile-tab" onclick="showTab('orders')">
                                📦 طلباتي
                            </button>
                            <button class="profile-tab" onclick="showTab('account')">
                                📊 معلومات الحساب
                            </button>
                        </div>

                        <!-- Personal Information Tab -->
                        <div id="personal" class="tab-content active">
                            <form method="POST" action="{{ route('profile.update') }}">
                                @csrf
                                @method('PUT')
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name" class="form-label">الاسم الكامل</label>
                                            <input type="text" 
                                                   class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" 
                                                   name="name" 
                                                   value="{{ old('name', $user->name) }}" 
                                                   required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email" class="form-label">البريد الإلكتروني</label>
                                            <input type="email" 
                                                   class="form-control @error('email') is-invalid @enderror" 
                                                   id="email" 
                                                   name="email" 
                                                   value="{{ old('email', $user->email) }}" 
                                                   required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone" class="form-label">رقم الهاتف</label>
                                            <input type="text" 
                                                   class="form-control @error('phone') is-invalid @enderror" 
                                                   id="phone" 
                                                   name="phone" 
                                                   value="{{ old('phone', $user->phone) }}">
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="city" class="form-label">المدينة</label>
                                            <input type="text" 
                                                   class="form-control @error('city') is-invalid @enderror" 
                                                   id="city" 
                                                   name="city" 
                                                   value="{{ old('city', $user->city) }}">
                                            @error('city')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="address" class="form-label">العنوان</label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" 
                                              id="address" 
                                              name="address" 
                                              rows="3">{{ old('address', $user->address) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">
                                        💾 حفظ التغييرات
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Password Change Tab -->
                        <div id="password" class="tab-content">
                            <form method="POST" action="{{ route('profile.password') }}">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-group">
                                    <label for="current_password" class="form-label">كلمة المرور الحالية</label>
                                    <input type="password" 
                                           class="form-control @error('current_password') is-invalid @enderror" 
                                           id="current_password" 
                                           name="current_password" 
                                           required>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password" class="form-label">كلمة المرور الجديدة</label>
                                            <input type="password" 
                                                   class="form-control @error('password') is-invalid @enderror" 
                                                   id="password" 
                                                   name="password" 
                                                   required>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                                            <input type="password" 
                                                   class="form-control" 
                                                   id="password_confirmation" 
                                                   name="password_confirmation" 
                                                   required>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-warning">
                                        🔒 تحديث كلمة المرور
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Orders Tab -->
                        <div id="orders" class="tab-content">
                            <h5 class="mb-4">📦 طلباتي</h5>
                            
                            @if($user->orders->count() > 0)
                                <div class="row">
                                    @foreach($user->orders->take(5) as $order)
                                        <div class="col-md-6 mb-3">
                                            <div class="stat-card">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h6 class="mb-0">طلب #{{ $order->id }}</h6>
                                                    <span class="badge 
                                                        @if($order->status === 'completed') bg-success
                                                        @elseif($order->status === 'pending') bg-warning
                                                        @elseif($order->status === 'cancelled') bg-danger
                                                        @else bg-info
                                                        @endif">
                                                        @if($order->status === 'completed') مكتمل
                                                        @elseif($order->status === 'pending') في الانتظار
                                                        @elseif($order->status === 'cancelled') ملغي
                                                        @else {{ $order->status }}
                                                        @endif
                                                    </span>
                                                </div>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <small class="text-muted">التاريخ:</small><br>
                                                        <strong>{{ $order->created_at->format('Y-m-d') }}</strong>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted">المجموع:</small><br>
                                                        <strong>{{ number_format($order->total, 2) }} ريال</strong>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="text-center">
                                                    <a href="#" class="btn btn-outline-primary btn-sm">
                                                        عرض التفاصيل
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                
                                @if($user->orders->count() > 5)
                                    <div class="text-center mt-3">
                                        <a href="#" class="btn btn-primary">
                                            عرض جميع الطلبات
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-5">
                                    <div class="stat-card">
                                        <div class="stat-number">📦</div>
                                        <div class="stat-label">لا توجد طلبات بعد</div>
                                        <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
                                            ابدأ التسوق الآن
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Account Information Tab -->
                        <div id="account" class="tab-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="mb-3">📊 معلومات الحساب</h5>
                                    <div class="stat-card">
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>الدور:</strong>
                                            </div>
                                            <div class="col-6">
                                                @if($user->role === 'admin')
                                                    <span class="badge bg-danger">👑 مدير</span>
                                                @else
                                                    <span class="badge bg-primary">👤 عميل</span>
                                                @endif
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>تاريخ التسجيل:</strong>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->created_at->format('Y-m-d') }}
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>آخر تحديث:</strong>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->updated_at->format('Y-m-d H:i') }}
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>حالة الحساب:</strong>
                                            </div>
                                            <div class="col-6">
                                                @if($user->is_blocked)
                                                    <span class="badge bg-danger">🚫 محظور</span>
                                                @else
                                                    <span class="badge bg-success">✅ نشط</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="mb-3">🔗 روابط سريعة</h5>
                                    <div class="quick-links">
                                        <a href="{{ route('home') }}" class="quick-link">
                                            <span class="quick-link-icon">🏠</span>
                                            <div>الصفحة الرئيسية</div>
                                        </a>
                                        <a href="{{ route('products.index') }}" class="quick-link">
                                            <span class="quick-link-icon">📦</span>
                                            <div>تصفح المنتجات</div>
                                        </a>
                                        <a href="{{ route('cart') }}" class="quick-link">
                                            <span class="quick-link-icon">🛒</span>
                                            <div>عربة التسوق</div>
                                        </a>
                                        <a href="{{ route('wishlist.index') }}" class="quick-link">
                                            <span class="quick-link-icon">❤️</span>
                                            <div>المفضلة</div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tab contents
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(content => content.classList.remove('active'));
    
    // Remove active class from all tabs
    const tabs = document.querySelectorAll('.profile-tab');
    tabs.forEach(tab => tab.classList.remove('active'));
    
    // Show selected tab content
    document.getElementById(tabName).classList.add('active');
    
    // Add active class to clicked tab
    event.target.classList.add('active');
}
</script>
@endsection