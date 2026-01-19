<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ShippingMethod extends Model
{
    protected $fillable = [
        'name', 'description', 'base_cost', 'cost_per_kg',
        'estimated_days', 'is_active', 'zones'
    ];

    protected $casts = [
        'zones' => 'array',
        'is_active' => 'boolean',
        'base_cost' => 'decimal:2',
        'cost_per_kg' => 'decimal:2',
        'estimated_days' => 'integer',
    ];

    // Relations
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function shippingZones(): BelongsToMany
    {
        return $this->belongsToMany(ShippingZone::class, 'shipping_method_zones')
            ->withPivot('additional_cost', 'is_active')
            ->withTimestamps();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Helper methods
    public function calculateShippingCost(float $weight = 0): float
    {
        return $this->base_cost + ($weight * $this->cost_per_kg);
    }

    public function calculateShippingCostForZone(ShippingZone $zone, float $weight = 0): float
    {
        $baseCost = $this->calculateShippingCost($weight);
        
        // Get additional cost from pivot table
        $pivot = $this->shippingZones()->where('shipping_zone_id', $zone->id)->first();
        if ($pivot) {
            $baseCost += $pivot->pivot->additional_cost ?? 0;
        }
        
        return $baseCost;
    }

    public function isAvailableForZone(ShippingZone $zone): bool
    {
        if (!$this->is_active || !$zone->is_active) {
            return false;
        }

        $pivot = $this->shippingZones()->where('shipping_zone_id', $zone->id)->first();
        return $pivot && ($pivot->pivot->is_active ?? true);
    }

    public function getAvailableZones(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->shippingZones()
            ->where('shipping_zones.is_active', true)
            ->wherePivot('is_active', true)
            ->get();
    }

    public static function getAvailableMethodsForZone(ShippingZone $zone): \Illuminate\Database\Eloquent\Collection
    {
        return self::active()
            ->whereHas('shippingZones', function ($query) use ($zone) {
                $query->where('shipping_zone_id', $zone->id)
                      ->where('shipping_zones.is_active', true)
                      ->where('shipping_method_zones.is_active', true);
            })
            ->get();
    }
}
