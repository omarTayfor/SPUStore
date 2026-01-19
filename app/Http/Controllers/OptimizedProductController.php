<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class OptimizedProductController extends Controller
{
    /**
     * عرض المنتجات مع تحسين الأداء
     */
    public function index(Request $request)
    {
        $cacheKey = 'products_index_' . md5(serialize($request->all()));
        
        return Cache::remember($cacheKey, 1800, function () use ($request) {
            $query = Product::query()
                ->select([
                    'products.id',
                    'products.name',
                    'products.slug',
                    'products.price',
                    'products.stock_quantity',
                    'products.is_active',
                    'brands.name as brand_name',
                    'categories.name as category_name'
                ])
                ->join('brands', 'products.brand_id', '=', 'brands.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->where('products.is_active', true);

            // تطبيق الفلاتر بكفاءة
            if ($request->filled('category_id')) {
                $query->where('products.category_id', $request->category_id);
            }

            if ($request->filled('brand_id')) {
                $query->where('products.brand_id', $request->brand_id);
            }

            if ($request->filled('min_price')) {
                $query->where('products.price', '>=', $request->min_price);
            }

            if ($request->filled('max_price')) {
                $query->where('products.price', '<=', $request->max_price);
            }

            if ($request->filled('search')) {
                $query->where(function($q) use ($request) {
                    $q->where('products.name', 'LIKE', '%' . $request->search . '%')
                      ->orWhere('products.description', 'LIKE', '%' . $request->search . '%')
                      ->orWhere('brands.name', 'LIKE', '%' . $request->search . '%');
                });
            }

            return $query->orderBy('products.created_at', 'desc')
                        ->paginate(20);
        });
    }

    /**
     * عرض تفاصيل المنتج مع تحسين الأداء
     */
    public function show(string $sku)
    {
        $cacheKey = 'product_show_' . $sku;
        
        return Cache::remember($cacheKey, 3600, function () use ($sku) {
            $product = Product::where('sku', $sku)->first();
            
            if (!$product) {
                return null;
            }
            
            // تحميل العلاقات بكفاءة
            $product->load([
                'brand', 
                'model', 
                'category', 
                'images' => function($query) {
                    $query->orderBy('sort_order');
                }
            ]);

            // الحصول على المنتجات ذات الصلة بكفاءة
            $relatedProducts = Product::query()
                ->select([
                    'products.id',
                    'products.name',
                    'products.slug',
                    'products.price',
                    'products.stock_quantity',
                    'brands.name as brand_name',
                    'categories.name as category_name'
                ])
                ->join('brands', 'products.brand_id', '=', 'brands.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->where('products.brand_id', $product->brand_id)
                ->where('products.category_id', $product->category_id)
                ->where('products.id', '!=', $product->id)
                ->where('products.is_active', true)
                ->where('products.stock_quantity', '>', 0)
                ->limit(4)
                ->get();

            return [
                'product' => $product,
                'related_products' => $relatedProducts
            ];
        });
    }

    /**
     * البحث المحسن
     */
    public function search(Request $request)
    {
        $cacheKey = 'products_search_' . md5($request->get('q', ''));
        
        return Cache::remember($cacheKey, 900, function () use ($request) {
            $query = $request->get('q', '');
            
            if (empty($query)) {
                return collect();
            }

            return Product::query()
                ->select([
                    'products.id',
                    'products.name',
                    'products.slug',
                    'products.price',
                    'products.stock_quantity',
                    'brands.name as brand_name',
                    'categories.name as category_name'
                ])
                ->join('brands', 'products.brand_id', '=', 'brands.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->where('products.is_active', true)
                ->where(function($q) use ($query) {
                    $q->where('products.name', 'LIKE', '%' . $query . '%')
                      ->orWhere('products.description', 'LIKE', '%' . $query . '%')
                      ->orWhere('products.sku', 'LIKE', '%' . $query . '%')
                      ->orWhere('brands.name', 'LIKE', '%' . $query . '%')
                      ->orWhere('categories.name', 'LIKE', '%' . $query . '%');
                })
                ->orderBy('products.created_at', 'desc')
                ->limit(50)
                ->get();
        });
    }

    /**
     * الحصول على الفئات مع تحسين الأداء
     */
    public function categories()
    {
        return Cache::remember('categories_list', 7200, function () {
            return Category::query()
                ->select(['id', 'name', 'slug', 'description'])
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        });
    }

    /**
     * الحصول على العلامات التجارية مع تحسين الأداء
     */
    public function brands()
    {
        return Cache::remember('brands_list', 7200, function () {
            return Brand::query()
                ->select(['id', 'name', 'slug', 'description'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        });
    }

    /**
     * إحصائيات المنتجات المحسنة
     */
    public function stats()
    {
        return Cache::remember('products_stats', 1800, function () {
            return [
                'total_products' => Product::where('is_active', true)->count(),
                'in_stock_products' => Product::where('is_active', true)->where('stock_quantity', '>', 0)->count(),
                'out_of_stock_products' => Product::where('is_active', true)->where('stock_quantity', '=', 0)->count(),
                'total_categories' => Category::where('is_active', true)->count(),
                'total_brands' => Brand::where('is_active', true)->count(),
            ];
        });
    }

    /**
     * المنتجات المميزة مع تحسين الأداء
     */
    public function featured()
    {
        return Cache::remember('featured_products', 3600, function () {
            return Product::query()
                ->select([
                    'products.id',
                    'products.name',
                    'products.slug',
                    'products.price',
                    'products.stock_quantity',
                    'brands.name as brand_name',
                    'categories.name as category_name'
                ])
                ->join('brands', 'products.brand_id', '=', 'brands.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->where('products.is_active', true)
                ->where('products.stock_quantity', '>', 0)
                ->orderBy('products.created_at', 'desc')
                ->limit(8)
                ->get();
        });
    }

    /**
     * تنظيف التخزين المؤقت
     */
    public function clearCache()
    {
        Cache::forget('products_index_*');
        Cache::forget('product_show_*');
        Cache::forget('products_search_*');
        Cache::forget('categories_list');
        Cache::forget('brands_list');
        Cache::forget('products_stats');
        Cache::forget('featured_products');
        
        return response()->json(['message' => 'تم تنظيف التخزين المؤقت بنجاح']);
    }
}
