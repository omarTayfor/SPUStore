<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarModel extends Model
{
    use HasFactory;

    protected $table = 'car_models';

    protected $fillable = [
        'name',
        'slug',
        'brand_id',
    ];

    /**
     * Get the brand that owns this car model
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get all products for this car model
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'model_id');
    }

    /**
     * Get all generations for this car model
     */
    public function generations(): HasMany
    {
        return $this->hasMany(CarGeneration::class, 'model_id');
    }

    /**
     * Get the route key for the model
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}