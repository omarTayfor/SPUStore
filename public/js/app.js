/**
 * Main Application JavaScript
 * Used Auto Parts Store - Interactive Features
 */

class AutoPartsApp {
    constructor() {
        this.init();
        this.setupGlobalVariables();
        this.bindGlobalEvents();
    }

    init() {
        console.log('Auto Parts Store App Initialized');
        
        // Ensure no loading overlays are visible on page load
        this.hideLoadingOverlay();
        
        // Initialize all components
        this.initializeComponents();
        this.setupFormValidation();
        this.setupVisualEffects();
        this.setupLiveSearch();
        this.setupNotifications();
    }

    setupGlobalVariables() {
        // Global app settings
        window.APP_CONFIG = {
            baseUrl: window.location.origin,
            locale: document.documentElement.lang || 'en',
            isRTL: document.documentElement.dir === 'rtl',
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
            isAuthenticated: document.querySelector('meta[name="user-authenticated"]')?.getAttribute('content') === 'true'
        };

        // Translation strings for JavaScript
        window.translations = window.translations || {
            // Cart & Wishlist
            'added_to_cart': 'تم إضافة المنتج إلى العربة',
            'removed_from_cart': 'تم حذف المنتج من العربة',
            'added_to_wishlist': 'تم إضافة المنتج إلى المفضلة',
            'removed_from_wishlist': 'تم حذف المنتج من المفضلة',
            'cart_updated': 'تم تحديث العربة',
            'login_required': 'يرجى تسجيل الدخول أولاً',
            
            // Search
            'searching': 'جاري البحث...',
            'no_results': 'لا توجد نتائج',
            'search_error': 'حدث خطأ في البحث',
            'loading': 'جاري التحميل...',
            
            // General
            'success': 'تم بنجاح',
            'error': 'حدث خطأ',
            'confirm_delete': 'هل أنت متأكد من الحذف؟',
            'please_wait': 'يرجى الانتظار...',
            
            // Form validation
            'field_required': 'هذا الحقل مطلوب',
            'invalid_email': 'البريد الإلكتروني غير صحيح',
            'password_min_length': 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'passwords_not_match': 'كلمات المرور غير متطابقة'
        };
    }

    initializeComponents() {
        // Initialize existing components
        if (typeof NavbarManager !== 'undefined') {
            this.navbar = new NavbarManager();
        }

        // Initialize cart functionality
        this.initializeCart();
        
        // Initialize wishlist functionality
        this.initializeWishlist();
        
        // Initialize search functionality
        this.initializeSearch();
        
        // Initialize product interactions
        this.initializeProductInteractions();
    }

    initializeCart() {
        // Enhanced cart functionality with animations
        $(document).on('click', '.add-to-cart-btn', (e) => {
            e.preventDefault();
            const button = $(e.currentTarget);
            const productId = button.data('product-id');
            const quantity = button.data('quantity') || 1;
            
            this.addToCartWithAnimation(button, productId, quantity);
        });

        // Cart quantity updates
        $(document).on('change', '.cart-quantity-input', (e) => {
            const input = $(e.currentTarget);
            const productId = input.data('product-id');
            const quantity = parseInt(input.val());
            
            this.updateCartQuantity(productId, quantity);
        });

        // Remove from cart
        $(document).on('click', '.remove-from-cart', (e) => {
            e.preventDefault();
            const button = $(e.currentTarget);
            const productId = button.data('product-id');
            
            this.removeFromCart(productId);
        });
    }

    initializeWishlist() {
        // Enhanced wishlist functionality
        $(document).on('click', '.wishlist-btn', (e) => {
            e.preventDefault();
            const button = $(e.currentTarget);
            const productId = button.data('product-id');
            
            this.toggleWishlistWithAnimation(button, productId);
        });
    }

