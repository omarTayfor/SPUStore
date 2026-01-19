<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingZone extends Model
{
    protected $fillable = [
        'name',
        'description',
        'countries',
        'cities',
        'shipping_cost',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'countries' => 'array',
        'cities' => 'array',
        'is_active' => 'boolean',
        'shipping_cost' => 'decimal:2',
        'sort_order' => 'integer'
    ];

    // Relations
    public function shippingMethods(): BelongsToMany
    {
        return $this->belongsToMany(ShippingMethod::class, 'shipping_method_zones')
            ->withPivot('additional_cost', 'estimated_days')
            ->withTimestamps();
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // Helper methods
    public function hasCountry(string $country): bool
    {
        return in_array($country, $this->countries ?? []);
    }

    public function hasCity(string $city): bool
    {
        return in_array($city, $this->cities ?? []);
    }

    public function isAvailableFor(string $country, string $city = null): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $hasCountry = $this->hasCountry($country);
        
        if ($city && !empty($this->cities)) {
            return $hasCountry && $this->hasCity($city);
        }

        return $hasCountry;
    }

    public function calculateShippingCost(float $weight = 0, ShippingMethod $method = null): float
    {
        $baseCost = $this->shipping_cost;
        
        if ($method) {
            // Get additional cost from pivot table if method is specified
            $pivot = $this->shippingMethods()->where('shipping_method_id', $method->id)->first();
            if ($pivot) {
                $baseCost += $pivot->pivot->additional_cost ?? 0;
            }
            
            // Add weight-based cost from shipping method
            $baseCost += $weight * $method->cost_per_kg;
        }

        return $baseCost;
    }

    public function getCountriesListAttribute(): string
    {
        return implode(', ', $this->countries ?? []);
    }

    public function getCitiesListAttribute(): string
    {
        return implode(', ', $this->cities ?? []);
    }

    public function getEstimatedDaysForMethod(ShippingMethod $method): int
    {
        $pivot = $this->shippingMethods()->where('shipping_method_id', $method->id)->first();
        
        if ($pivot && $pivot->pivot->estimated_days) {
            return $pivot->pivot->estimated_days;
        }

        return $method->estimated_days;
    }

    // Static methods for zone detection
    public static function detectZoneForLocation(string $country, string $city = null): ?self
    {
        $query = self::active();

        // First try to find zone with specific city
        if ($city) {
            $zoneWithCity = $query->get()->first(function ($zone) use ($country, $city) {
                return $zone->isAvailableFor($country, $city);
            });

            if ($zoneWithCity) {
                return $zoneWithCity;
            }
        }

        // Then try to find zone with just country
        return $query->get()->first(function ($zone) use ($country) {
            return $zone->hasCountry($country);
        });
    }

    public static function getAvailableZonesForCountry(string $country): \Illuminate\Database\Eloquent\Collection
    {
        return self::active()->get()->filter(function ($zone) use ($country) {
            return $zone->hasCountry($country);
        });
    }
}