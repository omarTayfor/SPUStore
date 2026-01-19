/**
 * Form Validation and Enhancement JavaScript
 * Used Auto Parts Store
 */

class FormValidator {
    constructor() {
        this.init();
        this.setupValidationRules();
    }

    init() {
        this.bindEvents();
        this.setupRealTimeValidation();
        this.setupPasswordStrength();
        this.setupFormEnhancements();
    }

    setupValidationRules() {
        this.rules = {
            required: {
                test: (value) => value.trim().length > 0,
                message: window.translations.field_required || 'This field is required'
            },
            email: {
                test: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
                message: window.translations.invalid_email || 'Please enter a valid email address'
            },
            phone: {
                test: (value) => /^[\+]?[0-9\s\-\(\)]{10,}$/.test(value),
                message: window.translations.invalid_phone || 'Please enter a valid phone number'
            },
            password: {
                test: (value) => value.length >= 8,
                message: window.translations.password_min_length || 'Password must be at least 8 characters'
            },
            password_confirmation: {
                test: (value, element) => {
                    const password = $(element).closest('form').find('input[name="password"]').val();
                    return value === password;
                },
                message: window.translations.passwords_not_match || 'Passwords do not match'
            },
            min_length: {
                test: (value, element) => {
                    const minLength = parseInt($(element).data('min-length')) || 0;
                    return value.length >= minLength;
                },
                message: (element) => {
                    const minLength = parseInt($(element).data('min-length')) || 0;
                    return `Minimum ${minLength} characters required`;
                }
            },
            max_length: {
                test: (value, element) => {
                    const maxLength = parseInt($(element).data('max-length')) || Infinity;
                    return value.length <= maxLength;
                },
                message: (element) => {
                    const maxLength = parseInt($(element).data('max-length')) || 0;
                    return `Maximum ${maxLength} characters allowed`;
                }
            },
            numeric: {
                test: (value) => /^\d+$/.test(value),
                message: 'Please enter numbers only'
            },
            decimal: {
                test: (value) => /^\d+(\.\d{1,2})?$/.test(value),
                message: 'Please enter a valid decimal number'
            },
            url: {
                test: (value) => /^https?:\/\/.+/.test(value),
                message: 'Please enter a valid URL'
            }
        };
    }

    bindEvents() {
        // Real-time validation on blur
        $(document).on('blur', '.validate-input', (e) => {
            this.validateField($(e.currentTarget));
        });

        // Real-time validation on input for certain fields
        $(document).on('input', '.validate-realtime', (e) => {
            clearTimeout(this.validationTimeout);
            this.validationTimeout = setTimeout(() => {
                this.validateField($(e.currentTarget));
            }, 500);
        });

        // Form submission validation
        $(document).on('submit', '.validate-form', (e) => {
            if (!this.validateForm($(e.currentTarget))) {
                e.preventDefault();
                this.focusFirstError($(e.currentTarget));
            }
        });

        // Password visibility toggle
        $(document).on('click', '.password-toggle', (e) => {
            e.preventDefault();
            this.togglePasswordVisibility($(e.currentTarget));
        });

        // Character counter
        $(document).on('input', '.char-counter', (e) => {
            this.updateCharacterCounter($(e.currentTarget));
        });

        // File upload validation
        $(document).on('change', '.validate-file', (e) => {
            this.validateFileInput($(e.currentTarget));
        });
    }

    setupRealTimeValidation() {
        // Add validation classes to inputs based on data attributes
        $('input, textarea, select').each((index, element) => {
            const $element = $(element);
            
            if ($element.prop('required')) {
                $element.addClass('validate-input');
            }
            
            if ($element.data('validate')) {
                $element.addClass('validate-input');
            }
            
            if ($element.attr('type') === 'email') {
                $element.addClass('validate-input');
            }
            
            if ($element.attr('type') === 'password') {
                $element.addClass('validate-input');
                this.addPasswordToggle($element);
            }
            
            if ($element.data('char-limit')) {
                $element.addClass('char-counter');
                this.addCharacterCounter($element);
            }
        });
    }

