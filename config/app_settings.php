<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Settings
    |--------------------------------------------------------------------------
    |
    | Here you may specify the configuration values for the Used Auto Parts Store
    | application. These settings control various aspects of the application.
    |
    */

    'store_name' => env('STORE_NAME', 'متجر قطع غيار السيارات المستعملة'),
    'store_description' => env('STORE_DESCRIPTION', 'أفضل متجر لقطع غيار السيارات المستعملة بأسعار منافسة'),
    'store_phone' => env('STORE_PHONE', '+966123456789'),
    'store_email' => env('STORE_EMAIL', 'info@usedautoparts.com'),
    'store_address' => env('STORE_ADDRESS', 'الرياض، المملكة العربية السعودية'),
    
    // Image settings
    'max_image_size' => env('MAX_IMAGE_SIZE', 2048), // KB
    'allowed_image_types' => ['jpg', 'jpeg', 'png', 'gif'],
    
    // Pagination settings
    'products_per_page' => env('PRODUCTS_PER_PAGE', 12),
    'admin_items_per_page' => env('ADMIN_ITEMS_PER_PAGE', 20),
    
    // Currency settings
    'currency' => env('CURRENCY', 'SAR'),
    'currency_symbol' => env('CURRENCY_SYMBOL', 'ر.س'),
    
    // CSV import settings
    'csv_max_rows' => env('CSV_MAX_ROWS', 1000),
    'csv_batch_size' => env('CSV_BATCH_SIZE', 100),
];