    initializeSearch() {
        // Live search functionality
        let searchTimeout;
        
        $(document).on('input', '.search-input', (e) => {
            clearTimeout(searchTimeout);
            const query = $(e.currentTarget).val().trim();
            
            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    this.performLiveSearch(query);
                }, 300);
            } else {
                this.hideLiveSearchResults();
            }
        });

        // Advanced search form
        $(document).on('submit', '.advanced-search-form', (e) => {
            e.preventDefault();
            this.performAdvancedSearch($(e.currentTarget));
        });

        // Filter changes
        $(document).on('change', '.filter-input', () => {
            this.applyFilters();
        });
    }

    initializeProductInteractions() {
        // Product image gallery
        $(document).on('click', '.product-image-thumb', (e) => {
            e.preventDefault();
            const thumb = $(e.currentTarget);
            const mainImage = $('.product-main-image');
            const newSrc = thumb.data('full-image');
            
            this.changeProductImage(mainImage, newSrc);
        });

        // Product quick view
        $(document).on('click', '.quick-view-btn', (e) => {
            e.preventDefault();
            const productId = $(e.currentTarget).data('product-id');
            this.showQuickView(productId);
        });

        // Product comparison
        $(document).on('click', '.compare-btn', (e) => {
            e.preventDefault();
            const productId = $(e.currentTarget).data('product-id');
            this.toggleProductComparison(productId);
        });
    }

    setupFormValidation() {
        // Real-time form validation
        $(document).on('blur', '.validate-input', (e) => {
            const input = $(e.currentTarget);
            this.validateField(input);
        });

        $(document).on('submit', '.validate-form', (e) => {
            const form = $(e.currentTarget);
            if (!this.validateForm(form)) {
                e.preventDefault();
            }
        });

        // Password strength indicator
        $(document).on('input', 'input[type="password"]', (e) => {
            const input = $(e.currentTarget);
            if (input.hasClass('password-strength')) {
                this.updatePasswordStrength(input);
            }
        });
    }

    setupVisualEffects() {
        // Smooth scrolling for anchor links
        $(document).on('click', 'a[href^="#"]', (e) => {
            const target = $(e.currentTarget.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 500);
            }
        });

        // Parallax effect for hero sections
        $(window).on('scroll', () => {
            this.handleParallaxEffect();
        });

        // Lazy loading for images
        this.setupLazyLoading();

        // Smooth transitions for cards
        this.setupCardAnimations();
    }

    setupLiveSearch() {
        // Create search suggestions container
        if (!$('#live-search-results').length) {
            $('body').append(`
                <div id="live-search-results" class="live-search-results d-none">
                    <div class="search-suggestions"></div>
                </div>
            `);
        }

        // Hide search results when clicking outside
        $(document).on('click', (e) => {
            if (!$(e.target).closest('.search-container').length) {
                this.hideLiveSearchResults();
            }
        });
    }

    setupNotifications() {
        // Auto-dismiss notifications
        $('.alert').each(function() {
            const alert = $(this);
            setTimeout(() => {
                alert.fadeOut(500, function() {
                    $(this).remove();
                });
            }, 5000);
        });
    }

    bindGlobalEvents() {
        // Language switcher
        $(document).on('click', '.language-switcher', (e) => {
            e.preventDefault();
            this.switchLanguage($(e.currentTarget).data('lang'));
        });

        // Back to top button
        $(window).on('scroll', () => {
            this.toggleBackToTopButton();
        });

        $(document).on('click', '.back-to-top', (e) => {
            e.preventDefault();
            $('html, body').animate({ scrollTop: 0 }, 500);
        });

        // Mobile menu toggle
        $(document).on('click', '.mobile-menu-toggle', () => {
            this.toggleMobileMenu();
        });
    }

    // Cart Methods
    async addToCartWithAnimation(button, productId, quantity) {
        if (!window.APP_CONFIG.isAuthenticated) {
            this.showNotification('warning', window.translations.login_required);
            return;
        }

        const originalText = button.html();
        button.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-2"></span>
            ${window.translations.please_wait}
        `);

        try {
            const response = await this.makeAjaxRequest('/cart/add', 'POST', {
                product_id: productId,
                quantity: quantity
            });

            if (response.success) {
                // Update cart count with animation
                this.updateCartCountWithAnimation(response.cart_count);
                
                // Show success animation
                button.removeClass('btn-primary').addClass('btn-success')
                      .html('<i class="fas fa-check me-2"></i>' + window.translations.added_to_cart);
                
                // Flying cart animation
                this.flyToCartAnimation(button);
                
                this.showNotification('success', response.message);
                
                // Reset button after delay
                setTimeout(() => {
                    button.removeClass('btn-success').addClass('btn-primary').html(originalText);
                }, 2000);
            } else {
                throw new Error(response.message);
            }
        } catch (error) {
            this.showNotification('error', error.message || window.translations.error);
        } finally {
            button.prop('disabled', false);
        }
    }

    async updateCartQuantity(productId, quantity) {
        try {
            const response = await this.makeAjaxRequest('/cart/update', 'PUT', {
                product_id: productId,
                quantity: quantity
            });

            if (response.success) {
                this.updateCartCountWithAnimation(response.cart_count);
                this.updateCartTotal(response.cart_total);
                this.showNotification('success', window.translations.cart_updated);
            } else {
                throw new Error(response.message);
            }
        } catch (error) {
            this.showNotification('error', error.message || window.translations.error);
        }
    }

    async removeFromCart(productId) {
        if (!confirm(window.translations.confirm_delete)) {
            return;
        }

        try {
            const response = await this.makeAjaxRequest('/cart/remove', 'DELETE', {
                product_id: productId
            });

            if (response.success) {
                // Animate removal
                $(`.cart-item[data-product-id="${productId}"]`).fadeOut(300, function() {
                    $(this).remove();
                });
                
                this.updateCartCountWithAnimation(response.cart_count);
                this.updateCartTotal(response.cart_total);
                this.showNotification('success', response.message);
            } else {
                throw new Error(response.message);
            }
        } catch (error) {
            this.showNotification('error', error.message || window.translations.error);
        }
    }

    // Wishlist Methods
    async toggleWishlistWithAnimation(button, productId) {
        if (!window.APP_CONFIG.isAuthenticated) {
            this.showNotification('warning', window.translations.login_required);
            return;
        }

        const icon = button.find('i');
        const isActive = button.hasClass('active');
        
        // Show loading state
        icon.removeClass('far fas fa-heart').addClass('fas fa-spinner fa-spin');

        try {
            const url = isActive ? '/wishlist/remove' : '/wishlist/add';
            const method = isActive ? 'DELETE' : 'POST';
            
            const response = await this.makeAjaxRequest(url, method, {
                product_id: productId
            });

            if (response.success) {
                if (isActive) {
                    button.removeClass('active btn-danger').addClass('btn-outline-danger');
                    icon.removeClass('fas fa-spinner fa-spin').addClass('far fa-heart');
                    this.showNotification('success', window.translations.removed_from_wishlist);
                } else {
                    button.removeClass('btn-outline-danger').addClass('active btn-danger');
                    icon.removeClass('far fa-spinner fa-spin').addClass('fas fa-heart');
                    this.showNotification('success', window.translations.added_to_wishlist);
                    
                    // Heart animation
                    this.heartAnimation(button);
                }
                
                this.updateWishlistCount(response.wishlist_count);
            } else {
                throw new Error(response.message);
            }
        } catch (error) {
            this.showNotification('error', error.message || window.translations.error);
            // Reset icon
            icon.removeClass('fas fa-spinner fa-spin').addClass(isActive ? 'fas fa-heart' : 'far fa-heart');
        }
    }

    // Search Methods
    async performLiveSearch(query) {
        try {
            const response = await this.makeAjaxRequest('/api/search/suggestions', 'GET', { q: query });
            
            if (response.suggestions && response.suggestions.length > 0) {
                this.showLiveSearchResults(response.suggestions);
            } else {
                this.hideLiveSearchResults();
            }
        } catch (error) {
            console.error('Live search error:', error);
        }
    }

    showLiveSearchResults(suggestions) {
        const container = $('#live-search-results .search-suggestions');
        let html = '';
        
        suggestions.forEach(suggestion => {
            html += `
                <div class="search-suggestion-item" data-value="${suggestion.value}">
                    <i class="fas ${suggestion.icon || 'fa-search'} me-2"></i>
                    <span>${suggestion.text}</span>
                    ${suggestion.category ? `<small class="text-muted ms-auto">${suggestion.category}</small>` : ''}
                </div>
            `;
        });
        
        container.html(html);
        $('#live-search-results').removeClass('d-none');
        
        // Position the results
        this.positionSearchResults();
    }

    hideLiveSearchResults() {
        $('#live-search-results').addClass('d-none');
    }

    positionSearchResults() {
        const searchInput = $('.search-input:focus');
        if (searchInput.length) {
            const offset = searchInput.offset();
            const height = searchInput.outerHeight();
            
            $('#live-search-results').css({
                position: 'absolute',
                top: offset.top + height + 5,
                left: offset.left,
                width: searchInput.outerWidth(),
                zIndex: 1050
            });
        }
    }

    async applyFilters() {
        const form = $('.filter-form');
        const formData = form.serialize();
        
        this.showLoadingOverlay();
        
        try {
            const response = await this.makeAjaxRequest('/products/filter', 'GET', formData);
            
            if (response.html) {
                $('.products-container').html(response.html);
                this.updateResultsCount(response.count);
                
                // Reinitialize animations for new content
                this.setupCardAnimations();
            }
        } catch (error) {
            this.showNotification('error', window.translations.search_error);
        } finally {
            this.hideLoadingOverlay();
        }
    }

    // Animation Methods
    flyToCartAnimation(button) {
        const cart = $('.cart-icon');
        if (!cart.length) return;
        
        const buttonOffset = button.offset();
        const cartOffset = cart.offset();
        
        const flyingItem = $('<div class="flying-item"><i class="fas fa-shopping-cart"></i></div>');
        flyingItem.css({
            position: 'absolute',
            top: buttonOffset.top,
            left: buttonOffset.left,
            zIndex: 9999,
            color: '#007bff',
            fontSize: '20px'
        });
        
        $('body').append(flyingItem);
        
        flyingItem.animate({
            top: cartOffset.top,
            left: cartOffset.left,
            opacity: 0
        }, 800, 'swing', function() {
            $(this).remove();
            // Shake cart icon
            cart.addClass('animate-bounce');
            setTimeout(() => cart.removeClass('animate-bounce'), 600);
        });
    }

    heartAnimation(button) {
        button.addClass('animate-heart');
        setTimeout(() => button.removeClass('animate-heart'), 600);
    }

    updateCartCountWithAnimation(count) {
        const cartCount = $('#cart-count');
        cartCount.addClass('animate-pulse');
        cartCount.text(count);
        
        if (count > 0) {
            cartCount.removeClass('d-none');
        } else {
            cartCount.addClass('d-none');
        }
        
        setTimeout(() => cartCount.removeClass('animate-pulse'), 1000);
    }

    updateWishlistCount(count) {
        const wishlistCount = $('#wishlist-count');
        wishlistCount.text(count);
        
        if (count > 0) {
            wishlistCount.removeClass('d-none');
        } else {
            wishlistCount.addClass('d-none');
        }
    }

    updateCartTotal(total) {
        $('.cart-total').text(total);
    }

    setupCardAnimations() {
        // Intersection Observer for card animations
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in-up');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });

            $('.product-card').each(function() {
                observer.observe(this);
            });
        }
    }

    setupLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            $('.lazy').each(function() {
                imageObserver.observe(this);
            });
        }
    }

    handleParallaxEffect() {
        const scrolled = $(window).scrollTop();
        const parallax = $('.parallax');
        const speed = 0.5;
        
        parallax.each(function() {
            const yPos = -(scrolled * speed);
            $(this).css('transform', `translateY(${yPos}px)`);
        });
    }

    // Form Validation Methods
    validateField(input) {
        const value = input.val().trim();
        const type = input.attr('type');
        const required = input.prop('required');
        let isValid = true;
        let message = '';

        // Clear previous validation
        input.removeClass('is-valid is-invalid');
        input.siblings('.invalid-feedback').remove();

        if (required && !value) {
            isValid = false;
            message = window.translations.field_required;
        } else if (value) {
            switch (type) {
                case 'email':
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(value)) {
                        isValid = false;
                        message = window.translations.invalid_email;
                    }
                    break;
                case 'password':
                    if (value.length < 8) {
                        isValid = false;
                        message = window.translations.password_min_length;
                    }
                    break;
            }
        }

        // Check password confirmation
        if (input.attr('name') === 'password_confirmation') {
            const password = $('input[name="password"]').val();
            if (value !== password) {
                isValid = false;
                message = window.translations.passwords_not_match;
            }
        }

        if (isValid) {
            input.addClass('is-valid');
        } else {
            input.addClass('is-invalid');
            input.after(`<div class="invalid-feedback">${message}</div>`);
        }

        return isValid;
    }

    validateForm(form) {
        let isValid = true;
        
        form.find('.validate-input').each((index, element) => {
            if (!this.validateField($(element))) {
                isValid = false;
            }
        });

        return isValid;
    }

    updatePasswordStrength(input) {
        const password = input.val();
        const strengthMeter = input.siblings('.password-strength-meter');
        
        if (!strengthMeter.length) {
            input.after('<div class="password-strength-meter mt-1"></div>');
        }

        const strength = this.calculatePasswordStrength(password);
        const strengthMeter2 = input.siblings('.password-strength-meter');
        
        strengthMeter2.html(`
            <div class="progress" style="height: 5px;">
                <div class="progress-bar bg-${strength.color}" style="width: ${strength.percentage}%"></div>
            </div>
            <small class="text-${strength.color}">${strength.text}</small>
        `);
    }

    calculatePasswordStrength(password) {
        let score = 0;
        
        if (password.length >= 8) score += 25;
        if (password.match(/[a-z]/)) score += 25;
        if (password.match(/[A-Z]/)) score += 25;
        if (password.match(/[0-9]/)) score += 25;
        if (password.match(/[^a-zA-Z0-9]/)) score += 25;

        if (score < 50) {
            return { percentage: score, color: 'danger', text: 'ضعيف' };
        } else if (score < 75) {
            return { percentage: score, color: 'warning', text: 'متوسط' };
        } else {
            return { percentage: score, color: 'success', text: 'قوي' };
        }
    }

    // Utility Methods
    async makeAjaxRequest(url, method = 'GET', data = {}) {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.APP_CONFIG.csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        if (method !== 'GET') {
            options.body = JSON.stringify(data);
        } else if (typeof data === 'string') {
            url += '?' + data;
        } else if (Object.keys(data).length > 0) {
            url += '?' + new URLSearchParams(data).toString();
        }

        const response = await fetch(url, options);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return await response.json();
    }

    showNotification(type, message, duration = 5000) {
        // Remove existing notifications
        $('.notification-toast').remove();
        
        const alertClass = type === 'success' ? 'alert-success' : 
                          type === 'warning' ? 'alert-warning' : 'alert-danger';
        const iconClass = type === 'success' ? 'fa-check-circle' : 
                         type === 'warning' ? 'fa-exclamation-triangle' : 'fa-exclamation-circle';
        
        const notification = $(`
            <div class="notification-toast alert ${alertClass} alert-dismissible fade show position-fixed" 
                 style="top: 20px; ${window.APP_CONFIG.isRTL ? 'left' : 'right'}: 20px; z-index: 9999; min-width: 300px; max-width: 400px;">
                <i class="fas ${iconClass} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        
        $('body').append(notification);
        
        // Auto dismiss
        setTimeout(() => {
            notification.fadeOut(500, function() {
                $(this).remove();
            });
        }, duration);
    }

    showLoadingOverlay() {
        if (!$('#loading-overlay').length) {
            $('body').append(`
                <div id="loading-overlay" class="position-fixed w-100 h-100 d-flex align-items-center justify-content-center d-none" 
                     style="top: 0; left: 0; background: rgba(255,255,255,0.8); z-index: 9998;">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">${window.translations.loading}</span>
                        </div>
                        <div class="mt-2">${window.translations.loading}</div>
                    </div>
                </div>
            `);
        }
        $('#loading-overlay').removeClass('d-none');
    }

    hideLoadingOverlay() {
        $('#loading-overlay').addClass('d-none');
    }

    toggleBackToTopButton() {
        const backToTop = $('.back-to-top');
        if ($(window).scrollTop() > 300) {
            if (!backToTop.length) {
                $('body').append(`
                    <button class="back-to-top btn btn-primary position-fixed" 
                            style="bottom: 20px; ${window.APP_CONFIG.isRTL ? 'left' : 'right'}: 20px; z-index: 1000; border-radius: 50%; width: 50px; height: 50px;">
                        <i class="fas fa-arrow-up"></i>
                    </button>
                `);
            } else {
                backToTop.fadeIn();
            }
        } else {
            backToTop.fadeOut();
        }
    }

    switchLanguage(lang) {
        this.showLoadingOverlay();
        window.location.href = `/locale/${lang}`;
    }

    toggleMobileMenu() {
        $('.mobile-menu').toggleClass('show');
    }

    updateResultsCount(count) {
        $('.results-count').text(count);
    }
}

