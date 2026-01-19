<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    /**
     * Get models for a specific brand
     */
    public function getModels($brandId)
    {
        try {
            // Get models from car_models table
            $models = DB::table('car_models')
                ->where('brand_id', $brandId)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json($models);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load models'], 500);
        }
    }

    /**
     * Get years for a specific model
     */
    public function getYears($modelId)
    {
        try {
            $years = collect();
            
            // Check if car_generations table exists
            if (DB::getSchemaBuilder()->hasTable('car_generations')) {
                $generations = DB::table('car_generations')
                    ->where('model_id', $modelId)
                    ->pluck('generation_years');
                
                foreach ($generations as $yearRange) {
                    $years = $years->merge($this->parseYearRange($yearRange));
                }
            }
            
            // Also get years from products table
            $productionYears = DB::table('products')
                ->where('model_id', $modelId)
                ->whereNotNull('production_years')
                ->where('production_years', '!=', '')
                ->pluck('production_years');
            
            foreach ($productionYears as $yearRange) {
                $years = $years->merge($this->parseYearRange($yearRange));
            }
            
            $years = $years->unique()->filter()->sort()->reverse()->values();

            return response()->json($years);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load years'], 500);
        }
    }
    
    /**
     * Parse year range string into individual years
     */
    private function parseYearRange($yearRange)
    {
        $years = collect();
        
        // Parse year ranges like "2010-2015" or single years like "2020"
        if (strpos($yearRange, '-') !== false) {
            $parts = explode('-', $yearRange);
            $startYear = (int) trim($parts[0]);
            $endYear = (int) trim($parts[1]);
            
            if ($startYear > 0 && $endYear > 0 && $startYear <= $endYear) {
                for ($year = $startYear; $year <= $endYear; $year++) {
                    $years->push($year);
                }
            }
        } else {
            $year = (int) trim($yearRange);
            if ($year > 0) {
                $years->push($year);
            }
        }
        
        return $years;
    }

    /**
     * Get all categories
     */
    public function getCategories()
    {
        try {
            $categories = Category::where('is_active', true)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json($categories);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load categories'], 500);
        }
    }

    /**
     * Get models by brand ID (alternative method)
     */
    public function getModelsByBrand($brandId)
    {
        return $this->getModels($brandId);
    }

    /**
     * Get years by model ID (alternative method)
     */
    public function getYearsByModel($modelId)
    {
        return $this->getYears($modelId);
    }

    /**
     * Search products with filters
     */
    public function searchProducts(Request $request)
    {
        try {
            $query = Product::with(['brand', 'category'])
                ->where('is_active', true);

            // Apply filters
            if ($request->filled('brand_id')) {
                $query->where('brand_id', $request->brand_id);
            }

            if ($request->filled('model_id')) {
                $query->where('model_id', $request->model_id);
            }

            if ($request->filled('year')) {
                $year = $request->year;
                $query->where(function($q) use ($year) {
                    $q->where('production_years', 'like', "%{$year}%")
                      ->orWhere('production_years', $year);
                });
            }

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
                });
            }

            $products = $query->paginate(12);

            return response()->json([
                'products' => $products->items(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Search failed'], 500);
        }
    }
}