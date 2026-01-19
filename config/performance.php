<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Performance Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration options for performance optimization
    | features of the application.
    |
    */

    'cache' => [
        /*
        |--------------------------------------------------------------------------
        | Cache TTL Settings
        |--------------------------------------------------------------------------
        |
        | Time-to-live settings for different types of cached data.
        | Values are in seconds.
        |
        */
        'ttl' => [
            'settings' => env('CACHE_TTL_SETTINGS', 3600), // 1 hour
            'navigation' => env('CACHE_TTL_NAVIGATION', 3600), // 1 hour
            'products' => env('CACHE_TTL_PRODUCTS', 1800), // 30 minutes
            'dashboard_stats' => env('CACHE_TTL_DASHBOARD', 1800), // 30 minutes
            'search_results' => env('CACHE_TTL_SEARCH', 900), // 15 minutes
            'reports' => env('CACHE_TTL_REPORTS', 3600), // 1 hour
        ],

        /*
        |--------------------------------------------------------------------------
        | Cache Prefixes
        |--------------------------------------------------------------------------
        |
        | Prefixes for different types of cached data to avoid conflicts.
        |
        */
        'prefixes' => [
            'products' => 'products_',
            'categories' => 'categories_',
            'brands' => 'brands_',
            'users' => 'users_',
            'orders' => 'orders_',
            'reports' => 'reports_',
        ],

        /*
        |--------------------------------------------------------------------------
        | Cache Tags
        |--------------------------------------------------------------------------
        |
        | Tags for cache invalidation groups.
        |
        */
        'tags' => [
            'products' => ['products', 'catalog'],
            'categories' => ['categories', 'catalog'],
            'brands' => ['brands', 'catalog'],
            'orders' => ['orders', 'sales'],
            'users' => ['users', 'auth'],
            'settings' => ['settings', 'config'],
        ],
    ],

    'database' => [
        /*
        |--------------------------------------------------------------------------
        | Query Optimization
        |--------------------------------------------------------------------------
        |
        | Settings for database query optimization.
        |
        */
        'optimization' => [
            'enable_query_log' => env('DB_ENABLE_QUERY_LOG', false),
            'slow_query_threshold' => env('DB_SLOW_QUERY_THRESHOLD', 1000), // milliseconds
            'max_query_time' => env('DB_MAX_QUERY_TIME', 30), // seconds
        ],

        /*
        |--------------------------------------------------------------------------
        | Connection Pool Settings
        |--------------------------------------------------------------------------
        |
        | Database connection pool configuration.
        |
        */
        'pool' => [
            'max_connections' => env('DB_MAX_CONNECTIONS', 100),
            'min_connections' => env('DB_MIN_CONNECTIONS', 5),
            'connection_timeout' => env('DB_CONNECTION_TIMEOUT', 30),
        ],

        /*
        |--------------------------------------------------------------------------
        | Index Optimization
        |--------------------------------------------------------------------------
        |
        | Settings for automatic index optimization.
        |
        */
        'indexes' => [
            'auto_optimize' => env('DB_AUTO_OPTIMIZE_INDEXES', false),
            'optimization_schedule' => env('DB_OPTIMIZATION_SCHEDULE', 'weekly'),
        ],
    ],

    'pagination' => [
        /*
        |--------------------------------------------------------------------------
        | Pagination Limits
        |--------------------------------------------------------------------------
        |
        | Default and maximum pagination limits for different sections.
        |
        */
        'limits' => [
            'products' => [
                'default' => 20,
                'max' => 100,
            ],
            'orders' => [
                'default' => 20,
                'max' => 50,
            ],
            'users' => [
                'default' => 20,
                'max' => 50,
            ],
            'admin_lists' => [
                'default' => 25,
                'max' => 100,
            ],
        ],
    ],

    'assets' => [
        /*
        |--------------------------------------------------------------------------
        | Asset Optimization
        |--------------------------------------------------------------------------
        |
        | Settings for CSS and JavaScript optimization.
        |
        */
        'minification' => [
            'enabled' => env('ASSETS_MINIFICATION_ENABLED', true),
            'css' => env('ASSETS_MINIFY_CSS', true),
            'js' => env('ASSETS_MINIFY_JS', true),
        ],

        /*
        |--------------------------------------------------------------------------
        | Asset Compression
        |--------------------------------------------------------------------------
        |
        | Settings for asset compression.
        |
        */
        'compression' => [
            'enabled' => env('ASSETS_COMPRESSION_ENABLED', true),
            'level' => env('ASSETS_COMPRESSION_LEVEL', 6), // 1-9
        ],

        /*
        |--------------------------------------------------------------------------
        | CDN Configuration
        |--------------------------------------------------------------------------
        |
        | Content Delivery Network settings.
        |
        */
        'cdn' => [
            'enabled' => env('CDN_ENABLED', false),
            'url' => env('CDN_URL', ''),
            'assets' => ['css', 'js', 'images'],
        ],
    ],

    'images' => [
        /*
        |--------------------------------------------------------------------------
        | Image Optimization
        |--------------------------------------------------------------------------
        |
        | Settings for image processing and optimization.
        |
        */
        'optimization' => [
            'enabled' => env('IMAGE_OPTIMIZATION_ENABLED', true),
            'quality' => env('IMAGE_QUALITY', 85),
            'max_width' => env('IMAGE_MAX_WIDTH', 1920),
            'max_height' => env('IMAGE_MAX_HEIGHT', 1080),
        ],

        /*
        |--------------------------------------------------------------------------
        | Image Formats
        |--------------------------------------------------------------------------
        |
        | Supported image formats and conversion settings.
        |
        */
        'formats' => [
            'webp_enabled' => env('IMAGE_WEBP_ENABLED', true),
            'avif_enabled' => env('IMAGE_AVIF_ENABLED', false),
            'fallback_format' => env('IMAGE_FALLBACK_FORMAT', 'jpg'),
        ],

        /*
        |--------------------------------------------------------------------------
        | Thumbnail Settings
        |--------------------------------------------------------------------------
        |
        | Thumbnail generation and caching settings.
        |
        */
        'thumbnails' => [
            'sizes' => [
                'small' => [150, 150],
                'medium' => [300, 300],
                'large' => [600, 600],
            ],
            'cache_duration' => env('THUMBNAIL_CACHE_DURATION', 2592000), // 30 days
        ],
    ],

    'monitoring' => [
        /*
        |--------------------------------------------------------------------------
        | Performance Monitoring
        |--------------------------------------------------------------------------
        |
        | Settings for performance monitoring and alerting.
        |
        */
        'enabled' => env('PERFORMANCE_MONITORING_ENABLED', false),
        'slow_request_threshold' => env('SLOW_REQUEST_THRESHOLD', 2000), // milliseconds
        'memory_limit_threshold' => env('MEMORY_LIMIT_THRESHOLD', 80), // percentage
        'cpu_threshold' => env('CPU_THRESHOLD', 80), // percentage

        /*
        |--------------------------------------------------------------------------
        | Alerting
        |--------------------------------------------------------------------------
        |
        | Performance alerting configuration.
        |
        */
        'alerts' => [
            'enabled' => env('PERFORMANCE_ALERTS_ENABLED', false),
            'email' => env('PERFORMANCE_ALERTS_EMAIL', ''),
            'slack_webhook' => env('PERFORMANCE_ALERTS_SLACK', ''),
        ],
    ],
];