// Initialize the app when DOM is ready
$(document).ready(() => {
    window.autoPartsApp = new AutoPartsApp();
});

// Add custom CSS animations
const customStyles = `
<style>
.animate-fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

.animate-bounce {
    animation: bounce 0.6s ease-in-out;
}

.animate-heart {
    animation: heartBeat 0.6s ease-in-out;
}

.animate-pulse {
    animation: pulse 1s ease-in-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes bounce {
    0%, 20%, 53%, 80%, 100% {
        transform: translate3d(0,0,0);
    }
    40%, 43% {
        transform: translate3d(0, -10px, 0);
    }
    70% {
        transform: translate3d(0, -5px, 0);
    }
    90% {
        transform: translate3d(0, -2px, 0);
    }
}

@keyframes heartBeat {
    0% {
        transform: scale(1);
    }
    14% {
        transform: scale(1.3);
    }
    28% {
        transform: scale(1);
    }
    42% {
        transform: scale(1.3);
    }
    70% {
        transform: scale(1);
    }
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.2);
    }
    100% {
        transform: scale(1);
    }
}

.flying-item {
    pointer-events: none;
    transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.live-search-results {
    background: white;
    border: 1px solid #ddd;
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    max-height: 300px;
    overflow-y: auto;
}

.search-suggestion-item {
    padding: 0.75rem 1rem;
    cursor: pointer;
    border-bottom: 1px solid #f8f9fa;
    display: flex;
    align-items: center;
    transition: background-color 0.2s;
}

.search-suggestion-item:hover {
    background-color: #f8f9fa;
}

.search-suggestion-item:last-child {
    border-bottom: none;
}

.password-strength-meter .progress {
    height: 4px;
}

.notification-toast {
    animation: slideInRight 0.3s ease-out;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

[dir="rtl"] .notification-toast {
    animation: slideInLeft 0.3s ease-out;
}

@keyframes slideInLeft {
    from {
        transform: translateX(-100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.product-card {
    transition: all 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.lazy {
    opacity: 0;
    transition: opacity 0.3s;
}

.lazy.loaded {
    opacity: 1;
}
</style>
`;

