<?php

namespace App\Helpers;

use App\Models\ColorScheme;
use Illuminate\Support\Facades\Cache;

class ColorHelper
{
    /**
     * Get active color scheme
     */
    public static function getActiveScheme(): ?ColorScheme
    {
        return Cache::remember('active_color_scheme', 3600, function () {
            return ColorScheme::getActive();
        });
    }

    /**
     * Get all colors from active scheme
     */
    public static function getActiveColors(): array
    {
        $scheme = self::getActiveScheme();
        return $scheme ? $scheme->colors : self::getDefaultColors();
    }

    /**
     * Get specific color from active scheme
     */
    public static function getColor(string $colorKey, string $default = null): string
    {
        $colors = self::getActiveColors();
        return $colors[$colorKey] ?? $default ?? '#000000';
    }

    /**
     * Generate CSS variables for active scheme
     */
    public static function generateCSSVariables(): string
    {
        $colors = self::getActiveColors();
        $css = ":root {\n";
        
        foreach ($colors as $key => $value) {
            $css .= "    --{$key}: {$value};\n";
        }
        
        $css .= "}\n";
        return $css;
    }

    /**
     * Get default colors
     */
    public static function getDefaultColors(): array
    {
        return [
            'primary' => '#00095b',
            'primary_light' => '#1a1a7a',
            'primary_dark' => '#00042e',
            'background' => '#F8F9FA',
            'secondary' => '#E9ECEF',
            'text' => '#212529',
            'text_light' => '#6c757d',
            'text_muted' => '#868e96',
            'text_white' => '#ffffff',
            'accent' => '#FFC107',
            'accent_light' => '#ffd54f',
            'accent_dark' => '#ff8f00',
            'success' => '#28a745',
            'warning' => '#ffc107',
            'danger' => '#dc3545',
            'info' => '#17a2b8',
            'border' => '#dee2e6',
            'border_light' => '#e9ecef',
        ];
    }

    /**
     * Check if dynamic colors are enabled
     */
    public static function isDynamicColorsEnabled(): bool
    {
        return Cache::remember('dynamic_colors_enabled', 3600, function () {
            return ColorScheme::where('is_active', true)->exists();
        });
    }

    /**
     * Get dynamic CSS file path
     */
    public static function getDynamicCSSPath(): string
    {
        return asset('storage/css/dynamic-colors.css');
    }

    /**
     * Clear color cache
     */
    public static function clearCache(): void
    {
        Cache::forget('active_color_scheme');
        Cache::forget('dynamic_colors_enabled');
        Cache::forget('site_colors');
    }

    /**
     * Validate color format
     */
    public static function validateColor(string $color): bool
    {
        return preg_match('/^#[0-9A-Fa-f]{6}$/', $color);
    }

    /**
     * Calculate contrast ratio between two colors
     */
    public static function calculateContrast(string $color1, string $color2): float
    {
        $rgb1 = self::hexToRgb($color1);
        $rgb2 = self::hexToRgb($color2);
        
        $l1 = self::getLuminance($rgb1);
        $l2 = self::getLuminance($rgb2);
        
        $lighter = max($l1, $l2);
        $darker = min($l1, $l2);
        
        return ($lighter + 0.05) / ($darker + 0.05);
    }

    /**
     * Convert hex color to RGB
     */
    private static function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        return [
            'r' => hexdec(substr($hex, 0, 2)),
            'g' => hexdec(substr($hex, 2, 2)),
            'b' => hexdec(substr($hex, 4, 2))
        ];
    }

    /**
     * Get luminance of RGB color
     */
    private static function getLuminance(array $rgb): float
    {
        $r = $rgb['r'] / 255;
        $g = $rgb['g'] / 255;
        $b = $rgb['b'] / 255;
        
        $r = $r <= 0.03928 ? $r / 12.92 : pow(($r + 0.055) / 1.055, 2.4);
        $g = $g <= 0.03928 ? $g / 12.92 : pow(($g + 0.055) / 1.055, 2.4);
        $b = $b <= 0.03928 ? $b / 12.92 : pow(($b + 0.055) / 1.055, 2.4);
        
        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    }

    /**
     * Generate color variations
     */
    public static function generateVariations(string $baseColor): array
    {
        $rgb = self::hexToRgb($baseColor);
        
        return [
            'light' => self::adjustBrightness($rgb, 0.2),
            'lighter' => self::adjustBrightness($rgb, 0.4),
            'dark' => self::adjustBrightness($rgb, -0.2),
            'darker' => self::adjustBrightness($rgb, -0.4),
        ];
    }

    /**
     * Adjust brightness of RGB color
     */
    private static function adjustBrightness(array $rgb, float $factor): string
    {
        $r = max(0, min(255, $rgb['r'] + ($rgb['r'] * $factor)));
        $g = max(0, min(255, $rgb['g'] + ($rgb['g'] * $factor)));
        $b = max(0, min(255, $rgb['b'] + ($rgb['b'] * $factor)));
        
        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    /**
     * Get color scheme statistics
     */
    public static function getStatistics(): array
    {
        $schemes = ColorScheme::all();
        $backups = \App\Models\ColorBackup::count();
        
        return [
            'total_schemes' => $schemes->count(),
            'active_schemes' => $schemes->where('is_active', true)->count(),
            'default_schemes' => $schemes->where('is_default', true)->count(),
            'total_backups' => $backups,
            'last_updated' => $schemes->max('updated_at'),
        ];
    }
}
