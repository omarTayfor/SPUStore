<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\User;

class OptimizedQueryService
{
    /**
     * Get products with optimized queries and caching
     */
    public function getProductsOptimized(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $cacheKey = 'products_' . md5(serialize($filters)) . '_page_' . request('page', 1);
        
        return Cache::remember($cacheKey, 1800, function () use ($filters, $perPage) {
            $query = Product::query()
                ->select([
                    'products.id',
                    'products.name',
                    'products.slug',
                    'products.price',
                    'products.stock_quantity',
                    'products.is_active',
                    'products.image',
                    'brands.name as brand_name',
                    'categories.name as category_name'
                ])
                ->join('brands', 'products.brand_id', '=', 'brands.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->where('products.is_active', true);

            // Apply filters efficiently
            if (!empty($filters['category_id'])) {
                $query->where('products.category_id', $filters['category_id']);
            }

            if (!empty($filters['brand_id'])) {
                $query->where('products.brand_id', $filters['brand_id']);
            }

            if (!empty($filters['min_price'])) {
                $query->where('products.price', '>=', $filters['min_price']);
            }

            if (!empty($filters['max_price'])) {
                $query->where('products.price', '<=', $filters['max_price']);
            }

            if (!empty($filters['in_stock'])) {
                $query->where('products.stock_quantity', '>', 0);
            }

            if (!empty($filters['search'])) {
                $query->where(function ($q) use ($filters) {
                    $q->where('products.name', 'LIKE', '%' . $filters['search'] . '%')
                      ->orWhere('products.description', 'LIKE', '%' . $filters['search'] . '%')
                      ->orWhere('brands.name', 'LIKE', '%' . $filters['search'] . '%');
                });
            }

            // Optimize ordering
            $orderBy = $filters['sort'] ?? 'created_at';
            $orderDirection = $filters['direction'] ?? 'desc';
            
            switch ($orderBy) {
                case 'price':
                    $query->orderBy('products.price', $orderDirection);
                    break;
                case 'name':
                    $query->orderBy('products.name', $orderDirection);
                    break;
                case 'stock':
                    $query->orderBy('products.stock_quantity', $orderDirection);
                    break;
                default:
                    $query->orderBy('products.created_at', $orderDirection);
            }

            return $query->paginate($perPage);
        });
    }

    /**
     * Get product details with all relationships optimized
     */
    public function getProductDetails(int $productId): ?Product
    {
        return Cache::remember("product_details_{$productId}", 3600, function () use ($productId) {
            return Product::with([
                'brand:id,name,slug',
                'category:id,name,slug',
                'images' => function ($query) {
                    $query->select('id', 'product_id', 'image_path', 'is_primary')
                          ->orderBy('is_primary', 'desc');
                }
            ])->find($productId);
        });
    }

    /**
     * Get dashboard statistics with optimized queries
     */
    public function getDashboardStats(): array
    {
        return Cache::remember('dashboard_stats', 1800, function () {
            // Use single query with subqueries for better performance
            $stats = DB::select("
                SELECT 
                    (SELECT COUNT(*) FROM products WHERE is_active = 1) as active_products,
                    (SELECT COUNT(*) FROM products WHERE stock_quantity <= 10 AND is_active = 1) as low_stock_products,
                    (SELECT COUNT(*) FROM products WHERE stock_quantity = 0 AND is_active = 1) as out_of_stock_products,
                    (SELECT COUNT(*) FROM brands WHERE is_active = 1) as active_brands,
                    (SELECT COUNT(*) FROM categories WHERE is_active = 1) as active_categories,
                    (SELECT COUNT(*) FROM users WHERE created_at >= CURDATE()) as new_users_today
            ")[0];

            return (array) $stats;
        });
    }

    /**
     * Get top selling products with optimized query
     */
    public function getTopSellingProducts(int $limit = 10): Collection
    {
        return Cache::remember("top_selling_products_{$limit}", 3600, function () use ($limit) {
            return Product::select([
                    'products.id',
                    'products.name',
                    'products.slug',
                    'products.price',
                    'products.image',
                    'brands.name as brand_name',
                    DB::raw('COALESCE(SUM(order_items.quantity), 0) as total_sold')
                ])
                ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                ->leftJoin('orders', function ($join) {
                    $join->on('order_items.order_id', '=', 'orders.id')
                         ->where('orders.status', '!=', 'cancelled');
                })
                ->join('brands', 'products.brand_id', '=', 'brands.id')
                ->where('products.is_active', true)
                ->groupBy([
                    'products.id',
                    'products.name',
                    'products.slug',
                    'products.price',
                    'products.image',
                    'brands.name'
                ])
                ->orderBy('total_sold', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Get products by category with optimized query
     */
    public function getProductsByCategory(int $categoryId, int $limit = 12): Collection
    {
        return Cache::remember("products_category_{$categoryId}_{$limit}", 1800, function () use ($categoryId, $limit) {
            return Product::select([
                    'id', 'name', 'slug', 'price', 'stock_quantity', 'image'
                ])
                ->where('category_id', $categoryId)
                ->where('is_active', true)
                ->where('stock_quantity', '>', 0)
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Get products by brand with optimized query
     */
    public function getProductsByBrand(int $brandId, int $limit = 12): Collection
    {
        return Cache::remember("products_brand_{$brandId}_{$limit}", 1800, function () use ($brandId, $limit) {
            return Product::select([
                    'id', 'name', 'slug', 'price', 'stock_quantity', 'image'
                ])
                ->where('brand_id', $brandId)
                ->where('is_active', true)
                ->where('stock_quantity', '>', 0)
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Search products with full-text search optimization
     */
    public function searchProducts(string $query, int $perPage = 20): LengthAwarePaginator
    {
        $cacheKey = 'search_' . md5($query) . '_page_' . request('page', 1);
        
        return Cache::remember($cacheKey, 900, function () use ($query, $perPage) {
            // Use MATCH AGAINST for better full-text search performance
            return Product::select([
                    'products.id',
                    'products.name',
                    'products.slug',
                    'products.price',
                    'products.stock_quantity',
                    'products.image',
                    'brands.name as brand_name',
                    'categories.name as category_name',
                    DB::raw("MATCH(products.name, products.description) AGAINST(? IN NATURAL LANGUAGE MODE) as relevance")
                ])
                ->join('brands', 'products.brand_id', '=', 'brands.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->whereRaw("MATCH(products.name, products.description) AGAINST(? IN NATURAL LANGUAGE MODE)", [$query])
                ->orWhere('products.name', 'LIKE', '%' . $query . '%')
                ->orWhere('brands.name', 'LIKE', '%' . $query . '%')
                ->where('products.is_active', true)
                ->orderBy('relevance', 'desc')
                ->orderBy('products.created_at', 'desc')
                ->paginate($perPage);
        });
    }

    /**
     * Get related products with optimized query
     */
    public function getRelatedProducts(Product $product, int $limit = 6): Collection
    {
        return Cache::remember("related_products_{$product->id}_{$limit}", 3600, function () use ($product, $limit) {
            return Product::select([
                    'id', 'name', 'slug', 'price', 'image'
                ])
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->where('is_active', true)
                ->where('stock_quantity', '>', 0)
                ->inRandomOrder()
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Get user order history with optimized query
     */
    public function getUserOrderHistory(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return Cache::remember("user_orders_{$userId}_page_" . request('page', 1), 1800, function () use ($userId, $perPage) {
            return DB::table('orders')
                ->select([
                    'orders.id',
                    'orders.order_number',
                    'orders.status',
                    'orders.total_amount',
                    'orders.created_at',
                    DB::raw('COUNT(order_items.id) as items_count')
                ])
                ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.user_id', $userId)
                ->groupBy([
                    'orders.id',
                    'orders.order_number',
                    'orders.status',
                    'orders.total_amount',
                    'orders.created_at'
                ])
                ->orderBy('orders.created_at', 'desc')
                ->paginate($perPage);
        });
    }

    /**
     * Clear specific cache keys
     */
    public function clearCache(string $pattern): void
    {
        // This would require a more sophisticated cache tagging system
        // For now, we'll clear common cache keys
        $keys = [
            'dashboard_stats',
            'products_*',
            'top_selling_products_*',
            'search_*'
        ];

        foreach ($keys as $key) {
            if (str_contains($key, '*')) {
                // In production, you'd want to use cache tags or a more sophisticated method
                continue;
            }
            Cache::forget($key);
        }
    }
}