// Inject custom styles
$('head').append(customStyles);

// Enhanced Loading and Message System
class LoadingManager {
    static showButtonLoading(button, text = null) {
        const originalText = button.html();
        button.data('original-text', originalText);
        button.prop('disabled', true);
        
        const loadingText = text || window.translations.please_wait;
        button.html(`
            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
            ${loadingText}
        `);
        
        return originalText;
    }
    
    static hideButtonLoading(button, originalText = null) {
        const text = originalText || button.data('original-text');
        button.prop('disabled', false).html(text);
    }
    
    static showFormLoading(form) {
        form.find('button[type="submit"]').each(function() {
            LoadingManager.showButtonLoading($(this));
        });
        
        form.find('input, select, textarea').prop('disabled', true);
    }
    
    static hideFormLoading(form) {
        form.find('button[type="submit"]').each(function() {
            LoadingManager.hideButtonLoading($(this));
        });
        
        form.find('input, select, textarea').prop('disabled', false);
    }
    
    static showPageLoading() {
        if (!$('#page-loading').length) {
            $('body').append(`
                <div id="page-loading" class="loading-overlay">
                    <div class="loading-content">
                        <div class="loading-spinner-lg"></div>
                        <div class="mt-3 text-center">
                            <h5>${window.translations.loading}</h5>
                            <div class="loading-dots">${window.translations.please_wait}</div>
                        </div>
                    </div>
                </div>
            `);
        }
        $('#page-loading').fadeIn(200);
    }
    
