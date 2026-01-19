/**
 * Modern Footer JavaScript Functionality
 * Handles all interactive features of the modern footer
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all footer functionality
    initBackToTopButton();
    initNewsletterForm();
    initTooltips();
    initAnimations();
});

/**
 * Back to Top Button Functionality
 */
function initBackToTopButton() {
    const backToTopBtn = document.getElementById('backToTop');
    
    if (!backToTopBtn) return;
    
    // Show/hide button based on scroll position
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopBtn.classList.add('show');
        } else {
            backToTopBtn.classList.remove('show');
        }
    });
    
    // Smooth scroll to top
    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

/**
 * Newsletter Form Functionality
 */
function initNewsletterForm() {
    const newsletterForm = document.getElementById('newsletterForm');
    
    if (!newsletterForm) return;
    
    newsletterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const emailInput = this.querySelector('input[type="email"]');
        const email = emailInput.value.trim();
        
        if (!email) {
            showToast('warning', 'يرجى إدخال البريد الإلكتروني');
            return;
        }
        
        if (!isValidEmail(email)) {
            showToast('error', 'يرجى إدخال بريد إلكتروني صحيح');
            return;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        submitBtn.disabled = true;
        
        // Simulate API call (replace with actual implementation)
        setTimeout(() => {
            // Reset button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            // Show success message
            showToast('success', 'تم الاشتراك في النشرة الإخبارية بنجاح!');
            this.reset();
        }, 1500);
    });
}

/**
 * Initialize Bootstrap Tooltips
 */
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

/**
 * Initialize Footer Animations
 */
function initAnimations() {
    // Intersection Observer for fade-in animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);
    
    // Observe footer sections
    const footerSections = document.querySelectorAll('.footer-section');
    footerSections.forEach(section => {
        observer.observe(section);
    });
}

/**
 * Support Chat Function
 */
function openSupportChat() {
    // Check if chat widget is available
    if (typeof window.LiveChatWidget !== 'undefined') {
        window.LiveChatWidget.call('maximize');
    } else if (typeof window.Intercom !== 'undefined') {
        window.Intercom('show');
    } else {
        // Fallback: show contact form or redirect
        showToast('info', 'سيتم فتح نافذة الدعم المباشر قريباً');
        
        // You can redirect to contact page or show a modal
        setTimeout(() => {
            window.location.href = '/contact';
        }, 2000);
    }
}

/**
 * Email Validation Helper
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Toast Notification System
 */
function showToast(type, message) {
    // Remove existing toasts
    const existingToasts = document.querySelectorAll('.toast-notification');
    existingToasts.forEach(toast => toast.remove());
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast-notification alert alert-${type} alert-dismissible fade show`;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        max-width: 400px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        border: none;
        border-radius: 8px;
    `;
    
    // Set background color based on type
    const colors = {
        success: '#d4edda',
        error: '#f8d7da',
        warning: '#fff3cd',
        info: '#d1ecf1'
    };
    
    toast.style.backgroundColor = colors[type] || colors.info;
    
    toast.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${getToastIcon(type)} me-2"></i>
            <span>${message}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (toast.parentNode) {
            toast.classList.remove('show');
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 300);
        }
    }, 5000);
}

/**
 * Get appropriate icon for toast type
 */
function getToastIcon(type) {
    const icons = {
        success: 'check-circle',
        error: 'exclamation-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    };
    
    return icons[type] || 'info-circle';
}

/**
 * Smooth scroll for anchor links
 */
function smoothScrollTo(target) {
    const element = document.querySelector(target);
    if (element) {
        element.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

/**
 * Language switcher functionality
 */
function switchLanguage(locale) {
    // Show loading state
    showToast('info', 'جاري تغيير اللغة...');
    
    // Submit form to change language
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/locale';
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken.getAttribute('content');
        form.appendChild(csrfInput);
    }
    
    const localeInput = document.createElement('input');
    localeInput.type = 'hidden';
    localeInput.name = 'locale';
    localeInput.value = locale;
    form.appendChild(localeInput);
    
    document.body.appendChild(form);
    form.submit();
}

/**
 * Social media share functionality
 */
function shareOnSocial(platform, url, title) {
    const encodedUrl = encodeURIComponent(url || window.location.href);
    const encodedTitle = encodeURIComponent(title || document.title);
    
    const shareUrls = {
        facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`,
        twitter: `https://twitter.com/intent/tweet?url=${encodedUrl}&text=${encodedTitle}`,
        linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${encodedUrl}`,
        whatsapp: `https://wa.me/?text=${encodedTitle}%20${encodedUrl}`
    };
    
    if (shareUrls[platform]) {
        window.open(shareUrls[platform], '_blank', 'width=600,height=400');
    }
}

/**
 * Print page functionality
 */
function printPage() {
    window.print();
}

/**
 * Export page functionality
 */
function exportPage(format) {
    // This would typically generate a PDF or other format
    showToast('info', `جاري تصدير الصفحة بصيغة ${format}...`);
    
    // Simulate export process
    setTimeout(() => {
        showToast('success', 'تم تصدير الصفحة بنجاح!');
    }, 2000);
}

// Export functions for global use
window.openSupportChat = openSupportChat;
window.showToast = showToast;
window.smoothScrollTo = smoothScrollTo;
window.switchLanguage = switchLanguage;
window.shareOnSocial = shareOnSocial;
window.printPage = printPage;
window.exportPage = exportPage;

