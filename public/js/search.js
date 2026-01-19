/**
 * Search and Filter functionality for the Used Auto Parts Store
 */

class SearchManager {
    constructor() {
        this.searchTimeout = null;
        this.priceTimeout = null;
        this.init();
    }

    init() {
        this.bindEvents();
        this.initializeFilters();
    }

    bindEvents() {
        // Normal form submission for filters (no AJAX to avoid loading issues)
        $('#search-filters').on('submit', (e) => {
            // Let the form submit normally
            return true;
        });

        // Auto-submit on filter changes using normal form submission
        $('#search-filters select, #search-filters input[type="checkbox"]').on('change', () => {
            // Submit the form normally instead of using AJAX
            const form = $('#search-filters');
            if (form.length) {
                form.submit();
            } else {
                this.performAjaxSearch();
            }
        });

        // Sort change handler - use normal navigation
        $('#sort-select').on('change', () => {
            const sortBy = $('#sort-select').val();
            const currentUrl = new URL(window.location);
            currentUrl.searchParams.set('sort_by', sortBy);
            
            // Navigate to new URL instead of AJAX
            window.location.href = currentUrl.toString();
        });

        // Brand change handler - load models
        $('#brand-filter').on('change', () => {
            this.loadModelsForBrand();
        });

        // Search input with debounce - use normal form submission
        $('#search-query').on('input', () => {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                // Submit the form normally instead of AJAX
                const form = $('#search-filters');
                if (form.length) {
                    form.submit();
                }
            }, 500);
        });

        // Price range inputs with debounce - use normal form submission
        $('input[name="min_price"], input[name="max_price"]').on('input', () => {
            clearTimeout(this.priceTimeout);
            this.priceTimeout = setTimeout(() => {
                // Submit the form normally instead of AJAX
                const form = $('#search-filters');
                if (form.length) {
                    form.submit();
                }
            }, 1000);
        });

        // Handle pagination clicks - use normal navigation instead of AJAX
        $(document).on('click', '.pagination a', (e) => {
            // Don't prevent default - let normal navigation work
            // e.preventDefault();
            
            // If the link has an href, let it navigate normally
            const href = $(e.target).closest('a').attr('href');
            if (href && href !== '#') {
                // Normal navigation - no AJAX needed
                return true;
            }
            
            // Only use AJAX if there's a data-page attribute and no href
            e.preventDefault();
            const page = $(e.target).data('page');
            if (page) {
                const currentUrl = new URL(window.location);
                currentUrl.searchParams.set('page', page);
                // Use normal navigation instead of AJAX
                window.location.href = currentUrl.toString();
            }
        });

        // Handle wishlist and cart buttons
        $(document).on('click', '.wishlist-btn', (e) => {
            e.preventDefault();
            this.toggleWishlist($(e.currentTarget));
        });

        $(document).on('click', '.add-to-cart', (e) => {
            e.preventDefault();
            this.addToCart($(e.currentTarget));
        });
    }

    initializeFilters() {
        // Load models if brand is already selected
        const selectedBrandId = $('#brand-filter').val();
        if (selectedBrandId) {
            this.loadModelsForBrand();
        }
    }

    loadModelsForBrand() {
        const brandId = $('#brand-filter').val();
        const modelSelect = $('#model-filter');
        
        // Clear model options
        modelSelect.html('<option value="">' + window.translations.all_models + '</option>');
        
        if (brandId) {
            // Show loading state
            modelSelect.prop('disabled', true);
            
            // Load models for selected brand
            $.get(`/api/brands/${brandId}/models`)
                .done((models) => {
                    models.forEach((model) => {
                        const selected = modelSelect.data('selected') == model.id ? 'selected' : '';
                        modelSelect.append(`<option value="${model.id}" ${selected}>${model.name}</option>`);
                    });
                })
                .fail(() => {
                    console.error('Failed to load models');
                    this.showNotification('error', window.translations.search_error);
                })
                .always(() => {
                    modelSelect.prop('disabled', false);
                });
        }
    }

    performAjaxSearch() {
        const formData = $('#search-filters').serialize();
        const sortBy = $('#sort-select').val();
        const searchParams = new URLSearchParams(formData);
        
        if (sortBy) {
            searchParams.set('sort_by', sortBy);
        }

        // Use normal form submission instead of AJAX to avoid loading issues
        const newUrl = `${window.location.pathname}?${searchParams.toString()}`;
        
        // Navigate to the new URL instead of using AJAX
        window.location.href = newUrl;
    }

    updateProductsContainer(response) {
        if (response.has_results) {
            let productsHtml = '<div class="row" id="products-grid">';
            
            response.products.forEach((product) => {
                productsHtml += this.generateProductCard(product);
            });
            
            productsHtml += '</div>';
            
            // Add pagination if needed
            if (response.pagination.last_page > 1) {
                productsHtml += this.generatePagination(response.pagination);
            }
            
            $('#products-container').html(productsHtml);
            
            // Update results count
            this.updateResultsCount(response.pagination);
        } else {
            // Show no results message
            $('#products-container').html(this.generateNoResultsMessage());
            this.updateResultsCount({from: 0, to: 0, total: 0});
        }

        // Scroll to top of results
        $('html, body').animate({
            scrollTop: $('#products-container').offset().top - 100
        }, 500);
    }

    generateProductCard(product) {
        const imageUrl = product.primary_image ? product.primary_image.image_path : '/images/no-image.png';
        const productUrl = `/products/${product.sku}`;
        const brandName = product.brand ? product.brand.name : '';
        const modelName = product.model ? product.model.name : '';
        const categoryName = product.category ? product.category.name : '';
        
        return `
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card product-card h-100">
                    <div class="position-relative">
                        <img src="${imageUrl}" class="card-img-top" alt="${product.name}" style="height: 200px; object-fit: cover;">
                        <button class="btn btn-sm btn-outline-danger wishlist-btn position-absolute top-0 end-0 m-2" data-product-id="${product.id}">
                            <i class="far fa-heart"></i>
                        </button>
                        ${product.stock_quantity <= 0 ? '<div class="position-absolute top-0 start-0 m-2"><span class="badge bg-danger">' + window.translations.out_of_stock + '</span></div>' : ''}
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title">${product.name}</h6>
                        <p class="card-text text-muted small">${brandName} ${modelName}</p>
                        ${categoryName ? `<p class="card-text text-muted small">${categoryName}</p>` : ''}
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0">$${parseFloat(product.price).toFixed(2)}</span>
                                <div>
                                    <a href="${productUrl}" class="btn btn-sm btn-outline-primary me-1">${window.translations.view_details}</a>
                                    <button class="btn btn-sm btn-primary add-to-cart" data-product-id="${product.id}" ${product.stock_quantity <= 0 ? 'disabled' : ''}>
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    generatePagination(pagination) {
        let paginationHtml = '<div class="d-flex justify-content-center mt-4"><nav><ul class="pagination">';
        
        // Previous button
        if (pagination.current_page > 1) {
            paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${pagination.current_page - 1}">${window.translations.previous}</a></li>`;
        }
        
        // Page numbers (simplified)
        const startPage = Math.max(1, pagination.current_page - 2);
        const endPage = Math.min(pagination.last_page, pagination.current_page + 2);
        
        for (let i = startPage; i <= endPage; i++) {
            const activeClass = i === pagination.current_page ? 'active' : '';
            paginationHtml += `<li class="page-item ${activeClass}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
        }
        
        // Next button
        if (pagination.current_page < pagination.last_page) {
            paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${pagination.current_page + 1}">${window.translations.next}</a></li>`;
        }
        
        paginationHtml += '</ul></nav></div>';
        
        return paginationHtml;
    }

    generateNoResultsMessage() {
        return `
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-search fa-3x text-muted"></i>
                </div>
                <h5>${window.translations.no_results_found}</h5>
                <p class="text-muted">${window.translations.no_results_message}</p>
                <div class="mt-3">
                    <a href="/products/search" class="btn btn-primary">
                        ${window.translations.clear_all_filters}
                    </a>
                </div>
                <div class="mt-4">
                    <h6>${window.translations.search_suggestions}:</h6>
                    <ul class="list-unstyled">
                        <li><a href="/products/search?q=engine" class="text-decoration-none">${window.translations.search_engine_parts}</a></li>
                        <li><a href="/products/search?q=brake" class="text-decoration-none">${window.translations.search_brake_parts}</a></li>
                        <li><a href="/products/search?brand_id=1" class="text-decoration-none">${window.translations.browse_by_brand}</a></li>
                    </ul>
                </div>
            </div>
        `;
    }

    updateResultsCount(pagination) {
        const resultsText = window.translations.showing_results
            .replace(':from', pagination.from || 0)
            .replace(':to', pagination.to || 0)
            .replace(':total', pagination.total || 0);
        
        $('.text-muted small').first().text(resultsText);
    }

    showLoading() {
        // Only show loading if the overlay exists and we're actually performing a search
        const overlay = $('#loading-overlay');
        if (overlay.length) {
            overlay.removeClass('d-none');
        }
    }

    hideLoading() {
        // Always hide loading overlay
        const overlay = $('#loading-overlay');
        if (overlay.length) {
            overlay.addClass('d-none');
        }
    }

    showSearchError() {
        $('#products-container').html(`
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-triangle me-2"></i>
                ${window.translations.search_error}
            </div>
        `);
    }

    toggleWishlist(button) {
        const productId = button.data('product-id');
        const icon = button.find('i');
        
        // Toggle visual state immediately
        if (icon.hasClass('far')) {
            icon.removeClass('far').addClass('fas');
            button.removeClass('btn-outline-danger').addClass('btn-danger');
        } else {
            icon.removeClass('fas').addClass('far');
            button.removeClass('btn-danger').addClass('btn-outline-danger');
        }

        // Here you would make an AJAX call to add/remove from wishlist
        // For now, just show a notification
        this.showNotification('success', window.translations.added_to_wishlist);
    }

    addToCart(button) {
        const productId = button.data('product-id');
        
        // Disable button temporarily
        button.prop('disabled', true);
        
        // Here you would make an AJAX call to add to cart
        // For now, just show a notification and re-enable button
        setTimeout(() => {
            this.showNotification('success', window.translations.added_to_cart);
            button.prop('disabled', false);
            
            // Update cart count (you would get this from the API response)
            this.updateCartCount();
        }, 500);
    }

    updateCartCount() {
        // Make AJAX call to get current cart count
        $.get('/api/cart/count')
            .done((response) => {
                $('#cart-count').text(response.count);
            })
            .fail(() => {
                console.error('Failed to update cart count');
            });
    }

    applyFilters() {
        const form = $('.filter-form, #search-filters');
        
        // Use normal form submission instead of AJAX
        if (form.length) {
            form.submit();
        } else {
            // Fallback: navigate to current page with filters
            const formData = form.serialize();
            const newUrl = formData ? `${window.location.pathname}?${formData}` : window.location.pathname;
            window.location.href = newUrl;
        }
    }

    updateResultsCount(count) {
        $('.results-count').text(count);
    }

    showNotification(type, message) {
        // Create notification element
        const notification = $(`
            <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        
        // Add to body
        $('body').append(notification);
        
        // Auto-remove after 3 seconds
        setTimeout(() => {
            notification.alert('close');
        }, 3000);
    }
}

// Initialize search manager when document is ready
$(document).ready(() => {
    // Set up translations for JavaScript
    window.translations = window.translations || {};
    
    // Initialize search manager
    window.searchManager = new SearchManager();
    
    // Live search with suggestions
    setupLiveSearchSuggestions();
});

function setupLiveSearchSuggestions() {
    let searchTimeout;
    
    $(document).on('input', '.navbar .search-input, .hero-search input', function() {
        const input = $(this);
        const query = input.val().trim();
        
        clearTimeout(searchTimeout);
        
        if (query.length >= 2) {
            searchTimeout = setTimeout(() => {
                showSearchSuggestions(input, query);
            }, 300);
        } else {
            hideSearchSuggestions();
        }
    });
    
    // Handle suggestion clicks
    $(document).on('click', '.search-suggestion', function() {
        const suggestion = $(this);
        const query = suggestion.data('query');
        const type = suggestion.data('type');
        
        // Fill the search input
        $('.search-input').val(query);
        
        // Perform search based on type
        if (type === 'product') {
            window.location.href = `/products/search?q=${encodeURIComponent(query)}`;
        } else if (type === 'brand') {
            window.location.href = `/products/brand/${suggestion.data('slug')}`;
        } else if (type === 'category') {
            window.location.href = `/products/category/${suggestion.data('slug')}`;
        }
        
        hideSearchSuggestions();
    });
    
    // Hide suggestions when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.search-container').length) {
            hideSearchSuggestions();
        }
    });
}

async function showSearchSuggestions(input, query) {
    try {
        const response = await fetch(`/api/search/suggestions?q=${encodeURIComponent(query)}`);
        const data = await response.json();
        
        if (data.suggestions && data.suggestions.length > 0) {
            displaySearchSuggestions(input, data.suggestions);
        } else {
            hideSearchSuggestions();
        }
    } catch (error) {
        console.error('Search suggestions error:', error);
        hideSearchSuggestions();
    }
}

function displaySearchSuggestions(input, suggestions) {
    // Remove existing suggestions
    $('.search-suggestions-dropdown').remove();
    
    // Create suggestions dropdown
    const dropdown = $(`
        <div class="search-suggestions-dropdown position-absolute bg-white border rounded shadow-lg" 
             style="top: 100%; left: 0; right: 0; z-index: 1050; max-height: 300px; overflow-y: auto;">
        </div>
    `);
    
    // Add suggestions
    suggestions.forEach(suggestion => {
        const icon = getIconForType(suggestion.type);
        const item = $(`
            <div class="search-suggestion d-flex align-items-center p-2 border-bottom cursor-pointer" 
                 data-query="${suggestion.query}" data-type="${suggestion.type}" data-slug="${suggestion.slug || ''}">
                <i class="fas ${icon} me-2 text-muted"></i>
                <div class="flex-grow-1">
                    <div class="fw-medium">${suggestion.title}</div>
                    ${suggestion.subtitle ? `<small class="text-muted">${suggestion.subtitle}</small>` : ''}
                </div>
                ${suggestion.count ? `<span class="badge bg-light text-dark">${suggestion.count}</span>` : ''}
            </div>
        `);
        
        item.hover(function() {
            $(this).addClass('bg-light');
        }, function() {
            $(this).removeClass('bg-light');
        });
        
        dropdown.append(item);
    });
    
    // Position and show dropdown
    const container = input.closest('.search-container, .input-group');
    container.css('position', 'relative');
    container.append(dropdown);
    
    // Add smooth show animation
    dropdown.hide().slideDown(200);
}

function hideSearchSuggestions() {
    $('.search-suggestions-dropdown').slideUp(200, function() {
        $(this).remove();
    });
}

function getIconForType(type) {
    const icons = {
        'product': 'fa-cog',
        'brand': 'fa-car',
        'category': 'fa-tags',
        'model': 'fa-car-side'
    };
    return icons[type] || 'fa-search';
}