    setupPasswordStrength() {
        $(document).on('input', 'input[type="password"].password-strength', (e) => {
            this.updatePasswordStrength($(e.currentTarget));
        });
    }

    setupFormEnhancements() {
        // Auto-format phone numbers
        $(document).on('input', 'input[type="tel"], .phone-input', (e) => {
            this.formatPhoneNumber($(e.currentTarget));
        });

        // Auto-format prices
        $(document).on('input', '.price-input', (e) => {
            this.formatPriceInput($(e.currentTarget));
        });

        // Confirm before form reset
        $(document).on('click', 'button[type="reset"]', (e) => {
            if (!confirm('Are you sure you want to reset the form?')) {
                e.preventDefault();
            }
        });

        // Auto-save form data
        $(document).on('input change', '.auto-save input, .auto-save textarea, .auto-save select', (e) => {
            this.autoSaveFormData($(e.currentTarget));
        });
    }

    validateField(element) {
        const value = element.val().trim();
        const validationRules = this.getValidationRules(element);
        let isValid = true;
        let errorMessage = '';

        // Clear previous validation state
        this.clearFieldValidation(element);

        // Skip validation if field is empty and not required
        if (!value && !element.prop('required') && !element.data('validate-empty')) {
            return true;
        }

        // Run validation rules
        for (const rule of validationRules) {
            if (!this.rules[rule].test(value, element)) {
                isValid = false;
                errorMessage = typeof this.rules[rule].message === 'function' 
                    ? this.rules[rule].message(element) 
                    : this.rules[rule].message;
                break;
            }
        }

        // Apply validation state
        if (isValid) {
            this.setFieldValid(element);
        } else {
            this.setFieldInvalid(element, errorMessage);
        }

        return isValid;
    }

    validateForm(form) {
        let isValid = true;
        const fields = form.find('.validate-input');

        fields.each((index, element) => {
            if (!this.validateField($(element))) {
                isValid = false;
            }
        });

        // Custom form validation
        const customValidation = form.data('custom-validation');
        if (customValidation && window[customValidation]) {
            if (!window[customValidation](form)) {
                isValid = false;
            }
        }

        return isValid;
    }

    getValidationRules(element) {
        const rules = [];
        
        if (element.prop('required')) {
            rules.push('required');
        }
        
        const type = element.attr('type');
        if (type === 'email') {
            rules.push('email');
        } else if (type === 'tel') {
            rules.push('phone');
        } else if (type === 'password') {
            rules.push('password');
        } else if (type === 'url') {
            rules.push('url');
        }
        
        if (element.attr('name') === 'password_confirmation') {
            rules.push('password_confirmation');
        }
        
        if (element.data('min-length')) {
            rules.push('min_length');
        }
        
        if (element.data('max-length')) {
            rules.push('max_length');
        }
        
        if (element.hasClass('numeric')) {
            rules.push('numeric');
        }
        
        if (element.hasClass('decimal')) {
            rules.push('decimal');
        }
        
        // Custom validation rules from data attribute
        const customRules = element.data('validate');
        if (customRules) {
            rules.push(...customRules.split(','));
        }
        
        return rules;
    }

    clearFieldValidation(element) {
        element.removeClass('is-valid is-invalid');
        element.siblings('.invalid-feedback, .valid-feedback').remove();
        element.closest('.form-group').removeClass('has-error has-success');
    }

    setFieldValid(element) {
        element.addClass('is-valid').removeClass('is-invalid');
        element.closest('.form-group').addClass('has-success').removeClass('has-error');
        
        // Add success feedback if needed
        if (element.data('show-success')) {
            element.after('<div class="valid-feedback">Looks good!</div>');
        }
    }

    setFieldInvalid(element, message) {
        element.addClass('is-invalid').removeClass('is-valid');
        element.closest('.form-group').addClass('has-error').removeClass('has-success');
        element.after(`<div class="invalid-feedback">${message}</div>`);
    }

