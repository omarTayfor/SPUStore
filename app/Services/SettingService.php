<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;

class SettingService
{
    /**
     * Update site settings
     */
    public function updateSiteSettings(array $settings): bool
    {
        try {
            foreach ($settings as $key => $value) {
                // Process all values including empty strings, but skip null values
                if ($value !== null) {
                    $group = $this->getSettingGroup($key);
                    $type = $this->getSettingType($key, $value);
                    
                    // Ensure empty strings are stored as empty strings, not skipped
                    Setting::set($key, $value === '' ? '' : $value, $type, $group);
                }
            }
            
            // Clear all settings cache
            $this->clearAllCache();
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to update site settings: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Upload logo file
     */
    public function uploadLogo(UploadedFile $file): string
    {
        // Delete old logo if exists
        $oldLogo = Setting::get('site_logo');
        if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
            // Also delete from public directory
            if (file_exists(public_path('storage/' . $oldLogo))) {
                unlink(public_path('storage/' . $oldLogo));
            }
        }

        $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('logos', $filename, 'public');
        
        // Ensure the file is accessible via public URL
        $this->ensurePublicAccess($path);
        
        return $path;
    }

    /**
     * Upload favicon file
     */
    public function uploadFavicon(UploadedFile $file): string
    {
        // Delete old favicon if exists
        $oldFavicon = Setting::get('site_favicon');
        if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
            Storage::disk('public')->delete($oldFavicon);
            // Also delete from public directory
            if (file_exists(public_path('storage/' . $oldFavicon))) {
                unlink(public_path('storage/' . $oldFavicon));
            }
        }

        $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('favicons', $filename, 'public');
        
        // Ensure the file is accessible via public URL
        $this->ensurePublicAccess($path);
        
        return $path;
    }

    /**
     * Get all site settings grouped
     */
    public function getSiteSettings(): array
    {
        return [
            'site' => Setting::getGroup('site'),
            'contact' => Setting::getGroup('contact'),
            'social' => Setting::getGroup('social'),
            'appearance' => Setting::getGroup('appearance'),
            'currency' => Setting::getGroup('currency'),
        ];
    }

    /**
     * Get currency settings
     */
    public function getCurrencySettings(): array
    {
        return Setting::getGroup('currency')->toArray();
    }

    /**
     * Get site basic info
     */
    public function getSiteInfo(): array
    {
        return [
            'name' => Setting::get('site_name', config('app.name')),
            'description' => Setting::get('site_description', ''),
            'email' => Setting::get('site_email', ''),
            'phone' => Setting::get('site_phone', ''),
            'address' => Setting::get('site_address', ''),
            'logo' => Setting::get('site_logo', ''),
            'favicon' => Setting::get('site_favicon', ''),
        ];
    }

    /**
     * Get social media links
     */
    public function getSocialLinks(): array
    {
        return Setting::getGroup('social')->toArray();
    }

    /**
     * Clear all settings cache
     */
    public function clearAllCache(): void
    {
        $groups = ['site', 'contact', 'social', 'appearance', 'currency', 'general'];
        
        foreach ($groups as $group) {
            Cache::forget("settings_group_{$group}");
        }

        // Clear individual setting caches
        $allSettings = Setting::all();
        foreach ($allSettings as $setting) {
            Cache::forget("setting_{$setting->key}");
            Cache::forget("setting_exists_{$setting->key}");
        }

        // Clear aggregated cache
        Cache::forget('all_settings');
        Cache::forget('site_config');
        
        // Clear all cache to be sure
        Cache::flush();
    }

    /**
     * Get all settings with enhanced caching
     */
    public function getAllSettings(): array
    {
        return Cache::remember('all_settings', 3600, function () {
            $settings = Setting::all();
            $grouped = [];
            
            foreach ($settings as $setting) {
                $grouped[$setting->group][$setting->key] = Setting::castValue($setting->value, $setting->type);
            }
            
            return $grouped;
        });
    }

    /**
     * Get site configuration for immediate application
     */
    public function getSiteConfig(): array
    {
        return Cache::remember('site_config', 3600, function () {
            return [
                'name' => Setting::get('site_name', config('app.name')),
                'description' => Setting::get('site_description', ''),
                'logo' => Setting::get('site_logo', ''),
                'favicon' => Setting::get('site_favicon', ''),
                'email' => Setting::get('site_email', ''),
                'phone' => Setting::get('site_phone', ''),
                'address' => Setting::get('site_address', ''),
                'currency_code' => Setting::get('currency_code', 'USD'),
                'currency_symbol' => Setting::get('currency_symbol', '$'),
                'social_links' => [
                    'facebook' => Setting::get('facebook_url', ''),
                    'twitter' => Setting::get('twitter_url', ''),
                    'instagram' => Setting::get('instagram_url', ''),
                    'youtube' => Setting::get('youtube_url', ''),
                ],
            ];
        });
    }

