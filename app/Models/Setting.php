<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key', 'value', 'type', 'group'
    ];

    protected $casts = [
        'value' => 'string',
    ];

    // Static methods for easy access
    public static function get(string $key, $default = null)
    {
        $setting = Cache::remember("setting_{$key}", 3600, function () use ($key) {
            return static::where('key', $key)->first();
        });

        if (!$setting) {
            return $default;
        }

        return static::castValue($setting->value, $setting->type);
    }

    public static function set(string $key, $value, string $type = 'string', string $group = 'general'): bool
    {
        // Convert value to string for storage
        $storedValue = $value;
        if ($type === 'json') {
            $storedValue = json_encode($value);
        } elseif ($type === 'boolean') {
            $storedValue = $value ? '1' : '0';
        } else {
            // Explicitly handle empty strings and null values
            $storedValue = $value === null ? '' : (string) $value;
        }

        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $storedValue,
                'type' => $type,
                'group' => $group
            ]
        );

        // Clear cache more aggressively
        Cache::forget("setting_{$key}");
        Cache::forget("settings_group_{$group}");
        Cache::forget("setting_exists_{$key}");

        return $setting->exists;
    }

    public static function getGroup(string $group): Collection
    {
        $settings = Cache::remember("settings_group_{$group}", 3600, function () use ($group) {
            return static::where('group', $group)->get();
        });

        return $settings->mapWithKeys(function ($setting) {
            return [$setting->key => static::castValue($setting->value, $setting->type)];
        });
    }

    // Helper method to cast values
    public static function castValue($value, string $type)
    {
        return match($type) {
            'boolean' => (bool) $value,
            'number' => is_numeric($value) ? (float) $value : $value,
            'json' => json_decode($value, true),
            default => $value
        };
    }

    /**
     * Get multiple settings at once
     */
    public static function getMultiple(array $keys, $default = null): array
    {
        $results = [];
        $uncachedKeys = [];
        
        // Check cache first
        foreach ($keys as $key) {
            $cached = Cache::get("setting_{$key}");
            if ($cached !== null) {
                $results[$key] = $cached;
            } else {
                $uncachedKeys[] = $key;
            }
        }
        
        // Get uncached settings from database
        if (!empty($uncachedKeys)) {
            $settings = static::whereIn('key', $uncachedKeys)->get();
            
            foreach ($settings as $setting) {
                $value = static::castValue($setting->value, $setting->type);
                $results[$setting->key] = $value;
                
                // Cache individual setting
                Cache::put("setting_{$setting->key}", $value, 3600);
            }
            
            // Set default for missing keys
            foreach ($uncachedKeys as $key) {
                if (!isset($results[$key])) {
                    $results[$key] = $default;
                }
            }
        }
        
        return $results;
    }

    /**
     * Set multiple settings at once
     */
    public static function setMultiple(array $settings): bool
    {
        try {
            foreach ($settings as $key => $data) {
                if (is_array($data)) {
                    static::set($key, $data['value'], $data['type'] ?? 'string', $data['group'] ?? 'general');
                } else {
                    static::set($key, $data);
                }
            }
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to set multiple settings: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if setting exists
     */
    public static function exists(string $key): bool
    {
        return Cache::remember("setting_exists_{$key}", 3600, function () use ($key) {
            return static::where('key', $key)->exists();
        });
    }

    /**
     * Delete a setting
     */
    public static function remove(string $key): bool
    {
        $setting = static::where('key', $key)->first();
        if ($setting) {
            $group = $setting->group;
            $deleted = $setting->delete();
            
            if ($deleted) {
                // Clear caches
                Cache::forget("setting_{$key}");
                Cache::forget("setting_exists_{$key}");
                Cache::forget("settings_group_{$group}");
                Cache::forget('all_settings');
                Cache::forget('site_config');
            }
            
            return $deleted;
        }
        
        return false;
    }
}
