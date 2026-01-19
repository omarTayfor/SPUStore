<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CarModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CarModelController extends Controller
{
    /**
     * Display a listing of car models
     */
    public function index(Request $request)
    {
        $query = CarModel::with('brand')->withCount('products');

        // Filter by brand if specified
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('brand', function($brandQuery) use ($search) {
                      $brandQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $models = $query->withCount(['products', 'generations'])->orderBy('name')->paginate(15);
        $brands = Brand::active()->orderBy('name')->get();

        return view('admin.car-models.index', compact('models', 'brands'));
    }

    /**
     * Show the form for creating a new car model
     */
    public function create(Request $request)
    {
        $brands = Brand::active()->orderBy('name')->get();
        $selectedBrandId = $request->get('brand_id');
        
        return view('admin.car-models.create', compact('brands', 'selectedBrandId'));
    }

    /**
     * Store a newly created car model
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'brand_id' => 'required|exists:brands,id',
        ]);

        $slug = Str::slug($request->name);
        
        // Ensure unique slug within the brand
        $originalSlug = $slug;
        $counter = 1;
        while (CarModel::where('brand_id', $request->brand_id)->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        CarModel::create([
            'name' => $request->name,
            'slug' => $slug,
            'brand_id' => $request->brand_id,
        ]);

        return redirect()->route('admin.car-models.index')
            ->with('success', 'تم إنشاء الموديل بنجاح');
    }

    /**
     * Display the specified car model
     */
    public function show(CarModel $carModel)
    {
        $carModel->load(['brand', 'products', 'generations']);
        
        return view('admin.car-models.show', compact('carModel'));
    }

    /**
     * Show the form for editing the specified car model
     */
    public function edit(CarModel $carModel)
    {
        $brands = Brand::active()->orderBy('name')->get();
        $carModel->load('generations');
        
        return view('admin.car-models.edit', compact('carModel', 'brands'));
    }

    /**
     * Update the specified car model
     */
    public function update(Request $request, CarModel $carModel)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'brand_id' => 'required|exists:brands,id',
        ]);

        $slug = Str::slug($request->name);
        
        // Ensure unique slug within the brand (excluding current model)
        $originalSlug = $slug;
        $counter = 1;
        while (CarModel::where('brand_id', $request->brand_id)
                      ->where('slug', $slug)
                      ->where('id', '!=', $carModel->id)
                      ->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $carModel->update([
            'name' => $request->name,
            'slug' => $slug,
            'brand_id' => $request->brand_id,
        ]);

        return redirect()->route('admin.car-models.index')
            ->with('success', 'تم تحديث الموديل بنجاح');
    }

    /**
     * Remove the specified car model
     */
    public function destroy(CarModel $carModel)
    {
        // Check if model has products
        if ($carModel->products()->count() > 0) {
            return redirect()->route('admin.car-models.index')
                ->with('error', 'لا يمكن حذف الموديل لأنه مرتبط بمنتجات');
        }

        $carModel->delete();

        return redirect()->route('admin.car-models.index')
            ->with('success', 'تم حذف الموديل بنجاح');
    }

    /**
     * Get models for a specific brand (AJAX)
     */
    public function getByBrand(Brand $brand)
    {
        $models = $brand->models()->orderBy('name')->get(['id', 'name']);
        
        return response()->json($models);
    }
}