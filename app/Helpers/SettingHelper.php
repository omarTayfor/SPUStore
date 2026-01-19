<?php

if (!function_exists('setting')) {
    /**
     * Get a setting value
     */
    function setting(string $key, $default = null)
    {
        return \App\Models\Setting::get($key, $default);
    }
}

if (!function_exists('site_name')) {
    /**
     * Get site name
     */
    function site_name(): string
    {
        return setting('site_name', config('app.name', 'متجر قطع الغيار'));
    }
}

if (!function_exists('site_logo')) {
    /**
     * Get site logo URL
     */
    function site_logo(): string
    {
        $logo = setting('site_logo');
        return $logo ? asset('storage/' . ltrim($logo, '/')) : '';
    }
}

if (!function_exists('site_favicon')) {
    /**
     * Get site favicon URL
     */
    function site_favicon(): string
    {
        $favicon = setting('site_favicon');
        return $favicon ? asset('storage/' . ltrim($favicon, '/')) : '';
    }
}

if (!function_exists('currency_symbol')) {
    /**
     * Get currency symbol
     */
    function currency_symbol(): string
    {
        if (app()->getLocale() == 'ar') {
            return setting('currency_symbol', 'ر.س');
        }
        return setting('currency_code', 'SAR');
    }
}

if (!function_exists('currency_code')) {
    /**
     * Get currency code
     */
    function currency_code(): string
    {
        return setting('currency_code', 'SAR');
    }
}

if (!function_exists('format_price')) {
    /**
     * Format price with currency
     */
    function format_price(float $price): string
    {
        return currency_symbol() . number_format($price, 2);
    }
}

if (!function_exists('social_links')) {
    /**
     * Get all social media links
     */
    function social_links(): array
    {
        return [
            'facebook' => setting('facebook_url'),
            'twitter' => setting('twitter_url'),
            'instagram' => setting('instagram_url'),
            'youtube' => setting('youtube_url'),
        ];
    }
}

if (!function_exists('contact_info')) {
    /**
     * Get contact information
     */
    function contact_info(): array
    {
        return [
            'email' => setting('site_email'),
            'phone' => setting('site_phone'),
            'address' => setting('site_address'),
        ];
    }
}

if (!function_exists('site_description')) {
    /**
     * Get site description
     */
    function site_description(): string
    {
        return setting('site_description', '');
    }
}

if (!function_exists('site_config')) {
    /**
     * Get complete site configuration
     */
    function site_config(): array
    {
        return app(\App\Services\SettingService::class)->getSiteConfig();
    }
}

if (!function_exists('has_logo')) {
    /**
     * Check if site has logo
     */
    function has_logo(): bool
    {
        return !empty(setting('site_logo'));
    }
}

if (!function_exists('has_favicon')) {
    /**
     * Check if site has favicon
     */
    function has_favicon(): bool
    {
        return !empty(setting('site_favicon'));
    }
}

if (!function_exists('social_link')) {
    /**
     * Get specific social media link
     */
    function social_link(string $platform): string
    {
        return setting($platform . '_url', '');
    }
}

if (!function_exists('has_social_links')) {
    /**
     * Check if any social links are configured
     */
    function has_social_links(): bool
    {
        $links = social_links();
        return !empty(array_filter($links));
    }
}

if (!function_exists('format_currency')) {
    /**
     * Format currency with proper symbol placement
     */
    function format_currency(float $amount, bool $showSymbol = true): string
    {
        $formatted = number_format($amount, 2);
        
        if ($showSymbol) {
            $symbol = currency_symbol();
            $code = currency_code();
            
            // Place symbol based on currency
            if (in_array($code, ['USD', 'EUR', 'GBP'])) {
                return $symbol . $formatted;
            } else {
                return $formatted . ' ' . $symbol;
            }
        }
        
        return $formatted;
    }
}

if (!function_exists('site_meta')) {
    /**
     * Get site meta information for SEO
     */
    function site_meta(): array
    {
        return [
            'title' => site_name(),
            'description' => site_description(),
            'keywords' => setting('site_keywords', ''),
            'author' => setting('site_author', site_name()),
            'robots' => setting('site_robots', 'index,follow'),
        ];
    }
}

if (!function_exists('is_setting_enabled')) {
    /**
     * Check if a boolean setting is enabled
     */
    function is_setting_enabled(string $key): bool
    {
        return (bool) setting($key, false);
    }
}

if (!function_exists('setting_or_config')) {
    /**
     * Get setting value or fall back to config
     */
    function setting_or_config(string $settingKey, string $configKey, $default = null)
    {
        $value = setting($settingKey);
        return !empty($value) ? $value : config($configKey, $default);
    }
}