    focusFirstError(form) {
        const firstError = form.find('.is-invalid').first();
        if (firstError.length) {
            firstError.focus();
            
            // Scroll to error if needed
            $('html, body').animate({
                scrollTop: firstError.offset().top - 100
            }, 300);
        }
    }

    addPasswordToggle(element) {
        if (element.siblings('.password-toggle').length) return;
        
        const toggle = $(`
            <button type="button" class="btn btn-outline-secondary password-toggle" 
                    style="position: absolute; right: 5px; top: 50%; transform: translateY(-50%); z-index: 10; border: none; background: none;">
                <i class="fas fa-eye"></i>
            </button>
        `);
        
        element.parent().css('position', 'relative');
        element.after(toggle);
        element.css('padding-right', '40px');
    }

    togglePasswordVisibility(button) {
        const input = button.siblings('input[type="password"], input[type="text"]');
        const icon = button.find('i');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    }

    addCharacterCounter(element) {
        if (element.siblings('.char-counter-display').length) return;
        
        const maxLength = element.data('char-limit');
        const counter = $(`
            <small class="char-counter-display text-muted">
                <span class="current">0</span>/<span class="max">${maxLength}</span>
            </small>
        `);
        
        element.after(counter);
        this.updateCharacterCounter(element);
    }

    updateCharacterCounter(element) {
        const current = element.val().length;
        const max = element.data('char-limit');
        const counter = element.siblings('.char-counter-display');
        
        counter.find('.current').text(current);
        
        if (current > max * 0.9) {
            counter.addClass('text-warning').removeClass('text-muted text-danger');
        } else if (current > max) {
            counter.addClass('text-danger').removeClass('text-muted text-warning');
        } else {
            counter.addClass('text-muted').removeClass('text-warning text-danger');
        }
    }

    updatePasswordStrength(element) {
        const password = element.val();
        let strengthMeter = element.siblings('.password-strength-meter');
        
        if (!strengthMeter.length) {
            strengthMeter = $('<div class="password-strength-meter mt-2"></div>');
            element.after(strengthMeter);
        }
        
        const strength = this.calculatePasswordStrength(password);
        
        strengthMeter.html(`
            <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-${strength.color}" 
                     style="width: ${strength.percentage}%; transition: width 0.3s ease;"></div>
            </div>
            <small class="text-${strength.color} mt-1 d-block">${strength.text}</small>
        `);
    }

    calculatePasswordStrength(password) {
        let score = 0;
        let feedback = [];
        
        if (password.length >= 8) {
            score += 20;
        } else {
            feedback.push('At least 8 characters');
        }
        
        if (password.match(/[a-z]/)) {
            score += 20;
        } else {
            feedback.push('Lowercase letter');
        }
        
        if (password.match(/[A-Z]/)) {
            score += 20;
        } else {
            feedback.push('Uppercase letter');
        }
        
        if (password.match(/[0-9]/)) {
            score += 20;
        } else {
            feedback.push('Number');
        }
        
        if (password.match(/[^a-zA-Z0-9]/)) {
            score += 20;
        } else {
            feedback.push('Special character');
        }
        
        let result = { percentage: score };
        
        if (score < 40) {
            result.color = 'danger';
            result.text = 'Weak - Add: ' + feedback.slice(0, 2).join(', ');
        } else if (score < 80) {
            result.color = 'warning';
            result.text = 'Fair - Add: ' + feedback.slice(0, 1).join(', ');
        } else {
            result.color = 'success';
            result.text = 'Strong password';
        }
        
        return result;
    }

    formatPhoneNumber(element) {
        let value = element.val().replace(/\D/g, '');
        
        if (value.length >= 10) {
            value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
        } else if (value.length >= 6) {
            value = value.replace(/(\d{3})(\d{3})/, '($1) $2-');
        } else if (value.length >= 3) {
            value = value.replace(/(\d{3})/, '($1) ');
        }
        
        element.val(value);
    }

