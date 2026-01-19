<?php

namespace App\Services;

use App\Models\ShippingZone;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Support\Collection;

class ShippingCalculatorService
{
    /**
     * Calculate shipping cost for a customer based on their location
     */
    public function calculateShippingCostForCustomer(User $customer, float $weight = 0, ?int $shippingMethodId = null): array
    {
        // Get customer's location
        $country = $customer->country ?? 'السعودية'; // Default to Saudi Arabia
        $city = $customer->city;

        return $this->calculateShippingCostForLocation($country, $city, $weight, $shippingMethodId);
    }

    /**
     * Calculate shipping cost for a specific location
     */
    public function calculateShippingCostForLocation(string $country, ?string $city = null, float $weight = 0, ?int $shippingMethodId = null): array
    {
        // Detect the appropriate shipping zone
        $zone = ShippingZone::detectZoneForLocation($country, $city);

        if (!$zone) {
            return [
                'success' => false,
                'message' => 'لا توجد منطقة شحن متاحة لهذا الموقع',
                'zone' => null,
                'methods' => [],
                'total_cost' => 0,
            ];
        }

        // Get available shipping methods for this zone
        $availableMethods = ShippingMethod::getAvailableMethodsForZone($zone);

        if ($availableMethods->isEmpty()) {
            return [
                'success' => false,
                'message' => 'لا توجد طرق شحن متاحة لهذه المنطقة',
                'zone' => $zone,
                'methods' => [],
                'total_cost' => 0,
            ];
        }

        // Calculate costs for all available methods
        $methodsWithCosts = $availableMethods->map(function ($method) use ($zone, $weight) {
            $cost = $method->calculateShippingCostForZone($zone, $weight);
            
            return [
                'id' => $method->id,
                'name' => $method->name,
                'description' => $method->description,
                'base_cost' => $method->base_cost,
                'cost_per_kg' => $method->cost_per_kg,
                'estimated_days' => $method->estimated_days,
                'total_cost' => $cost,
                'zone_additional_cost' => $this->getZoneAdditionalCost($method, $zone),
                'weight_cost' => $weight * $method->cost_per_kg,
            ];
        });

        // If a specific method is requested, get its details
        $selectedMethod = null;
        $totalCost = 0;

        if ($shippingMethodId) {
            $selectedMethod = $methodsWithCosts->firstWhere('id', $shippingMethodId);
            $totalCost = $selectedMethod['total_cost'] ?? 0;
        } else {
            // Return the cheapest method as default
            $cheapestMethod = $methodsWithCosts->sortBy('total_cost')->first();
            $selectedMethod = $cheapestMethod;
            $totalCost = $cheapestMethod['total_cost'] ?? 0;
        }

        return [
            'success' => true,
            'message' => 'تم حساب تكلفة الشحن بنجاح',
            'zone' => [
                'id' => $zone->id,
                'name' => $zone->name,
                'base_cost' => $zone->shipping_cost,
                'countries' => $zone->countries,
                'cities' => $zone->cities,
            ],
            'methods' => $methodsWithCosts->toArray(),
            'selected_method' => $selectedMethod,
            'total_cost' => $totalCost,
            'weight' => $weight,
            'location' => [
                'country' => $country,
                'city' => $city,
            ],
        ];
    }

    /**
     * Get available shipping zones for a country
     */
    public function getAvailableZonesForCountry(string $country): Collection
    {
        return ShippingZone::getAvailableZonesForCountry($country);
    }

    /**
     * Get available shipping methods for a zone
     */
    public function getAvailableMethodsForZone(ShippingZone $zone): Collection
    {
        return ShippingMethod::getAvailableMethodsForZone($zone);
    }

    /**
     * Validate shipping zone and method combination
     */
    public function validateShippingSelection(int $zoneId, int $methodId): array
    {
        $zone = ShippingZone::find($zoneId);
        $method = ShippingMethod::find($methodId);

        if (!$zone || !$zone->is_active) {
            return [
                'valid' => false,
                'message' => 'منطقة الشحن غير صحيحة أو غير نشطة',
            ];
        }

        if (!$method || !$method->is_active) {
            return [
                'valid' => false,
                'message' => 'طريقة الشحن غير صحيحة أو غير نشطة',
            ];
        }

        if (!$method->isAvailableForZone($zone)) {
            return [
                'valid' => false,
                'message' => 'طريقة الشحن غير متاحة لهذه المنطقة',
            ];
        }

        return [
            'valid' => true,
            'message' => 'اختيار الشحن صحيح',
            'zone' => $zone,
            'method' => $method,
        ];
    }

