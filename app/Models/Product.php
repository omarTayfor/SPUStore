<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'description',
        'description_ar',
        'price',
        'sale_price',
        'cost_price',
        'sku',
        'brand_id',
        'model_id',
        'generation_id',
        'category_id',
        'production_years',
        'stock_quantity',
        'min_stock_level',
        'is_active',
        'show_in_homepage',
        'show_in_category',
        'show_in_search',
        'is_featured',
        'is_bestseller',
        'is_new_arrival',
        'display_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'min_stock_level' => 'integer',
        'is_active' => 'boolean',
        'show_in_homepage' => 'boolean',
        'show_in_category' => 'boolean',
        'show_in_search' => 'boolean',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_new_arrival' => 'boolean',
        'display_order' => 'integer',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    /**
     * Get the brand that owns this product
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the car model that this product fits
     */
    public function model(): BelongsTo
    {
        return $this->belongsTo(CarModel::class, 'model_id');
    }

    /**
     * Get the category this product belongs to
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the car generation that this product fits
     */
    public function generation(): BelongsTo
    {
        return $this->belongsTo(CarGeneration::class, 'generation_id');
    }

    /**
     * Get all images for this product
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * Get the primary image for this product
     */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * Get all cart items for this product
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Get all wishlist items for this product
     */
    public function wishlistItems(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Scope to get only active products
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get products in stock
     */
    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    /**
     * Scope to get products by brand
     */
    public function scopeByBrand($query, $brandId)
    {
        return $query->where('brand_id', $brandId);
    }

    /**
     * Scope to get products by model
     */
    public function scopeByModel($query, $modelId)
    {
        return $query->where('model_id', $modelId);
    }

    /**
     * Scope to get products by category
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope to search products by name or SKU
     */
    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
              ->orWhere('name_ar', 'LIKE', "%{$term}%")
              ->orWhere('sku', 'LIKE', "%{$term}%")
              ->orWhere('description', 'LIKE', "%{$term}%")
              ->orWhere('description_ar', 'LIKE', "%{$term}%");
        });
    }

    /**
     * Get the localized name based on current locale
     * Use this method or the localized_name accessor
     */
    public function getLocalizedNameAttribute(): string
    {
        $locale = app()->getLocale();
        if ($locale === 'ar' && !empty($this->attributes['name_ar'] ?? null)) {
            return $this->attributes['name_ar'];
        }
        return $this->attributes['name'] ?? '';
    }

    /**
     * Get the localized description based on current locale
     * Use this method or the localized_description accessor
     */
    public function getLocalizedDescriptionAttribute(): ?string
    {
        $locale = app()->getLocale();
        if ($locale === 'ar' && !empty($this->attributes['description_ar'] ?? null)) {
            return $this->attributes['description_ar'];
        }
        return $this->attributes['description'] ?? null;
    }

    /**
     * Accessor for name - returns localized name automatically
     * This allows using $product->name and automatically get the right language
     */
    public function getNameAttribute($value)
    {
        $locale = app()->getLocale();
        if ($locale === 'ar' && !empty($this->attributes['name_ar'] ?? null)) {
            return $this->attributes['name_ar'];
        }
        return $value ?? $this->attributes['name'] ?? '';
    }

    /**
     * Accessor for description - returns localized description automatically
     */
    public function getDescriptionAttribute($value)
    {
        $locale = app()->getLocale();
        if ($locale === 'ar' && !empty($this->attributes['description_ar'] ?? null)) {
            return $this->attributes['description_ar'];
        }
        return $value ?? $this->attributes['description'] ?? null;
    }

    /**
     * Get the primary image URL or default image
     */
    public function getPrimaryImageUrlAttribute(): string
    {
        $primaryImage = $this->primaryImage()->first();
        return $primaryImage ? $primaryImage->image_url : asset('images/no-image.svg');
    }

    /**
     * Get the primary image URL for API responses
     */
    public function getPrimaryImagePathAttribute(): ?string
    {
        $primaryImage = $this->primaryImage()->first();
        return $primaryImage ? $primaryImage->image_url : null;
    }

    /**
     * Check if product is in stock
     */
    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 2) . ' ' . (app()->getLocale() == 'ar' ? 'ر.س' : 'SAR');
    }

    /**
     * Scope to get products that should show in homepage
     */
    public function scopeShowInHomepage($query)
    {
        return $query->where('show_in_homepage', true);
    }

    /**
     * Scope to get products that should show in category pages
     */
    public function scopeShowInCategory($query)
    {
        return $query->where('show_in_category', true);
    }

    /**
     * Scope to get products that should show in search results
     */
    public function scopeShowInSearch($query)
    {
        return $query->where('show_in_search', true);
    }

    /**
     * Scope to get featured products
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope to get bestseller products
     */
    public function scopeBestseller($query)
    {
        return $query->where('is_bestseller', true);
    }

    /**
     * Scope to get new arrival products
     */
    public function scopeNewArrival($query)
    {
        return $query->where('is_new_arrival', true);
    }

    /**
     * Scope to order by display order
     */
    public function scopeOrderByDisplay($query)
    {
        return $query->orderBy('display_order', 'asc')->orderBy('created_at', 'desc');
    }

    /**
     * Get the route key for the model
     */
    public function getRouteKeyName(): string
    {
        return 'sku';
    }
}