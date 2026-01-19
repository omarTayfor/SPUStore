@extends('layouts.app')

@section('title', __('Wishlist'))

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Wishlist') }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">{{ __('My Wishlist') }}</h1>
                @if($wishlistItems->count() > 0)
                    <button class="btn btn-outline-danger" id="clear-wishlist">
                        <i class="fas fa-trash me-2"></i>{{ __('Clear Wishlist') }}
                    </button>
                @endif
            </div>
        </div>
    </div>

    @if($wishlistItems->count() > 0)
        <div class="row" id="wishlist-items">
            @foreach($wishlistItems as $item)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4" data-wishlist-id="{{ $item->id }}">
                    <div class="card product-card h-100">
                        <div class="position-relative">
                            <img src="{{ $item->product->images->first()?->image_path ?? asset('images/no-image.png') }}" 
                                 class="card-img-top" 
                                 alt="{{ $item->product->name }}"
                                 style="height: 200px; object-fit: cover;">
                            <button class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 remove-wishlist" 
                                    data-wishlist-id="{{ $item->id }}"
                                    title="{{ __('Remove from wishlist') }}">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">
                                <a href="{{ route('products.show', $item->product->id) }}" 
                                   class="text-decoration-none">
                                    {{ $item->product->name }}
                                </a>
                            </h6>
                            <p class="card-text text-muted small">
                                {{ $item->product->brand->name ?? '' }} 
                                {{ $item->product->model->name ?? '' }}
                            </p>
                            <p class="card-text small">
                                <strong>{{ __('SKU') }}:</strong> {{ $item->product->sku }}
                            </p>
                            @if($item->product->description)
                                <p class="card-text small text-muted">
                                    {{ Str::limit($item->product->description, 100) }}
                                </p>
                            @endif
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="h5 text-primary mb-0">${{ number_format($item->product->price, 2) }}</span>
                                    @if($item->product->is_active)
                                        <span class="badge bg-success">{{ __('Available') }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('Out of Stock') }}</span>
                                    @endif
                                </div>
                                <div class="d-grid gap-2">
                                    @if($item->product->is_active)
                                        <button class="btn btn-primary btn-sm add-to-cart" 
                                                data-product-id="{{ $item->product->id }}">
                                            <i class="fas fa-shopping-cart me-2"></i>{{ __('Add to Cart') }}
                                        </button>
                                    @else
                                        <button class="btn btn-secondary btn-sm" disabled>
                                            {{ __('Out of Stock') }}
                                        </button>
                                    @endif
                                    <a href="{{ route('products.show', $item->product->id) }}" 
                                       class="btn btn-outline-primary btn-sm">
                                        {{ __('View Details') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row mt-4">
            <div class="col-12 text-center">
                <p class="text-muted">{{ __('Total items in wishlist') }}: <strong>{{ $wishlistItems->count() }}</strong></p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">
                    <i class="fas fa-shopping-bag me-2"></i>{{ __('Continue Shopping') }}
                </a>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-heart fa-4x text-muted mb-4"></i>
                    <h3>{{ __('Your wishlist is empty') }}</h3>
                    <p class="text-muted mb-4">{{ __('Save your favorite products to your wishlist') }}</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">
                        <i class="fas fa-shopping-bag me-2"></i>{{ __('Start Shopping') }}
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Loading overlay -->
<div id="loading-overlay" class="d-none">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">{{ __('Loading...') }}</span>
    </div>
</div>
@endsection

@push('styles')
<style>
#loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.8);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.product-card {
    transition: transform 0.2s;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.card-img-top {
    border-radius: 0.375rem 0.375rem 0 0;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Remove from wishlist
    $('.remove-wishlist').on('click', function() {
        const wishlistId = $(this).data('wishlist-id');
        
        if (confirm('{{ __("Are you sure you want to remove this item from your wishlist?") }}')) {
            removeFromWishlist(wishlistId);
        }
    });

    // Clear wishlist
    $('#clear-wishlist').on('click', function() {
        if (confirm('{{ __("Are you sure you want to clear your entire wishlist?") }}')) {
            clearWishlist();
        }
    });

    // Add to cart from wishlist
    $('.add-to-cart').on('click', function() {
        const productId = $(this).data('product-id');
        addToCart(productId);
    });

    function removeFromWishlist(wishlistId) {
        showLoading();

        $.ajax({
            url: `/wishlist/${wishlistId}`,
            method: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Remove item with animation
                    $(`div[data-wishlist-id="${wishlistId}"]`).fadeOut(300, function() {
                        $(this).remove();
                        
                        // Check if wishlist is empty
                        if ($('#wishlist-items .col-lg-3').length === 0) {
                            location.reload();
                        }
                    });
                    
                    // Update wishlist count if function exists
                    if (window.updateWishlistCount) {
                        window.updateWishlistCount(response.wishlist_count);
                    }
                    
                    showAlert('success', response.message);
                } else {
                    showAlert('danger', response.message);
                }
            },
            error: function() {
                showAlert('danger', '{{ __("An error occurred. Please try again.") }}');
            },
            complete: function() {
                hideLoading();
            }
        });
    }

    function clearWishlist() {
        showLoading();

        $.ajax({
            url: '/wishlist/clear',
            method: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    showAlert('danger', response.message);
                }
            },
            error: function() {
                showAlert('danger', '{{ __("An error occurred. Please try again.") }}');
            },
            complete: function() {
                hideLoading();
            }
        });
    }

    function addToCart(productId) {
        showLoading();

        $.ajax({
            url: '/cart/add',
            method: 'POST',
            data: {
                product_id: productId,
                quantity: 1,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update cart count
                    if (window.updateCartCount) {
                        window.updateCartCount(response.cart_count);
                    }
                    
                    showAlert('success', response.message);
                } else {
                    showAlert('danger', response.message);
                }
            },
            error: function() {
                showAlert('danger', '{{ __("An error occurred. Please try again.") }}');
            },
            complete: function() {
                hideLoading();
            }
        });
    }

    function showLoading() {
        $('#loading-overlay').removeClass('d-none');
    }

    function hideLoading() {
        $('#loading-overlay').addClass('d-none');
    }

    function showAlert(type, message) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('.container').prepend(alertHtml);
        
        // Auto dismiss after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
    }
});
</script>
@endpush