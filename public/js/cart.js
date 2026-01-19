/**
 * Cart and Wishlist JavaScript Functions
 */

$(document).ready(function() {
    // Initialize cart and wishlist functionality
    initializeCartWishlist();
    
    // Load initial counts
    updateCartCount();
    updateWishlistCount();
});

function initializeCartWishlist() {
    // Add to cart button click handler
    $(document).on('click', '.add-to-cart-btn', function(e) {
        e.preventDefault();
        const productId = $(this).data('product-id');
        const quantity = $(this).data('quantity') || 1;
        addToCart(productId, quantity);
    });

    // Wishlist button click handler
    $(document).on('click', '.wishlist-btn', function(e) {
        e.preventDefault();
        const productId = $(this).data('product-id');
        toggleWishlist(productId, $(this));
    });

    // Initialize wishlist states for existing buttons
    $('.wishlist-btn').each(function() {
        const productId = $(this).data('product-id');
        checkWishlistStatus(productId, $(this));
    });
}

/**
 * Add product to cart
 */
function addToCart(productId, quantity = 1) {
    // Show loading state
    const button = $(`.add-to-cart-btn[data-product-id="${productId}"]`);
    const originalText = button.html();
    button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Adding...');

    $.ajax({
        url: '/cart/add',
        method: 'POST',
        data: {
            product_id: productId,
            quantity: quantity,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                // Update cart count
                updateCartCount(response.cart_count);
                
                // Show success message
                showNotification('success', response.message);
                
                // Update button state temporarily
                button.removeClass('btn-primary').addClass('btn-success')
                      .html('<i class="fas fa-check me-1"></i>Added!');
                
                setTimeout(function() {
                    button.removeClass('btn-success').addClass('btn-primary')
                          .html(originalText);
                }, 2000);
            } else {
                showNotification('error', response.message);
            }
        },
        error: function(xhr) {
            if (xhr.status === 401) {
                // Redirect to login instead of showing alert
                window.location.href = '/login';
            } else {
                showNotification('error', 'An error occurred. Please try again.');
            }
        },
        complete: function() {
            button.prop('disabled', false);
            if (button.hasClass('btn-primary')) {
                button.html(originalText);
            }
        }
    });
}

/**
 * Toggle product in wishlist
 */
function toggleWishlist(productId, button) {
    // Check if user is logged in
    if (!isLoggedIn()) {
        // Redirect to login instead of showing alert
        window.location.href = '/login';
        return;
    }

    const isActive = button.hasClass('active');
    const icon = button.find('i');
    
    // Show loading state
    icon.removeClass('far fas fa-heart fa-spinner').addClass('fas fa-spinner fa-spin');

    if (isActive) {
        // Remove from wishlist
        $.ajax({
            url: '/wishlist/product',
            method: 'DELETE',
            data: {
                product_id: productId,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    button.removeClass('active');
                    icon.removeClass('fas fa-spinner fa-spin').addClass('far fa-heart');
                    updateWishlistCount(response.wishlist_count);
                    showNotification('success', response.message);
                } else {
                    showNotification('error', response.message);
                }
            },
            error: function() {
                showNotification('error', 'An error occurred. Please try again.');
            },
            complete: function() {
                if (!button.hasClass('active')) {
                    icon.removeClass('fas fa-spinner fa-spin').addClass('far fa-heart');
                }
            }
        });
    } else {
        // Add to wishlist
        $.ajax({
            url: '/wishlist/add',
            method: 'POST',
            data: {
                product_id: productId,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    button.addClass('active');
                    icon.removeClass('far fa-spinner fa-spin').addClass('fas fa-heart');
                    updateWishlistCount(response.wishlist_count);
                    showNotification('success', response.message);
                } else {
                    showNotification('error', response.message);
                }
            },
            error: function(xhr) {
                if (xhr.status === 401) {
                    // Redirect to login instead of showing alert
                    window.location.href = '/login';
                } else {
                    showNotification('error', 'An error occurred. Please try again.');
                }
            },
            complete: function() {
                if (!button.hasClass('active')) {
                    icon.removeClass('fas fa-spinner fa-spin').addClass('far fa-heart');
                }
            }
        });
    }
}

/**
 * Check if product is in wishlist
 */
function checkWishlistStatus(productId, button) {
    if (!isLoggedIn()) {
        return;
    }

    $.ajax({
        url: '/api/wishlist/check',
        method: 'GET',
        data: {
            product_id: productId
        },
        success: function(response) {
            if (response.in_wishlist) {
                button.addClass('active');
                button.find('i').removeClass('far').addClass('fas');
            }
        }
    });
}

/**
 * Update cart count in navbar
 */
function updateCartCount(count = null) {
    if (count !== null) {
        $('#cart-count').text(count);
        updateCartBadgeVisibility(count);
        return;
    }

    $.ajax({
        url: '/api/cart/count',
        method: 'GET',
        success: function(response) {
            $('#cart-count').text(response.count);
            updateCartBadgeVisibility(response.count);
        }
    });
}

/**
 * Update wishlist count in navbar
 */
function updateWishlistCount(count = null) {
    if (!isLoggedIn()) {
        return;
    }

    if (count !== null) {
        $('#wishlist-count').text(count);
        updateWishlistBadgeVisibility(count);
        return;
    }

    $.ajax({
        url: '/api/wishlist/count',
        method: 'GET',
        success: function(response) {
            $('#wishlist-count').text(response.count);
            updateWishlistBadgeVisibility(response.count);
        }
    });
}

/**
 * Update cart badge visibility
 */
function updateCartBadgeVisibility(count) {
    const badge = $('#cart-count');
    if (count > 0) {
        badge.removeClass('d-none').text(count);
    } else {
        badge.addClass('d-none');
    }
}

/**
 * Update wishlist badge visibility
 */
function updateWishlistBadgeVisibility(count) {
    const badge = $('#wishlist-count');
    if (count > 0) {
        badge.removeClass('d-none').text(count);
    } else {
        badge.addClass('d-none');
    }
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return $('meta[name="user-authenticated"]').attr('content') === 'true';
}

/**
 * Show notification message
 */
function showNotification(type, message) {
    // Remove existing notifications
    $('.notification-toast').remove();
    
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    const notification = $(`
        <div class="notification-toast alert ${alertClass} alert-dismissible fade show position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            <i class="fas ${iconClass} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);
    
    $('body').append(notification);
    
    // Auto dismiss after 5 seconds
    setTimeout(function() {
        notification.fadeOut(function() {
            $(this).remove();
        });
    }, 5000);
}

/**
 * Format price with currency
 */
function formatPrice(price) {
    const locale = $('html').attr('lang') || 'en';
    const currency = locale === 'ar' ? 'ر.س' : 'SAR';
    return `${parseFloat(price).toFixed(2)} ${currency}`;
}

/**
 * Global functions for backward compatibility
 */
window.addToCart = addToCart;
window.toggleWishlist = toggleWishlist;
window.updateCartCount = updateCartCount;
window.updateWishlistCount = updateWishlistCount;
window.showNotification = showNotification;