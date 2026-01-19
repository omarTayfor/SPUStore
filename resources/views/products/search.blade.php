@extends('layouts.app')

@section('title', __('app.search_results'))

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
                    <form id="search-filters" method="GET" action="{{ route('products.search') }}">
                        <!-- Search Query -->
                        <div class="mb-3">
                            <label for="search-query" class="form-label">{{ __('app.search') }}</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="search-query" 
                                   name="q" 
                                   value="{{ request('q') }}" 
                                   placeholder="{{ __('app.search_placeholder') }}">
                        </div>

                        <!-- Brand Filter -->
                        <div class="mb-3">
                            <label for="brand-filter" class="form-label">{{ __('app.brand') }}</label>
                            <select class="form-select" id="brand-filter" name="brand_id">
                                <option value="">{{ __('app.all_brands') }}</option>
                                @foreach($filterOptions['brands'] as $brand)
                                    <option value="{{ $brand->id }}" 
                                            {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }} ({{ $brand->products_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Model Filter -->
                        <div class="mb-3">
                            <label for="model-filter" class="form-label">{{ __('app.model') }}</label>
                            <select class="form-select" id="model-filter" name="model_id">
                                <option value="">{{ __('app.all_models') }}</option>
                                @foreach($filterOptions['models'] as $model)
                                    <option value="{{ $model->id }}" 
                                            {{ request('model_id') == $model->id ? 'selected' : '' }}>
                                        {{ $model->name }} ({{ $model->products_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Category Filter -->
                        <div class="mb-3">
                            <label for="category-filter" class="form-label">{{ __('app.category') }}</label>
                            <select class="form-select" id="category-filter" name="category_id">
                                <option value="">{{ __('app.all_categories') }}</option>
                                @foreach($filterOptions['categories'] as $category)
                                    <option value="{{ $category->id }}" 
                                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }} ({{ $category->products_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Year Filter -->
                        <div class="mb-3">
                            <label for="year-filter" class="form-label">{{ __('app.production_year') }}</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="year-filter" 
                                   name="year" 
                                   value="{{ request('year') }}" 
                                   placeholder="{{ __('app.year_placeholder') }}">
                        </div>

                        <!-- Price Range Filter -->
                        <div class="mb-3">
                            <label class="form-label">{{ __('app.price_range') }}</label>
                            <div class="row">
                                <div class="col-6">
                                    <input type="number" 
                                           class="form-control" 
                                           name="min_price" 
                                           value="{{ request('min_price') }}" 
                                           placeholder="{{ __('app.min_price') }}"
                                           min="0"
                                           step="0.01">
                                </div>
                                <div class="col-6">
                                    <input type="number" 
                                           class="form-control" 
                                           name="max_price" 
                                           value="{{ request('max_price') }}" 
                                           placeholder="{{ __('app.max_price') }}"
                                           min="0"
                                           step="0.01">
                                </div>
                            </div>
                            @if($filterOptions['price_range'])
                                <small class="text-muted">
                                    {{ __('app.price_range_info', [
                                        'min' => number_format($filterOptions['price_range']->min_price, 2),
                                        'max' => number_format($filterOptions['price_range']->max_price, 2)
                                    ]) }}
                                </small>
                            @endif
                        </div>

                        <!-- Stock Filter -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="in-stock-filter" 
                                       name="in_stock" 
                                       value="1"
                                       {{ request('in_stock') ? 'checked' : '' }}>
                                <label class="form-check-label" for="in-stock-filter">
                                    {{ __('app.in_stock_only') }}
                                </label>
                            </div>
                        </div>

                        <!-- Filter Buttons -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                {{ __('app.apply_filters') }}
                            </button>
                            <a href="{{ route('products.search') }}" class="btn btn-outline-secondary">
                                {{ __('app.clear_filters') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9 col-md-8">
            <!-- Search Results Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4>{{ __('app.search_results') }}</h4>
                    @if(request('q'))
                        <p class="text-muted mb-0">
                            {{ __('app.search_results_for', ['query' => request('q')]) }}
                        </p>
                    @endif
                    <small class="text-muted">
                        {{ __('app.showing_results', [
                            'from' => $products->firstItem() ?: 0,
                            'to' => $products->lastItem() ?: 0,
                            'total' => $products->total()
                        ]) }}
                    </small>
                </div>

                <!-- Sort Options -->
                <div class="d-flex align-items-center">
                    <label for="sort-select" class="form-label me-2 mb-0">{{ __('app.sort_by') }}:</label>
                    <select class="form-select" id="sort-select" name="sort_by" style="width: auto;">
                        <option value="relevance" {{ request('sort_by') == 'relevance' ? 'selected' : '' }}>
                            {{ __('app.relevance') }}
                        </option>
                        <option value="newest" {{ request('sort_by') == 'newest' ? 'selected' : '' }}>
                            {{ __('app.newest_first') }}
                        </option>
                        <option value="oldest" {{ request('sort_by') == 'oldest' ? 'selected' : '' }}>
                            {{ __('app.oldest_first') }}
                        </option>
                        <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}>
                            {{ __('app.price_low_high') }}
                        </option>
                        <option value="price_desc" {{ request('sort_by') == 'price_desc' ? 'selected' : '' }}>
                            {{ __('app.price_high_low') }}
                        </option>
                        <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>
                            {{ __('app.name_a_z') }}
                        </option>
                        <option value="popularity" {{ request('sort_by') == 'popularity' ? 'selected' : '' }}>
                            {{ __('app.most_popular') }}
                        </option>
                    </select>
                </div>
            </div>

            <!-- Products Grid -->
            <div id="products-container">
                @if($products->count() > 0)
                    <div class="row" id="products-grid">
                        @foreach($products as $product)
                            @include('components.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if($products->hasPages())
                        <div class="pagination-wrapper mt-5">
                            <nav aria-label="Page navigation" class="custom-pagination">
                                <ul class="pagination justify-content-center mb-0">
                                    {{-- Previous Button --}}
                                    <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                                        <a class="page-link" 
                                           href="{{ $products->previousPageUrl() }}" 
                                           aria-label="Previous"
                                           {{ $products->onFirstPage() ? 'tabindex="-1" aria-disabled="true"' : '' }}>
                                            <i class="fas fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i>
                                            <span class="d-none d-sm-inline ms-1">{{ __('app.previous') }}</span>
                                        </a>
                                    </li>

                                    {{-- Page Numbers --}}
                                    @php
                                        $currentPage = $products->currentPage();
                                        $lastPage = $products->lastPage();
                                        $startPage = max(1, $currentPage - 2);
                                        $endPage = min($lastPage, $currentPage + 2);
                                    @endphp

                                    {{-- First Page --}}
                                    @if($startPage > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $products->url(1) }}">1</a>
                                        </li>
                                        @if($startPage > 2)
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        @endif
                                    @endif

                                    {{-- Page Range --}}
                                    @for($page = $startPage; $page <= $endPage; $page++)
                                        @if($page == $currentPage)
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $products->url($page) }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    {{-- Last Page --}}
                                    @if($endPage < $lastPage)
                                        @if($endPage < $lastPage - 1)
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        @endif
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $products->url($lastPage) }}">{{ $lastPage }}</a>
                                        </li>
                                    @endif

                                    {{-- Next Button --}}
                                    <li class="page-item {{ !$products->hasMorePages() ? 'disabled' : '' }}">
                                        <a class="page-link" 
                                           href="{{ $products->nextPageUrl() }}" 
                                           aria-label="Next"
                                           {{ !$products->hasMorePages() ? 'tabindex="-1" aria-disabled="true"' : '' }}>
                                            <span class="d-none d-sm-inline me-1">{{ __('app.next') }}</span>
                                            <i class="fas fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i>
                                        </a>
                                    </li>
                                </ul>
                                
                                {{-- Results Info --}}
                                <div class="pagination-info text-center mt-3">
                                    <p class="text-muted mb-0">
                                        {{ __('app.showing_results', [
                                            'from' => $products->firstItem() ?: 0,
                                            'to' => $products->lastItem() ?: 0,
                                            'total' => $products->total()
                                        ]) }}
                                    </p>
                                </div>
                            </nav>
                        </div>
                    @endif
                @else
                    <!-- No Results -->
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-search fa-3x text-muted"></i>
                        </div>
                        <h5>{{ __('app.no_results_found') }}</h5>
                        <p class="text-muted">{{ __('app.no_results_message') }}</p>
                        
                        @if(request()->hasAny(['q', 'brand_id', 'model_id', 'category_id', 'year', 'min_price', 'max_price']))
                            <div class="mt-3">
                                <a href="{{ route('products.search') }}" class="btn btn-primary">
                                    {{ __('app.clear_all_filters') }}
                                </a>
                            </div>
                        @endif

                        <!-- Search Suggestions -->
                        <div class="mt-4">
                            <h6>{{ __('app.search_suggestions') }}:</h6>
                            <ul class="list-unstyled">
                                <li><a href="{{ route('products.search', ['q' => 'engine']) }}" class="text-decoration-none">{{ __('app.search_engine_parts') }}</a></li>
                                <li><a href="{{ route('products.search', ['q' => 'brake']) }}" class="text-decoration-none">{{ __('app.search_brake_parts') }}</a></li>
                                <li><a href="{{ route('products.search', ['brand_id' => 1]) }}" class="text-decoration-none">{{ __('app.browse_by_brand') }}</a></li>
                            </ul>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="d-none">
    <div class="d-flex justify-content-center align-items-center h-100">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">{{ __('app.loading') }}</span>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="{{ asset('css/products-search.css') }}" rel="stylesheet">
<style>
    /* Custom Pagination Styles */
    .pagination-wrapper {
        padding: 2rem 0;
    }

    .custom-pagination {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .custom-pagination .pagination {
        margin: 0;
        gap: 0.5rem;
    }

    .custom-pagination .page-item {
        margin: 0 0.25rem;
    }

    .custom-pagination .page-link {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 0.75rem 1.25rem;
        color: #495057;
        font-weight: 600;
        transition: all 0.3s ease;
        background: white;
        min-width: 45px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .custom-pagination .page-link:hover {
        background: linear-gradient(135deg, #00095b, #17a2b8);
        color: white;
        border-color: #00095b;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 9, 91, 0.3);
    }

    .custom-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #00095b, #17a2b8);
        color: white;
        border-color: #00095b;
        box-shadow: 0 4px 15px rgba(0, 9, 91, 0.4);
        font-weight: 700;
    }

    .custom-pagination .page-item.disabled .page-link {
        background: #f8f9fa;
        color: #adb5bd;
        border-color: #e9ecef;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .custom-pagination .page-item.disabled .page-link:hover {
        transform: none;
        box-shadow: none;
        background: #f8f9fa;
        color: #adb5bd;
    }

    .custom-pagination .page-item.disabled .page-link:not(.page-link) {
        background: transparent;
        border: none;
        color: #6c757d;
        font-size: 1.2rem;
        padding: 0.75rem 0.5rem;
    }

    .pagination-info {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #e9ecef;
    }

    .pagination-info p {
        font-size: 0.95rem;
        color: #6c757d;
    }

    /* RTL Support */
    [dir="rtl"] .custom-pagination .page-link {
        flex-direction: row-reverse;
    }

    [dir="rtl"] .custom-pagination .page-link .me-1 {
        margin-right: 0 !important;
        margin-left: 0.25rem !important;
    }

    [dir="rtl"] .custom-pagination .page-link .ms-1 {
        margin-left: 0 !important;
        margin-right: 0.25rem !important;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .custom-pagination {
            padding: 1rem;
        }

        .custom-pagination .page-link {
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
            min-width: 40px;
        }

        .custom-pagination .page-link span {
            display: none;
        }

        .custom-pagination .page-item {
            margin: 0 0.15rem;
        }

        .pagination-info p {
            font-size: 0.85rem;
        }
    }

    @media (max-width: 576px) {
        .custom-pagination .pagination {
            flex-wrap: wrap;
            justify-content: center;
        }

        .custom-pagination .page-link {
            padding: 0.4rem 0.6rem;
            min-width: 35px;
            font-size: 0.85rem;
        }

        .custom-pagination .page-item.disabled .page-link:not(.page-link) {
            display: none;
        }
    }

    /* Animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .pagination-wrapper {
        animation: fadeIn 0.3s ease;
    }
</style>
@endpush

@push('scripts')
<script>
// Pass translations to JavaScript
window.translations = {
    all_models: '{{ __("app.all_models") }}',
    search_error: '{{ __("app.search_error") }}',
    no_results_found: '{{ __("app.no_results_found") }}',
    no_results_message: '{{ __("app.no_results_message") }}',
    clear_all_filters: '{{ __("app.clear_all_filters") }}',
    search_suggestions: '{{ __("app.search_suggestions") }}',
    search_engine_parts: '{{ __("app.search_engine_parts") }}',
    search_brake_parts: '{{ __("app.search_brake_parts") }}',
    browse_by_brand: '{{ __("app.browse_by_brand") }}',
    showing_results: '{{ __("app.showing_results") }}',
    view_details: '{{ __("app.view_details") }}',
    previous: '{{ __("app.previous") }}',
    next: '{{ __("app.next") }}',
    added_to_cart: '{{ __("app.added_to_cart") }}',
    added_to_wishlist: '{{ __("app.added_to_wishlist") }}',
    out_of_stock: '{{ __("app.out_of_stock") }}'
};

// Set selected model for brand filter
$('#model-filter').data('selected', '{{ request("model_id") }}');
</script>
<script src="{{ asset('js/search.js') }}"></script>
@endpush