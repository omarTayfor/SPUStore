/**
 * Products Page JavaScript
 * Enhanced functionality for the products listing page
 */

class ProductsPageManager {
    constructor() {
        this.autoRefreshInterval = null;
        this.isAutoRefreshEnabled = false;
        this.currentView = 'grid';
        this.currentFilters = {};
        this.isLoading = false;
        
        this.init();
    }

    init() {
        this.bindEvents();
        this.initializeAnimations();
        this.initializeLazyLoading();
        
        // Ensure loading indicator is hidden on page load
        const loadingIndicator = document.getElementById('loading-indicator');
        if (loadingIndicator) {
            loadingIndicator.classList.add('d-none');
        }
        
        this.testAjaxEndpoint();
        
        console.log('✅ Products page initialized successfully');
    }

    bindEvents() {
        // Refresh functionality
        const refreshBtn = document.getElementById('refresh-btn');
        const autoRefreshToggle = document.getElementById('auto-refresh-toggle');
        
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => this.refreshProductData());
        }
        
        if (autoRefreshToggle) {
            autoRefreshToggle.addEventListener('click', () => this.toggleAutoRefresh());
        }

        // View toggle buttons
        document.querySelectorAll('[data-view]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleView(e.target.closest('[data-view]').dataset.view);
            });
        });

        // Wishlist functionality
        document.querySelectorAll('.wishlist-btn').forEach(btn => {
            btn.addEventListener('click', (e) => this.toggleWishlist(e));
        });

        // Add to cart functionality
        document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
            btn.addEventListener('click', (e) => this.addToCart(e));
        });

        // Filter functionality
        document.querySelectorAll('.filters-section select').forEach(select => {
            select.addEventListener('change', () => this.applyFilters());
        });

        // Search functionality
        const searchInput = document.querySelector('.search-input');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.performSearch(e.target.value);
                }, 500);
            });
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => this.handleKeyboardShortcuts(e));

        // Cleanup on page unload
        window.addEventListener('beforeunload', () => {
            if (this.autoRefreshInterval) {
                clearInterval(this.autoRefreshInterval);
            }
        });

        // Handle browser back/forward
        window.addEventListener('popstate', () => {
            this.loadCurrentPage();
        });
    }

    initializeAnimations() {
        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = Array.from(entry.target.parentNode.children).indexOf(entry.target) * 100;
                    entry.target.style.animationDelay = `${delay}ms`;
                    entry.target.classList.add('animate-fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.product-item').forEach(item => {
            observer.observe(item);
        });
    }

    initializeLazyLoading() {
        // Lazy loading for product images
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    const src = img.dataset.src;
                    
                    if (src) {
                        img.src = src;
                        img.classList.remove('lazy');
                        img.classList.add('loaded');
                        imageObserver.unobserve(img);
                    }
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    async refreshProductData() {
        if (this.isLoading) return;

        const refreshBtn = document.getElementById('refresh-btn');
        const loadingIndicator = document.getElementById('loading-indicator');
        
        if (!refreshBtn) return;

        try {
            this.isLoading = true;
            
            // Show loading state
            refreshBtn.disabled = true;
            refreshBtn.innerHTML = '<div class="loading-spinner me-2"></div> Refreshing...';
            
            if (loadingIndicator) {
                loadingIndicator.classList.remove('d-none');
            }
            
            const response = await fetch('/api/products/refresh', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            
            if (data.success) {
                if (data.updated) {
                    this.showNotification('Products updated! Refreshing page...', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    this.showNotification('All products are up to date', 'info');
                }
            } else {
                throw new Error(data.message || 'Unknown error occurred');
            }
        } catch (error) {
            console.error('Error refreshing products:', error);
            this.showNotification('Failed to refresh products. Please try again.', 'error');
        } finally {
            this.isLoading = false;
            
            // Reset button state
            if (refreshBtn) {
                refreshBtn.disabled = false;
                refreshBtn.innerHTML = '<i class="fas fa-sync-alt me-2"></i> Refresh';
            }
            
            if (loadingIndicator) {
                loadingIndicator.classList.add('d-none');
            }
        }
    }

    toggleAutoRefresh() {
        const toggleBtn = document.getElementById('auto-refresh-toggle');
        if (!toggleBtn) return;
        
        if (this.isAutoRefreshEnabled) {
            // Disable auto refresh
            clearInterval(this.autoRefreshInterval);
            this.autoRefreshInterval = null;
            this.isAutoRefreshEnabled = false;
            
            toggleBtn.innerHTML = '<i class="fas fa-clock me-2"></i> Auto Refresh: OFF';
            toggleBtn.classList.remove('btn-success');
            toggleBtn.classList.add('btn-outline-light');
            
            this.showNotification('Auto refresh disabled', 'info');
        } else {
            // Enable auto refresh
            this.autoRefreshInterval = setInterval(() => this.refreshProductData(), 30000);
            this.isAutoRefreshEnabled = true;
            
            toggleBtn.innerHTML = '<i class="fas fa-clock me-2"></i> Auto Refresh: ON';
            toggleBtn.classList.remove('btn-outline-light');
            toggleBtn.classList.add('btn-success');
            
            this.showNotification('Auto refresh enabled (every 30 seconds)', 'success');
        }
    }

    toggleView(view) {
        if (this.currentView === view) return;
        
        this.currentView = view;
        const productsRow = document.getElementById('products-row');
        const viewButtons = document.querySelectorAll('[data-view]');
        
        if (!productsRow) return;
        
        // Update button states
        viewButtons.forEach(btn => {
            btn.classList.toggle('active', btn.dataset.view === view);
        });

        // Update grid layout with animation
        productsRow.style.opacity = '0.5';
        
        setTimeout(() => {
            if (view === 'list') {
                productsRow.classList.remove('row');
                productsRow.classList.add('list-view');
                
                document.querySelectorAll('.product-item').forEach(item => {
                    item.className = 'col-12 mb-3 product-item list-item';
                });
            } else {
                productsRow.classList.remove('list-view');
                productsRow.classList.add('row');
                
                document.querySelectorAll('.product-item').forEach(item => {
                    item.className = 'col-lg-4 col-md-6 mb-4 product-item grid-item';
                });
            }
            
            productsRow.style.opacity = '1';
        }, 200);
        
        // Save preference
        localStorage.setItem('products_view_preference', view);
    }

    toggleWishlist(event) {
        event.preventDefault();
        event.stopPropagation();
        
        const btn = event.currentTarget;
        const icon = btn.querySelector('i');
        const productId = btn.closest('[data-product-id]')?.dataset.productId;
        
        if (!productId) return;
        
        btn.classList.toggle('active');
        
        if (btn.classList.contains('active')) {
            icon.classList.remove('far');
            icon.classList.add('fas');
            btn.classList.add('animate-heart');
            this.showNotification('Added to wishlist', 'success');
            
            // Save to localStorage (replace with API call)
            this.saveToWishlist(productId, true);
        } else {
            icon.classList.remove('fas');
            icon.classList.add('far');
            this.showNotification('Removed from wishlist', 'info');
            
            // Remove from localStorage (replace with API call)
            this.saveToWishlist(productId, false);
        }
        
        // Remove animation class after animation completes
        setTimeout(() => btn.classList.remove('animate-heart'), 600);
    }

    async addToCart(event) {
        event.preventDefault();
        
        const btn = event.currentTarget;
        const productId = btn.dataset.productId;
        
        if (!productId || btn.disabled) return;

        const originalText = btn.innerHTML;
        
        try {
            btn.disabled = true;
            btn.innerHTML = '<div class="loading-spinner me-2"></div> Adding...';
            
            // Simulate API call (replace with actual endpoint)
            const response = await fetch('/api/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            });
            
            // For now, simulate success
            await new Promise(resolve => setTimeout(resolve, 1000));
            
            btn.innerHTML = '<i class="fas fa-check me-2"></i> Added!';
            btn.classList.add('btn-success');
            btn.classList.remove('btn-primary');
            
            this.showNotification('Product added to cart successfully!', 'success');
            this.updateCartCount();
            
            // Reset button after 2 seconds
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.classList.remove('btn-success');
                btn.classList.add('btn-primary');
                btn.disabled = false;
            }, 2000);
            
        } catch (error) {
            console.error('Error adding to cart:', error);
            this.showNotification('Failed to add product to cart', 'error');
            
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    }

    async applyFilters() {
        if (this.isLoading) return;
        
        const loadingIndicator = document.getElementById('loading-indicator');
        const productsContainer = document.getElementById('products-grid');
        
        if (!productsContainer) return;

        try {
            this.isLoading = true;
            
            if (loadingIndicator) {
                loadingIndicator.classList.remove('d-none');
            }
            
            // Get filter values
            const filters = {};
            document.querySelectorAll('.filters-section select').forEach(select => {
                if (select.value) {
                    filters[select.name || select.id] = select.value;
                }
            });
            
            this.currentFilters = filters;
            
            // Build query string
            const queryString = new URLSearchParams(filters).toString();
            const url = queryString ? `${window.location.pathname}?${queryString}` : window.location.pathname;
            
            // Update URL without page reload
            history.pushState(filters, '', url);
            
            // Simulate API call (replace with actual endpoint)
            await new Promise(resolve => setTimeout(resolve, 800));
            
            this.showNotification('Filters applied successfully', 'success');
            
        } catch (error) {
            console.error('Error applying filters:', error);
            this.showNotification('Failed to apply filters', 'error');
        } finally {
            this.isLoading = false;
            
            if (loadingIndicator) {
                loadingIndicator.classList.add('d-none');
            }
        }
    }

    async performSearch(query) {
        if (this.isLoading) return;
        
        try {
            this.isLoading = true;
            
            // Simulate search API call
            console.log('Searching for:', query);
            
            // Replace with actual search implementation
            await new Promise(resolve => setTimeout(resolve, 500));
            
            if (query.trim()) {
                this.showNotification(`Searching for "${query}"...`, 'info');
            }
            
        } catch (error) {
            console.error('Search error:', error);
            this.showNotification('Search failed', 'error');
        } finally {
            this.isLoading = false;
        }
    }

    handleKeyboardShortcuts(event) {
        // Ctrl/Cmd + R: Refresh products
        if ((event.ctrlKey || event.metaKey) && event.key === 'r') {
            event.preventDefault();
            this.refreshProductData();
        }
        
        // G: Toggle to grid view
        if (event.key === 'g' && !event.ctrlKey && !event.metaKey) {
            this.toggleView('grid');
        }
        
        // L: Toggle to list view
        if (event.key === 'l' && !event.ctrlKey && !event.metaKey) {
            this.toggleView('list');
        }
    }

    saveToWishlist(productId, add) {
        const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
        
        if (add) {
            if (!wishlist.includes(productId)) {
                wishlist.push(productId);
            }
        } else {
            const index = wishlist.indexOf(productId);
            if (index > -1) {
                wishlist.splice(index, 1);
            }
        }
        
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
    }

    updateCartCount() {
        // Update cart count in navbar (if exists)
        const cartBadge = document.querySelector('.cart-badge');
        if (cartBadge) {
            const currentCount = parseInt(cartBadge.textContent) || 0;
            cartBadge.textContent = currentCount + 1;
            cartBadge.classList.add('animate-bounce');
            setTimeout(() => cartBadge.classList.remove('animate-bounce'), 600);
        }
    }

    loadCurrentPage() {
        // Handle browser back/forward navigation
        const urlParams = new URLSearchParams(window.location.search);
        const filters = {};
        
        for (const [key, value] of urlParams) {
            filters[key] = value;
        }
        
        this.currentFilters = filters;
        
        // Update filter selects
        document.querySelectorAll('.filters-section select').forEach(select => {
            const name = select.name || select.id;
            if (filters[name]) {
                select.value = filters[name];
            }
        });
    }

    showNotification(message, type = 'info', duration = 5000) {
        // Remove existing notifications
        document.querySelectorAll('.notification-toast').forEach(n => n.remove());
        
        const alertClass = {
            'success': 'alert-success',
            'error': 'alert-danger',
            'warning': 'alert-warning',
            'info': 'alert-info'
        }[type] || 'alert-info';
        
        const iconClass = {
            'success': 'fa-check-circle',
            'error': 'fa-exclamation-circle',
            'warning': 'fa-exclamation-triangle',
            'info': 'fa-info-circle'
        }[type] || 'fa-info-circle';
        
        const notification = document.createElement('div');
        notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed notification-toast shadow-strong`;
        notification.style.cssText = `
            top: 20px; 
            right: 20px; 
            z-index: 9999; 
            min-width: 320px;
            max-width: 400px;
            border-radius: 12px;
            border: none;
            backdrop-filter: blur(10px);
        `;
        
        notification.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas ${iconClass} me-2 flex-shrink-0"></i>
                <span class="flex-grow-1">${message}</span>
                <button type="button" class="btn-close ms-2 flex-shrink-0" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove after specified duration
        setTimeout(() => {
            if (notification.parentNode) {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 150);
            }
        }, duration);
        
        // Add click to dismiss
        notification.addEventListener('click', (e) => {
            if (e.target.classList.contains('btn-close')) {
                notification.remove();
            }
        });
    }

    async testAjaxEndpoint() {
        try {
            const response = await fetch('/api/products/refresh', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                console.log('✅ AJAX endpoint working:', data);
            } else {
                console.warn('⚠️ AJAX endpoint returned:', response.status);
            }
        } catch (error) {
            console.error('❌ AJAX endpoint error:', error);
        }
    }

    // Public methods for external access
    refresh() {
        return this.refreshProductData();
    }
    
    setView(view) {
        this.toggleView(view);
    }
    
    getFilters() {
        return { ...this.currentFilters };
    }
}

// Add to cart function (for inline onclick handlers)
window.addToCart = function(productId, quantity = 1) {
    const button = document.querySelector(`.add-to-cart-btn[data-product-id="${productId}"]`);
    if (!button) return;
    
    const originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<div class="loading-spinner me-2"></div> Adding...';
    
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (window.productsManager) {
                window.productsManager.showNotification('Product added to cart successfully!', 'success');
                window.productsManager.updateCartCount();
            }
            
            button.classList.remove('btn-primary');
            button.classList.add('btn-success');
            button.innerHTML = '<i class="fas fa-check me-2"></i> Added!';
            
            setTimeout(() => {
                button.classList.remove('btn-success');
                button.classList.add('btn-primary');
                button.innerHTML = originalText;
                button.disabled = false;
            }, 2000);
        } else {
            if (window.productsManager) {
                window.productsManager.showNotification(data.message || 'Error adding product to cart', 'error');
            }
            button.innerHTML = originalText;
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (window.productsManager) {
            window.productsManager.showNotification('Error adding product to cart', 'error');
        }
        button.innerHTML = originalText;
        button.disabled = false;
    });
};

// Toggle wishlist function (for inline onclick handlers)
window.toggleWishlist = function(productId) {
    const button = document.getElementById(`wishlist-btn-${productId}`);
    if (!button) return;
    
    const icon = button.querySelector('i');
    
    fetch('/wishlist/toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => {
        if (response.status === 401) {
            window.location.href = '/login';
            return null;
        }
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (!data) return;
        
        if (data.success) {
            button.classList.toggle('btn-danger', data.added !== false);
            button.classList.toggle('btn-outline-danger', data.added === false);
            
            if (data.added !== false) {
                icon.classList.remove('far');
                icon.classList.add('fas');
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
            }
            
            if (window.productsManager) {
                window.productsManager.showNotification(
                    data.message || 'Product wishlist status updated', 
                    'success'
                );
            }
        } else {
            if (window.productsManager) {
                window.productsManager.showNotification(
                    data.message || 'Error updating wishlist', 
                    'error'
                );
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (window.productsManager) {
            window.productsManager.showNotification('Error updating wishlist', 'error');
        }
    });
};

// Refresh product data function (for inline onclick handlers)
window.refreshProductData = function() {
    if (window.productsManager) {
        window.productsManager.refreshProductData();
    }
};

// Toggle auto refresh function (for inline onclick handlers)
window.toggleAutoRefresh = function() {
    if (window.productsManager) {
        window.productsManager.toggleAutoRefresh();
    }
};

// Share product function (for inline onclick handlers)
window.shareProduct = function(productId) {
    const productCard = document.querySelector(`[data-product-id="${productId}"]`);
    if (!productCard) return;
    
    const productName = productCard.querySelector('.card-title a')?.textContent || 'Product';
    const productUrl = productCard.querySelector('.card-title a')?.href || window.location.href;
    
    if (navigator.share) {
        navigator.share({
            title: productName,
            text: 'Check out this product!',
            url: productUrl
        })
        .then(() => {
            if (window.productsManager) {
                window.productsManager.showNotification('Product shared successfully!', 'success');
            }
        })
        .catch(() => {
            // User cancelled or error occurred
        });
    } else {
        // Fallback: Copy link to clipboard
        navigator.clipboard.writeText(productUrl).then(() => {
            if (window.productsManager) {
                window.productsManager.showNotification('Product link copied to clipboard!', 'success');
            }
        })
        .catch(() => {
            if (window.productsManager) {
                window.productsManager.showNotification('Unable to copy link', 'error');
            }
        });
    }
};

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Check if we're on the products page
    if (document.querySelector('.products-page')) {
        window.productsManager = new ProductsPageManager();
    }
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = ProductsPageManager;
}