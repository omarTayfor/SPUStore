<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ShippingCalculatorService;
use App\Models\ShippingZone;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ShippingController extends Controller
{
    protected ShippingCalculatorService $shippingCalculator;

    public function __construct(ShippingCalculatorService $shippingCalculator)
    {
        $this->shippingCalculator = $shippingCalculator;
    }

    /**
     * Calculate shipping cost for a location
     */
    public function calculate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'country' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'weight' => 'nullable|numeric|min:0|max:1000',
            'shipping_method_id' => 'nullable|exists:shipping_methods,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        $country = $request->input('country');
        $city = $request->input('city');
        $weight = $request->input('weight', 0);
        $shippingMethodId = $request->input('shipping_method_id');

        try {
            $result = $this->shippingCalculator->calculateShippingCostForLocation(
                $country,
                $city,
                $weight,
                $shippingMethodId
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في حساب تكلفة الشحن',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get available shipping zones for a country
     */
    public function getZonesForCountry(Request $request, string $country): JsonResponse
    {
        try {
            $zones = $this->shippingCalculator->getAvailableZonesForCountry($country);

            return response()->json([
                'success' => true,
                'zones' => $zones->map(function ($zone) {
                    return [
                        'id' => $zone->id,
                        'name' => $zone->name,
                        'description' => $zone->description,
                        'shipping_cost' => $zone->shipping_cost,
                        'cities' => $zone->cities,
                        'countries' => $zone->countries,
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب مناطق الشحن',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get available shipping methods for a zone
     */
    public function getMethodsForZone(Request $request, int $zoneId): JsonResponse
    {
        try {
            $zone = ShippingZone::find($zoneId);

            if (!$zone) {
                return response()->json([
                    'success' => false,
                    'message' => 'منطقة الشحن غير موجودة',
                ], 404);
            }

            $methods = $this->shippingCalculator->getAvailableMethodsForZone($zone);

            return response()->json([
                'success' => true,
                'zone' => [
                    'id' => $zone->id,
                    'name' => $zone->name,
                    'shipping_cost' => $zone->shipping_cost,
                ],
                'methods' => $methods->map(function ($method) use ($zone) {
                    $pivot = $method->shippingZones()->where('shipping_zone_id', $zone->id)->first();
                    $additionalCost = $pivot ? ($pivot->pivot->additional_cost ?? 0) : 0;

                    return [
                        'id' => $method->id,
                        'name' => $method->name,
                        'description' => $method->description,
                        'base_cost' => $method->base_cost,
                        'cost_per_kg' => $method->cost_per_kg,
                        'estimated_days' => $method->estimated_days,
                        'additional_cost' => $additionalCost,
                        'total_base_cost' => $method->base_cost + $additionalCost,
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب طرق الشحن',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Validate shipping zone and method selection
     */
    public function validateSelection(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'zone_id' => 'required|exists:shipping_zones,id',
            'method_id' => 'required|exists:shipping_methods,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = $this->shippingCalculator->validateShippingSelection(
                $request->input('zone_id'),
                $request->input('method_id')
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في التحقق من اختيار الشحن',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get shipping cost breakdown
     */
    public function getBreakdown(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'zone_id' => 'required|exists:shipping_zones,id',
            'method_id' => 'required|exists:shipping_methods,id',
            'weight' => 'nullable|numeric|min:0|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $zone = ShippingZone::findOrFail($request->input('zone_id'));
            $method = ShippingMethod::findOrFail($request->input('method_id'));
            $weight = $request->input('weight', 0);

            $breakdown = $this->shippingCalculator->getShippingCostBreakdown($zone, $method, $weight);

            return response()->json([
                'success' => true,
                'breakdown' => $breakdown,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في حساب تفاصيل التكلفة',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get cheapest shipping option
     */
    public function getCheapest(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'country' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'weight' => 'nullable|numeric|min:0|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = $this->shippingCalculator->getCheapestShippingOption(
                $request->input('country'),
                $request->input('city'),
                $request->input('weight', 0)
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في البحث عن أرخص خيار شحن',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get fastest shipping option
     */
    public function getFastest(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'country' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'weight' => 'nullable|numeric|min:0|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = $this->shippingCalculator->getFastestShippingOption(
                $request->input('country'),
                $request->input('city'),
                $request->input('weight', 0)
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في البحث عن أسرع خيار شحن',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check if shipping is available for a location
     */
    public function checkAvailability(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'country' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $isAvailable = $this->shippingCalculator->isShippingAvailable(
                $request->input('country'),
                $request->input('city')
            );

            return response()->json([
                'success' => true,
                'available' => $isAvailable,
                'message' => $isAvailable ? 'الشحن متاح لهذا الموقع' : 'الشحن غير متاح لهذا الموقع',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في التحقق من توفر الشحن',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bulk calculate shipping for multiple items
     */
    public function bulkCalculate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.weight' => 'required|numeric|min:0|max:100',
            'items.*.quantity' => 'required|integer|min:1|max:100',
            'country' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صحيحة',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $result = $this->shippingCalculator->bulkCalculateShipping(
                $request->input('items'),
                $request->input('country'),
                $request->input('city')
            );

            return response()->json([
                'success' => true,
                'result' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في حساب تكلفة الشحن للعناصر المتعددة',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get shipping statistics
     */
    public function getStatistics(): JsonResponse
    {
        try {
            $stats = $this->shippingCalculator->getShippingStatistics();

            return response()->json([
                'success' => true,
                'statistics' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في جلب إحصائيات الشحن',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}