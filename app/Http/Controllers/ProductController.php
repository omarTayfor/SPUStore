<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Category;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }
    /**
     * Display products by brand
     */
    public function byBrand(Request $request, string $brandSlug): View
    {
        $brand = Brand::where('slug', $brandSlug)->firstOrFail();
        
        $query = Product::query()
            ->with(['brand', 'model', 'category', 'primaryImage'])
            ->where('brand_id', $brand->id);
        
        // Apply filters
        $this->applyFilters($query, $request);
        
        // Apply sorting
        $this->applySorting($query, $request);
        
        // Get paginated results
        $products = $query->active()->showInCategory()->paginate(12)->withQueryString();
        
        // Get filter options for sidebar
        $filterOptions = $this->getFilterOptions($request, $brand);
        
        return view('products.brand', compact('products', 'brand', 'filterOptions'));
    }

    /**
     * Display products by category
     */
    public function byCategory(Request $request, string $categorySlug): View
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        
        $query = Product::query()
            ->with(['brand', 'model', 'category', 'primaryImage'])
            ->where('category_id', $category->id);
        
        // Apply filters
        $this->applyFilters($query, $request);
        
        // Apply sorting
        $this->applySorting($query, $request);
        
        // Get paginated results
        $products = $query->active()->showInCategory()->paginate(12)->withQueryString();
        
        // Get filter options for sidebar
        $filterOptions = $this->getFilterOptions($request, null, $category);
        
        return view('products.category', compact('products', 'category', 'filterOptions'));
    }

    /**
     * Display all products with filters
     */
    public function index(Request $request)
    {
        $query = Product::query()
            ->with(['brand', 'model', 'category', 'images' => function($q) {
                $q->orderBy('sort_order');
            }]);
        
        // Apply filters if provided
        $this->applyFilters($query, $request);
        
        // Apply sorting
        $this->applySorting($query, $request);
        
        // Get paginated results with active products only
        $products = $query->active()->paginate(12)->withQueryString();
        
        // Get filter options for sidebar
        $filterOptions = $this->getFilterOptions($request);
        
        return view('products.index', compact('products', 'filterOptions'));
    }

    /**
     * Display the specified product
     */
    public function show(string $sku)
    {
        $product = Product::where('sku', $sku)->first();
        
        if (!$product) {
            // If product not found, redirect to products index with a message
            return redirect()->route('products.index')
                ->with('error', "Product with SKU '{$sku}' not found. Browse our available products below.");
        }
        
        // Load relationships
        $product->load([
            'brand', 
            'model', 
            'category', 
            'images' => function($query) {
                $query->orderBy('sort_order');
            }
        ]);

        // Get related products (same brand and category, excluding current product)
        $relatedProducts = Product::with(['brand', 'model', 'category', 'primaryImage'])
            ->where('brand_id', $product->brand_id)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->inStock()
            ->showInCategory()
            ->limit(4)
            ->get();

        // If not enough related products from same brand/category, get from same brand
        if ($relatedProducts->count() < 4) {
            $additionalProducts = Product::with(['brand', 'model', 'category', 'primaryImage'])
                ->where('brand_id', $product->brand_id)
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $relatedProducts->pluck('id'))
                ->active()
                ->inStock()
                ->showInCategory()
                ->limit(4 - $relatedProducts->count())
                ->get();
            
            $relatedProducts = $relatedProducts->merge($additionalProducts);
        }

        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * AJAX endpoint for filtering products without page reload
     */
    public function ajax(Request $request): JsonResponse
    {
        $query = Product::query()->with(['brand', 'model', 'category', 'primaryImage']);
        
        // Apply brand filter if specified
        if ($request->filled('brand_slug')) {
            $brand = Brand::where('slug', $request->get('brand_slug'))->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }

        // Apply category filter if specified
        if ($request->filled('category_slug')) {
            $category = Category::where('slug', $request->get('category_slug'))->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }
        
        // Apply other filters
        $this->applyFilters($query, $request);
        
        // Apply sorting
        $this->applySorting($query, $request);
        
        // Get paginated results
        $products = $query->active()->showInCategory()->paginate(12)->withQueryString();
        
        // Return JSON response with products and pagination
        return response()->json([
            'products' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
                'from' => $products->firstItem(),
                'to' => $products->lastItem(),
                'links' => $products->links()->render()
            ],
            'has_results' => $products->count() > 0
        ]);
    }

    /**
     * Apply filters to the query
     */
    private function applyFilters($query, Request $request): void
    {
        // Model filter - handle both model_id and model slug
        if ($request->filled('model_id')) {
            $query->where('model_id', $request->get('model_id'));
        } elseif ($request->filled('model')) {
            // Handle model slug from navbar dropdown
            $model = CarModel::where('slug', $request->get('model'))->first();
            if ($model) {
                $query->where('model_id', $model->id);
            }
        }

        // Category filter (when not already filtered by category)
        if ($request->filled('category_id') && !$request->filled('category_slug')) {
            $query->where('category_id', $request->get('category_id'));
        }

        // Year filter
        if ($request->filled('year')) {
            $year = $request->get('year');
            $query->where('production_years', 'LIKE', "%{$year}%");
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->get('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->get('max_price'));
        }

        // Stock filter
        if ($request->filled('in_stock') && $request->get('in_stock') == '1') {
            $query->where('stock_quantity', '>', 0);
        }

        // Text search within filtered results
        if ($request->filled('q')) {
            $searchTerm = $request->get('q');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('sku', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%");
            });
        }
    }

    /**
     * Apply sorting to the query
     */
    private function applySorting($query, Request $request): void
    {
        $sortBy = $request->get('sort_by', 'newest');

        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'popularity':
                // Order by stock quantity as popularity indicator
                $query->orderBy('stock_quantity', 'desc')
                      ->orderBy('created_at', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
    }

    /**
     * Get filter options for sidebar using cached data
     */
    private function getFilterOptions(Request $request, ?Brand $brand = null, ?Category $category = null): array
    {
        // Use cached filter options
        $filterOptions = $this->cacheService->getFilterOptions(
            $brand?->id, 
            $category?->id
        );

        // Ensure models is always a collection
        if (!isset($filterOptions['models'])) {
            $filterOptions['models'] = collect();
        }

        // Get available years (this is dynamic based on current filters)
        $baseQuery = Product::query()->active();
        if ($brand) {
            $baseQuery->where('brand_id', $brand->id);
        }
        if ($category) {
            $baseQuery->where('category_id', $category->id);
        }

        $years = $baseQuery
            ->selectRaw('DISTINCT production_years')
            ->whereNotNull('production_years')
            ->pluck('production_years')
            ->flatMap(function ($yearRange) {
                // Extract individual years from ranges like "2013-2019"
                if (preg_match('/(\d{4})-(\d{4})/', $yearRange, $matches)) {
                    return range($matches[1], $matches[2]);
                } elseif (preg_match('/(\d{4})/', $yearRange, $matches)) {
                    return [$matches[1]];
                }
                return [];
            })
            ->unique()
            ->sort()
            ->values();

        // Handle current model filter (both model_id and model slug)
        $currentFilters = $request->only([
            'model_id', 'model', 'category_id', 'year', 
            'min_price', 'max_price', 'in_stock', 'q'
        ]);
        
        // If model slug is provided, convert it to model_id for consistency
        if ($request->filled('model') && !$request->filled('model_id')) {
            $model = CarModel::where('slug', $request->get('model'))->first();
            if ($model) {
                $currentFilters['model_id'] = $model->id;
            }
        }

        return array_merge($filterOptions, [
            'years' => $years,
            'current_filters' => $currentFilters
        ]);
    }

    /**
     * AJAX endpoint to check for product updates
     */
    public function refreshData(Request $request): JsonResponse
    {
        try {
            // Check if there have been any recent product updates
            // You can implement your own logic here based on your needs
            
            $lastUpdate = cache('products_last_update', now()->subHour());
            $hasUpdates = Product::where('updated_at', '>', $lastUpdate)->exists();
            
            if ($hasUpdates) {
                // Update the cache timestamp
                cache(['products_last_update' => now()], now()->addHour());
            }
            
            return response()->json([
                'success' => true,
                'updated' => $hasUpdates,
                'timestamp' => now()->toISOString(),
                'message' => $hasUpdates ? 'Products updated' : 'No updates'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to check for updates',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * AJAX endpoint to get product data
     */
    public function getProductData(Request $request, $id): JsonResponse
    {
        try {
            $product = Product::with(['brand', 'model', 'category'])
                ->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'brand' => $product->brand->name ?? 'N/A',
                    'stock' => $product->stock_quantity,
                    'updated_at' => $product->updated_at->toISOString()
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Product not found'
            ], 404);
        }
    }}
