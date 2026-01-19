// Fix for infinite loading issue when returning to homepage
// This script will force hide all loading overlays and ensure proper navigation

(function() {
    'use strict';
    
    console.log('🔧 Loading issue fix script started');
    
    // Function to force hide all loading overlays
    function forceHideAllLoadingOverlays() {
        console.log('🔧 Force hiding all loading overlays');
        
        // Hide language loading overlay
        const languageLoading = document.getElementById('language-loading');
        if (languageLoading) {
            languageLoading.classList.add('d-none');
            languageLoading.classList.remove('d-flex');
            languageLoading.style.display = 'none';
            console.log('✅ Language loading overlay hidden');
        }
        
        // Hide main loading overlay
        const loadingOverlay = document.getElementById('loading-overlay');
        if (loadingOverlay) {
            loadingOverlay.classList.add('d-none');
            loadingOverlay.classList.remove('d-flex');
            loadingOverlay.style.display = 'none';
            console.log('✅ Main loading overlay hidden');
        }
        
        // Hide any other loading indicators
        const loadingIndicators = document.querySelectorAll('[id*="loading"], [class*="loading"], .spinner-border');
        loadingIndicators.forEach(indicator => {
            if (indicator.closest('.btn') || indicator.closest('.notification-toast')) {
                // Don't hide loading indicators in buttons or notifications
                return;
            }
            indicator.style.display = 'none';
            indicator.classList.add('d-none');
        });
        
        // Remove any loading text
        const loadingTexts = document.querySelectorAll('*');
        loadingTexts.forEach(element => {
            if (element.textContent && (
                element.textContent.includes('جاري التحميل') ||
                element.textContent.includes('يرجى الانتظار') ||
                element.textContent.includes('Loading') ||
                element.textContent.includes('Please wait')
            )) {
                const parent = element.parentElement;
                if (parent && (parent.id === 'language-loading' || parent.id === 'loading-overlay')) {
                    parent.style.display = 'none';
                    parent.classList.add('d-none');
                }
            }
        });
        
        console.log('✅ All loading overlays force hidden');
    }
    
    // Function to fix navigation issues
    function fixNavigation() {
        console.log('🔧 Fixing navigation issues');
        
        // Ensure home link works properly
        const homeLinks = document.querySelectorAll('a[href*="home"], a[href="/"], .navbar-brand');
        homeLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                console.log('🏠 Home link clicked');
                
                // Don't show loading overlay for home navigation
                const loadingOverlay = document.getElementById('loading-overlay');
                if (loadingOverlay) {
                    loadingOverlay.style.display = 'none';
                    loadingOverlay.classList.add('d-none');
                }
                
                // If it's the same page, just scroll to top
                if (window.location.pathname === '/' || window.location.pathname === '/home') {
                    e.preventDefault();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    return false;
                }
            });
        });
        
        console.log('✅ Navigation fixed');
    }
    
    // Function to prevent loading overlay from showing on navigation
    function preventLoadingOnNavigation() {
        console.log('🔧 Preventing loading overlay on navigation');
        
        // Override the showLoadingOverlay function if it exists
        if (window.autoPartsApp && window.autoPartsApp.showLoadingOverlay) {
            const originalShowLoading = window.autoPartsApp.showLoadingOverlay;
            window.autoPartsApp.showLoadingOverlay = function() {
                console.log('🚫 Loading overlay blocked');
                // Don't show loading overlay
                return;
            };
        }
        
        // Block any attempts to show loading overlays
        const originalCreateElement = document.createElement;
        document.createElement = function(tagName) {
            const element = originalCreateElement.call(this, tagName);
            
            // If someone tries to create a loading overlay, block it
            if (element.tagName === 'DIV') {
                const originalSetAttribute = element.setAttribute;
                element.setAttribute = function(name, value) {
                    if (name === 'id' && (value === 'loading-overlay' || value === 'language-loading')) {
                        console.log('🚫 Blocked creation of loading overlay:', value);
                        return;
                    }
                    return originalSetAttribute.call(this, name, value);
                };
            }
            
            return element;
        };
        
        console.log('✅ Loading overlay prevention active');
    }
    
    // Function to run all fixes
    function runAllFixes() {
        forceHideAllLoadingOverlays();
        fixNavigation();
        preventLoadingOnNavigation();
        
        // Set up periodic check to ensure loading overlays stay hidden
        setInterval(forceHideAllLoadingOverlays, 1000);
        
        console.log('✅ All loading issue fixes applied');
    }
    
    // Run fixes immediately
    runAllFixes();
    
    // Run fixes when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runAllFixes);
    }
    
    // Run fixes when page is fully loaded
    window.addEventListener('load', runAllFixes);
    
    // Run fixes when page becomes visible (in case user switches tabs)
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            forceHideAllLoadingOverlays();
        }
    });
    
    // Global function to manually fix loading issues
    window.fixLoadingIssue = function() {
        console.log('🔧 Manual loading issue fix triggered');
        runAllFixes();
    };
    
    console.log('✅ Loading issue fix script completed');
})();