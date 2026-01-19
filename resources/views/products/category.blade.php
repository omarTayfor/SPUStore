@extends('layouts.app')

@section('title', $category->name . ' - ' . __('app.parts'))

@push('styles')
<link href="{{ asset('css/products-category.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('app.filters') }}</h5>
                </div>
                <div class="card-body">
                    <form id="filter-form" method="GET">
                        <!-- Search within category -->
                        <div class="mb-3">
                            <label for="search" class="form-label">{{ __('app.search') }}</label>
                            <input type="text" class="form-control" id="search" name="q" 
                                   value="{{ request('q') }}" 
                                   placeholder="{{ __('app.search_within_category', ['category' => $category->name]) }}">
                        </div>

                        <!-- Brand Filter -->
                        @if($filterOptions['brands']->count() > 0)
                        <div class="mb-3">
                            <label for="brand" class="form-label">{{ __('app.brand') }}</label>
                            <select class="form-select" id="brand" name="brand_id">
                                <option value="">{{ __('app.all_brands') }}</option>
                                @foreach($filterOptions['brands'] as $brand)
                                    <option value="{{ $brand->id }}" 
                                            {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }} ({{ $brand->products_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <!-- Model Filter -->
                        @if($filterOptions['models']->count() > 0)
                        <div class="mb-3">
                            <label for="model" class="form-label">{{ __('app.model') }}</label>
                            <select class="form-select" id="model" name="model_id">
                                <option value="">{{ __('app.all_models') }}</option>
                                @foreach($filterOptions['models'] as $model)
                                    <option value="{{ $model->id }}" 
                                            {{ request('model_id') == $model->id ? 'selected' : '' }}>
                                        {{ $model->name }} ({{ $model->products_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <!-- Year Filter -->
                        @if($filterOptions['years']->count() > 0)
                        <div class="mb-3">
                            <label for="year" class="form-label">{{ __('app.production_year') }}</label>
                            <select class="form-select" id="year" name="year">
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
                        <div class="mb-3">
                            <label class="form-label">{{ __('app.price_range') }}</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" class="form-control form-control-sm" 
                                           name="min_price" placeholder="{{ __('app.min') }}"
                                           value="{{ request('min_price') }}"
                                           min="{{ $filterOptions['price_range']->min_price }}"
                                           max="{{ $filterOptions['price_range']->max_price }}">
                                </div>
                                <div class="col-6">
                                    <input type="number" class="form-control form-control-sm" 
                                           name="max_price" placeholder="{{ __('app.max') }}"
                                           value="{{ request('max_price') }}"
                                           min="{{ $filterOptions['price_range']->min_price }}"
                                           max="{{ $filterOptions['price_range']->max_price }}">
                                </div>
                            </div>
                            <small class="text-muted">
                                ${{ number_format($filterOptions['price_range']->min_price) }} - 
                                ${{ number_format($filterOptions['price_range']->max_price) }}
                            </small>
                        </div>
                        @endif

                        <!-- Stock Filter -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="in_stock" 
                                       name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}>
                                <label class="form-check-label" for="in_stock">
                                    {{ __('app.in_stock_only') }}
                                </label>
                            </div>
                        </div>

                        <!-- Filter Buttons -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">{{ __('app.apply_filters') }}</button>
                            <a href="{{ route('products.category', $category->slug) }}" class="btn btn-outline-secondary">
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">{{ $category->name }}</h1>
                    <p class="text-muted mb-0">
                        {{ trans_choice('app.products_found', $products->total(), ['count' => $products->total()]) }}
                    </p>
                </div>
                
                <!-- View Options -->
                <div class="d-flex align-items-center gap-3">
                    <!-- Sort Options -->
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" 
                                data-bs-toggle="dropdown">
                            {{ __('app.sort_by') }}
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item {{ request('sort_by', 'newest') == 'newest' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['sort_by' => 'newest']) }}">
                                {{ __('app.newest_first') }}
                            </a></li>
                            <li><a class="dropdown-item {{ request('sort_by') == 'oldest' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['sort_by' => 'oldest']) }}">
                                {{ __('app.oldest_first') }}
                            </a></li>
                            <li><a class="dropdown-item {{ request('sort_by') == 'price_asc' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['sort_by' => 'price_asc']) }}">
                                {{ __('app.price_low_high') }}
                            </a></li>
                            <li><a class="dropdown-item {{ request('sort_by') == 'price_desc' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['sort_by' => 'price_desc']) }}">
                                {{ __('app.price_high_low') }}
                            </a></li>
                            <li><a class="dropdown-item {{ request('sort_by') == 'name_asc' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['sort_by' => 'name_asc']) }}">
                                {{ __('app.name_a_z') }}
                            </a></li>
                            <li><a class="dropdown-item {{ request('sort_by') == 'popularity' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['sort_by' => 'popularity']) }}">
                                {{ __('app.most_popular') }}
                            </a></li>
                        </ul>
                    </div>

                    <!-- Grid/List View Toggle -->
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary active" id="grid-view">
                            <i class="fas fa-th"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="list-view">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div id="products-container">
                @if($products->count() > 0)
                    <div class="row" id="products-grid">
                        @foreach($products as $product)
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-4 product-item">
                                @include('components.product-card', ['product' => $product])
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-search fa-3x text-muted"></i>
                        </div>
                        <h4>{{ __('app.no_products_found') }}</h4>
                        <p class="text-muted">{{ __('app.try_different_filters') }}</p>
                        <a href="{{ route('products.category', $category->slug) }}" class="btn btn-primary">
                            {{ __('app.view_all_products') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="d-none">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">{{ __('app.loading') }}</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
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
        const url = '{{ route("products.ajax") }}?' + formData + '&category_slug={{ $category->slug }}';
        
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
                alert('{{ __("app.error_loading_products") }}');
            })
            .always(function() {
                $('#loading-overlay').addClass('d-none');
            });
    }

    function updateProductsGrid(products) {
        let html = '';
        products.forEach(function(product) {
            html += `
                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-4 product-item">
                    <div class="card product-card h-100">
                        <div class="position-relative">
                            <img src="${product.primary_image || '{{ asset("images/no-image.png") }}'}" 
                                 class="card-img-top" alt="${product.name}">
                            <button class="btn btn-sm btn-outline-danger wishlist-btn position-absolute top-0 end-0 m-2">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">${product.name}</h6>
                            <p class="card-text text-muted small">${product.brand.name} ${product.model ? product.model.name : ''}</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 text-primary mb-0">$${parseFloat(product.price).toFixed(2)}</span>
                                    <button class="btn btn-sm btn-primary add-to-cart" data-product-id="${product.id}">
                                        {{ __('app.add_to_cart') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        $('#products-grid').html(html);
    }

    function updatePagination(pagination) {
        // Update pagination info
        const info = `{{ trans_choice('app.products_found', ':count', ['count' => ':count']) }}`.replace(':count', pagination.total);
        $('.text-muted').first().text(info);
    }

    function showNoResults() {
        $('#products-grid').html(`
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-search fa-3x text-muted"></i>
                    </div>
                    <h4>{{ __('app.no_products_found') }}</h4>
                    <p class="text-muted">{{ __('app.try_different_filters') }}</p>
                    <a href="{{ route('products.category', $category->slug) }}" class="btn btn-primary">
                        {{ __('app.view_all_products') }}
                    </a>
                </div>
            </div>
        `);
    }
});
</script>
@endpush