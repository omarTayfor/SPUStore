@extends('layouts.app')

@section('title', 'Products - Used Auto Parts Store')

@push('styles')
<link href="{{ asset('css/products.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="products-page">
    <!-- Hero Section -->
    <div class="hero-section bg-gradient-primary text-white py-5 mb-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3 animate-fade-in-up">Quality Used Auto Parts</h1>
                    <p class="lead mb-4 animate-fade-in-up" style="animation-delay: 0.2s;">
                        Find the perfect parts for your vehicle from our extensive inventory
                    </p>
                    <div class="stats-row d-flex gap-4 animate-fade-in-up" style="animation-delay: 0.4s;">
                        <div class="stat-item">
                            <div class="h3 fw-bold mb-0">{{ $products->total() }}</div>
                            <small class="text-white-50">Total Products</small>
                        </div>
                        <div class="stat-item">
                            <div class="h3 fw-bold mb-0">{{ $products->count() }}</div>
                            <small class="text-white-50">Showing Now</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="hero-controls animate-fade-in-up" style="animation-delay: 0.6s;">
                        <button id="refresh-btn" class="btn btn-light btn-lg me-2 shadow-soft" onclick="refreshProductData()">
                            <i class="fas fa-sync-alt me-2"></i> Refresh
                        </button>
                        <button id="auto-refresh-toggle" class="btn btn-outline-light btn-lg shadow-soft" onclick="toggleAutoRefresh()">
                            <i class="fas fa-clock me-2"></i> Auto Refresh: OFF
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Loading Indicator -->
        <div id="loading-indicator" class="alert alert-info d-none shadow-soft animate-fade-in" style="display: none !important;">
            <div class="d-flex align-items-center">
                <div class="loading-spinner me-3"></div>
                <span>Loading updates...</span>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="filters-section mb-5">
            <div class="card shadow-soft border-0">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-filter text-primary me-2"></i>
                                Filter Products
                            </h5>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-primary active" data-view="grid">
                                    <i class="fas fa-th-large"></i> Grid
                                </button>
                                <button type="button" class="btn btn-outline-primary" data-view="list">
                                    <i class="fas fa-list"></i> List
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label">Brand</label>
                            <select class="form-select">
                                <option value="">All Brands</option>
                                @if(isset($filterOptions['brands']))
                                    @foreach($filterOptions['brands'] as $brand)
                                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Category</label>
                            <select class="form-select">
                                <option value="">All Categories</option>
                                @if(isset($filterOptions['categories']))
                                    @foreach($filterOptions['categories'] as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Price Range</label>
                            <select class="form-select">
                                <option value="">Any Price</option>
                                <option value="0-50">$0 - $50</option>
                                <option value="50-100">$50 - $100</option>
                                <option value="100-200">$100 - $200</option>
                                <option value="200+">$200+</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sort By</label>
                            <select class="form-select">
                                <option value="newest">Newest First</option>
                                <option value="price_asc">Price: Low to High</option>
                                <option value="price_desc">Price: High to Low</option>
                                <option value="name_asc">Name: A to Z</option>
                                <option value="popularity">Most Popular</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="products-container" id="products-grid">
            <div class="row" id="products-row">
                @forelse($products as $product)
                    <div class="col-lg-4 col-md-6 mb-4 product-item animate-fade-in-up" style="animation-delay: {{ $loop->index * 0.1 }}s">
                        <div class="product-card card h-100 border-0 shadow-soft" data-product-id="{{ $product->id }}">
                            <!-- Product Image -->
                            <div class="card-img-top position-relative overflow-hidden">
                                @if($product->images && $product->images->count() > 0)
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                         class="img-fluid w-100" 
                                         style="height: 250px; object-fit: cover;"
                                         alt="{{ $product->name }}"
                                         loading="lazy">
                                @else
                                    <div class="placeholder-image d-flex align-items-center justify-content-center bg-light" 
                                         style="height: 250px;">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif
                                
                                <!-- Product Badges -->
                                <div class="product-badges position-absolute top-0 start-0 p-2">
                                    @if($product->stock_quantity > 0)
                                        <span class="badge bg-success">In Stock</span>
                                    @else
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @endif
                                    @if($product->is_featured)
                                        <span class="badge bg-warning text-dark ms-1">Featured</span>
                                    @endif
                                </div>

                                <!-- Wishlist Button -->
                                <button class="btn btn-light wishlist-btn position-absolute top-0 end-0 m-2 rounded-circle" 
                                        style="width: 40px; height: 40px;">
                                    <i class="far fa-heart"></i>
                                </button>
                            </div>

                            <!-- Product Info -->
                            <div class="card-body d-flex flex-column">
                                <div class="product-meta mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-tag me-1"></i>
                                        {{ $product->brand->name ?? 'Unknown Brand' }}
                                    </small>
                                </div>
                                
                                <h5 class="card-title mb-2">
                                    <a href="{{ route('products.show', $product->sku) }}" 
                                       class="text-decoration-none text-dark stretched-link">
                                        {{ $product->name }}
                                    </a>
                                </h5>
                                
                                <p class="card-text text-muted small mb-3 flex-grow-1">
                                    {{ Str::limit($product->description ?? 'No description available', 100) }}
                                </p>
                                
                                <div class="product-footer mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="product-price">
                                            <span class="h5 text-primary fw-bold mb-0">${{ number_format($product->price, 2) }}</span>
                                        </div>
                                        <div class="product-rating">
                                            <div class="stars text-warning">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star{{ $i <= 4 ? '' : '-o' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="product-actions">
                                        <div class="d-flex gap-2 flex-wrap">
                                            @if($product->stock_quantity > 0)
                                                <button type="button" class="btn btn-primary btn-sm add-to-cart-btn" 
                                                        data-product-id="{{ $product->id }}"
                                                        onclick="addToCart({{ $product->id }})">
                                                    <i class="fas fa-shopping-cart me-2"></i>
                                                    Add to Cart
                                                </button>
                                            @else
                                                <button class="btn btn-outline-secondary btn-sm" disabled>
                                                    <i class="fas fa-times me-2"></i>
                                                    Out of Stock
                                                </button>
                                            @endif
                                            
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="toggleWishlist({{ $product->id }})"
                                                    id="wishlist-btn-{{ $product->id }}">
                                                <i class="far fa-heart me-2"></i>
                                                Wishlist
                                            </button>
                                            
                                            <button type="button" class="btn btn-outline-info btn-sm" 
                                                    onclick="shareProduct({{ $product->id }})">
                                                <i class="fas fa-share-alt me-2"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center py-5">
                            <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                            <h4>No products found</h4>
                            <p class="text-muted">Try adjusting your filters or browse our categories.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper mt-5">
            <div class="d-flex justify-content-center">
                {{ $products->links('custom.pagination') }}
            </div>
        </div>
    </div>
</div>



@endsection

@push('scripts')
<script src="{{ asset('js/products.js') }}"></script>
@endpush