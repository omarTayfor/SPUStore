@props(['product', 'showWishlist' => true, 'showCart' => true])

<div class="col-lg-3 col-md-4 col-sm-6 mb-4">
    <div class="card product-card h-100">
        <!-- Product Image -->
        <div class="position-relative overflow-hidden">
            <img src="{{ $product->primary_image_url ?? asset('images/no-image.png') }}" 
                 class="card-img-top product-image" 
                 alt="{{ $product->name }}"
                 loading="lazy">
            
            <!-- Wishlist Button -->
            @if($showWishlist)
                <button class="btn wishlist-btn position-absolute" 
                        data-product-id="{{ $product->id }}"
                        data-bs-toggle="tooltip" 
                        title="@if(app()->getLocale() == 'ar') إضافة للمفضلة @else Add to Wishlist @endif">
                    ♡
                </button>
            @endif
            
            <!-- Stock Status Badge -->
            @if($product->stock_quantity > 0)
                <span class="badge stock-badge available">
                    @if(app()->getLocale() == 'ar') متوفر @else Available @endif
                </span>
            @else
                <span class="badge stock-badge unavailable">
                    @if(app()->getLocale() == 'ar') غير متوفر @else Out of Stock @endif
                </span>
            @endif
        </div>
        
        <!-- Product Info -->
        <div class="card-body d-flex flex-column">
            <!-- Product Name -->
            <h6 class="card-title mb-2">
                <a href="{{ route('products.show', $product->sku) }}" 
                   class="text-decoration-none text-dark product-link">
                    {{ Str::limit($product->name, 50) }}
                </a>
            </h6>
            
            <!-- Price -->
            <div class="price-section mb-3 mt-auto">
                <h5 class="price-text mb-0">
                    {{ format_currency($product->price) }}
                </h5>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                @if($showCart && $product->stock_quantity > 0)
                    <button class="btn btn-primary btn-sm add-to-cart-btn" 
                            data-product-id="{{ $product->id }}"
                            data-bs-toggle="tooltip" 
                            title="@if(app()->getLocale() == 'ar') إضافة للعربة @else Add to Cart @endif">
                        @if(app()->getLocale() == 'ar') إضافة للعربة @else Add to Cart @endif
                    </button>
                @else
                    <button class="btn btn-secondary btn-sm" disabled>
                        @if(app()->getLocale() == 'ar') غير متوفر @else Out of Stock @endif
                    </button>
                @endif
                
                <a href="{{ route('products.show', $product->sku) }}" 
                   class="btn btn-outline-primary btn-sm view-btn"
                   data-bs-toggle="tooltip" 
                   title="@if(app()->getLocale() == 'ar') عرض التفاصيل @else View Details @endif">
                    @if(app()->getLocale() == 'ar') التفاصيل @else Details @endif
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.product-card {
    transition: all 0.3s ease;
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.product-image {
    height: 220px;
    object-fit: cover;
    transition: transform 0.3s ease;
    width: 100%;
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.wishlist-btn {
    background: rgba(255, 255, 255, 0.95);
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    font-size: 1.2rem;
    color: #666;
    top: 10px;
    right: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.wishlist-btn:hover {
    background: white;
    color: #e74c3c;
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.wishlist-btn.active {
    background: #e74c3c;
    color: white;
}

.stock-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    font-size: 0.75rem;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-weight: 600;
}

.stock-badge.available {
    background: #27ae60;
    color: white;
}

.stock-badge.unavailable {
    background: #e74c3c;
    color: white;
}

.card-body {
    padding: 1.5rem;
}

.card-title {
    font-size: 1rem;
    font-weight: 600;
    line-height: 1.4;
}

.product-link {
    transition: color 0.3s ease;
}

.product-link:hover {
    color: #007bff !important;
}

.product-details {
    font-size: 0.85rem;
    line-height: 1.4;
}

.price-text {
    font-weight: 700;
    color: #007bff;
    font-size: 1.25rem;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.action-buttons .btn {
    flex: 1;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.action-buttons .add-to-cart-btn {
    background: #007bff;
    border: none;
    color: white;
}

.action-buttons .add-to-cart-btn:hover {
    background: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

.action-buttons .view-btn {
    border: 2px solid #007bff;
    color: #007bff;
    background: transparent;
}

.action-buttons .view-btn:hover {
    background: #007bff;
    color: white;
    transform: translateY(-2px);
}

.action-buttons .btn:disabled {
    background: #6c757d;
    border-color: #6c757d;
    color: white;
    cursor: not-allowed;
}

/* RTL Support */
[dir="rtl"] .wishlist-btn {
    right: auto;
    left: 10px;
}

[dir="rtl"] .stock-badge {
    left: auto;
    right: 10px;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .product-image {
        height: 200px;
    }
    
    .card-body {
        padding: 1.25rem;
    }
    
    .card-title {
        font-size: 0.95rem;
    }
    
    .price-text {
        font-size: 1.1rem;
    }
    
    .action-buttons .btn {
        font-size: 0.85rem;
        padding: 0.5rem 0.75rem;
    }
}

@media (max-width: 576px) {
    .product-image {
        height: 180px;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .action-buttons .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .action-buttons .btn:last-child {
        margin-bottom: 0;
    }
}

/* Loading state */
.product-image.loading {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Accessibility */
.product-card:focus-within {
    outline: 2px solid #007bff;
    outline-offset: 2px;
}

.wishlist-btn:focus,
.action-buttons .btn:focus {
    outline: 2px solid #007bff;
    outline-offset: 2px;
}
</style>