    formatPriceInput(element) {
        let value = element.val().replace(/[^\d.]/g, '');
        
        // Ensure only one decimal point
        const parts = value.split('.');
        if (parts.length > 2) {
            value = parts[0] + '.' + parts.slice(1).join('');
        }
        
        // Limit decimal places to 2
        if (parts[1] && parts[1].length > 2) {
            value = parts[0] + '.' + parts[1].substring(0, 2);
        }
        
        element.val(value);
    }

    validateFileInput(element) {
        const files = element[0].files;
        const maxSize = element.data('max-size') || 5 * 1024 * 1024; // 5MB default
        const allowedTypes = element.data('allowed-types') || '';
        let isValid = true;
        let errorMessage = '';
        
        this.clearFieldValidation(element);
        
        if (files.length === 0 && element.prop('required')) {
            isValid = false;
            errorMessage = 'Please select a file';
        } else if (files.length > 0) {
            const file = files[0];
            
            // Check file size
            if (file.size > maxSize) {
                isValid = false;
                errorMessage = `File size must be less than ${this.formatFileSize(maxSize)}`;
            }
            
            // Check file type
            if (allowedTypes && !allowedTypes.split(',').some(type => file.type.includes(type.trim()))) {
                isValid = false;
                errorMessage = `Allowed file types: ${allowedTypes}`;
            }
        }
        
        if (isValid) {
            this.setFieldValid(element);
            this.showFilePreview(element, files[0]);
        } else {
            this.setFieldInvalid(element, errorMessage);
        }
        
        return isValid;
    }

    showFilePreview(element, file) {
        if (!file) return;
        
        const preview = element.siblings('.file-preview');
        if (preview.length) {
            preview.remove();
        }
        
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = $(`
                    <div class="file-preview mt-2">
                        <img src="${e.target.result}" alt="Preview" 
                             style="max-width: 200px; max-height: 200px; border-radius: 4px;">
                        <div class="mt-1">
                            <small class="text-muted">${file.name} (${this.formatFileSize(file.size)})</small>
                        </div>
                    </div>
                `);
                element.after(img);
            };
            reader.readAsDataURL(file);
        } else {
            const fileInfo = $(`
                <div class="file-preview mt-2">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file me-2"></i>
                        <div>
                            <div>${file.name}</div>
                            <small class="text-muted">${this.formatFileSize(file.size)}</small>
                        </div>
                    </div>
                </div>
            `);
            element.after(fileInfo);
        }
    }

    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    autoSaveFormData(element) {
        const form = element.closest('form');
        const formId = form.attr('id') || 'auto-save-form';
        const formData = {};
        
        form.find('input, textarea, select').each(function() {
            const field = $(this);
            const name = field.attr('name');
            if (name && !field.attr('type') === 'password') {
                formData[name] = field.val();
            }
        });
        
        localStorage.setItem(`form_data_${formId}`, JSON.stringify(formData));
    }

    restoreFormData(form) {
        const formId = form.attr('id') || 'auto-save-form';
        const savedData = localStorage.getItem(`form_data_${formId}`);
        
        if (savedData) {
            try {
                const formData = JSON.parse(savedData);
                Object.keys(formData).forEach(name => {
                    const field = form.find(`[name="${name}"]`);
                    if (field.length && field.attr('type') !== 'password') {
                        field.val(formData[name]);
                    }
                });
            } catch (e) {
                console.error('Error restoring form data:', e);
            }
        }
    }

    clearSavedFormData(form) {
        const formId = form.attr('id') || 'auto-save-form';
        localStorage.removeItem(`form_data_${formId}`);
    }
}

// Initialize form validator when document is ready
$(document).ready(() => {
    window.formValidator = new FormValidator();
    
    // Restore auto-saved form data
    $('.auto-save').each(function() {
        window.formValidator.restoreFormData($(this));
    });
    
    // Clear saved data on successful form submission
    $('.auto-save').on('submit', function() {
        const form = $(this);
        setTimeout(() => {
            if (!form.find('.is-invalid').length) {
                window.formValidator.clearSavedFormData(form);
            }
        }, 1000);
    });
});

// Export for use in other scripts
window.FormValidator = FormValidator;