    static hidePageLoading() {
        $('#page-loading').fadeOut(200);
    }
}

// Enhanced Message System
class MessageManager {
    static show(type, message, options = {}) {
        const defaults = {
            duration: 5000,
            position: 'top-right',
            dismissible: true,
            icon: true
        };
        
        const settings = { ...defaults, ...options };
        
        // Remove existing notifications if limit reached
        const existingToasts = $('.notification-toast');
        if (existingToasts.length >= 3) {
            existingToasts.first().remove();
        }
        
        const toastId = 'toast-' + Date.now();
        const iconClass = this.getIconClass(type);
        const alertClass = this.getAlertClass(type);
        
        const toast = $(`
            <div id="${toastId}" class="notification-toast alert ${alertClass} ${settings.dismissible ? 'alert-dismissible' : ''} fade show shadow-strong" 
                 style="position: fixed; z-index: 9999; min-width: 300px; max-width: 400px; ${this.getPositionStyles(settings.position)}">
                ${settings.icon ? `<i class="fas ${iconClass} me-2"></i>` : ''}
                <div class="message-content">${message}</div>
                ${settings.dismissible ? '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' : ''}
                <div class="progress-bar-container">
                    <div class="progress-bar-fill" style="animation: progressFill ${settings.duration}ms linear;"></div>
                </div>
            </div>
        `);
        
        $('body').append(toast);
        
        // Auto dismiss
        if (settings.duration > 0) {
            setTimeout(() => {
                this.dismiss(toastId);
            }, settings.duration);
        }
        
        return toastId;
    }
    
