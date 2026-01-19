<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ColorScheme extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
        'is_default',
        'colors',
        'metadata'
    ];

    protected $casts = [
        'colors' => 'array',
        'metadata' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    /**
     * Get the active color scheme
     */
    public static function getActive(): ?self
    {
        return Cache::remember('active_color_scheme', 3600, function () {
            return static::where('is_active', true)->first();
        });
    }

    /**
     * Get the default color scheme
     */
    public static function getDefault(): ?self
    {
        return Cache::remember('default_color_scheme', 3600, function () {
            return static::where('is_default', true)->first();
        });
    }

    /**
     * Set this scheme as active
     */
    public function setActive(): bool
    {
        // Deactivate all other schemes
        static::where('is_active', true)->update(['is_active' => false]);
        
        // Activate this scheme
        $this->is_active = true;
        $result = $this->save();
        
        // Clear cache
        Cache::forget('active_color_scheme');
        Cache::forget('site_colors');
        Cache::forget('dynamic_colors_enabled');
        
        // Generate CSS file
        $this->generateCSS();
        
        return $result;
    }

    /**
     * Generate CSS file for this color scheme
     */
    public function generateCSS(): bool
    {
        try {
            $css = $this->buildCSS();
            $filename = 'css/dynamic-colors.css';
            
            // Store in public directory
            Storage::disk('public')->put($filename, $css);
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to generate CSS: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Build CSS content from colors
     */
    private function buildCSS(): string
    {
        $colors = $this->colors;
        
        $css = "/* ========================================\n";
        $css .= "   Dynamic Color Scheme: {$this->name}\n";
        $css .= "   Generated: " . now()->format('Y-m-d H:i:s') . "\n";
        $css .= "   ======================================== */\n\n";
        
        $css .= ":root {\n";
        
        // Primary colors
        $css .= "    /* Primary Colors */\n";
        $css .= "    --primary-color: {$colors['primary']};\n";
        $css .= "    --primary-light: {$colors['primary_light']};\n";
        $css .= "    --primary-dark: {$colors['primary_dark']};\n\n";
        
        // Background colors
        $css .= "    /* Background Colors */\n";
        $css .= "    --background-color: {$colors['background']};\n";
        $css .= "    --secondary-color: {$colors['secondary']};\n\n";
        
        // Text colors
        $css .= "    /* Text Colors */\n";
        $css .= "    --text-color: {$colors['text']};\n";
        $css .= "    --text-light: {$colors['text_light']};\n";
        $css .= "    --text-muted: {$colors['text_muted']};\n";
        $css .= "    --text-white: {$colors['text_white']};\n\n";
        
        // Accent colors
        $css .= "    /* Accent Colors */\n";
        $css .= "    --accent-color: {$colors['accent']};\n";
        $css .= "    --accent-light: {$colors['accent_light']};\n";
        $css .= "    --accent-dark: {$colors['accent_dark']};\n\n";
        
        // Status colors
        $css .= "    /* Status Colors */\n";
        $css .= "    --success-color: {$colors['success']};\n";
        $css .= "    --warning-color: {$colors['warning']};\n";
        $css .= "    --danger-color: {$colors['danger']};\n";
        $css .= "    --info-color: {$colors['info']};\n\n";
        
        // Border colors
        $css .= "    /* Border Colors */\n";
        $css .= "    --border-color: {$colors['border']};\n";
        $css .= "    --border-light: {$colors['border_light']};\n\n";
        
        // Shadows
        $css .= "    /* Shadows */\n";
        $css .= "    --shadow-sm: 0 0.125rem 0.25rem rgba(0, 9, 91, 0.075);\n";
        $css .= "    --shadow: 0 0.5rem 1rem rgba(0, 9, 91, 0.15);\n";
        $css .= "    --shadow-lg: 0 1rem 3rem rgba(0, 9, 91, 0.175);\n";
        
        $css .= "}\n\n";
        
        // Add validation rules
        $css .= "/* ========================================\n";
        $css .= "   Color Validation Rules\n";
        $css .= "   ======================================== */\n\n";
        
        $css .= "/* Ensure minimum contrast ratios */\n";
        $css .= ".text-primary {\n";
        $css .= "    color: var(--primary-color) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".bg-primary {\n";
        $css .= "    background-color: var(--primary-color) !important;\n";
        $css .= "    color: var(--text-white) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".btn-primary {\n";
        $css .= "    background-color: var(--primary-color) !important;\n";
        $css .= "    border-color: var(--primary-color) !important;\n";
        $css .= "    color: var(--text-white) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".btn-primary:hover {\n";
        $css .= "    background-color: var(--primary-dark) !important;\n";
        $css .= "    border-color: var(--primary-dark) !important;\n";
        $css .= "}\n\n";
        
        // Admin Layout Background
        $css .= "/* Admin Layout Background */\n";
        $css .= ".admin-layout {\n";
        $css .= "    background-color: var(--background-color) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-main {\n";
        $css .= "    background-color: var(--background-color) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".container-fluid {\n";
        $css .= "    background-color: var(--background-color) !important;\n";
        $css .= "}\n\n";
        
        // Admin cards
        $css .= ".admin-card {\n";
        $css .= "    background-color: var(--background-color) !important;\n";
        $css .= "    border-color: var(--border-color) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-card-header {\n";
        $css .= "    background-color: var(--secondary-color) !important;\n";
        $css .= "    border-bottom-color: var(--border-color) !important;\n";
        $css .= "}\n\n";
        
        // Admin forms
        $css .= ".admin-form-control {\n";
        $css .= "    background-color: var(--background-color) !important;\n";
        $css .= "    border-color: var(--border-color) !important;\n";
        $css .= "    color: var(--text-color) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-form-control:focus {\n";
        $css .= "    border-color: var(--accent-color) !important;\n";
        $css .= "    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25) !important;\n";
        $css .= "}\n\n";
        
        // Admin buttons
        $css .= ".admin-btn {\n";
        $css .= "    background-color: var(--primary-color) !important;\n";
        $css .= "    border-color: var(--primary-color) !important;\n";
        $css .= "    color: var(--text-white) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-btn:hover {\n";
        $css .= "    background-color: var(--primary-dark) !important;\n";
        $css .= "    border-color: var(--primary-dark) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-btn-outline {\n";
        $css .= "    background-color: transparent !important;\n";
        $css .= "    color: var(--primary-color) !important;\n";
        $css .= "    border-color: var(--primary-color) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-btn-outline:hover {\n";
        $css .= "    background-color: var(--primary-color) !important;\n";
        $css .= "    color: var(--text-white) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-btn-accent {\n";
        $css .= "    background-color: var(--accent-color) !important;\n";
        $css .= "    border-color: var(--accent-color) !important;\n";
        $css .= "    color: var(--text-color) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-btn-accent:hover {\n";
        $css .= "    background-color: var(--accent-dark) !important;\n";
        $css .= "    border-color: var(--accent-dark) !important;\n";
        $css .= "}\n\n";
        
        // Admin alerts
        $css .= ".admin-alert {\n";
        $css .= "    background-color: var(--secondary-color) !important;\n";
        $css .= "    border-color: var(--border-color) !important;\n";
        $css .= "    color: var(--text-color) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-alert-success {\n";
        $css .= "    background-color: var(--success-color) !important;\n";
        $css .= "    color: var(--text-white) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-alert-danger {\n";
        $css .= "    background-color: var(--danger-color) !important;\n";
        $css .= "    color: var(--text-white) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-alert-warning {\n";
        $css .= "    background-color: var(--warning-color) !important;\n";
        $css .= "    color: var(--text-color) !important;\n";
        $css .= "}\n\n";
        
        $css .= ".admin-alert-info {\n";
        $css .= "    background-color: var(--info-color) !important;\n";
        $css .= "    color: var(--text-white) !important;\n";
        $css .= "}\n\n";
        
        return $css;
    }

    /**
     * Validate color scheme
     */
    public function validate(): array
    {
        $errors = [];
        $colors = $this->colors;
        
        // Check required colors
        $requiredColors = [
            'primary', 'background', 'text', 'accent', 'secondary'
        ];
        
        foreach ($requiredColors as $color) {
            if (empty($colors[$color])) {
                $errors[] = "Color '{$color}' is required";
            }
        }
        
        // Validate color format
        foreach ($colors as $key => $color) {
            if (!empty($color) && !preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
                $errors[] = "Color '{$key}' has invalid format. Use hex format like #000000";
            }
        }
        
        // Check contrast ratios
        if (!empty($colors['primary']) && !empty($colors['text_white'])) {
            $contrast = $this->calculateContrast($colors['primary'], $colors['text_white']);
            if ($contrast < 4.5) {
                $errors[] = "Primary color and white text have insufficient contrast ratio: {$contrast}";
            }
        }
        
        return $errors;
    }

    /**
     * Calculate contrast ratio between two colors
     */
    private function calculateContrast(string $color1, string $color2): float
    {
        $rgb1 = $this->hexToRgb($color1);
        $rgb2 = $this->hexToRgb($color2);
        
        $l1 = $this->getLuminance($rgb1);
        $l2 = $this->getLuminance($rgb2);
        
        $lighter = max($l1, $l2);
        $darker = min($l1, $l2);
        
        return ($lighter + 0.05) / ($darker + 0.05);
    }

    /**
     * Convert hex color to RGB
     */
    private function hexToRgb(string $hex): array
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
    private function getLuminance(array $rgb): float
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
     * Create backup of current colors
     */
    public function createBackup(string $backupName, string $description = null): bool
    {
        try {
            ColorBackup::create([
                'backup_name' => $backupName,
                'description' => $description,
                'colors' => $this->colors,
                'metadata' => [
                    'original_scheme_id' => $this->id,
                    'original_scheme_name' => $this->name,
                    'backup_reason' => 'Manual backup'
                ]
            ]);
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to create backup: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Restore from backup
     */
    public static function restoreFromBackup(int $backupId): bool
    {
        try {
            $backup = ColorBackup::find($backupId);
            if (!$backup) {
                return false;
            }
            
            // Create new scheme from backup
            $scheme = static::create([
                'name' => $backup->backup_name . ' (Restored)',
                'description' => 'Restored from backup: ' . $backup->description,
                'colors' => $backup->colors,
                'metadata' => $backup->metadata
            ]);
            
            return $scheme->setActive();
        } catch (\Exception $e) {
            \Log::error('Failed to restore from backup: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get all available color schemes
     */
    public static function getAll(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('all_color_schemes', 3600, function () {
            return static::orderBy('is_active', 'desc')
                        ->orderBy('is_default', 'desc')
                        ->orderBy('name')
                        ->get();
        });
    }

    /**
     * Clear all caches
     */
    public static function clearCache(): void
    {
        Cache::forget('active_color_scheme');
        Cache::forget('default_color_scheme');
        Cache::forget('all_color_schemes');
        Cache::forget('site_colors');
    }
}
