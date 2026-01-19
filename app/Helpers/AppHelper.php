<?php

namespace App\Helpers;

class AppHelper
{
    /**
     * Get application setting value
     */
    public static function getSetting($key, $default = null)
    {
        return config("app_settings.{$key}", $default);
    }

    /**
     * Format price with currency
     */
    public static function formatPrice($price)
    {
        $currency = self::getSetting('currency_symbol', 'ر.س');
        return number_format($price, 2) . ' ' . $currency;
    }

    /**
     * Get store information
     */
    public static function getStoreInfo()
    {
        return [
            'name' => self::getSetting('store_name'),
            'description' => self::getSetting('store_description'),
            'phone' => self::getSetting('store_phone'),
            'email' => self::getSetting('store_email'),
            'address' => self::getSetting('store_address'),
        ];
    }

    /**
     * Check if image file is valid
     */
    public static function isValidImage($file)
    {
        $allowedTypes = self::getSetting('allowed_image_types', ['jpg', 'jpeg', 'png', 'gif']);
        $maxSize = self::getSetting('max_image_size', 2048) * 1024; // Convert to bytes

        if (!$file || !$file->isValid()) {
            return false;
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $allowedTypes)) {
            return false;
        }

        if ($file->getSize() > $maxSize) {
            return false;
        }

        return true;
    }
}