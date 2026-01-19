<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-authenticated" content="{{ Auth::check() ? 'true' : 'false' }}">
    


    <title>@yield('title', __('app.home')) - {{ site_name() }}</title>
    
    @if(has_favicon())
        <link rel="icon" type="image/x-icon" href="{{ site_favicon() }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ site_favicon() }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif
    
    <!-- SEO Meta Tags -->
    @hasSection('meta_description')
        <meta name="description" content="@yield('meta_description')">
    @else
        <meta name="description" content="{{ site_description() ?: __('app.welcome') }} - {{ site_name() }}">
    @endif
    
    @hasSection('meta_keywords')
        <meta name="keywords" content="@yield('meta_keywords')">
    @endif
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="@yield('title', __('app.home')) - {{ site_name() }}">
    @hasSection('meta_description')
        <meta property="og:description" content="@yield('meta_description')">
    @else
        <meta property="og:description" content="{{ site_description() ?: __('app.welcome') }} - {{ site_name() }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ site_name() }}">
    @if(has_logo())
        <meta property="og:image" content="{{ site_logo() }}">
    @endif
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('title', __('app.home')) - {{ site_name() }}">
    @hasSection('meta_description')
        <meta name="twitter:description" content="@yield('meta_description')">
    @else
        <meta name="twitter:description" content="{{ site_description() ?: __('app.welcome') }} - {{ site_name() }}">
    @endif
    @if(has_logo())
        <meta name="twitter:image" content="{{ site_logo() }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" crossorigin="anonymous">
    <!-- Bootstrap Icons as fallback -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Local icon fallbacks - removed non-existent file -->
    
    <!-- Bootstrap CSS - RTL/LTR based on language -->
    @if(app()->getLocale() == 'ar')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    
    <!-- Unified Theme CSS -->
    <link href="{{ asset('css/unified-theme.css') }}" rel="stylesheet">
    
    <!-- Unified Pages CSS -->
    <link href="{{ asset('css/unified-pages.css') }}" rel="stylesheet">
    
    <!-- Dynamic Colors CSS -->
    @if(\App\Helpers\ColorHelper::isDynamicColorsEnabled())
        <link href="{{ \App\Helpers\ColorHelper::getDynamicCSSPath() }}" rel="stylesheet">
    @endif
    
    <!-- Custom CSS -->
    <style>
        :root {
            /* Theme Colors - Override default Bootstrap colors */
            --primary-color: #00095b;
            --secondary-color: #E9ECEF;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #FFC107;
            --info-color: #17a2b8;
            --light-color: #F8F9FA;
            --dark-color: #212529;
        }

        body {
            font-family: 'Figtree', sans-serif;
            background-color: var(--light-color);
            color: var(--dark-color);
        }

        /* RTL specific styles */
        [dir="rtl"] {
            text-align: right;
        }

        [dir="rtl"] .navbar-brand {
            margin-right: 0;
            margin-left: 1rem;
        }

        [dir="rtl"] .dropdown-menu {
            right: 0;
            left: auto;
        }

        /* Navbar styles */
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }

        .navbar-brand img {
            height: 40px;
        }

        .search-form {
            max-width: 400px;
        }

        .cart-icon {
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        [dir="rtl"] .cart-count {
            right: auto;
            left: -8px;
        }

        /* Product card styles */
        .product-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,.1);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,.15);
        }

        .product-image {
            height: 200px;
            object-fit: cover;
        }

        .wishlist-btn {
            border: none;
            background: rgba(255,255,255,0.9);
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .wishlist-btn:hover {
            background: white;
            color: var(--danger-color);
        }

        /* Hero section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--info-color));
            color: white;
            padding: 4rem 0;
        }

        /* Footer styles */
        .footer {
            background-color: var(--dark-color);
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer h5 {
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .footer a {
            color: #adb5bd;
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer a:hover {
            color: white;
        }

        /* Language switcher */
        .language-switcher {
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
            transition: background-color 0.2s;
        }

        .language-switcher:hover {
            background-color: rgba(0,0,0,0.1);
        }

        /* Loading spinner */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .search-form {
                max-width: 100%;
                margin: 1rem 0;
            }
            
            .hero-section {
                padding: 2rem 0;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    @include('partials.navbar')

    <!-- Main Content -->
    <main>
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show m-3" role="alert">
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- jQuery - Load first with fallback -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Fallback to local jQuery if CDN fails
        if (typeof $ === 'undefined') {
            document.write('<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"><\/script>');
        }
    </script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Application JavaScript files - Load after jQuery -->
    <script>
        // Ensure jQuery is loaded before other scripts
        if (typeof $ === 'undefined') {
            console.error('jQuery failed to load from all CDNs');
            // Create a minimal jQuery-like object to prevent errors
            window.$ = window.jQuery = function() {
                console.warn('jQuery not available - some features may not work');
                return {
                    ready: function(fn) { if (typeof fn === 'function') fn(); },
                    on: function() { return this; },
                    off: function() { return this; },
                    find: function() { return this; },
                    each: function() { return this; },
                    html: function() { return this; },
                    val: function() { return this; },
                    addClass: function() { return this; },
                    removeClass: function() { return this; },
                    toggleClass: function() { return this; },
                    show: function() { return this; },
                    hide: function() { return this; },
                    fadeIn: function() { return this; },
                    fadeOut: function() { return this; },
                    click: function() { return this; },
                    submit: function() { return this; }
                };
            };
        } else {
            console.log('jQuery loaded successfully');
        }
    </script>
    
    <!-- Form Validation JavaScript -->
    <script src="{{ asset('js/form-validation.js') }}"></script>
    
    <!-- Search JavaScript -->
    <script src="{{ asset('js/search.js') }}"></script>
    
    <!-- Navbar JavaScript -->
    <script src="{{ asset('js/navbar.js') }}"></script>
    
    <!-- Cart and Wishlist JavaScript -->
    <script src="{{ asset('js/cart.js') }}"></script>
    
    <!-- Main Application JavaScript -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    <!-- Loading Issue Fix - Must run FIRST -->
    <script src="{{ asset('fix_loading_issue.js') }}"></script>
    
    <!-- Aggressive WebSocket Blocking - Must run FIRST -->
    <script>
        // Completely disable WebSocket functionality BEFORE any other scripts
        (function() {
            'use strict';
            
            // Block WebSocket constructor completely
            if (typeof WebSocket !== 'undefined') {
                window.WebSocket = function() {
                    console.log('🚫 WebSocket connection blocked - using AJAX instead');
                    return {
                        close: function() {},
                        send: function() {},
                        addEventListener: function() {},
                        removeEventListener: function() {},
                        readyState: 3, // CLOSED
                        CONNECTING: 0,
                        OPEN: 1,
                        CLOSING: 2,
                        CLOSED: 3
                    };
                };
                
                // Make it non-configurable
                Object.defineProperty(window, 'WebSocket', {
                    value: window.WebSocket,
                    writable: false,
                    configurable: false
                });
            }
            
            // Block EventSource (Server-Sent Events) as well
            if (typeof EventSource !== 'undefined') {
                window.EventSource = function() {
                    console.log('🚫 EventSource connection blocked');
                    return {
                        close: function() {},
                        addEventListener: function() {},
                        removeEventListener: function() {},
                        readyState: 2, // CLOSED
                        CONNECTING: 0,
                        OPEN: 1,
                        CLOSED: 2
                    };
                };
            }
            
            // Block any ws:// or wss:// URL attempts
            const originalFetch = window.fetch;
            window.fetch = function(url, options) {
                if (typeof url === 'string' && (url.startsWith('ws://') || url.startsWith('wss://'))) {
                    console.log('🚫 WebSocket URL blocked:', url);
                    return Promise.reject(new Error('WebSocket URLs are blocked'));
                }
                return originalFetch.apply(this, arguments);
            };
            
            console.log('✅ All WebSocket connections completely blocked - AJAX-only mode active');
        })();
    </script>
    
    <!-- Test WebSocket Blocking - Now runs after blocking is in place -->
    <script src="{{ asset('test-websocket-block.js') }}"></script>
    
    <!-- AJAX Real-time Updates (WebSocket replacement) -->
    <script src="{{ asset('reload.js') }}"></script>
    
    <!-- Simple Icon System - No JavaScript needed -->
    <script>
        // Simple console message for debugging
        console.log('✅ Icon system loaded - Emoji icons will always be visible');
    </script>

    <!-- Global JavaScript Configuration -->
    <script>
        // Aggressive loading overlay hiding - runs immediately
        (function() {
            function forceHideLoadingOverlays() {
                // Hide language loading overlay
                const languageLoading = document.getElementById('language-loading');
                if (languageLoading) {
                    languageLoading.classList.add('d-none');
                    languageLoading.classList.remove('d-flex');
                    languageLoading.style.display = 'none';
                }
                
                // Hide main loading overlay
                const loadingOverlay = document.getElementById('loading-overlay');
                if (loadingOverlay) {
                    loadingOverlay.classList.add('d-none');
                    loadingOverlay.classList.remove('d-flex');
                    loadingOverlay.style.display = 'none';
                }
                
                // Hide any other loading indicators
                const allLoadingElements = document.querySelectorAll('#loading-overlay, #loading-indicator, #language-loading, [id*="loading"], [class*="loading"]');
                allLoadingElements.forEach(overlay => {
                    overlay.classList.add('d-none');
                    overlay.style.display = 'none';
                });
            }
            
            // Run immediately
            forceHideLoadingOverlays();
            
            // Run when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', forceHideLoadingOverlays);
            }
            
            // Run when page is fully loaded
            window.addEventListener('load', forceHideLoadingOverlays);
            
            // Set up periodic check
            setInterval(forceHideLoadingOverlays, 2000);
        })();
        
        // Ensure no loading overlays are visible on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Hide any loading overlays that might be visible
            const loadingOverlays = document.querySelectorAll('#loading-overlay, #loading-indicator');
            loadingOverlays.forEach(overlay => {
                overlay.classList.add('d-none');
                overlay.style.display = 'none';
            });
        });
        
        // Set up global translations for JavaScript
        window.translations = {
            // Cart & Wishlist
            'added_to_cart': '{{ __("تم إضافة المنتج إلى العربة") }}',
            'removed_from_cart': '{{ __("تم حذف المنتج من العربة") }}',
            'added_to_wishlist': '{{ __("تم إضافة المنتج إلى المفضلة") }}',
            'removed_from_wishlist': '{{ __("تم حذف المنتج من المفضلة") }}',
            'cart_updated': '{{ __("تم تحديث العربة") }}',
            'login_required': '{{ __("يرجى تسجيل الدخول أولاً") }}',
            
            // Search
            'searching': '{{ __("جاري البحث...") }}',
            'no_results': '{{ __("لا توجد نتائج") }}',
            'search_error': '{{ __("حدث خطأ في البحث") }}',
            'loading': '{{ __("جاري التحميل...") }}',
            
            // General
            'success': '{{ __("تم بنجاح") }}',
            'error': '{{ __("حدث خطأ") }}',
            'confirm_delete': '{{ __("هل أنت متأكد من الحذف؟") }}',
            'please_wait': '{{ __("يرجى الانتظار...") }}',
            
            // Form validation
            'field_required': '{{ __("هذا الحقل مطلوب") }}',
            'invalid_email': '{{ __("البريد الإلكتروني غير صحيح") }}',
            'password_min_length': '{{ __("كلمة المرور يجب أن تكون 8 أحرف على الأقل") }}',
            'passwords_not_match': '{{ __("كلمات المرور غير متطابقة") }}',
            
            // Product interactions
            'view_details': '{{ __("عرض التفاصيل") }}',
            'out_of_stock': '{{ __("غير متوفر") }}',
            'all_models': '{{ __("جميع الموديلات") }}',
            'previous': '{{ __("السابق") }}',
            'next': '{{ __("التالي") }}',
            'no_results_found': '{{ __("لم يتم العثور على نتائج") }}',
            'no_results_message': '{{ __("جرب تغيير معايير البحث أو تصفح المنتجات حسب الفئة") }}',
            'clear_all_filters': '{{ __("مسح جميع الفلاتر") }}',
            'search_suggestions': '{{ __("اقتراحات البحث") }}',
            'search_engine_parts': '{{ __("قطع المحرك") }}',
            'search_brake_parts': '{{ __("قطع الفرامل") }}',
            'browse_by_brand': '{{ __("تصفح حسب الماركة") }}',
            'showing_results': '{{ __("عرض :from إلى :to من أصل :total نتيجة") }}'
        };

        $(document).ready(function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Initialize popovers
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 5000);

            // Smooth scrolling for all anchor links
            $('a[href^="#"]').on('click', function(e) {
                var target = $(this.getAttribute('href'));
                if (target.length) {
                    e.preventDefault();
                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 500);
                }
            });

            // Add loading states to buttons
            $('.btn-loading').on('click', function() {
                var btn = $(this);
                var originalText = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Loading...');
                
                // Re-enable after 3 seconds (adjust as needed)
                setTimeout(function() {
                    btn.prop('disabled', false).html(originalText);
                }, 3000);
            });

            // Initialize lazy loading for images
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.remove('lazy');
                            img.classList.add('loaded');
                            observer.unobserve(img);
                        }
                    });
                });

                document.querySelectorAll('img[data-src]').forEach(img => {
                    imageObserver.observe(img);
                });
            }

            // Add animation classes to elements when they come into view
            if ('IntersectionObserver' in window) {
                const animationObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('animate-fade-in-up');
                            animationObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                document.querySelectorAll('.animate-on-scroll').forEach(el => {
                    animationObserver.observe(el);
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>