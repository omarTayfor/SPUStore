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
            // Add pricing fields
            $table->decimal('sale_price', 10, 2)->nullable()->after('price');
            $table->decimal('cost_price', 10, 2)->nullable()->after('sale_price');
            
            // Add stock management field
            $table->integer('min_stock_level')->default(5)->after('stock_quantity');
            
            // Add indexes for better performance
            $table->index('sale_price', 'idx_products_sale_price');
            $table->index('cost_price', 'idx_products_cost_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_sale_price');
            $table->dropIndex('idx_products_cost_price');
            
            $table->dropColumn([
                'sale_price',
                'cost_price',
                'min_stock_level'
            ]);
        });
    }
};
