@extends('layouts.app')

@section('title', $brand->name . ' - ' . __('app.parts'))

@push('styles')
<link href="{{ asset('css/products-brand.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="products-page">
    <!-- Hero Section -->
    <div class="products-hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            {{ $brand->name }} {{ __('app.parts') }}
                        </h1>
                        <p class="hero-subtitle">
                            @if(app()->getLocale() == 'ar')
                                اكتشف مجموعة واسعة من قطع غيار {{ $brand->name }} عالية الجودة
                            @else
                                Discover a wide range of high-quality {{ $brand->name }} auto parts
                            @endif
                        </p>
                        <div class="hero-stats">
                            <div class="stat-item">
                                <div class="stat-number">{{ $products->total() }}</div>
                                <div class="stat-label">
                                    @if(app()->getLocale() == 'ar') إجمالي المنتجات @else Total Products @endif
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">{{ $products->count() }}</div>
                                <div class="stat-label">
                                    @if(app()->getLocale() == 'ar') المعروض الآن @else Showing Now @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="hero-image">
                        <i class="fas fa-car-side fa-5x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="filters-card">
                    <div class="filters-header">
                        <h5 class="filters-title">
                            <i class="fas fa-filter me-2"></i>
                            {{ __('app.filters') }}
                        </h5>
                    </div>
                    <div class="filters-body">
                        <form id="filter-form" method="GET">
                            <!-- Search within brand -->
                            <div class="filter-group">
                                <label for="search" class="filter-label">
                                    <i class="fas fa-search me-2"></i>
                                    {{ __('app.search') }}
                                </label>
                                <input type="text" class="filter-input" id="search" name="q" 
                                       value="{{ request('q') }}" 
                                       placeholder="{{ __('app.search_within_brand', ['brand' => $brand->name]) }}">
                            </div>

                            <!-- Model Filter -->
                            @if($filterOptions['models']->count() > 0)
                            <div class="filter-group">
                                <label for="model" class="filter-label">
                                    <i class="fas fa-car me-2"></i>
                                    {{ __('app.model') }}
                                </label>
                                <select class="filter-select" id="model" name="model_id">
                                    <option value="">{{ __('app.all_models') }}</option>
                                    @foreach($filterOptions['models'] as $model)
                                        <option value="{{ $model->id }}" 
                                                {{ (request('model_id') == $model->id || request('model') == $model->slug) ? 'selected' : '' }}>
                                            {{ $model->name }} ({{ $model->products_count }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <!-- Category Filter -->
                            @if($filterOptions['categories']->count() > 0)
                            <div class="filter-group">
                                <label for="category" class="filter-label">
                                    <i class="fas fa-tags me-2"></i>
                                    {{ __('app.category') }}
                                </label>
                                <select class="filter-select" id="category" name="category_id">
                                    <option value="">{{ __('app.all_categories') }}</option>
                                    @foreach($filterOptions['categories'] as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }} ({{ $category->products_count }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <!-- Year Filter -->
                            @if($filterOptions['years']->count() > 0)
                            <div class="filter-group">
                                <label for="year" class="filter-label">
                                    <i class="fas fa-calendar me-2"></i>
                                    {{ __('app.production_year') }}
                                </label>
                                <select class="filter-select" id="year" name="year">
                                    <option value="">{{ __('app.all_years') }}</option>
                                    @foreach($filterOptions['years'] as $year)
                                        <option value="{{ $year }}" 
                                                {{ request('year') == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <!-- Price Range -->
                            @if($filterOptions['price_range'])
                            <div class="filter-group">
                                <label class="filter-label">
                                    <i class="fas fa-dollar-sign me-2"></i>
                                    {{ __('app.price_range') }}
                                </label>
                                <div class="price-range-inputs">
                                    <input type="number" class="filter-input" 
                                           name="min_price" placeholder="{{ __('app.min') }}"
                                           value="{{ request('min_price') }}"
                                           min="{{ $filterOptions['price_range']->min_price }}"
                                           max="{{ $filterOptions['price_range']->max_price }}">
                                    <input type="number" class="filter-input" 
                                           name="max_price" placeholder="{{ __('app.max') }}"
                                           value="{{ request('max_price') }}"
                                           min="{{ $filterOptions['price_range']->min_price }}"
                                           max="{{ $filterOptions['price_range']->max_price }}">
                                </div>
                                <div class="price-range-info">
                                    {{ format_currency($filterOptions['price_range']->min_price) }} - 
                                    {{ format_currency($filterOptions['price_range']->max_price) }}
                                </div>
                            </div>
                            @endif

                            <!-- Stock Filter -->
                            <div class="filter-group">
                                <div class="filter-checkbox">
                                    <input class="filter-checkbox-input" type="checkbox" id="in_stock" 
                                           name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}>
                                    <label class="filter-checkbox-label" for="in_stock">
                                        <i class="fas fa-check-circle me-2"></i>
                                        {{ __('app.in_stock_only') }}
                                    </label>
                                </div>
                            </div>

                            <!-- Filter Buttons -->
                            <div class="filter-buttons">
                                <button type="submit" class="filter-btn filter-btn-primary">
                                    <i class="fas fa-search me-2"></i>
                                    {{ __('app.apply_filters') }}
                                </button>
                                <a href="{{ route('products.brand', $brand->slug) }}" class="filter-btn filter-btn-secondary">
                                    <i class="fas fa-times me-2"></i>
                                    {{ __('app.clear_filters') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9 col-md-8">
                <!-- Page Header -->
                <div class="products-header">
                    <div class="header-info">
                        <h2 class="page-title">{{ $brand->name }} {{ __('app.parts') }}</h2>
                        <p class="page-subtitle">
                            {{ trans_choice('app.products_found', $products->total(), ['count' => $products->total()]) }}
                        </p>
                    </div>
                    
                    <!-- View Options -->
                    <div class="view-options">
                        <!-- Sort Options -->
                        <div class="sort-dropdown">
                            <button class="sort-btn" type="button" id="sortDropdown" aria-expanded="false">
                                <i class="fas fa-sort me-2"></i>
                                {{ __('app.sort_by') }}
                                <i class="fas fa-chevron-down ms-2"></i>
                            </button>
                            <ul class="sort-menu" id="sortMenu">
                                <li><a class="sort-item {{ request('sort_by', 'newest') == 'newest' ? 'active' : '' }}" 
                                       href="{{ request()->fullUrlWithQuery(['sort_by' => 'newest']) }}">
                                    <i class="fas fa-clock me-2"></i>
                                    {{ __('app.newest_first') }}
                                </a></li>
                                <li><a class="sort-item {{ request('sort_by') == 'oldest' ? 'active' : '' }}" 
                                       href="{{ request()->fullUrlWithQuery(['sort_by' => 'oldest']) }}">
                                    <i class="fas fa-history me-2"></i>
                                    {{ __('app.oldest_first') }}
                                </a></li>
                                <li><a class="sort-item {{ request('sort_by') == 'price_asc' ? 'active' : '' }}" 
                                       href="{{ request()->fullUrlWithQuery(['sort_by' => 'price_asc']) }}">
                                    <i class="fas fa-sort-amount-up me-2"></i>
                                    {{ __('app.price_low_high') }}
                                </a></li>
                                <li><a class="sort-item {{ request('sort_by') == 'price_desc' ? 'active' : '' }}" 
                                       href="{{ request()->fullUrlWithQuery(['sort_by' => 'price_desc']) }}">
                                    <i class="fas fa-sort-amount-down me-2"></i>
                                    {{ __('app.price_high_low') }}
                                </a></li>
                                <li><a class="sort-item {{ request('sort_by') == 'name_asc' ? 'active' : '' }}" 
                                       href="{{ request()->fullUrlWithQuery(['sort_by' => 'name_asc']) }}">
                                    <i class="fas fa-sort-alpha-up me-2"></i>
                                    {{ __('app.name_a_z') }}
                                </a></li>
                                <li><a class="sort-item {{ request('sort_by') == 'popularity' ? 'active' : '' }}" 
                                       href="{{ request()->fullUrlWithQuery(['sort_by' => 'popularity']) }}">
                                    <i class="fas fa-fire me-2"></i>
                                    {{ __('app.most_popular') }}
                                </a></li>
                            </ul>
                        </div>

                        <!-- Grid/List View Toggle -->
                        <div class="view-toggle">
                            <button type="button" class="view-btn active" id="grid-view" title="{{ __('app.grid_view') }}">
                                <i class="fas fa-th"></i>
                            </button>
                            <button type="button" class="view-btn" id="list-view" title="{{ __('app.list_view') }}">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div id="products-container">
                    @if($products->count() > 0)
                        <div class="products-grid" id="products-grid">
                            @foreach($products as $product)
                                <div class="product-item">
                                    <div class="product-card">
                                        <!-- Product Image -->
                                        <div class="product-image-container">
                                            <img src="{{ $product->primary_image_url ?? asset('images/no-image.png') }}" 
                                                 class="product-image" 
                                                 alt="{{ $product->name }}"
                                                 loading="lazy"
                                                 onclick="window.location.href='{{ route('products.show', $product->sku) }}'">
                                            
                                            <!-- Wishlist Button -->
                                            <button class="wishlist-btn" 
                                                    data-product-id="{{ $product->id }}"
                                                    onclick="event.stopPropagation(); toggleWishlist({{ $product->id }})"
                                                    title="{{ __('app.add_to_wishlist') }}">
                                                <i class="far fa-heart"></i>
                                            </button>

                                            <!-- Stock Badge -->
                                            @if($product->stock_quantity <= 5 && $product->stock_quantity > 0)
                                                <div class="stock-badge stock-low">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                    @if(app()->getLocale() == 'ar') قليل @else Low Stock @endif
                                                </div>
                                            @elseif($product->stock_quantity == 0)
                                                <div class="stock-badge stock-out">
                                                    <i class="fas fa-times me-1"></i>
                                                    @if(app()->getLocale() == 'ar') نفد @else Out of Stock @endif
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <!-- Product Info -->
                                        <div class="product-info">
                                            <!-- Product Name -->
                                            <h3 class="product-name" onclick="window.location.href='{{ route('products.show', $product->sku) }}'">
                                                {{ Str::limit($product->name, 50) }}
                                            </h3>
                                            
                                            <!-- Product Details -->
                                            <div class="product-details">
                                                <div class="product-brand">
                                                    <i class="fas fa-tag me-1"></i>
                                                    {{ $product->brand->name }}
                                                </div>
                                                @if($product->model)
                                                <div class="product-model">
                                                    <i class="fas fa-car me-1"></i>
                                                    {{ $product->model->name }}
                                                </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Price -->
                                            <div class="product-price">
                                                <span class="price-amount">{{ format_currency($product->price) }}</span>
                                                @if($product->original_price && $product->original_price > $product->price)
                                                    <span class="price-original">{{ format_currency($product->original_price) }}</span>
                                                @endif
                                            </div>
                                            
                                            <!-- Action Button -->
                                            <div class="product-actions">
                                                @if($product->stock_quantity > 0)
                                                    <button class="add-to-cart-btn" 
                                                            data-product-id="{{ $product->id }}"
                                                            onclick="event.stopPropagation(); addToCart({{ $product->id }})"
                                                            title="{{ __('app.add_to_cart') }}">
                                                        <i class="fas fa-cart-plus me-2"></i>
                                                        {{ __('app.add_to_cart') }}
                                                    </button>
                                                @else
                                                    <button class="out-of-stock-btn" disabled>
                                                        <i class="fas fa-times me-2"></i>
                                                        {{ __('app.out_of_stock') }}
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="pagination-wrapper">
                            {{ $products->links('custom.pagination') }}
                        </div>
                    @else
                        <div class="no-products">
                            <div class="no-products-icon">
                                <i class="fas fa-search fa-4x"></i>
                            </div>
                            <h3 class="no-products-title">{{ __('app.no_products_found') }}</h3>
                            <p class="no-products-subtitle">{{ __('app.try_different_filters') }}</p>
                            <a href="{{ route('products.brand', $brand->slug) }}" class="no-products-btn">
                                <i class="fas fa-refresh me-2"></i>
                                {{ __('app.view_all_products') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="loading-overlay">
    <div class="loading-spinner">
        <div class="spinner"></div>
        <p class="loading-text">{{ __('app.loading') }}</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Sort dropdown functionality
    $('#sortDropdown').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const isOpen = $('#sortMenu').hasClass('show');
        
        if (isOpen) {
            closeSortDropdown();
        } else {
            openSortDropdown();
        }
    });

    // Function to open dropdown
    function openSortDropdown() {
        const buttonRect = $('#sortDropdown')[0].getBoundingClientRect();
        const menu = $('#sortMenu');
        
        // Position the menu below the button
        menu.css({
            'position': 'fixed',
            'top': (buttonRect.bottom + 5) + 'px',
            'right': (window.innerWidth - buttonRect.right) + 'px',
            'left': 'auto',
            'z-index': '99999'
        });
        
        // Check if menu goes off screen and adjust
        setTimeout(() => {
            const menuRect = menu[0].getBoundingClientRect();
            if (menuRect.bottom > window.innerHeight) {
                menu.css('top', (buttonRect.top - menuRect.height - 5) + 'px');
            }
            if (menuRect.right > window.innerWidth) {
                menu.css({
                    'right': '10px',
                    'left': 'auto'
                });
            }
        }, 0);
        
        menu.addClass('show');
        $('#sortDropdown').addClass('active');
        $('#sortDropdown').attr('aria-expanded', 'true');
    }

    // Function to close dropdown
    function closeSortDropdown() {
        $('#sortMenu').removeClass('show');
        $('#sortDropdown').removeClass('active');
        $('#sortDropdown').attr('aria-expanded', 'false');
    }

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.sort-dropdown').length) {
            closeSortDropdown();
        }
    });

    // Close dropdown when pressing Escape
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSortDropdown();
        }
    });

    // Close dropdown when scrolling
    $(window).on('scroll', function() {
        closeSortDropdown();
    });

    // Close dropdown when window is resized
    $(window).on('resize', function() {
        closeSortDropdown();
    });

    // AJAX form submission for filters
    $('#filter-form').on('submit', function(e) {
        e.preventDefault();
        loadProducts();
    });

    // Auto-submit on filter change
    $('#filter-form select, #filter-form input[type="checkbox"]').on('change', function() {
        loadProducts();
    });

    // Search input with debounce
    let searchTimeout;
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            loadProducts();
        }, 500);
    });

    // View toggle
    $('#grid-view').on('click', function() {
        $(this).addClass('active').siblings().removeClass('active');
        $('#products-grid').removeClass('list-view').addClass('grid-view');
    });

    $('#list-view').on('click', function() {
        $(this).addClass('active').siblings().removeClass('active');
        $('#products-grid').removeClass('grid-view').addClass('list-view');
    });

    function loadProducts() {
        $('#loading-overlay').removeClass('d-none');
        
        const formData = $('#filter-form').serialize();
        const url = '{{ route("products.ajax") }}?' + formData + '&brand_slug={{ $brand->slug }}';
        
        $.get(url)
            .done(function(response) {
                if (response.has_results) {
                    updateProductsGrid(response.products);
                    updatePagination(response.pagination);
                } else {
                    showNoResults();
                }
            })
            .fail(function() {
                showToast('{{ __("app.error_loading_products") }}', 'error');
            })
            .always(function() {
                $('#loading-overlay').addClass('d-none');
            });
    }

    function updateProductsGrid(products) {
        let html = '';
        products.forEach(function(product) {
            html += `
                <div class="product-item">
                    <div class="product-card">
                        <div class="product-image-container">
                            <img src="${product.primary_image || '{{ asset("images/no-image.png") }}'}" 
                                 class="product-image" alt="${product.name}">
                            <button class="wishlist-btn" 
                                    data-product-id="${product.id}"
                                    onclick="event.stopPropagation(); toggleWishlist(${product.id})"
                                    title="{{ __('app.add_to_wishlist') }}">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name">${product.name}</h3>
                            <div class="product-details">
                                <div class="product-brand">
                                    <i class="fas fa-tag me-1"></i>
                                    ${product.brand.name}
                                </div>
                            </div>
                            <div class="product-price">
                                <span class="price-amount">$${parseFloat(product.price).toFixed(2)}</span>
                            </div>
                            <div class="product-actions">
                                <button class="add-to-cart-btn" data-product-id="${product.id}" onclick="event.stopPropagation(); addToCart(${product.id})">
                                    <i class="fas fa-cart-plus me-2"></i>
                                    {{ __('app.add_to_cart') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        $('#products-grid').html(html);
    }

    function updatePagination(pagination) {
        const info = `{{ trans_choice('app.products_found', ':count', ['count' => ':count']) }}`.replace(':count', pagination.total);
        $('.page-subtitle').text(info);
    }

    function showNoResults() {
        $('#products-grid').html(`
            <div class="no-products">
                <div class="no-products-icon">
                    <i class="fas fa-search fa-4x"></i>
                </div>
                <h3 class="no-products-title">{{ __('app.no_products_found') }}</h3>
                <p class="no-products-subtitle">{{ __('app.try_different_filters') }}</p>
                <a href="{{ route('products.brand', $brand->slug) }}" class="no-products-btn">
                    <i class="fas fa-refresh me-2"></i>
                    {{ __('app.view_all_products') }}
                </a>
            </div>
        `);
    }
    
    // Add to Cart function
    function addToCart(productId) {
        $.ajax({
            url: '{{ route("cart.add") }}',
            method: 'POST',
            data: {
                product_id: productId,
                quantity: 1,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    updateCartCount(response.cart_count);
                    showToast('{{ __("app.product_added_to_cart") }}', 'success');
                } else {
                    showToast(response.message || '{{ __("app.error_adding_to_cart") }}', 'error');
                }
            },
            error: function() {
                showToast('{{ __("app.error_adding_to_cart") }}', 'error');
            }
        });
    }
    
    // Toggle Wishlist function
    function toggleWishlist(productId) {
        $.ajax({
            url: '{{ route("wishlist.toggle") }}',
            method: 'POST',
            data: {
                product_id: productId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    const button = $(`button[data-product-id="${productId}"]`);
                    const icon = button.find('i');
                    
                    if (response.added) {
                        button.addClass('active');
                        icon.removeClass('far').addClass('fas');
                        showToast('{{ __("app.product_added_to_wishlist") }}', 'success');
                    } else {
                        button.removeClass('active');
                        icon.removeClass('fas').addClass('far');
                        showToast('{{ __("app.product_removed_from_wishlist") }}', 'success');
                    }
                } else {
                    showToast(response.message || '{{ __("app.error_updating_wishlist") }}', 'error');
                }
            },
            error: function() {
                showToast('{{ __("app.please_login_first") }}', 'error');
            }
        });
    }
    
    // Show toast notification
    function showToast(message, type = 'info') {
        const toast = $(`
            <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `);
        
        let container = $('#toast-container');
        if (container.length === 0) {
            container = $('<div id="toast-container" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;"></div>');
            $('body').append(container);
        }
        
        container.append(toast);
        
        const bsToast = new bootstrap.Toast(toast[0]);
        bsToast.show();
        
        toast.on('hidden.bs.toast', function() {
            $(this).remove();
        });
    }
});
</script>
@endpush