    static dismiss(toastId) {
        $(`#${toastId}`).fadeOut(300, function() {
            $(this).remove();
        });
    }
    
    static success(message, options = {}) {
        return this.show('success', message, options);
    }
    
    static error(message, options = {}) {
        return this.show('error', message, { ...options, duration: 7000 });
    }
    
    static warning(message, options = {}) {
        return this.show('warning', message, options);
    }
    
    static info(message, options = {}) {
        return this.show('info', message, options);
    }
    
    static getIconClass(type) {
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        return icons[type] || 'fa-info-circle';
    }
    
    static getAlertClass(type) {
        const classes = {
            success: 'alert-success',
            error: 'alert-danger',
            warning: 'alert-warning',
            info: 'alert-info'
        };
        return classes[type] || 'alert-info';
    }
    
    static getPositionStyles(position) {
        const positions = {
            'top-right': 'top: 20px; right: 20px;',
            'top-left': 'top: 20px; left: 20px;',
            'bottom-right': 'bottom: 20px; right: 20px;',
            'bottom-left': 'bottom: 20px; left: 20px;',
            'top-center': 'top: 20px; left: 50%; transform: translateX(-50%);',
            'bottom-center': 'bottom: 20px; left: 50%; transform: translateX(-50%);'
        };
        
        return positions[position] || positions['top-right'];
    }
}

