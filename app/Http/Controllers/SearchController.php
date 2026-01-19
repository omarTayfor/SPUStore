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

class SearchController extends Controller
{
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }
    /**
     * Display search results
     */
    public function index(Request $request): View
    {
        $query = Product::query()->with(['brand', 'model', 'category', 'primaryImage']);
        
        // Apply search filters
        $this->applyFilters($query, $request);
        
        // Apply sorting
        $this->applySorting($query, $request);
        
        // Get paginated results
        $products = $query->active()->showInSearch()->paginate(12)->withQueryString();
        
        // Get filter options for sidebar
        $filterOptions = $this->getFilterOptions($request);
        
        return view('products.search', compact('products', 'filterOptions'));
    }

    /**
     * AJAX search for filtering without page reload
     */
    public function ajax(Request $request): JsonResponse
    {
        $query = Product::query()->with(['brand', 'model', 'category', 'primaryImage']);
        
        // Apply search filters
        $this->applyFilters($query, $request);
        
        // Apply sorting
        $this->applySorting($query, $request);
        
        // Get paginated results
        $products = $query->active()->showInSearch()->paginate(12)->withQueryString();
        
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
            ],
            'has_results' => $products->count() > 0
        ]);
    }

    /**
     * Get search suggestions for autocomplete
     */
    public function suggestions(Request $request): JsonResponse
    {
        $term = $request->get('q', '');
        
        if (strlen($term) < 2) {
            return response()->json([]);
        }
        
        $suggestions = [];
        
        // Product name suggestions
        $productSuggestions = Product::active()
            ->showInSearch()
            ->where('name', 'LIKE', "%{$term}%")
            ->limit(5)
            ->pluck('name')
            ->map(function ($name) {
                return [
                    'type' => 'product',
                    'text' => $name,
                    'value' => $name
                ];
            });
        
        // Brand suggestions
        $brandSuggestions = Brand::where('name', 'LIKE', "%{$term}%")
            ->limit(3)
            ->pluck('name')
            ->map(function ($name) {
                return [
                    'type' => 'brand',
                    'text' => $name,
                    'value' => $name
                ];
            });
        
        // Model suggestions
        $modelSuggestions = CarModel::where('name', 'LIKE', "%{$term}%")
            ->with('brand')
            ->limit(3)
            ->get()
            ->map(function ($model) {
                return [
                    'type' => 'model',
                    'text' => $model->brand->name . ' ' . $model->name,
                    'value' => $model->brand->name . ' ' . $model->name
                ];
            });
        
        $suggestions = $productSuggestions
            ->concat($brandSuggestions)
            ->concat($modelSuggestions)
            ->take(10);
        
        return response()->json($suggestions);
    }

    /**
     * Apply search and filter conditions to query
     */
    private function applyFilters($query, Request $request): void
    {
        // Text search
        if ($request->filled('q')) {
            $searchTerm = $request->get('q');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('sku', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('brand', function ($brandQuery) use ($searchTerm) {
                      $brandQuery->where('name', 'LIKE', "%{$searchTerm}%");
                  })
                  ->orWhereHas('model', function ($modelQuery) use ($searchTerm) {
                      $modelQuery->where('name', 'LIKE', "%{$searchTerm}%");
                  })
                  ->orWhereHas('category', function ($categoryQuery) use ($searchTerm) {
                      $categoryQuery->where('name', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }

        // Brand filter
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->get('brand_id'));
        }

        // Model filter
        if ($request->filled('model_id')) {
            $query->where('model_id', $request->get('model_id'));
        }

        // Category filter
        if ($request->filled('category_id')) {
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
    }

    /**
     * Apply sorting to query
     */
    private function applySorting($query, Request $request): void
    {
        $sortBy = $request->get('sort_by', 'relevance');
        $sortOrder = $request->get('sort_order', 'desc');

        switch ($sortBy) {
            case 'price':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'popularity':
                // Order by number of cart items (popularity indicator)
                $query->withCount('cartItems')
                      ->orderBy('cart_items_count', 'desc');
                break;
            case 'relevance':
            default:
                // Default relevance sorting (newest first)
                $query->orderBy('created_at', 'desc');
                break;
        }
    }

    /**
     * Get filter options for sidebar using cached data
     */
    private function getFilterOptions(Request $request): array
    {
        // Use cached filter options
        $filterOptions = $this->cacheService->getFilterOptions();

        // Get models based on selected brand
        $models = collect();
        if ($request->filled('brand_id')) {
            $models = $this->cacheService->getBrandModels($request->get('brand_id'));
        }

        return array_merge($filterOptions, [
            'models' => $models,
            'current_filters' => $request->only([
                'q', 'brand_id', 'model_id', 'category_id', 
                'year', 'min_price', 'max_price', 'in_stock'
            ])
        ]);
    }
}