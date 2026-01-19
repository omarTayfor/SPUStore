<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarGeneration extends Model
{
    protected $fillable = [
        'brand_id',
        'model_id', 
        'generation_years',
        'generation_display'
    ];

    /**
     * العلاقة مع العلامة التجارية
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * العلاقة مع موديل السيارة
     */
    public function model(): BelongsTo
    {
        return $this->belongsTo(CarModel::class, 'model_id');
    }

    /**
     * الحصول على أجيال السيارات لعلامة تجارية معينة
     */
    public static function getByBrand($brandId)
    {
        return self::where('brand_id', $brandId)
                   ->with('model')
                   ->orderBy('generation_years')
                   ->get();
    }

    /**
     * الحصول على أجيال السيارات لموديل معين
     */
    public static function getByModel($modelId)
    {
        return self::where('model_id', $modelId)
                   ->orderBy('generation_years')
                   ->get();
    }

    /**
     * العلاقة مع المنتجات
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'generation_id');
    }
}
