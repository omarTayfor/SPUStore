<form id="filter-form" method="GET" class="p-3">
    <!-- Active Filters Display -->
    @if(request()->hasAny(['q', 'brand_id', 'model_id', 'category_id', 'year', 'min_price', 'max_price', 'in_stock']))
    <div class="active-filters mb-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <small class="text-muted fw-bold">{{ __('app.active_filters') }}</small>
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-times me-1"></i>{{ __('app.clear_all') }}
            </a>
        </div>
        <div class="active-filters-list">
            @if(request('q'))
                <span class="badge bg-info me-1 mb-1">
                    {{ __('app.search') }}: {{ request('q') }}
                    <a href="{{ request()->fullUrlWithoutQuery('q') }}" class="text-white ms-1">×</a>
                </span>
            @endif
            @if(request('brand_id'))
                @php $selectedBrand = $filterOptions['brands']->find(request('brand_id')) @endphp
                @if($selectedBrand)
                    <span class="badge bg-primary me-1 mb-1">
                        {{ __('app.brand') }}: {{ $selectedBrand->name }}
                        <a href="{{ request()->fullUrlWithoutQuery('brand_id') }}" class="text-white ms-1">×</a>
                    </span>
                @endif
            @endif
            @if(request('category_id'))
                @php $selectedCategory = $filterOptions['categories']->find(request('category_id')) @endphp
                @if($selectedCategory)
                    <span class="badge bg-success me-1 mb-1">
                        {{ __('app.category') }}: {{ $selectedCategory->name }}
                        <a href="{{ request()->fullUrlWithoutQuery('category_id') }}" class="text-white ms-1">×</a>
                    </span>
                @endif
            @endif
        </div>
    </div>
    <hr>
    @endif

    <!-- Search -->
    <div class="filter-group mb-4">
        <label for="search" class="form-label fw-bold">
            <i class="fas fa-search me-1 text-primary"></i>{{ __('app.search') }}
        </label>
        <div class="input-group">
            <input type="text" class="form-control" id="search" name="q" 
                   value="{{ request('q') }}" 
                   placeholder="{{ __('app.search_products') }}">
            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('search').value=''; loadProducts();">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <!-- Brand Filter -->
    @if($filterOptions['brands']->count() > 0)
    <div class="filter-group mb-4">
        <label for="brand" class="form-label fw-bold">
            <i class="fas fa-car me-1 text-primary"></i>{{ __('app.brand') }}
        </label>
        <select class="form-select" id="brand" name="brand_id">
            <option value="">{{ __('app.all_brands') }}</option>
            @foreach($filterOptions['brands'] as $brand)
                <option value="{{ $brand->id }}" 
                        {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                    {{ $brand->name }}
                    @if(isset($brand->products_count))
                        ({{ $brand->products_count }})
                    @endif
                </option>
            @endforeach
        </select>
    </div>
    @endif

    <!-- Model Filter -->
    @if($filterOptions['models']->count() > 0)
    <div class="filter-group mb-4">
        <label for="model" class="form-label fw-bold">
            <i class="fas fa-cog me-1 text-primary"></i>{{ __('app.model') }}
        </label>
        <select class="form-select" id="model" name="model_id">
            <option value="">{{ __('app.all_models') }}</option>
            @foreach($filterOptions['models'] as $model)
                <option value="{{ $model->id }}" 
                        {{ request('model_id') == $model->id ? 'selected' : '' }}>
                    {{ $model->name }}
                    @if(isset($model->products_count))
                        ({{ $model->products_count }})
                    @endif
                </option>
            @endforeach
        </select>
    </div>
    @endif

    <!-- Category Filter -->
    @if($filterOptions['categories']->count() > 0)
    <div class="filter-group mb-4">
        <label for="category" class="form-label fw-bold">
            <i class="fas fa-tags me-1 text-primary"></i>{{ __('app.category') }}
        </label>
        <select class="form-select" id="category" name="category_id">
            <option value="">{{ __('app.all_categories') }}</option>
            @foreach($filterOptions['categories'] as $category)
                <option value="{{ $category->id }}" 
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                    @if(isset($category->products_count))
                        ({{ $category->products_count }})
                    @endif
                </option>
            @endforeach
        </select>
    </div>
    @endif

    <!-- Year Filter -->
    @if($filterOptions['years']->count() > 0)
    <div class="filter-group mb-4">
        <label for="year" class="form-label fw-bold">
            <i class="fas fa-calendar me-1 text-primary"></i>{{ __('app.production_year') }}
        </label>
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
    <div class="filter-group mb-4">
        <label class="form-label fw-bold">
            <i class="fas fa-dollar-sign me-1 text-primary"></i>{{ __('app.price_range') }}
        </label>
        <div class="price-range-container">
            <div class="row g-2 mb-2">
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
            <div class="price-range-info">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    {{ number_format($filterOptions['price_range']->min_price) }} - 
                    {{ number_format($filterOptions['price_range']->max_price) }} {{ __('app.currency') }}
                </small>
            </div>
        </div>
    </div>
    @endif

    <!-- Stock Filter -->
    <div class="filter-group mb-4">
        <label class="form-label fw-bold">
            <i class="fas fa-boxes me-1 text-primary"></i>{{ __('app.availability') }}
        </label>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="in_stock" 
                   name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}>
            <label class="form-check-label" for="in_stock">
                {{ __('app.in_stock_only') }}
            </label>
        </div>
    </div>

    <!-- Filter Actions -->
    <div class="filter-actions">
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search me-1"></i>{{ __('app.apply_filters') }}
            </button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-undo me-1"></i>{{ __('app.clear_filters') }}
            </a>
        </div>
    </div>
</form>

<style>
.filter-group {
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 1rem;
}

.filter-group:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.form-label {
    color: #333;
    margin-bottom: 0.5rem;
}

.form-select, .form-control {
    border-radius: 8px;
    border: 1px solid #e0e0e0;
    transition: all 0.3s ease;
}

.form-select:focus, .form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.active-filters-list .badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
    border-radius: 20px;
}

.active-filters-list .badge a {
    text-decoration: none;
    font-weight: bold;
    margin-left: 0.25rem;
}

.price-range-container {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.price-range-info {
    text-align: center;
    margin-top: 0.5rem;
}

.filter-actions {
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 2px solid #f0f0f0;
}

.btn {
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, #007bff, #0056b3);
    border: none;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

.btn-outline-secondary:hover {
    transform: translateY(-2px);
}

/* RTL Support */
[dir="rtl"] .me-1 {
    margin-right: 0 !important;
    margin-left: 0.25rem !important;
}

[dir="rtl"] .ms-1 {
    margin-left: 0 !important;
    margin-right: 0.25rem !important;
}
</style>