<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Composite indexes for common queries
            $table->index(['brand_id', 'is_active'], 'idx_products_brand_active');
            $table->index(['category_id', 'is_active'], 'idx_products_category_active');
            $table->index(['model_id', 'is_active'], 'idx_products_model_active');
            $table->index(['is_active', 'stock_quantity'], 'idx_products_active_stock');
            $table->index(['is_active', 'created_at'], 'idx_products_active_created');
            $table->index(['price', 'is_active'], 'idx_products_price_active');
            
            // Full-text search index for product search
            $table->fullText(['name', 'description'], 'idx_products_search');
            
            // Index for production years search
            $table->index('production_years', 'idx_products_years');
        });

        Schema::table('brands', function (Blueprint $table) {
            // Index for brand name search
            $table->index('name', 'idx_brands_name');
        });

        Schema::table('car_models', function (Blueprint $table) {
            // Composite index for brand-model queries
            $table->index(['brand_id', 'name'], 'idx_models_brand_name');
        });

        Schema::table('categories', function (Blueprint $table) {
            // Indexes for category queries
            $table->index(['is_active', 'parent_id'], 'idx_categories_active_parent');
            $table->index(['parent_id', 'sort_order'], 'idx_categories_parent_sort');
        });

        Schema::table('product_images', function (Blueprint $table) {
            // Index for primary image queries
            $table->index(['product_id', 'is_primary'], 'idx_images_product_primary');
            $table->index(['product_id', 'sort_order'], 'idx_images_product_sort');
        });

        Schema::table('shopping_cart', function (Blueprint $table) {
            // Indexes for cart queries
            $table->index(['user_id', 'session_id'], 'idx_cart_user_session');
            $table->index('product_id', 'idx_cart_product');
        });

        Schema::table('wishlist', function (Blueprint $table) {
            // Index for wishlist queries
            $table->index('user_id', 'idx_wishlist_user');
            $table->index('product_id', 'idx_wishlist_product');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_brand_active');
            $table->dropIndex('idx_products_category_active');
            $table->dropIndex('idx_products_model_active');
            $table->dropIndex('idx_products_active_stock');
            $table->dropIndex('idx_products_active_created');
            $table->dropIndex('idx_products_price_active');
            $table->dropIndex('idx_products_search');
            $table->dropIndex('idx_products_years');
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->dropIndex('idx_brands_name');
        });

        Schema::table('car_models', function (Blueprint $table) {
            $table->dropIndex('idx_models_brand_name');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('idx_categories_active_parent');
            $table->dropIndex('idx_categories_parent_sort');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->dropIndex('idx_images_product_primary');
            $table->dropIndex('idx_images_product_sort');
        });

        Schema::table('shopping_cart', function (Blueprint $table) {
            $table->dropIndex('idx_cart_user_session');
            $table->dropIndex('idx_cart_product');
        });

        Schema::table('wishlist', function (Blueprint $table) {
            $table->dropIndex('idx_wishlist_user');
            $table->dropIndex('idx_wishlist_product');
        });
    }
};
