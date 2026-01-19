<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarGeneration;
use App\Models\CarModel;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CarGenerationController extends Controller
{
    /**
     * Display a listing of car generations
     */
    public function index(Request $request)
    {
        $query = CarGeneration::with(['brand', 'model']);
        
        // البحث
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('generation_years', 'like', "%{$search}%")
                  ->orWhere('generation_display', 'like', "%{$search}%")
                  ->orWhereHas('brand', function($brandQuery) use ($search) {
                      $brandQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('model', function($modelQuery) use ($search) {
                      $modelQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        // تصفية حسب البراند
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }
        
        // تصفية حسب الموديل
        if ($request->filled('model_id')) {
            $query->where('model_id', $request->model_id);
        }
        
        $generations = $query->orderBy('brand_id')
                           ->orderBy('model_id')
                           ->orderBy('generation_years')
                           ->paginate(15);
        
        $brands = Brand::active()->orderBy('name')->get();
        $models = CarModel::orderBy('name')->get();
        
        return view('admin.car-generations.index', compact('generations', 'brands', 'models'));
    }

    /**
     * Show the form for creating a new car generation
     */
    public function create()
    {
        $brands = Brand::active()->orderBy('name')->get();
        
        return view('admin.car-generations.create', compact('brands'));
    }

    /**
     * Store a newly created car generation
     */
    public function store(Request $request)
    {
        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'model_id' => 'required|exists:car_models,id',
            'start_year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'end_year' => 'required|integer|min:1900|max:' . (date('Y') + 5) . '|gte:start_year',
            'generation_name' => 'nullable|string|max:100',
        ]);

        $generationYears = $request->start_year . '-' . $request->end_year;
        
        // التحقق من عدم وجود جيل بنفس السنوات للموديل
        $exists = CarGeneration::where('brand_id', $request->brand_id)
                              ->where('model_id', $request->model_id)
                              ->where('generation_years', $generationYears)
                              ->exists();
        
        if ($exists) {
            return back()->withErrors(['generation_years' => 'يوجد جيل بنفس هذه السنوات للموديل المحدد'])
                        ->withInput();
        }

        // إنشاء النص المعروض
        $model = CarModel::find($request->model_id);
        $generationDisplay = $request->generation_name 
            ? $request->generation_name . ' (' . $generationYears . ')'
            : $model->name . ' (' . $generationYears . ')';

        CarGeneration::create([
            'brand_id' => $request->brand_id,
            'model_id' => $request->model_id,
            'generation_years' => $generationYears,
            'generation_display' => $generationDisplay,
        ]);

        return redirect()->route('admin.car-generations.index')
            ->with('success', 'تم إنشاء الجيل بنجاح');
    }

    /**
     * Display the specified car generation
     */
    public function show(CarGeneration $carGeneration)
    {
        $carGeneration->load(['brand', 'model', 'products']);
        
        return view('admin.car-generations.show', compact('carGeneration'));
    }

    /**
     * Show the form for editing the specified car generation
     */
    public function edit(CarGeneration $carGeneration)
    {
        $brands = Brand::active()->orderBy('name')->get();
        $models = CarModel::where('brand_id', $carGeneration->brand_id)->orderBy('name')->get();
        
        // استخراج سنة البداية والنهاية
        $years = explode('-', $carGeneration->generation_years);
        $carGeneration->start_year = $years[0] ?? '';
        $carGeneration->end_year = $years[1] ?? '';
        
        return view('admin.car-generations.edit', compact('carGeneration', 'brands', 'models'));
    }

    /**
     * Update the specified car generation
     */
    public function update(Request $request, CarGeneration $carGeneration)
    {
        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'model_id' => 'required|exists:car_models,id',
            'start_year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'end_year' => 'required|integer|min:1900|max:' . (date('Y') + 5) . '|gte:start_year',
            'generation_name' => 'nullable|string|max:100',
        ]);

        $generationYears = $request->start_year . '-' . $request->end_year;
        
        // التحقق من عدم وجود جيل بنفس السنوات للموديل (باستثناء الجيل الحالي)
        $exists = CarGeneration::where('brand_id', $request->brand_id)
                              ->where('model_id', $request->model_id)
                              ->where('generation_years', $generationYears)
                              ->where('id', '!=', $carGeneration->id)
                              ->exists();
        
        if ($exists) {
            return back()->withErrors(['generation_years' => 'يوجد جيل بنفس هذه السنوات للموديل المحدد'])
                        ->withInput();
        }

        // إنشاء النص المعروض
        $model = CarModel::find($request->model_id);
        $generationDisplay = $request->generation_name 
            ? $request->generation_name . ' (' . $generationYears . ')'
            : $model->name . ' (' . $generationYears . ')';

        $carGeneration->update([
            'brand_id' => $request->brand_id,
            'model_id' => $request->model_id,
            'generation_years' => $generationYears,
            'generation_display' => $generationDisplay,
        ]);

        return redirect()->route('admin.car-generations.index')
            ->with('success', 'تم تحديث الجيل بنجاح');
    }

    /**
     * Remove the specified car generation
     */
    public function destroy(CarGeneration $carGeneration)
    {
        // التحقق من وجود منتجات مرتبطة
        if ($carGeneration->products()->count() > 0) {
            return redirect()->route('admin.car-generations.index')
                ->with('error', 'لا يمكن حذف الجيل لأنه مرتبط بمنتجات');
        }

        $carGeneration->delete();

        return redirect()->route('admin.car-generations.index')
            ->with('success', 'تم حذف الجيل بنجاح');
    }

    /**
     * Get generations for a specific model (AJAX)
     */
    public function getByModel(CarModel $carModel)
    {
        $generations = $carModel->generations()
                               ->orderBy('generation_years')
                               ->get(['id', 'generation_years', 'generation_display']);
        
        return response()->json($generations);
    }
}