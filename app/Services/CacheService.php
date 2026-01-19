<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CarModel;

class CacheService
{
    const CACHE_TTL = 3600; // 1 hour
    const SETTINGS_CACHE_KEY = 'site_settings';
    const NAVIGATION_CACHE_KEY = 'navigation_data';
    const STATS_CACHE_KEY = 'dashboard_stats';

    /**
     * Get cached site settings
     */
    public function getSiteSettings(): array
    {
        return Cache::remember(self::SETTINGS_CACHE_KEY, self::CACHE_TTL, function () {
            return Setting::pluck('value', 'key')->toArray();
        });
    }

    /**
     * Clear site settings cache
     */
    public function clearSiteSettings(): void
    {
        Cache::forget(self::SETTINGS_CACHE_KEY);
    }

    /**
     * Get cached navigation data
     */
    public function getNavigationData(): array
    {
        return Cache::remember(self::NAVIGATION_CACHE_KEY, self::CACHE_TTL, function () {
            return [
                'categories' => Category::where('is_active', true)
                    ->orderBy('sort_order')
                    ->select('id', 'name', 'slug')
                    ->get(),
                'brands' => Brand::where('is_active', true)
                    ->orderBy('name')
                    ->select('id', 'name', 'slug')
                    ->get(),
            ];
        });
    }

    /**
     * Clear navigation cache
     */
    public function clearNavigationCache(): void
    {
        Cache::forget(self::NAVIGATION_CACHE_KEY);
    }

    /**
     * Get cached dashboard statistics
     */
    public function getDashboardStats(): array
    {
        return Cache::remember(self::STATS_CACHE_KEY, 1800, function () { // 30 minutes
            return [
                'total_products' => Product::count(),
                'active_products' => Product::where('is_active', true)->count(),
                'total_brands' => Brand::count(),
                'total_categories' => Category::count(),
                'low_stock_products' => Product::where('stock_quantity', '<=', 10)->count(),
                'out_of_stock_products' => Product::where('stock_quantity', 0)->count(),
            ];
        });
    }

    /**
     * Clear dashboard stats cache
     */
    public function clearDashboardStats(): void
    {
        Cache::forget(self::STATS_CACHE_KEY);
    }

    /**
     * Get cached product data with relationships
     */
    public function getProductWithRelations(int $productId): ?Product
    {
        $cacheKey = "product_with_relations_{$productId}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($productId) {
            return Product::with(['brand', 'category', 'images'])
                ->find($productId);
        });
    }

    /**
     * Clear product cache
     */
    public function clearProductCache(int $productId): void
    {
        Cache::forget("product_with_relations_{$productId}");
    }

    /**
     * Get cached popular products
     */
    public function getPopularProducts(int $limit = 10)
    {
        $cacheKey = "popular_products_{$limit}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($limit) {
            return Product::active()
                ->inStock()
                ->showInHomepage()
                ->bestseller()
                ->orderByDisplay()
                ->limit($limit)
                ->with(['brand', 'category', 'images'])
                ->get();
        });
    }

    /**
     * Get cached homepage products
     */
    public function getHomepageProducts(): array
    {
        $cacheKey = 'homepage_products';
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            return [
                'featured' => Product::active()
                    ->inStock()
                    ->showInHomepage()
                    ->featured()
                    ->orderByDisplay()
                    ->limit(8)
                    ->with(['brand', 'category', 'images'])
                    ->get(),
                'latest' => Product::active()
                    ->inStock()
                    ->showInHomepage()
                    ->newArrival()
                    ->orderByDisplay()
                    ->limit(12)
                    ->with(['brand', 'category', 'images'])
                    ->get(),
                'popular' => Product::active()
                    ->inStock()
                    ->showInHomepage()
                    ->bestseller()
                    ->orderByDisplay()
                    ->limit(8)
                    ->with(['brand', 'category', 'images'])
                    ->get(),
            ];
        });
    }

    /**
     * Clear all product-related caches
     */
    public function clearAllProductCaches(): void
    {
        $keys = [
            self::NAVIGATION_CACHE_KEY,
            self::STATS_CACHE_KEY,
            'homepage_products',
        ];

        foreach ($keys as $key) {
            Cache::forget($key);
        }

        // Clear popular products cache for different limits
        for ($i = 5; $i <= 20; $i += 5) {
            Cache::forget("popular_products_{$i}");
        }
    }

    /**
     * Warm up essential caches
     */
    public function warmUpCaches(): void
    {
        $this->getSiteSettings();
        $this->getNavigationData();
        $this->getDashboardStats();
        $this->getPopularProducts();
        $this->getHomepageProducts();
    }

    /**
     * Clear all application caches
     */
    public function clearAllCaches(): void
    {
        Cache::flush();
    }

    /**
     * Get cached brands
     */
    public function getBrands()
    {
        return Cache::remember('cached_brands', self::CACHE_TTL, function () {
            return Brand::where('is_active', true)
                ->orderBy('name')
                ->get();
        });
    }

    /**
     * Get cached categories
     */
    public function getCategories()
    {
        return Cache::remember('cached_categories', self::CACHE_TTL, function () {
            return Category::where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        });
    }

    /**
     * Get cached brand models
     */
    public function getBrandModels(int $brandId)
    {
        $cacheKey = "brand_models_{$brandId}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($brandId) {
            return CarModel::where('brand_id', $brandId)
                ->withCount(['products' => function ($query) {
                    $query->where('is_active', true);
                }])
                ->orderBy('name')
                ->get();
        });
    }

    /**
     * Get cached filter options
     */
    public function getFilterOptions(int $brandId = null, int $categoryId = null): array
    {
        $cacheKey = "filter_options_{$brandId}_{$categoryId}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($brandId, $categoryId) {
            $query = Product::where('is_active', true);
            
            if ($brandId) {
                $query->where('brand_id', $brandId);
            }
            
            if ($categoryId) {
                $query->where('category_id', $categoryId);
            }
            
            $priceStats = $query->selectRaw('MIN(price) as min_price, MAX(price) as max_price')->first();
            
            // Get models based on brand filter with products count
            $modelsQuery = CarModel::withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }]);
            if ($brandId) {
                $modelsQuery->where('brand_id', $brandId);
            }
            $models = $modelsQuery->orderBy('name')->get();
            
            // Create price range object
            $priceRange = (object) [
                'min_price' => $priceStats->min_price ?? 0,
                'max_price' => $priceStats->max_price ?? 1000,
            ];
            
            return [
                'brands' => Brand::where('is_active', true)
                    ->withCount(['products' => function ($query) {
                        $query->where('is_active', true);
                    }])
                    ->orderBy('name')
                    ->get(),
                'categories' => Category::where('is_active', true)
                    ->withCount(['products' => function ($query) {
                        $query->where('is_active', true);
                    }])
                    ->orderBy('sort_order')
                    ->get(),
                'models' => $models,
                'price_range' => $priceRange,
            ];
        });
    }

    /**
     * Get cache statistics
     */
    public function getCacheStats(): array
    {
        $keys = [
            self::SETTINGS_CACHE_KEY,
            self::NAVIGATION_CACHE_KEY,
            self::STATS_CACHE_KEY,
        ];

        $stats = [];
        foreach ($keys as $key) {
            $stats[$key] = Cache::has($key);
        }

        return $stats;
    }
}