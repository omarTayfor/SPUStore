@push('styles')
<link href="{{ asset('css/navbar.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('js/navbar-extra.js') }}"></script>
@endpush

<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm compact-navbar" style="background-color: var(--primary-color) !important;">
    <div class="container-fluid px-3">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('home') }}">
            @if(has_logo())
                <img src="{{ site_logo() }}" alt="{{ site_name() }}" height="32" class="me-2" style="max-width: 120px;">
            @endif
            <span class="brand-text">{{ site_name() }}</span>
        </a>

        <!-- Mobile menu button -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Main Navigation -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        {{ __('app.home') }}
                    </a>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('products.*') ? 'active' : '' }}" 
                       href="#" id="brandsDropdown" role="button" data-bs-toggle="dropdown">
                        {{ __('app.car_brands') }}
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="brandsDropdown">
                        @if(isset($navbarBrands) && $navbarBrands->count() > 0)
                            @foreach($navbarBrands as $brand)
                                <li class="dropdown-submenu">
                                    <a class="dropdown-item d-flex justify-content-between" 
                                       href="{{ route('products.brand', $brand->slug) }}">
                                        {{ $brand->name }}
                                        @if($brand->models->count() > 0)
                                            <span>←</span>
                                        @endif
                                    </a>
                                    @if($brand->models->count() > 0)
                                        <ul class="dropdown-menu submenu">
                                            @foreach($brand->models as $model)
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('products.brand', $brand->slug) }}?model={{ $model->slug }}">
                                                        {{ $model->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                            <li><hr class="dropdown-divider"></li>
                        @endif
                        <li>
                            <a class="dropdown-item" href="{{ route('products.index') }}">
                                {{ __('app.all_products') }}
                            </a>
                        </li>
                    </ul>
                </li>
                
                <!-- Dynamic Pages -->
                @if(isset($navigationPages) && $navigationPages->count() > 0)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" 
                           data-bs-toggle="dropdown">
                            {{ __('app.more') }}
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="pagesDropdown">
                            @foreach($navigationPages as $page)
                                <li>
                                    <a class="dropdown-item" href="{{ route('pages.show', $page->slug) }}">
                                        @if($page->slug == 'about-us')
                                            {{ __('app.about_us') }}
                                        @elseif($page->slug == 'privacy-policy')
                                            {{ __('app.privacy_policy') }}
                                        @elseif($page->slug == 'terms-of-service')
                                            {{ __('app.terms_of_service') }}
                                        @elseif($page->slug == 'contact-us')
                                            {{ __('app.contact_us') }}
                                        @else
                                            {{ $page->title }}
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @else
                    <!-- Default More dropdown when no dynamic pages -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" 
                           data-bs-toggle="dropdown">
                            {{ __('app.more') }}
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="pagesDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('about') }}">
                                    {{ __('app.about_us') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('contact') }}">
                                    {{ __('app.contact_us') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('faq') }}">
                                    {{ __('app.faq') }}
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
            </ul>

            <!-- Search Form -->
            <form class="d-flex search-form me-3" action="{{ route('products.search') }}" method="GET">
                <div class="input-group input-group-sm">
                    <input class="form-control" type="search" name="q" 
                           placeholder="{{ __('app.search_for_parts') }}" 
                           value="{{ request('q') }}">
                    <button class="btn btn-primary btn-sm" type="submit">{{ __('app.search') }}</button>
                </div>
            </form>

            <!-- User Actions -->
            <ul class="navbar-nav">
                <!-- Cart -->
                <li class="nav-item">
                    <a class="nav-link position-relative" href="{{ route('cart') }}" title="{{ __('app.shopping_cart') }}">
                        {{ __('app.cart') }}
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none" 
                              id="cart-count">0</span>
                    </a>
                </li>

                <!-- User Account -->
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" 
                           role="button" data-bs-toggle="dropdown">
                            {{ Str::limit(Auth::user()->name ?? __('app.my_account'), 10) }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile') }}">{{ __('app.profile') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('wishlist.index') }}">{{ __('app.wishlist') }}</a></li>
                            <li><a class="dropdown-item" href="#">{{ __('app.order_history') }}</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="#"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('app.logout') }}
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">{{ __('app.login') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">{{ __('app.register') }}</a>
                    </li>
                @endauth

                <!-- Language Switcher -->
                <li class="nav-item">
                    <a class="nav-link lang-btn" 
                       href="{{ route('locale.switch', app()->getLocale() == 'ar' ? 'en' : 'ar') }}" 
                       onclick="handleLanguageSwitch(event)">
                        @if(app()->getLocale() == 'ar')
                            English
                        @else
                            عربي
                        @endif
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Loading overlay for language switching -->
<div id="language-loading" class="d-none position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex align-items-center justify-content-center" style="z-index: 9999;">
    <div class="text-center text-white">
        <div class="spinner-border text-light mb-2" role="status">
            <span class="visually-hidden">{{ __('app.loading') }}</span>
        </div>
        <div>{{ __('app.loading') }}</div>
    </div>
</div>