// Enhanced Form Handler
class FormHandler {
    static async submitWithLoading(form, options = {}) {
        const defaults = {
            showLoading: true,
            validateBefore: true,
            successMessage: null,
            errorMessage: null,
            resetOnSuccess: false
        };
        
        const settings = { ...defaults, ...options };
        
        if (settings.validateBefore && !window.autoPartsApp.validateForm(form)) {
            return false;
        }
        
        if (settings.showLoading) {
            LoadingManager.showFormLoading(form);
        }
        
        try {
            const formData = new FormData(form[0]);
            const response = await fetch(form.attr('action'), {
                method: form.attr('method') || 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': window.APP_CONFIG.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                if (settings.successMessage) {
                    MessageManager.success(settings.successMessage);
                } else if (result.message) {
                    MessageManager.success(result.message);
                }
                
                if (settings.resetOnSuccess) {
                    form[0].reset();
                }
                
                return result;
            } else {
                throw new Error(result.message || 'Form submission failed');
            }
            
        } catch (error) {
            const errorMsg = settings.errorMessage || error.message || window.translations.error;
            MessageManager.error(errorMsg);
            return false;
        } finally {
            if (settings.showLoading) {
                LoadingManager.hideFormLoading(form);
            }
        }
    }
}

// Add progress bar animation CSS
const progressBarCSS = `
<style>
.progress-bar-container {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: rgba(255,255,255,0.3);
    overflow: hidden;
}

.progress-bar-fill {
    height: 100%;
    background: rgba(255,255,255,0.8);
    width: 100%;
    transform-origin: left;
    transform: scaleX(0);
}

@keyframes progressFill {
    from { transform: scaleX(1); }
    to { transform: scaleX(0); }
}

.loading-content {
    text-align: center;
    color: var(--primary-color);
}

.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    backdrop-filter: blur(5px);
}

/* Enhanced button states */
.btn-loading {
    position: relative;
    color: transparent !important;
}

.btn-loading::after {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    top: 50%;
    left: 50%;
    margin-left: -8px;
    margin-top: -8px;
    border: 2px solid transparent;
    border-top-color: currentColor;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    color: white;
}

/* Skeleton loading for cards */
.skeleton {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

.skeleton-text {
    height: 1em;
    margin-bottom: 0.5em;
    border-radius: 4px;
}

.skeleton-text:last-child {
    width: 60%;
}

.skeleton-image {
    height: 200px;
    border-radius: 8px;
    margin-bottom: 1rem;
}

/* Improved loading states */
.loading-spinner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
}

.pulse-animation {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}
</style>
`;

