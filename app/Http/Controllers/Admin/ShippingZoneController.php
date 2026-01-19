<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingZone;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ShippingZoneController extends Controller
{
    /**
     * Display a listing of shipping zones
     */
    public function index(Request $request): View
    {
        $query = ShippingZone::query();

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Search by name or countries
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhereJsonContains('countries', $search);
            });
        }

        // Filter by country
        if ($request->filled('country')) {
            $query->whereJsonContains('countries', $request->country);
        }

        // Sort by specified column
        $sortBy = $request->get('sort_by', 'sort_order');
        $sortOrder = $request->get('sort_order', 'asc');
        
        if (in_array($sortBy, ['name', 'shipping_cost', 'sort_order', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->ordered();
        }

        $shippingZones = $query->paginate(15)->withQueryString();

        // Get unique countries for filter dropdown
        $allCountries = ShippingZone::whereNotNull('countries')
            ->get()
            ->pluck('countries')
            ->flatten()
            ->unique()
            ->sort()
            ->values();

        return view('admin.shipping-zones.index', compact('shippingZones', 'allCountries'));
    }

    /**
     * Show the form for creating a new shipping zone
     */
    public function create(): View
    {
        $shippingMethods = ShippingMethod::active()->get();
        return view('admin.shipping-zones.create', compact('shippingMethods'));
    }

    /**
     * Store a newly created shipping zone
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|unique:shipping_zones,name',
            'description' => 'nullable|string|max:500',
            'countries' => 'required|array|min:1',
            'countries.*' => 'required|string|max:100',
            'cities' => 'nullable|array',
            'cities.*' => 'string|max:100',
            'shipping_cost' => 'required|numeric|min:0|max:9999.99',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'shipping_methods' => 'nullable|array',
            'shipping_methods.*' => 'exists:shipping_methods,id',
            'additional_costs' => 'nullable|array',
            'additional_costs.*' => 'nullable|numeric|min:0|max:999.99',
            'estimated_days' => 'nullable|array',
            'estimated_days.*' => 'nullable|integer|min:1|max:365',
        ], [
            'name.required' => 'اسم المنطقة مطلوب',
            'name.unique' => 'اسم المنطقة موجود مسبقاً',
            'countries.required' => 'يجب تحديد دولة واحدة على الأقل',
            'countries.min' => 'يجب تحديد دولة واحدة على الأقل',
            'shipping_cost.required' => 'تكلفة الشحن مطلوبة',
            'shipping_cost.numeric' => 'تكلفة الشحن يجب أن تكون رقماً',
            'shipping_cost.min' => 'تكلفة الشحن لا يمكن أن تكون أقل من صفر',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        
        // Clean up arrays
        $data['countries'] = array_filter($data['countries']);
        $data['cities'] = array_filter($data['cities'] ?? []);
        $data['is_active'] = $request->has('is_active');
        
        // Set sort order if not provided
        if (!isset($data['sort_order'])) {
            $data['sort_order'] = ShippingZone::max('sort_order') + 1;
        }

        $shippingZone = ShippingZone::create($data);

        // Attach shipping methods with additional data
        if (!empty($data['shipping_methods'])) {
            $syncData = [];
            foreach ($data['shipping_methods'] as $index => $methodId) {
                $syncData[$methodId] = [
                    'additional_cost' => $data['additional_costs'][$index] ?? 0,
                    'estimated_days' => $data['estimated_days'][$index] ?? null,
                ];
            }
            $shippingZone->shippingMethods()->sync($syncData);
        }

        return redirect()->route('admin.shipping-zones.index')
            ->with('success', 'تم إنشاء منطقة الشحن بنجاح');
    }

    /**
     * Display the specified shipping zone
     */
    public function show(ShippingZone $shippingZone): View
    {
        // Load relationships
        $shippingZone->load(['shippingMethods', 'orders.user']);
        
        // Get orders count
        $ordersCount = $shippingZone->orders()->count();
        
        // Get recent orders
        $recentOrders = $shippingZone->orders()
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        // Get shipping methods statistics
        $methodsStats = [];
        foreach ($shippingZone->shippingMethods as $method) {
            $methodsStats[] = [
                'method' => $method,
                'additional_cost' => $method->pivot->additional_cost ?? 0,
                'estimated_days' => $method->pivot->estimated_days ?? $method->estimated_days,
                'orders_count' => $shippingZone->orders()->where('shipping_method_id', $method->id)->count(),
            ];
        }

        return view('admin.shipping-zones.show', compact(
            'shippingZone', 
            'ordersCount', 
            'recentOrders', 
            'methodsStats'
        ));
    }

    /**
     * Show the form for editing the specified shipping zone
     */
    public function edit(ShippingZone $shippingZone): View
    {
        $shippingZone->load('shippingMethods');
        $allShippingMethods = ShippingMethod::active()->get();
        
        return view('admin.shipping-zones.edit', compact('shippingZone', 'allShippingMethods'));
    }

    /**
     * Update the specified shipping zone
     */
    public function update(Request $request, ShippingZone $shippingZone): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('shipping_zones', 'name')->ignore($shippingZone->id)
            ],
            'description' => 'nullable|string|max:500',
            'countries' => 'required|array|min:1',
            'countries.*' => 'required|string|max:100',
            'cities' => 'nullable|array',
            'cities.*' => 'string|max:100',
            'shipping_cost' => 'required|numeric|min:0|max:9999.99',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'shipping_methods' => 'nullable|array',
            'shipping_methods.*' => 'exists:shipping_methods,id',
            'additional_costs' => 'nullable|array',
            'additional_costs.*' => 'nullable|numeric|min:0|max:999.99',
            'estimated_days' => 'nullable|array',
            'estimated_days.*' => 'nullable|integer|min:1|max:365',
        ], [
            'name.required' => 'اسم المنطقة مطلوب',
            'name.unique' => 'اسم المنطقة موجود مسبقاً',
            'countries.required' => 'يجب تحديد دولة واحدة على الأقل',
            'shipping_cost.required' => 'تكلفة الشحن مطلوبة',
            'shipping_cost.numeric' => 'تكلفة الشحن يجب أن تكون رقماً',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        
        // Clean up arrays
        $data['countries'] = array_filter($data['countries']);
        $data['cities'] = array_filter($data['cities'] ?? []);
        $data['is_active'] = $request->has('is_active');

        $shippingZone->update($data);

        // Update shipping methods relationships
        if (!empty($data['shipping_methods'])) {
            $syncData = [];
            foreach ($data['shipping_methods'] as $index => $methodId) {
                $syncData[$methodId] = [
                    'additional_cost' => $data['additional_costs'][$index] ?? 0,
                    'estimated_days' => $data['estimated_days'][$index] ?? null,
                ];
            }
            $shippingZone->shippingMethods()->sync($syncData);
        } else {
            $shippingZone->shippingMethods()->detach();
        }

        return redirect()->route('admin.shipping-zones.index')
            ->with('success', 'تم تحديث منطقة الشحن بنجاح');
    }

    /**
     * Remove the specified shipping zone
     */
    public function destroy(ShippingZone $shippingZone): RedirectResponse
    {
        // Check if zone is used in any orders
        $ordersCount = $shippingZone->orders()->count();
        
        if ($ordersCount > 0) {
            return redirect()->back()
                ->with('error', "لا يمكن حذف منطقة الشحن لأنها مستخدمة في {$ordersCount} طلب");
        }

        // Detach shipping methods
        $shippingZone->shippingMethods()->detach();
        
        $shippingZone->delete();

        return redirect()->route('admin.shipping-zones.index')
            ->with('success', 'تم حذف منطقة الشحن بنجاح');
    }

    /**
     * Toggle the active status of a shipping zone
     */
    public function toggleStatus(ShippingZone $shippingZone): RedirectResponse
    {
        $shippingZone->update([
            'is_active' => !$shippingZone->is_active
        ]);

        $status = $shippingZone->is_active ? 'تفعيل' : 'إلغاء تفعيل';
        
        return redirect()->back()
            ->with('success', "تم {$status} منطقة الشحن بنجاح");
    }

    /**
     * Calculate shipping cost for given location and weight
     */
    public function calculateCost(Request $request, ShippingZone $shippingZone)
    {
        $weight = $request->get('weight', 0);
        $methodId = $request->get('shipping_method_id');
        
        $baseCost = $shippingZone->shipping_cost;
        $totalCost = $baseCost;
        $estimatedDays = null;
        
        if ($methodId) {
            $method = ShippingMethod::find($methodId);
            if ($method) {
                $totalCost = $shippingZone->calculateShippingCost($weight, $method);
                $estimatedDays = $shippingZone->getEstimatedDaysForMethod($method);
            }
        }
        
        return response()->json([
            'zone_cost' => $baseCost,
            'total_cost' => $totalCost,
            'estimated_days' => $estimatedDays,
            'weight' => $weight,
        ]);
    }

    /**
     * Get zones for a specific country
     */
    public function getZonesForCountry(Request $request)
    {
        $country = $request->get('country');
        
        if (!$country) {
            return response()->json(['zones' => []]);
        }

        $zones = ShippingZone::getAvailableZonesForCountry($country);
        
        return response()->json([
            'zones' => $zones->map(function ($zone) {
                return [
                    'id' => $zone->id,
                    'name' => $zone->name,
                    'shipping_cost' => $zone->shipping_cost,
                    'cities' => $zone->cities,
                ];
            })
        ]);
    }

    /**
     * Detect zone for specific location
     */
    public function detectZone(Request $request)
    {
        $country = $request->get('country');
        $city = $request->get('city');
        
        $zone = ShippingZone::detectZoneForLocation($country, $city);
        
        if ($zone) {
            return response()->json([
                'zone' => [
                    'id' => $zone->id,
                    'name' => $zone->name,
                    'shipping_cost' => $zone->shipping_cost,
                    'countries' => $zone->countries,
                    'cities' => $zone->cities,
                ]
            ]);
        }

        return response()->json(['zone' => null]);
    }

    /**
     * Bulk update shipping zones status
     */
    public function bulkUpdateStatus(Request $request): RedirectResponse
    {
        $request->validate([
            'zone_ids' => 'required|array',
            'zone_ids.*' => 'exists:shipping_zones,id',
            'status' => 'required|boolean'
        ]);

        $count = ShippingZone::whereIn('id', $request->zone_ids)
            ->update(['is_active' => $request->status]);

        $statusText = $request->status ? 'تفعيل' : 'إلغاء تفعيل';
        
        return redirect()->back()
            ->with('success', "تم {$statusText} {$count} منطقة شحن بنجاح");
    }

    /**
     * Update sort order for zones
     */
    public function updateSortOrder(Request $request): RedirectResponse
    {
        $request->validate([
            'zone_ids' => 'required|array',
            'zone_ids.*' => 'exists:shipping_zones,id'
        ]);

        foreach ($request->zone_ids as $index => $zoneId) {
            ShippingZone::where('id', $zoneId)->update(['sort_order' => $index + 1]);
        }

        return redirect()->back()
            ->with('success', 'تم تحديث ترتيب المناطق بنجاح');
    }
}