    /**
     * Calculate shipping cost breakdown
     */
    public function getShippingCostBreakdown(ShippingZone $zone, ShippingMethod $method, float $weight = 0): array
    {
        $baseCost = $method->base_cost;
        $weightCost = $weight * $method->cost_per_kg;
        $zoneAdditionalCost = $this->getZoneAdditionalCost($method, $zone);
        $totalCost = $baseCost + $weightCost + $zoneAdditionalCost;

        return [
            'base_cost' => $baseCost,
            'weight_cost' => $weightCost,
            'zone_additional_cost' => $zoneAdditionalCost,
            'total_cost' => $totalCost,
            'weight' => $weight,
            'breakdown' => [
                'التكلفة الأساسية' => number_format($baseCost, 2) . ' ريال',
                'تكلفة الوزن (' . $weight . ' كجم)' => number_format($weightCost, 2) . ' ريال',
                'التكلفة الإضافية للمنطقة' => number_format($zoneAdditionalCost, 2) . ' ريال',
                'الإجمالي' => number_format($totalCost, 2) . ' ريال',
            ],
        ];
    }

    /**
     * Get the cheapest shipping option for a location
     */
    public function getCheapestShippingOption(string $country, ?string $city = null, float $weight = 0): array
    {
        $result = $this->calculateShippingCostForLocation($country, $city, $weight);
        
        if (!$result['success']) {
            return $result;
        }

        $cheapestMethod = collect($result['methods'])->sortBy('total_cost')->first();

        return [
            'success' => true,
            'zone' => $result['zone'],
            'method' => $cheapestMethod,
            'total_cost' => $cheapestMethod['total_cost'],
            'estimated_days' => $cheapestMethod['estimated_days'],
        ];
    }

    /**
     * Get the fastest shipping option for a location
     */
    public function getFastestShippingOption(string $country, ?string $city = null, float $weight = 0): array
    {
        $result = $this->calculateShippingCostForLocation($country, $city, $weight);
        
        if (!$result['success']) {
            return $result;
        }

        $fastestMethod = collect($result['methods'])->sortBy('estimated_days')->first();

        return [
            'success' => true,
            'zone' => $result['zone'],
            'method' => $fastestMethod,
            'total_cost' => $fastestMethod['total_cost'],
            'estimated_days' => $fastestMethod['estimated_days'],
        ];
    }

    /**
     * Get zone additional cost from pivot table
     */
    private function getZoneAdditionalCost(ShippingMethod $method, ShippingZone $zone): float
    {
        $pivot = $method->shippingZones()->where('shipping_zone_id', $zone->id)->first();
        return $pivot ? ($pivot->pivot->additional_cost ?? 0) : 0;
    }

    /**
     * Bulk calculate shipping costs for multiple items
     */
    public function bulkCalculateShipping(array $items, string $country, ?string $city = null): array
    {
        $totalWeight = 0;
        $itemsDetails = [];

        foreach ($items as $item) {
            $weight = $item['weight'] ?? 0;
            $quantity = $item['quantity'] ?? 1;
            $itemWeight = $weight * $quantity;
            $totalWeight += $itemWeight;

            $itemsDetails[] = [
                'name' => $item['name'] ?? 'منتج',
                'weight' => $weight,
                'quantity' => $quantity,
                'total_weight' => $itemWeight,
            ];
        }

        $shippingResult = $this->calculateShippingCostForLocation($country, $city, $totalWeight);

        return [
            'items' => $itemsDetails,
            'total_weight' => $totalWeight,
            'shipping' => $shippingResult,
        ];
    }

    /**
     * Check if shipping is available for a location
     */
    public function isShippingAvailable(string $country, ?string $city = null): bool
    {
        $zone = ShippingZone::detectZoneForLocation($country, $city);
        
        if (!$zone) {
            return false;
        }

        $availableMethods = ShippingMethod::getAvailableMethodsForZone($zone);
        
        return $availableMethods->isNotEmpty();
    }

    /**
     * Get shipping zones statistics
     */
    public function getShippingStatistics(): array
    {
        $totalZones = ShippingZone::count();
        $activeZones = ShippingZone::active()->count();
        $totalMethods = ShippingMethod::count();
        $activeMethods = ShippingMethod::active()->count();

        $zonesWithMethods = ShippingZone::active()
            ->whereHas('shippingMethods', function ($query) {
                $query->where('shipping_methods.is_active', true);
            })
            ->count();

        return [
            'total_zones' => $totalZones,
            'active_zones' => $activeZones,
            'total_methods' => $totalMethods,
            'active_methods' => $activeMethods,
            'zones_with_methods' => $zonesWithMethods,
            'coverage_percentage' => $activeZones > 0 ? round(($zonesWithMethods / $activeZones) * 100, 2) : 0,
        ];
    }
}