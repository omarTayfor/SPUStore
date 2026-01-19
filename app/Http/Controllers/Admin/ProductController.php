<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CarModel;
use App\Models\CarGeneration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Store a newly created product
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'sku' => 'required|string|max:50|unique:products,sku',
            'brand_id' => 'required|exists:brands,id',
            'model_id' => 'nullable|exists:car_models,id',
            'generation_id' => 'nullable|exists:car_generations,id',
            'category_id' => 'required|exists:categories,id',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_level' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'show_in_homepage' => 'boolean',
            'show_in_category' => 'boolean',
            'show_in_search' => 'boolean',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_new_arrival' => 'boolean',
            'display_order' => 'nullable|integer|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Create the product
        $product = Product::create([
            'name' => $validated['name'],
            'name_ar' => $validated['name_ar'] ?? null,
            'description' => $validated['description'] ?? null,
            'description_ar' => $validated['description_ar'] ?? null,
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'cost_price' => $validated['cost_price'] ?? null,
            'sku' => $validated['sku'],
            'brand_id' => $validated['brand_id'],
            'model_id' => $validated['model_id'],
            'generation_id' => $validated['generation_id'],
            'category_id' => $validated['category_id'],
            'stock_quantity' => $validated['stock_quantity'],
            'min_stock_level' => $validated['min_stock_level'] ?? 5,
            'is_active' => $request->boolean('is_active', true),
            'show_in_homepage' => $request->boolean('show_in_homepage', true),
            'show_in_category' => $request->boolean('show_in_category', true),
            'show_in_search' => $request->boolean('show_in_search', true),
            'is_featured' => $request->boolean('is_featured', false),
            'is_bestseller' => $request->boolean('is_bestseller', false),
            'is_new_arrival' => $request->boolean('is_new_arrival', false),
            'display_order' => $validated['display_order'] ?? 0,
        ]);

        // Handle image uploads
        if ($request->hasFile('images')) {
            $this->handleImageUploads($product, $request->file('images'));
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', __('تم إنشاء المنتج بنجاح'));
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(Product $product)
    {
        $brands = Brand::active()->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        
        // Load the product with its relationships
        $product->load(['brand', 'model', 'generation', 'category', 'images']);
        
        return view('admin.products.edit', compact('product', 'brands', 'categories'));
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'sku' => ['required', 'string', 'max:50', Rule::unique('products')->ignore($product->id)],
            'brand_id' => 'required|exists:brands,id',
            'model_id' => 'nullable|exists:car_models,id',
            'generation_id' => 'nullable|exists:car_generations,id',
            'category_id' => 'required|exists:categories,id',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_level' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'show_in_homepage' => 'boolean',
            'show_in_category' => 'boolean',
            'show_in_search' => 'boolean',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_new_arrival' => 'boolean',
            'display_order' => 'nullable|integer|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'exists:product_images,id'
        ]);

        // Update the product
        $product->update([
            'name' => $validated['name'],
            'name_ar' => $validated['name_ar'] ?? null,
            'description' => $validated['description'] ?? null,
            'description_ar' => $validated['description_ar'] ?? null,
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'cost_price' => $validated['cost_price'] ?? null,
            'sku' => $validated['sku'],
            'brand_id' => $validated['brand_id'],
            'model_id' => $validated['model_id'],
            'generation_id' => $validated['generation_id'],
            'category_id' => $validated['category_id'],
            'stock_quantity' => $validated['stock_quantity'],
            'min_stock_level' => $validated['min_stock_level'] ?? 5,
            'is_active' => $request->boolean('is_active', true),
            'show_in_homepage' => $request->boolean('show_in_homepage', true),
            'show_in_category' => $request->boolean('show_in_category', true),
            'show_in_search' => $request->boolean('show_in_search', true),
            'is_featured' => $request->boolean('is_featured', false),
            'is_bestseller' => $request->boolean('is_bestseller', false),
            'is_new_arrival' => $request->boolean('is_new_arrival', false),
            'display_order' => $validated['display_order'] ?? 0,
        ]);

        // Handle image removals
        if ($request->filled('remove_images')) {
            $this->removeImages($request->remove_images);
        }

        // Handle new image uploads
        if ($request->hasFile('images')) {
            $this->handleImageUploads($product, $request->file('images'));
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', __('تم تحديث المنتج بنجاح'));
    }

    /**
     * Remove the specified product
     */
    public function destroy(Product $product)
    {
        // Remove all product images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        // Delete the product
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', __('تم حذف المنتج بنجاح'));
    }

    /**
     * Toggle product status
     */
    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        $status = $product->is_active ? __('مفعل') : __('غير مفعل');
        
        return response()->json([
            'success' => true,
            'message' => __('تم تغيير حالة المنتج إلى') . ' ' . $status,
            'is_active' => $product->is_active
        ]);
    }

    /**
     * Get models for a specific brand (AJAX)
     */
    public function getModels($brandId)
    {
        $models = CarModel::where('brand_id', $brandId)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($models);
    }

    /**
     * Get generations for a specific model (AJAX)
     */
    public function getGenerations($modelId)
    {
        $generations = CarGeneration::where('model_id', $modelId)
            ->orderBy('generation_years')
            ->get(['id', 'generation_years', 'generation_display']);

        return response()->json($generations);
    }

    /**
     * Generate SKU based on brand, model, production years and product name (AJAX)
     * Format: [Brand][Model][Years][ProductName]
     * Example: Ford Taurus 2013-2019 Engine 3.5 Cyclone → FT1319E35C
     */
    public function generateSku(Request $request)
    {
        $brandId = $request->input('brand_id');
        $modelId = $request->input('model_id');
        $generationId = $request->input('generation_id');
        $partName = $request->input('part_name'); // تصحيح اسم المعامل
        
        if (!$brandId) {
            return response()->json(['error' => 'Brand ID is required'], 400);
        }

        $brand = Brand::find($brandId);
        if (!$brand) {
            return response()->json(['error' => 'Brand not found'], 404);
        }

        if (!$partName) {
            return response()->json(['error' => 'Part name is required'], 400);
        }

        // Start building SKU
        $sku = '';
        
        // 1. Brand code (first letter)
        $sku .= strtoupper(substr($brand->name, 0, 1));
        
        // 2. Model code (first letter if available)
        if ($modelId) {
            $model = CarModel::find($modelId);
            if ($model) {
                $sku .= strtoupper(substr($model->name, 0, 1));
            }
        }
        
        // 3. Generation years (extract numbers only)
        if ($generationId) {
            $generation = CarGeneration::find($generationId);
            if ($generation && $generation->generation_years) {
                // Extract years from format like "2013-2019"
                preg_match_all('/\d{4}/', $generation->generation_years, $matches);
                if (count($matches[0]) >= 2) {
                    $startYear = substr($matches[0][0], -2); // Last 2 digits of start year
                    $endYear = substr($matches[0][1], -2);   // Last 2 digits of end year
                    $sku .= $startYear . $endYear;
                } elseif (count($matches[0]) == 1) {
                    $year = substr($matches[0][0], -2); // Last 2 digits
                    $sku .= $year . $year; // Use same year twice if only one year
                }
            }
        }
        
        // 4. Product name code (first letter of each significant word)
        if ($partName) {
            // Clean product name and extract significant words
            $cleanName = preg_replace('/[^\w\s]/', '', $partName);
            $words = explode(' ', $cleanName);
            
            foreach ($words as $word) {
                $word = trim($word);
                if (strlen($word) > 0 && !in_array(strtolower($word), ['and', 'or', 'the', 'a', 'an', 'of', 'in', 'on', 'at', 'to', 'for', 'with'])) {
                    // Take first letter of significant words, or first 2 letters if it's a number
                    if (is_numeric($word)) {
                        $sku .= substr($word, 0, min(2, strlen($word)));
                    } else {
                        $sku .= strtoupper(substr($word, 0, 1));
                    }
                }
            }
        }
        
        // Ensure minimum length and maximum length
        if (strlen($sku) < 4) {
            $sku = str_pad($sku, 4, '0', STR_PAD_RIGHT);
        }
        
        if (strlen($sku) > 15) {
            $sku = substr($sku, 0, 15);
        }
        
        // Ensure uniqueness by adding random suffix if needed
        $originalSku = $sku;
        $counter = 1;
        while (Product::where('sku', $sku)->exists()) {
            if ($counter <= 99) {
                $sku = $originalSku . str_pad($counter, 2, '0', STR_PAD_LEFT);
            } else {
                // Use timestamp for uniqueness if counter gets too high
                $sku = $originalSku . substr(time(), -3);
                break;
            }
            $counter++;
        }

        return response()->json(['sku' => $sku]);
    }

    /**
     * Handle image uploads for a product
     */
    private function handleImageUploads(Product $product, array $images)
    {
        foreach ($images as $index => $image) {
            $filename = time() . '_' . $index . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('products', $filename, 'public');

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'is_primary' => $index === 0 && $product->images()->count() === 0,
                'sort_order' => $product->images()->count() + $index
            ]);
        }
    }

    /**
     * Remove specified images
     */
    private function removeImages(array $imageIds)
    {
        $images = ProductImage::whereIn('id', $imageIds)->get();
        
        foreach ($images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }
    }
}