// Inject the CSS
$('head').append(progressBarCSS);

// Make classes globally available
window.LoadingManager = LoadingManager;
window.MessageManager = MessageManager;
window.FormHandler = FormHandler;

// Enhanced error handling for AJAX requests
$(document).ajaxError(function(event, xhr, settings, thrownError) {
    console.error('AJAX Error:', {
        url: settings.url,
        status: xhr.status,
        error: thrownError,
        response: xhr.responseText
    });
    
    let errorMessage = window.translations.error;
    
    if (xhr.status === 422) {
        // Validation errors
        try {
            const response = JSON.parse(xhr.responseText);
            if (response.errors) {
                const firstError = Object.values(response.errors)[0];
                errorMessage = Array.isArray(firstError) ? firstError[0] : firstError;
            }
        } catch (e) {
            // Fallback to generic message
        }
    } else if (xhr.status === 401) {
        errorMessage = window.translations.login_required;
    } else if (xhr.status === 403) {
        errorMessage = 'غير مصرح لك بهذا الإجراء';
    } else if (xhr.status === 404) {
        errorMessage = 'الصفحة أو المورد غير موجود';
    } else if (xhr.status >= 500) {
        errorMessage = 'خطأ في الخادم، يرجى المحاولة لاحقاً';
    }
    
    MessageManager.error(errorMessage);
});

// Global loading state for page transitions
$(document).on('click', 'a:not([target="_blank"]):not([href^="#"]):not([href^="javascript:"]):not([href^="mailto:"]):not([href^="tel:"])', function(e) {
    const href = $(this).attr('href');
    if (href && href !== '#' && !href.startsWith('javascript:')) {
        LoadingManager.showPageLoading();
    }
});

// Hide loading on page load
$(window).on('load', function() {
    LoadingManager.hidePageLoading();
});

// Enhanced form submission with loading
$(document).on('submit', 'form[data-ajax="true"]', async function(e) {
    e.preventDefault();
    const form = $(this);
    
    const result = await FormHandler.submitWithLoading(form, {
        successMessage: form.data('success-message'),
        errorMessage: form.data('error-message'),
        resetOnSuccess: form.data('reset-on-success') === 'true'
    });
    
    if (result && result.redirect) {
        LoadingManager.showPageLoading();
        window.location.href = result.redirect;
    }
});