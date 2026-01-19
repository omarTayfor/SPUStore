<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'لوحة التحكم') - {{ site_name() }}</title>
    
    @if(has_favicon())
        <link rel="icon" type="image/x-icon" href="{{ site_favicon() }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ site_favicon() }}">
    @endif

    <!-- Bootstrap CSS RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    
    <!-- Unified Theme CSS -->
    <link href="{{ asset('css/unified-theme.css') }}" rel="stylesheet">
    
    <!-- Unified Admin CSS -->
    <link href="{{ asset('css/unified-admin.css') }}" rel="stylesheet">
    
    <!-- Dynamic Colors CSS -->
    @if(\App\Helpers\ColorHelper::isDynamicColorsEnabled())
        <link href="{{ \App\Helpers\ColorHelper::getDynamicCSSPath() }}" rel="stylesheet">
    @endif
    
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="admin-layout">
    <!-- Sidebar -->
    <nav class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-header">
            @if(has_logo())
                <img src="{{ site_logo() }}" alt="{{ site_name() }}" class="img-fluid mb-2" style="max-height: 50px; max-width: 150px;">
            @endif
            <h5>{{ site_name() }}</h5>
            <p class="admin-subtitle">لوحة التحكم</p>
        </div>
        
        <div class="admin-nav">
            <!-- القسم الرئيسي -->
            <div class="admin-nav-section">
                <div class="admin-nav-section-header">الرئيسية</div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                       href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span class="nav-text">لوحة التحكم</span>
                    </a>
                </div>
            </div>
            
            <!-- إدارة المنتجات -->
            <div class="admin-nav-section">
                <div class="admin-nav-section-header">إدارة المنتجات</div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link {{ request()->routeIs('admin.products.index') || request()->routeIs('admin.products.create') || request()->routeIs('admin.products.edit') ? 'active' : '' }}" 
                       href="{{ route('admin.products.index') }}">
                        <i class="fas fa-box"></i>
                        <span class="nav-text">المنتجات</span>
                    </a>
                </div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link {{ request()->routeIs('admin.brands*') ? 'active' : '' }}" 
                       href="{{ route('admin.brands.index') }}">
                        <i class="fas fa-tags"></i>
                        <span class="nav-text">العلامات التجارية</span>
                    </a>
                </div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}" 
                       href="{{ route('admin.categories.index') }}">
                        <i class="fas fa-list"></i>
                        <span class="nav-text">الفئات</span>
                    </a>
                </div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link {{ request()->routeIs('admin.car-models*') ? 'active' : '' }}" 
                       href="{{ route('admin.car-models.index') }}">
                        <i class="fas fa-car"></i>
                        <span class="nav-text">موديلات السيارات</span>
                    </a>
                </div>
            </div>
            
            <!-- إدارة العملاء والطلبات -->
            <div class="admin-nav-section">
                <div class="admin-nav-section-header">إدارة العملاء</div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link {{ request()->routeIs('admin.customers*') ? 'active' : '' }}" 
                       href="{{ route('admin.customers.index') }}">
                        <i class="fas fa-users"></i>
                        <span class="nav-text">العملاء</span>
                    </a>
                </div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}" 
                       href="{{ route('admin.orders.index') }}">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="nav-text">الطلبات</span>
                    </a>
                </div>
            </div>
            
            <!-- الإعدادات المالية -->
            <div class="admin-nav-section">
                <div class="admin-nav-section-header">الإعدادات المالية</div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link {{ request()->routeIs('admin.payment-methods*') ? 'active' : '' }}" 
                       href="{{ route('admin.payment-methods.index') }}">
                        <i class="fas fa-credit-card"></i>
                        <span class="nav-text">طرق الدفع</span>
                    </a>
                </div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link {{ request()->routeIs('admin.shipping-methods*') ? 'active' : '' }}" 
                       href="{{ route('admin.shipping-methods.index') }}">
                        <i class="fas fa-shipping-fast"></i>
                        <span class="nav-text">طرق الشحن</span>
                    </a>
                </div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link {{ request()->routeIs('admin.coupons*') ? 'active' : '' }}" 
                       href="{{ route('admin.coupons.index') }}">
                        <i class="fas fa-percentage"></i>
                        <span class="nav-text">الكوبونات</span>
                    </a>
                </div>
            </div>
            
                <!-- أدوات النظام -->
                <div class="admin-nav-section">
                    <div class="admin-nav-section-header">أدوات النظام</div>
                    <div class="admin-nav-item">
                        <a class="admin-nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}" 
                           href="{{ route('admin.settings.index') }}">
                            <i class="fas fa-cog"></i>
                            <span class="nav-text">الإعدادات العامة</span>
                        </a>
                    </div>
                    <div class="admin-nav-item">
                        <a class="admin-nav-link {{ request()->routeIs('admin.color-schemes*') ? 'active' : '' }}" 
                           href="{{ route('admin.color-schemes.index') }}">
                            <i class="fas fa-palette"></i>
                            <span class="nav-text">أنظمة الألوان</span>
                        </a>
                    </div>
                    <div class="admin-nav-item">
                        <a class="admin-nav-link {{ request()->routeIs('admin.import*') ? 'active' : '' }}" 
                           href="{{ route('admin.import.index') }}">
                            <i class="fas fa-file-import"></i>
                            <span class="nav-text">استيراد CSV</span>
                        </a>
                    </div>
                    <div class="admin-nav-item">
                        <a class="admin-nav-link {{ request()->routeIs('admin.activity-logs*') ? 'active' : '' }}" 
                           href="{{ route('admin.activity-logs.index') }}">
                            <i class="fas fa-history"></i>
                            <span class="nav-text">سجل الأنشطة</span>
                        </a>
                    </div>
                </div>
            
            <!-- روابط سريعة -->
            <div class="admin-nav-section">
                <div class="admin-nav-section-header">روابط سريعة</div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link" href="{{ route('home') }}" target="_blank">
                        <i class="fas fa-external-link-alt"></i>
                        <span class="nav-text">عرض الموقع</span>
                    </a>
                </div>
                <div class="admin-nav-item">
                    <a class="admin-nav-link" href="{{ route('admin.logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="nav-text">تسجيل الخروج</span>
                    </a>
                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="admin-main" id="adminMain">
        <!-- Header -->
        <div class="admin-header">
            <div class="admin-header-left">
                <button class="admin-btn admin-btn-outline" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <nav class="admin-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة التحكم</a></li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
            <div class="admin-header-right">
                <div class="dropdown">
                    <button class="admin-btn admin-btn-outline dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user"></i>
                        {{ Auth::user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}">
                            <i class="fas fa-cog me-2"></i>الإعدادات
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="{{ route('admin.logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="container-fluid p-4" style="background-color: var(--background-color); min-height: calc(100vh - 80px);">
            @if(session('success'))
                <div class="admin-alert admin-alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="admin-alert admin-alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="admin-alert admin-alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ session('warning') }}
                </div>
            @endif

            @if(session('info'))
                <div class="admin-alert admin-alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    {{ session('info') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Admin JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar toggle functionality
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('adminSidebar');
            const main = document.getElementById('adminMain');
            
            if (sidebarToggle && sidebar && main) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                    main.classList.toggle('sidebar-collapsed');
                });
            }
            
            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.admin-alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-20px)';
                    setTimeout(function() {
                        alert.remove();
                    }, 300);
                }, 5000);
            });
            
            // Form confirmation for delete actions
            const deleteForms = document.querySelectorAll('form[method="POST"] input[name="_method"][value="DELETE"]');
            deleteForms.forEach(function(methodInput) {
                const form = methodInput.closest('form');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const confirmMessage = 'هل أنت متأكد من هذا الإجراء؟';
                        if (confirm(confirmMessage)) {
                            const newForm = document.createElement('form');
                            newForm.method = 'POST';
                            newForm.action = form.action;
                            
                            const csrfToken = document.querySelector('meta[name="csrf-token"]');
                            if (csrfToken) {
                                const csrfInput = document.createElement('input');
                                csrfInput.type = 'hidden';
                                csrfInput.name = '_token';
                                csrfInput.value = csrfToken.getAttribute('content');
                                newForm.appendChild(csrfInput);
                            }
                            
                            const methodInput = document.createElement('input');
                            methodInput.type = 'hidden';
                            methodInput.name = '_method';
                            methodInput.value = 'DELETE';
                            newForm.appendChild(methodInput);
                            
                            document.body.appendChild(newForm);
                            newForm.submit();
                        }
                    });
                }
            });
            
            console.log('✅ Admin panel loaded successfully');
        });
    </script>
    
    @stack('scripts')
</body>
</html>