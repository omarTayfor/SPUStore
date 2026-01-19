@extends('layouts.app')

@section('title', __('Shopping Cart'))

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Shopping Cart') }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <h1 class="h3 mb-4">{{ __('Shopping Cart') }}</h1>
        </div>
    </div>

    @if($cartItems->count() > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>{{ __('Product') }}</th>
                                        <th>{{ __('Price') }}</th>
                                        <th>{{ __('Quantity') }}</th>
                                        <th>{{ __('Total') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="cart-items">
                                    @foreach($cartItems as $item)
                                        <tr data-cart-id="{{ $item->id }}">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $item->product->images->first()?->image_path ?? asset('images/no-image.png') }}" 
                                                         alt="{{ $item->product->name }}" 
                                                         class="img-thumbnail me-3" 
                                                         style="width: 80px; height: 80px; object-fit: cover;">
                                                    <div>
                                                        <h6 class="mb-1">
                                                            <a href="{{ route('products.show', $item->product->id) }}" 
                                                               class="text-decoration-none">
                                                                {{ $item->product->name }}
                                                            </a>
                                                        </h6>
                                                        <small class="text-muted">
                                                            {{ $item->product->brand->name ?? '' }} 
                                                            {{ $item->product->model->name ?? '' }}
                                                        </small>
                                                        <br>
                                                        <small class="text-muted">{{ __('SKU') }}: {{ $item->product->sku }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold">${{ number_format($item->product->price, 2) }}</span>
                                            </td>
                                            <td>
                                                <div class="input-group" style="width: 120px;">
                                                    <button class="btn btn-outline-secondary btn-sm quantity-btn" 
                                                            type="button" 
                                                            data-action="decrease" 
                                                            data-cart-id="{{ $item->id }}">-</button>
                                                    <input type="number" 
                                                           class="form-control form-control-sm text-center quantity-input" 
                                                           value="{{ $item->quantity }}" 
                                                           min="1" 
                                                           max="10"
                                                           data-cart-id="{{ $item->id }}">
                                                    <button class="btn btn-outline-secondary btn-sm quantity-btn" 
                                                            type="button" 
                                                            data-action="increase" 
                                                            data-cart-id="{{ $item->id }}">+</button>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold item-total">${{ number_format($item->total_price, 2) }}</span>
                                            </td>
                                            <td>
                                                <button class="btn btn-outline-danger btn-sm remove-item" 
                                                        data-cart-id="{{ $item->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <button class="btn btn-outline-secondary" id="clear-cart">
                        <i class="fas fa-trash me-2"></i>{{ __('Clear Cart') }}
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">
                        <i class="fas fa-shopping-bag me-2"></i>{{ __('Continue Shopping') }}
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('Order Summary') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>{{ __('Subtotal') }}:</span>
                            <span class="fw-bold" id="cart-subtotal">${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>{{ __('Shipping') }}:</span>
                            <span class="text-muted">{{ __('Calculated at checkout') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="h5">{{ __('Total') }}:</span>
                            <span class="h5 fw-bold text-primary" id="cart-total">${{ number_format($total, 2) }}</span>
                        </div>
                        <button class="btn btn-success w-100 btn-lg">
                            <i class="fas fa-credit-card me-2"></i>{{ __('Proceed to Checkout') }}
                        </button>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-body">
                        <h6>{{ __('Need Help?') }}</h6>
                        <p class="small text-muted mb-2">{{ __('Contact our customer service for assistance') }}</p>
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-sm">
                            {{ __('Contact Us') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                    <h3>{{ __('Your cart is empty') }}</h3>
                    <p class="text-muted mb-4">{{ __('Add some products to your cart to get started') }}</p>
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

.quantity-input {
    width: 60px;
}

.img-thumbnail {
    border-radius: 8px;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Update quantity buttons
    $('.quantity-btn').on('click', function() {
        const action = $(this).data('action');
        const cartId = $(this).data('cart-id');
        const input = $(this).siblings('.quantity-input');
        let quantity = parseInt(input.val());

        if (action === 'increase' && quantity < 10) {
            quantity++;
        } else if (action === 'decrease' && quantity > 1) {
            quantity--;
        }

        input.val(quantity);
        updateCartItem(cartId, quantity);
    });

    // Update quantity on input change
    $('.quantity-input').on('change', function() {
        const cartId = $(this).data('cart-id');
        let quantity = parseInt($(this).val());

        if (quantity < 1) quantity = 1;
        if (quantity > 10) quantity = 10;

        $(this).val(quantity);
        updateCartItem(cartId, quantity);
    });

    // Remove item
    $('.remove-item').on('click', function() {
        const cartId = $(this).data('cart-id');
        
        if (confirm('{{ __("Are you sure you want to remove this item?") }}')) {
            removeCartItem(cartId);
        }
    });

    // Clear cart
    $('#clear-cart').on('click', function() {
        if (confirm('{{ __("Are you sure you want to clear your cart?") }}')) {
            clearCart();
        }
    });

    function updateCartItem(cartId, quantity) {
        showLoading();

        $.ajax({
            url: `/cart/${cartId}`,
            method: 'PUT',
            data: {
                quantity: quantity,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update item total
                    $(`tr[data-cart-id="${cartId}"] .item-total`).text('$' + response.item_total.toFixed(2));
                    
                    // Update cart totals
                    $('#cart-subtotal').text('$' + response.cart_total.toFixed(2));
                    $('#cart-total').text('$' + response.cart_total.toFixed(2));
                    
                    // Update navbar cart count
                    updateCartCount(response.cart_count);
                    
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

    function removeCartItem(cartId) {
        showLoading();

        $.ajax({
            url: `/cart/${cartId}`,
            method: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Remove row
                    $(`tr[data-cart-id="${cartId}"]`).fadeOut(300, function() {
                        $(this).remove();
                        
                        // Check if cart is empty
                        if ($('#cart-items tr').length === 0) {
                            location.reload();
                        }
                    });
                    
                    // Update cart totals
                    $('#cart-subtotal').text('$' + response.cart_total.toFixed(2));
                    $('#cart-total').text('$' + response.cart_total.toFixed(2));
                    
                    // Update navbar cart count
                    updateCartCount(response.cart_count);
                    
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

    function clearCart() {
        showLoading();

        $.ajax({
            url: '/cart/clear',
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

    function updateCartCount(count) {
        $('#cart-count').text(count);
        if (window.updateNavbarCartCount) {
            window.updateNavbarCartCount(count);
        }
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