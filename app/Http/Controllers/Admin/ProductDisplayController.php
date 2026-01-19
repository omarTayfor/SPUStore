<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductDisplayController extends Controller
{
    /**
     * Display the product display management page
     */
    public function index(Request $request)
    {
        $query = Product::with(['brand', 'category', 'images']);

        // Apply filters
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('sku', 'LIKE', '%' . $request->search . '%');
            });
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('display_type')) {
            switch ($request->display_type) {
                case 'featured':
                    $query->where('is_featured', true);
                    break;
                case 'bestseller':
                    $query->where('is_bestseller', true);
                    break;
                case 'new_arrival':
                    $query->where('is_new_arrival', true);
                    break;
                case 'homepage':
                    $query->where('show_in_homepage', true);
                    break;
                case 'category':
                    $query->where('show_in_category', true);
                    break;
                case 'search':
                    $query->where('show_in_search', true);
                    break;
            }
        }

        $products = $query->orderBy('display_order', 'asc')
                         ->orderBy('created_at', 'desc')
                         ->paginate(20);

        $brands = Brand::active()->orderBy('name')->get();
        $categories = Category::active()->orderBy('name')->get();

        return view('admin.products.display', compact('products', 'brands', 'categories'));
    }

    /**
     * Update product display settings
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'show_in_homepage' => 'boolean',
            'show_in_category' => 'boolean',
            'show_in_search' => 'boolean',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_new_arrival' => 'boolean',
            'display_order' => 'nullable|integer|min:0',
        ]);

        $product->update([
            'show_in_homepage' => $request->boolean('show_in_homepage'),
            'show_in_category' => $request->boolean('show_in_category'),
            'show_in_search' => $request->boolean('show_in_search'),
            'is_featured' => $request->boolean('is_featured'),
            'is_bestseller' => $request->boolean('is_bestseller'),
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'display_order' => $validated['display_order'] ?? $product->display_order,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث إعدادات العرض بنجاح'
        ]);
    }

    /**
     * Bulk update display settings
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
            'action' => 'required|in:show_homepage,hide_homepage,show_category,hide_category,show_search,hide_search,set_featured,unset_featured,set_bestseller,unset_bestseller,set_new_arrival,unset_new_arrival',
        ]);

        $products = Product::whereIn('id', $validated['product_ids']);

        switch ($validated['action']) {
            case 'show_homepage':
                $products->update(['show_in_homepage' => true]);
                break;
            case 'hide_homepage':
                $products->update(['show_in_homepage' => false]);
                break;
            case 'show_category':
                $products->update(['show_in_category' => true]);
                break;
            case 'hide_category':
                $products->update(['show_in_category' => false]);
                break;
            case 'show_search':
                $products->update(['show_in_search' => true]);
                break;
            case 'hide_search':
                $products->update(['show_in_search' => false]);
                break;
            case 'set_featured':
                $products->update(['is_featured' => true]);
                break;
            case 'unset_featured':
                $products->update(['is_featured' => false]);
                break;
            case 'set_bestseller':
                $products->update(['is_bestseller' => true]);
                break;
            case 'unset_bestseller':
                $products->update(['is_bestseller' => false]);
                break;
            case 'set_new_arrival':
                $products->update(['is_new_arrival' => true]);
                break;
            case 'unset_new_arrival':
                $products->update(['is_new_arrival' => false]);
                break;
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث إعدادات العرض للمنتجات المحددة بنجاح'
        ]);
    }
}