/**
 * Navbar JavaScript functionality
 * Handles dynamic cart updates, model loading, and search functionality
 */

class NavbarManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.loadCartCount();
        this.setupModelDropdown();
    }

    setupEventListeners() {
        // Brand selection change
        document.addEventListener('change', (e) => {
            if (e.target.id === 'brand-select') {
                this.loadModelsForBrand(e.target.value);
            }
        });

        // Search form enhancements
        const searchForm = document.querySelector('.search-form');
        if (searchForm) {
            this.setupSearchEnhancements(searchForm);
        }

        // Cart update events
        document.addEventListener('cart-updated', (e) => {
            this.updateCartCount(e.detail.count);
        });
    }

    /**
     * Load models for selected brand via AJAX
     */
    async loadModelsForBrand(brandId) {
        const modelSelect = document.getElementById('model-select');
        if (!modelSelect || !brandId) {
            if (modelSelect) {
                modelSelect.innerHTML = '<option value="">Select Model</option>';
            }
            return;
        }

        try {
            // Show loading state
            modelSelect.innerHTML = '<option value="">Loading...</option>';
            modelSelect.disabled = true;

            // Make AJAX request to get models for the selected brand
            const response = await fetch(`/api/brands/${brandId}/models`);
            if (response.ok) {
                const models = await response.json();
                
                // Populate models dropdown
                let options = '<option value="">Select Model</option>';
                models.forEach(model => {
                    options += `<option value="${model.id}">${model.name}</option>`;
                });
                
                modelSelect.innerHTML = options;
            } else {
                throw new Error('Failed to load models');
            }
        } catch (error) {
            console.error('Error loading models:', error);
            modelSelect.innerHTML = '<option value="">Error loading models</option>';
        } finally {
            modelSelect.disabled = false;
        }
    }

    /**
     * Setup search form enhancements
     */
    setupSearchEnhancements(form) {
        const searchInput = form.querySelector('input[name="q"]');
        if (!searchInput) return;

        let searchTimeout;

        // Add search suggestions (placeholder for future implementation)
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();

            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    this.showSearchSuggestions(query, searchInput);
                }, 300);
            } else {
                this.hideSearchSuggestions();
            }
        });

        // Hide suggestions when clicking outside
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target)) {
                this.hideSearchSuggestions();
            }
        });
    }

    /**
     * Show search suggestions (placeholder)
     */
    async showSearchSuggestions(query, inputElement) {
        // This will be implemented when search API is ready
        console.log('Search suggestions for:', query);
        
        // Create suggestions dropdown if it doesn't exist
        let suggestionsDiv = document.getElementById('search-suggestions');
        if (!suggestionsDiv) {
            suggestionsDiv = document.createElement('div');
            suggestionsDiv.id = 'search-suggestions';
            suggestionsDiv.className = 'position-absolute bg-white border rounded shadow-sm w-100';
            suggestionsDiv.style.top = '100%';
            suggestionsDiv.style.zIndex = '1000';
            suggestionsDiv.style.display = 'none';
            
            const searchContainer = inputElement.closest('.input-group');
            searchContainer.style.position = 'relative';
            searchContainer.appendChild(suggestionsDiv);
        }

        // For now, just hide it since we don't have the API yet
        suggestionsDiv.style.display = 'none';
    }

    /**
     * Hide search suggestions
     */
    hideSearchSuggestions() {
        const suggestionsDiv = document.getElementById('search-suggestions');
        if (suggestionsDiv) {
            suggestionsDiv.style.display = 'none';
        }
    }

    /**
     * Load current cart count
     */
    async loadCartCount() {
        try {
            // For now, get from the rendered value
            const cartCountElement = document.getElementById('cart-count');
            if (cartCountElement) {
                const currentCount = parseInt(cartCountElement.textContent) || 0;
                this.updateCartCount(currentCount);
            }

            // In the future, this will make an AJAX call to get real-time count
            // const response = await fetch('/api/cart/count');
            // const data = await response.json();
            // this.updateCartCount(data.count);
        } catch (error) {
            console.error('Error loading cart count:', error);
        }
    }

    /**
     * Update cart count in the navbar
     */
    updateCartCount(count) {
        const cartCountElement = document.getElementById('cart-count');
        if (!cartCountElement) return;

        cartCountElement.textContent = count;
        
        if (count > 0) {
            cartCountElement.style.display = 'flex';
            cartCountElement.classList.add('animate-pulse');
            
            // Remove animation after a short delay
            setTimeout(() => {
                cartCountElement.classList.remove('animate-pulse');
            }, 1000);
        } else {
            cartCountElement.style.display = 'none';
        }

        // Update cart icon with visual feedback
        const cartLink = cartCountElement.closest('.cart-link');
        if (cartLink) {
            cartLink.classList.add('cart-updated');
            setTimeout(() => {
                cartLink.classList.remove('cart-updated');
            }, 500);
        }
    }

    /**
     * Setup model dropdown for advanced search
     */
    setupModelDropdown() {
        // This handles the dynamic loading of models in search forms
        const brandSelects = document.querySelectorAll('[data-load-models]');
        
        brandSelects.forEach(select => {
            select.addEventListener('change', (e) => {
                const targetSelect = document.querySelector(e.target.dataset.loadModels);
                if (targetSelect) {
                    this.loadModelsForSelect(e.target.value, targetSelect);
                }
            });
        });
    }

    /**
     * Load models for a specific select element
     */
    async loadModelsForSelect(brandId, targetSelect) {
        if (!brandId) {
            targetSelect.innerHTML = '<option value="">Select Model</option>';
            return;
        }

        try {
            targetSelect.innerHTML = '<option value="">Loading...</option>';
            targetSelect.disabled = true;

            // Make AJAX request to get models for the selected brand
            const response = await fetch(`/api/brands/${brandId}/models`);
            if (response.ok) {
                const models = await response.json();
                
                // Populate models dropdown
                let options = '<option value="">Select Model</option>';
                models.forEach(model => {
                    options += `<option value="${model.id}">${model.name}</option>`;
                });
                
                targetSelect.innerHTML = options;
            } else {
                throw new Error('Failed to load models');
            }
        } catch (error) {
            console.error('Error loading models:', error);
            targetSelect.innerHTML = '<option value="">Error loading models</option>';
        } finally {
            targetSelect.disabled = false;
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.navbarManager = new NavbarManager();
});

// Global functions for external use
window.updateCartCount = function(count) {
    if (window.navbarManager) {
        window.navbarManager.updateCartCount(count);
    }
};

window.handleLanguageSwitch = function(event) {
    event.preventDefault();
    
    // Show loading overlay
    const loadingOverlay = document.getElementById('language-loading');
    if (loadingOverlay) {
        loadingOverlay.classList.remove('d-none');
        loadingOverlay.classList.add('d-flex');
    }
    
    // Navigate to language switch route
    setTimeout(() => {
        window.location.href = event.target.closest('a').href;
    }, 300);
};

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    .animate-pulse {
        animation: pulse 1s ease-in-out;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }
    
    .cart-updated {
        animation: cartUpdate 0.5s ease-in-out;
    }
    
    @keyframes cartUpdate {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    #search-suggestions {
        max-height: 300px;
        overflow-y: auto;
    }
    
    .suggestion-item {
        padding: 0.5rem 1rem;
        cursor: pointer;
        border-bottom: 1px solid #eee;
    }
    
    .suggestion-item:hover {
        background-color: #f8f9fa;
    }
    
    .suggestion-item:last-child {
        border-bottom: none;
    }
`;
document.head.appendChild(style);