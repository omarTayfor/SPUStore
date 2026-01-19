<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration options for security features
    | of the application.
    |
    */

    'rate_limiting' => [
        /*
        |--------------------------------------------------------------------------
        | Rate Limiting Settings
        |--------------------------------------------------------------------------
        |
        | Configure rate limiting for different endpoints and actions.
        |
        */
        'login' => [
            'max_attempts' => env('RATE_LIMIT_LOGIN_ATTEMPTS', 5),
            'decay_minutes' => env('RATE_LIMIT_LOGIN_DECAY', 15),
        ],
        
        'api' => [
            'max_attempts' => env('RATE_LIMIT_API_ATTEMPTS', 60),
            'decay_minutes' => env('RATE_LIMIT_API_DECAY', 1),
        ],
        
        'admin' => [
            'max_attempts' => env('RATE_LIMIT_ADMIN_ATTEMPTS', 100),
            'decay_minutes' => env('RATE_LIMIT_ADMIN_DECAY', 1),
        ],
        
        'search' => [
            'max_attempts' => env('RATE_LIMIT_SEARCH_ATTEMPTS', 30),
            'decay_minutes' => env('RATE_LIMIT_SEARCH_DECAY', 1),
        ],
    ],

    'password' => [
        /*
        |--------------------------------------------------------------------------
        | Password Security Settings
        |--------------------------------------------------------------------------
        |
        | Configure password requirements and validation rules.
        |
        */
        'min_length' => env('PASSWORD_MIN_LENGTH', 8),
        'require_uppercase' => env('PASSWORD_REQUIRE_UPPERCASE', true),
        'require_lowercase' => env('PASSWORD_REQUIRE_LOWERCASE', true),
        'require_numbers' => env('PASSWORD_REQUIRE_NUMBERS', true),
        'require_symbols' => env('PASSWORD_REQUIRE_SYMBOLS', true),
        'max_age_days' => env('PASSWORD_MAX_AGE_DAYS', 90),
        'history_count' => env('PASSWORD_HISTORY_COUNT', 5),
    ],

    'session' => [
        /*
        |--------------------------------------------------------------------------
        | Session Security Settings
        |--------------------------------------------------------------------------
        |
        | Configure session security options.
        |
        */
        'timeout_minutes' => env('SESSION_TIMEOUT_MINUTES', 120),
        'regenerate_on_login' => env('SESSION_REGENERATE_ON_LOGIN', true),
        'strict_mode' => env('SESSION_STRICT_MODE', true),
        'ip_validation' => env('SESSION_IP_VALIDATION', false),
        'user_agent_validation' => env('SESSION_USER_AGENT_VALIDATION', true),
    ],

    'headers' => [
        /*
        |--------------------------------------------------------------------------
        | Security Headers
        |--------------------------------------------------------------------------
        |
        | Configure security headers to be sent with responses.
        |
        */
        'hsts' => [
            'enabled' => env('SECURITY_HSTS_ENABLED', true),
            'max_age' => env('SECURITY_HSTS_MAX_AGE', 31536000), // 1 year
            'include_subdomains' => env('SECURITY_HSTS_INCLUDE_SUBDOMAINS', true),
            'preload' => env('SECURITY_HSTS_PRELOAD', true),
        ],
        
        'csp' => [
            'enabled' => env('SECURITY_CSP_ENABLED', true),
            'report_only' => env('SECURITY_CSP_REPORT_ONLY', false),
            'report_uri' => env('SECURITY_CSP_REPORT_URI', ''),
        ],
        
        'frame_options' => env('SECURITY_FRAME_OPTIONS', 'DENY'),
        'content_type_options' => env('SECURITY_CONTENT_TYPE_OPTIONS', 'nosniff'),
        'xss_protection' => env('SECURITY_XSS_PROTECTION', '1; mode=block'),
        'referrer_policy' => env('SECURITY_REFERRER_POLICY', 'strict-origin-when-cross-origin'),
    ],

    'file_upload' => [
        /*
        |--------------------------------------------------------------------------
        | File Upload Security
        |--------------------------------------------------------------------------
        |
        | Configure file upload security settings.
        |
        */
        'max_size' => env('UPLOAD_MAX_SIZE', 10240), // KB
        'allowed_extensions' => [
            'images' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'documents' => ['pdf', 'doc', 'docx', 'txt'],
            'archives' => ['zip', 'rar'],
        ],
        'scan_for_viruses' => env('UPLOAD_VIRUS_SCAN', false),
        'quarantine_suspicious' => env('UPLOAD_QUARANTINE_SUSPICIOUS', true),
    ],

    'input_validation' => [
        /*
        |--------------------------------------------------------------------------
        | Input Validation Security
        |--------------------------------------------------------------------------
        |
        | Configure input validation and sanitization.
        |
        */
        'xss_protection' => env('INPUT_XSS_PROTECTION', true),
        'sql_injection_protection' => env('INPUT_SQL_INJECTION_PROTECTION', true),
        'strip_tags' => env('INPUT_STRIP_TAGS', true),
        'max_input_length' => env('INPUT_MAX_LENGTH', 10000),
    ],

    'logging' => [
        /*
        |--------------------------------------------------------------------------
        | Security Logging
        |--------------------------------------------------------------------------
        |
        | Configure security event logging.
        |
        */
        'enabled' => env('SECURITY_LOGGING_ENABLED', true),
        'log_failed_logins' => env('SECURITY_LOG_FAILED_LOGINS', true),
        'log_suspicious_activity' => env('SECURITY_LOG_SUSPICIOUS_ACTIVITY', true),
        'log_admin_actions' => env('SECURITY_LOG_ADMIN_ACTIONS', true),
        'log_file_uploads' => env('SECURITY_LOG_FILE_UPLOADS', true),
        'retention_days' => env('SECURITY_LOG_RETENTION_DAYS', 90),
    ],

    'ip_filtering' => [
        /*
        |--------------------------------------------------------------------------
        | IP Address Filtering
        |--------------------------------------------------------------------------
        |
        | Configure IP address filtering and blocking.
        |
        */
        'enabled' => env('IP_FILTERING_ENABLED', false),
        'whitelist' => env('IP_WHITELIST', ''),
        'blacklist' => env('IP_BLACKLIST', ''),
        'auto_block_threshold' => env('IP_AUTO_BLOCK_THRESHOLD', 10),
        'block_duration_hours' => env('IP_BLOCK_DURATION_HOURS', 24),
    ],

    'admin_security' => [
        /*
        |--------------------------------------------------------------------------
        | Admin Panel Security
        |--------------------------------------------------------------------------
        |
        | Additional security measures for admin panel.
        |
        */
        'two_factor_required' => env('ADMIN_2FA_REQUIRED', false),
        'ip_whitelist' => env('ADMIN_IP_WHITELIST', ''),
        'session_timeout_minutes' => env('ADMIN_SESSION_TIMEOUT', 60),
        'force_https' => env('ADMIN_FORCE_HTTPS', true),
        'log_all_actions' => env('ADMIN_LOG_ALL_ACTIONS', true),
    ],

    'encryption' => [
        /*
        |--------------------------------------------------------------------------
        | Encryption Settings
        |--------------------------------------------------------------------------
        |
        | Configure encryption for sensitive data.
        |
        */
        'algorithm' => env('ENCRYPTION_ALGORITHM', 'AES-256-CBC'),
        'key_rotation_days' => env('ENCRYPTION_KEY_ROTATION_DAYS', 90),
        'encrypt_database_fields' => env('ENCRYPT_DATABASE_FIELDS', false),
    ],

    'monitoring' => [
        /*
        |--------------------------------------------------------------------------
        | Security Monitoring
        |--------------------------------------------------------------------------
        |
        | Configure security monitoring and alerting.
        |
        */
        'enabled' => env('SECURITY_MONITORING_ENABLED', true),
        'alert_on_failed_logins' => env('SECURITY_ALERT_FAILED_LOGINS', 10),
        'alert_on_suspicious_activity' => env('SECURITY_ALERT_SUSPICIOUS_ACTIVITY', 5),
        'alert_email' => env('SECURITY_ALERT_EMAIL', ''),
        'alert_slack_webhook' => env('SECURITY_ALERT_SLACK_WEBHOOK', ''),
    ],
];