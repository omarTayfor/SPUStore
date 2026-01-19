<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ColorScheme;

class ColorSchemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default color scheme
        ColorScheme::create([
            'name' => 'النظام الافتراضي',
            'description' => 'نظام الألوان الافتراضي للموقع',
            'is_active' => true,
            'is_default' => true,
            'colors' => [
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
            ],
            'metadata' => [
                'created_by' => 'System',
                'created_at' => now()->toISOString(),
                'version' => '1.0',
                'description' => 'Default color scheme for the website'
            ]
        ]);

        // Alternative color scheme
        ColorScheme::create([
            'name' => 'نظام الألوان البديل',
            'description' => 'نظام ألوان بديل مع ألوان أكثر حيوية',
            'is_active' => false,
            'is_default' => false,
            'colors' => [
                'primary' => '#2c5aa0',
                'primary_light' => '#4a7bc8',
                'primary_dark' => '#1e3d6f',
                'background' => '#ffffff',
                'secondary' => '#f8f9fa',
                'text' => '#333333',
                'text_light' => '#666666',
                'text_muted' => '#999999',
                'text_white' => '#ffffff',
                'accent' => '#f8b500',
                'accent_light' => '#ffc733',
                'accent_dark' => '#e6a300',
                'success' => '#28a745',
                'warning' => '#ffc107',
                'danger' => '#dc3545',
                'info' => '#17a2b8',
                'border' => '#dee2e6',
                'border_light' => '#f0f0f0',
            ],
            'metadata' => [
                'created_by' => 'System',
                'created_at' => now()->toISOString(),
                'version' => '1.0',
                'description' => 'Alternative color scheme with more vibrant colors'
            ]
        ]);

        // Dark theme
        ColorScheme::create([
            'name' => 'الوضع المظلم',
            'description' => 'نظام ألوان للوضع المظلم',
            'is_active' => false,
            'is_default' => false,
            'colors' => [
                'primary' => '#1a1a1a',
                'primary_light' => '#2d2d2d',
                'primary_dark' => '#000000',
                'background' => '#121212',
                'secondary' => '#1e1e1e',
                'text' => '#ffffff',
                'text_light' => '#cccccc',
                'text_muted' => '#999999',
                'text_white' => '#ffffff',
                'accent' => '#FFC107',
                'accent_light' => '#ffd54f',
                'accent_dark' => '#ff8f00',
                'success' => '#4caf50',
                'warning' => '#ff9800',
                'danger' => '#f44336',
                'info' => '#2196f3',
                'border' => '#333333',
                'border_light' => '#444444',
            ],
            'metadata' => [
                'created_by' => 'System',
                'created_at' => now()->toISOString(),
                'version' => '1.0',
                'description' => 'Dark theme color scheme'
            ]
        ]);

        // Generate CSS for the active scheme
        $activeScheme = ColorScheme::where('is_active', true)->first();
        if ($activeScheme) {
            $activeScheme->generateCSS();
        }
    }
}