    /**
     * Validate setting value based on key
     */
    public function validateSetting(string $key, $value): array
    {
        $errors = [];
        
        switch ($key) {
            case 'site_name':
                if (!empty($value) && strlen($value) < 2) {
                    $errors[] = 'اسم الموقع يجب أن يكون على الأقل حرفين';
                }
                if (!empty($value) && strlen($value) > 100) {
                    $errors[] = 'اسم الموقع يجب أن يكون أقل من 100 حرف';
                }
                break;
                
            case 'site_email':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'البريد الإلكتروني غير صحيح';
                }
                break;
                
            case 'site_phone':
                if (!empty($value) && !preg_match('/^[\+]?[0-9\-\(\)\s]+$/', $value)) {
                    $errors[] = 'رقم الهاتف غير صحيح';
                }
                break;
                
            case 'currency_code':
                if (!empty($value) && !preg_match('/^[A-Z]{3}$/', $value)) {
                    $errors[] = 'رمز العملة يجب أن يكون 3 أحرف كبيرة (مثل USD)';
                }
                break;
                
            case 'currency_symbol':
                if (!empty($value) && strlen($value) > 5) {
                    $errors[] = 'رمز العملة يجب أن يكون أقل من 5 أحرف';
                }
                break;
                
            case 'facebook_url':
            case 'twitter_url':
            case 'instagram_url':
            case 'youtube_url':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
                    $errors[] = 'الرابط غير صحيح';
                }
                break;
        }
        
        return $errors;
    }

    /**
     * Validate all settings in array
     */
    public function validateSettings(array $settings): array
    {
        $allErrors = [];
        
        foreach ($settings as $key => $value) {
            $errors = $this->validateSetting($key, $value);
            if (!empty($errors)) {
                $allErrors[$key] = $errors;
            }
        }
        
        return $allErrors;
    }

    /**
     * Apply settings immediately throughout the application
     */
    public function applySettingsImmediately(): void
    {
        // Clear all caches first
        $this->clearAllCache();
        
        // Update Laravel config values
        $siteConfig = $this->getSiteConfig();
        
        config(['app.name' => $siteConfig['name']]);
        config(['mail.from.address' => $siteConfig['email']]);
        config(['mail.from.name' => $siteConfig['name']]);
        
        // Clear view cache to ensure templates use new settings
        if (function_exists('artisan')) {
            try {
                \Artisan::call('view:clear');
            } catch (\Exception $e) {
                \Log::warning('Could not clear view cache: ' . $e->getMessage());
            }
        }
    }

    /**
     * Get setting group based on key
     */
    private function getSettingGroup(string $key): string
    {
        $groupMap = [
            'site_name' => 'site',
            'site_description' => 'site',
            'site_email' => 'contact',
            'site_phone' => 'contact',
            'site_address' => 'contact',
            'site_logo' => 'appearance',
            'site_favicon' => 'appearance',
            'currency_code' => 'currency',
            'currency_symbol' => 'currency',
            'facebook_url' => 'social',
            'twitter_url' => 'social',
            'instagram_url' => 'social',
            'youtube_url' => 'social',
        ];

        return $groupMap[$key] ?? 'general';
    }

    /**
     * Get setting type based on key and value
     */
    private function getSettingType(string $key, $value): string
    {
        if (is_bool($value)) {
            return 'boolean';
        }
        
        if (is_numeric($value)) {
            return 'number';
        }
        
        if (is_array($value)) {
            return 'json';
        }
        
        return 'string';
    }

    /**
     * Ensure file is accessible via public URL
     */
    private function ensurePublicAccess(string $path): void
    {
        $sourcePath = storage_path('app/public/' . $path);
        $publicPath = public_path('storage/' . $path);
        
        // Create directory if it doesn't exist
        $publicDir = dirname($publicPath);
        if (!is_dir($publicDir)) {
            mkdir($publicDir, 0755, true);
        }
        
        // Copy file to public directory if it doesn't exist or is older
        if (!file_exists($publicPath) || filemtime($sourcePath) > filemtime($publicPath)) {
            copy($sourcePath, $publicPath);
        }
    }

    /**
     * Initialize default settings
     */
    public function initializeDefaultSettings(): void
    {
        $defaults = [
            // Site settings
            'site_name' => config('app.name', 'متجر قطع الغيار'),
            'site_description' => 'متجر متخصص في بيع قطع غيار السيارات المستعملة',
            
            // Contact settings
            'site_email' => 'info@autoparts.com',
            'site_phone' => '',
            'site_address' => '',
            
            // Currency settings
            'currency_code' => 'USD',
            'currency_symbol' => '$',
            
            // Social settings
            'facebook_url' => '',
            'twitter_url' => '',
            'instagram_url' => '',
            'youtube_url' => '',
        ];

        foreach ($defaults as $key => $value) {
            if (!Setting::where('key', $key)->exists()) {
                $group = $this->getSettingGroup($key);
                $type = $this->getSettingType($key, $value);
                Setting::set($key, $value, $type, $group);
            }
        }
    }
}