// AJAX-Only Real-time Updates System
// Completely replaces WebSocket functionality with AJAX polling
// NO WebSocket connections are made from this file

console.log('🔄 AJAX-only real-time system loading...');

// Additional WebSocket blocking - ensure no connections are attempted
if (typeof WebSocket !== 'undefined') {
    const OriginalWebSocket = WebSocket;
    window.WebSocket = function() {
        console.log('🚫 WebSocket connection blocked by reload.js');
        throw new Error('WebSocket connections are disabled');
    };
}

console.log('📡 WebSocket blocking confirmed in reload.js');

// Pure AJAX Real-time Updates Class
class AjaxOnlyUpdater {
    constructor() {
        this.active = false;
        this.intervalId = null;
        this.updateFrequency = 60000; // 60 seconds to reduce server load
        this.apiEndpoints = {
            cartCount: '/api/cart/count',
            notifications: '/api/notifications/unread',
            systemHealth: '/api/system/status'
        };
        
        console.log('📡 AJAX updater initialized');
    }

    // Start AJAX polling
    activate() {
        if (this.active) {
            console.log('⚠️ AJAX updater already active');
            return;
        }
        
        console.log('🚀 Activating AJAX real-time updates');
        this.active = true;
        
        // Immediate first update
        this.performUpdates();
        
        // Schedule recurring updates
        this.intervalId = setInterval(() => {
            this.performUpdates();
        }, this.updateFrequency);
    }

    // Stop AJAX polling
    deactivate() {
        if (!this.active) {
            console.log('⚠️ AJAX updater already inactive');
            return;
        }
        
        console.log('⏹️ Deactivating AJAX real-time updates');
        this.active = false;
        
        if (this.intervalId) {
            clearInterval(this.intervalId);
            this.intervalId = null;
        }
    }

    // Perform all AJAX updates
    async performUpdates() {
        if (!this.active) return;
        
        try {
            // Run all updates in parallel
            const updatePromises = [
                this.updateCartCounter(),
                this.updateNotificationCounter(),
                this.checkSystemHealth()
            ];
            
            await Promise.allSettled(updatePromises);
            
        } catch (error) {
            console.warn('⚠️ AJAX update cycle error:', error.message);
        }
    }

    // Update cart count via AJAX
    async updateCartCounter() {
        try {
            const response = await fetch(this.apiEndpoints.cartCount, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Cache-Control': 'no-cache'
                }
            });

            if (response.ok) {
                const result = await response.json();
                this.refreshCartBadge(result.count || 0);
            } else if (response.status === 404) {
                console.debug('Cart count API not implemented yet');
                return; // Silent fail for missing endpoint
            } else {
                console.warn('⚠️ Cart count API returned:', response.status);
            }
        } catch (error) {
            // Silent failure for cart updates
            console.debug('Cart update failed:', error.message);
        }
    }

    // Update notification count via AJAX
    async updateNotificationCounter() {
        try {
            const response = await fetch(this.apiEndpoints.notifications, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Cache-Control': 'no-cache'
                }
            });

            if (response.ok) {
                const result = await response.json();
                this.refreshNotificationBadge(result.count || 0);
            } else if (response.status === 404) {
                console.debug('Notifications API not implemented yet');
                return; // Silent fail for missing endpoint
            } else {
                console.warn('⚠️ Notifications API returned:', response.status);
            }
        } catch (error) {
            // Silent failure for notification updates
            console.debug('Notification update failed:', error.message);
        }
    }

    // Check system health via AJAX
    async checkSystemHealth() {
        try {
            const response = await fetch(this.apiEndpoints.systemHealth, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Cache-Control': 'no-cache'
                }
            });

            if (response.ok) {
                console.debug('System health check passed');
            } else if (response.status === 404) {
                console.debug('System health API not implemented yet');
                return; // Silent fail for missing endpoint
            } else {
                console.warn('⚠️ System health check failed:', response.status);
            }
        } catch (error) {
            // Silent failure for health checks
            console.debug('Health check failed:', error.message);
        }
    }

    // Update cart badge in UI
    refreshCartBadge(count) {
        const badge = document.getElementById('cart-count');
        if (badge) {
            badge.textContent = count.toString();
            badge.classList.toggle('d-none', count === 0);
        }
    }

    // Update notification badge in UI
    refreshNotificationBadge(count) {
        const badge = document.getElementById('notification-count');
        if (badge) {
            badge.textContent = count.toString();
            badge.classList.toggle('d-none', count === 0);
        }
    }

    // Change update frequency
    setFrequency(seconds) {
        this.updateFrequency = seconds * 1000;
        
        if (this.active) {
            this.deactivate();
            this.activate();
        }
        
        console.log(`🔄 Update frequency set to ${seconds} seconds`);
    }

    // Get current status
    getStatus() {
        return {
            active: this.active,
            frequency: this.updateFrequency / 1000,
            endpoints: this.apiEndpoints
        };
    }
}

// Create global instance
window.ajaxUpdater = new AjaxOnlyUpdater();

// Auto-start system when page loads
function initializeAjaxSystem() {
    console.log('🎯 AJAX-only real-time system initialized but disabled');
    console.log('💡 To enable AJAX updates, call window.startAjaxUpdates()');
    
    // Disabled automatic start to prevent 404 errors
    // The API endpoints need to be implemented first
    // setTimeout(() => {
    //     if (!window.location.pathname.includes('/test')) {
    //         window.ajaxUpdater.activate();
    //     }
    // }, 2000);
}

// Initialize based on document state
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeAjaxSystem);
} else {
    initializeAjaxSystem();
}

// Global control functions for developers
window.startAjaxUpdates = () => window.ajaxUpdater.activate();
window.stopAjaxUpdates = () => window.ajaxUpdater.deactivate();
window.setAjaxFrequency = (seconds) => window.ajaxUpdater.setFrequency(seconds);
window.getAjaxStatus = () => window.ajaxUpdater.getStatus();

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
    window.ajaxUpdater.deactivate();
});

// Final confirmation
console.log('✅ AJAX-only real-time system ready - NO WebSocket connections will be made');