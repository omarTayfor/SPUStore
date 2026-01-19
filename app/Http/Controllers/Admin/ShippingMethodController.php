<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ShippingMethodController extends Controller
{
    /**
     * Display a listing of shipping methods
     */
    public function index(Request $request): View
    {
        $query = ShippingMethod::query();

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sort by specified column
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        
        if (in_array($sortBy, ['name', 'base_cost', 'estimated_days', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('name', 'asc');
        }

        $shippingMethods = $query->paginate(15)->withQueryString();

        return view('admin.shipping-methods.index', compact('shippingMethods'));
    }

    /**
     * Show the form for creating a new shipping method
     */
    public function create(): View
    {
        return view('admin.shipping-methods.create');
    }

    /**
     * Store a newly created shipping method
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|unique:shipping_methods,name',
            'description' => 'nullable|string|max:500',
            'base_cost' => 'required|numeric|min:0|max:9999.99',
            'cost_per_kg' => 'required|numeric|min:0|max:999.99',
            'estimated_days' => 'required|integer|min:1|max:365',
            'is_active' => 'boolean',
            'zones' => 'nullable|array',
            'zones.*.name' => 'required_with:zones|string|max:100',
            'zones.*.countries' => 'required_with:zones|array',
            'zones.*.countries.*' => 'string|max:100',
            'zones.*.cities' => 'nullable|array',
            'zones.*.cities.*' => 'string|max:100',
            'zones.*.additional_cost' => 'nullable|numeric|min:0|max:999.99',
        ], [
            'name.required' => 'اسم طريقة الشحن مطلوب',
            'name.unique' => 'اسم طريقة الشحن موجود مسبقاً',
            'base_cost.required' => 'التكلفة الأساسية مطلوبة',
            'base_cost.numeric' => 'التكلفة الأساسية يجب أن تكون رقماً',
            'base_cost.min' => 'التكلفة الأساسية لا يمكن أن تكون أقل من صفر',
            'cost_per_kg.required' => 'تكلفة الكيلوجرام مطلوبة',
            'cost_per_kg.numeric' => 'تكلفة الكيلوجرام يجب أن تكون رقماً',
            'estimated_days.required' => 'المدة المتوقعة مطلوبة',
            'estimated_days.integer' => 'المدة المتوقعة يجب أن تكون رقماً صحيحاً',
            'estimated_days.min' => 'المدة المتوقعة لا يمكن أن تكون أقل من يوم واحد',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        
        // Process zones data
        if (isset($data['zones']) && is_array($data['zones'])) {
            $processedZones = [];
            foreach ($data['zones'] as $zone) {
                if (!empty($zone['name']) && !empty($zone['countries'])) {
                    $processedZones[] = [
                        'name' => $zone['name'],
                        'countries' => array_filter($zone['countries']),
                        'cities' => isset($zone['cities']) ? array_filter($zone['cities']) : [],
                        'additional_cost' => $zone['additional_cost'] ?? 0,
                    ];
                }
            }
            $data['zones'] = $processedZones;
        } else {
            $data['zones'] = [];
        }

        $data['is_active'] = $request->has('is_active');

        ShippingMethod::create($data);

        return redirect()->route('admin.shipping-methods.index')
            ->with('success', 'تم إنشاء طريقة الشحن بنجاح');
    }

    /**
     * Display the specified shipping method
     */
    public function show(ShippingMethod $shippingMethod): View
    {
        // Get orders count for this shipping method
        $ordersCount = $shippingMethod->orders()->count();
        
        // Get recent orders using this shipping method
        $recentOrders = $shippingMethod->orders()
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.shipping-methods.show', compact('shippingMethod', 'ordersCount', 'recentOrders'));
    }

    /**
     * Show the form for editing the specified shipping method
     */
    public function edit(ShippingMethod $shippingMethod): View
    {
        return view('admin.shipping-methods.edit', compact('shippingMethod'));
    }

    /**
     * Update the specified shipping method
     */
    public function update(Request $request, ShippingMethod $shippingMethod): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('shipping_methods', 'name')->ignore($shippingMethod->id)
            ],
            'description' => 'nullable|string|max:500',
            'base_cost' => 'required|numeric|min:0|max:9999.99',
            'cost_per_kg' => 'required|numeric|min:0|max:999.99',
            'estimated_days' => 'required|integer|min:1|max:365',
            'is_active' => 'boolean',
            'zones' => 'nullable|array',
            'zones.*.name' => 'required_with:zones|string|max:100',
            'zones.*.countries' => 'required_with:zones|array',
            'zones.*.countries.*' => 'string|max:100',
            'zones.*.cities' => 'nullable|array',
            'zones.*.cities.*' => 'string|max:100',
            'zones.*.additional_cost' => 'nullable|numeric|min:0|max:999.99',
        ], [
            'name.required' => 'اسم طريقة الشحن مطلوب',
            'name.unique' => 'اسم طريقة الشحن موجود مسبقاً',
            'base_cost.required' => 'التكلفة الأساسية مطلوبة',
            'base_cost.numeric' => 'التكلفة الأساسية يجب أن تكون رقماً',
            'cost_per_kg.required' => 'تكلفة الكيلوجرام مطلوبة',
            'cost_per_kg.numeric' => 'تكلفة الكيلوجرام يجب أن تكون رقماً',
            'estimated_days.required' => 'المدة المتوقعة مطلوبة',
            'estimated_days.integer' => 'المدة المتوقعة يجب أن تكون رقماً صحيحاً',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        
        // Process zones data
        if (isset($data['zones']) && is_array($data['zones'])) {
            $processedZones = [];
            foreach ($data['zones'] as $zone) {
                if (!empty($zone['name']) && !empty($zone['countries'])) {
                    $processedZones[] = [
                        'name' => $zone['name'],
                        'countries' => array_filter($zone['countries']),
                        'cities' => isset($zone['cities']) ? array_filter($zone['cities']) : [],
                        'additional_cost' => $zone['additional_cost'] ?? 0,
                    ];
                }
            }
            $data['zones'] = $processedZones;
        } else {
            $data['zones'] = [];
        }

        $data['is_active'] = $request->has('is_active');

        $shippingMethod->update($data);

        return redirect()->route('admin.shipping-methods.index')
            ->with('success', 'تم تحديث طريقة الشحن بنجاح');
    }

    /**
     * Remove the specified shipping method
     */
    public function destroy(ShippingMethod $shippingMethod): RedirectResponse
    {
        // Check if shipping method is used in any orders
        $ordersCount = $shippingMethod->orders()->count();
        
        if ($ordersCount > 0) {
            return redirect()->back()
                ->with('error', "لا يمكن حذف طريقة الشحن لأنها مستخدمة في {$ordersCount} طلب");
        }

        $shippingMethod->delete();

        return redirect()->route('admin.shipping-methods.index')
            ->with('success', 'تم حذف طريقة الشحن بنجاح');
    }

    /**
     * Toggle the active status of a shipping method
     */
    public function toggleStatus(ShippingMethod $shippingMethod): RedirectResponse
    {
        $shippingMethod->update([
            'is_active' => !$shippingMethod->is_active
        ]);

        $status = $shippingMethod->is_active ? 'تفعيل' : 'إلغاء تفعيل';
        
        return redirect()->back()
            ->with('success', "تم {$status} طريقة الشحن بنجاح");
    }

    /**
     * Calculate shipping cost for given weight and zone
     */
    public function calculateCost(Request $request, ShippingMethod $shippingMethod)
    {
        $weight = $request->get('weight', 0);
        $zone = $request->get('zone');
        
        $baseCost = $shippingMethod->calculateShippingCost($weight);
        
        // Add zone-specific cost if applicable
        $additionalCost = 0;
        if ($zone && $shippingMethod->zones) {
            foreach ($shippingMethod->zones as $zoneData) {
                if ($zoneData['name'] === $zone) {
                    $additionalCost = $zoneData['additional_cost'] ?? 0;
                    break;
                }
            }
        }
        
        $totalCost = $baseCost + $additionalCost;
        
        return response()->json([
            'base_cost' => $baseCost,
            'additional_cost' => $additionalCost,
            'total_cost' => $totalCost,
            'estimated_days' => $shippingMethod->estimated_days,
        ]);
    }

    /**
     * Get available zones for a shipping method
     */
    public function getZones(ShippingMethod $shippingMethod)
    {
        return response()->json([
            'zones' => $shippingMethod->zones ?? []
        ]);
    }

    /**
     * Bulk update shipping methods status
     */
    public function bulkUpdateStatus(Request $request): RedirectResponse
    {
        $request->validate([
            'shipping_method_ids' => 'required|array',
            'shipping_method_ids.*' => 'exists:shipping_methods,id',
            'status' => 'required|boolean'
        ]);

        $count = ShippingMethod::whereIn('id', $request->shipping_method_ids)
            ->update(['is_active' => $request->status]);

        $statusText = $request->status ? 'تفعيل' : 'إلغاء تفعيل';
        
        return redirect()->back()
            ->with('success', "تم {$statusText} {$count} طريقة شحن بنجاح");
    }
}