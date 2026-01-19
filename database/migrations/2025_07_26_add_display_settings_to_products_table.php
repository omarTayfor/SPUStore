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
            $table->boolean('show_in_homepage')->default(true)->after('is_active');
            $table->boolean('show_in_category')->default(true)->after('show_in_homepage');
            $table->boolean('show_in_search')->default(true)->after('show_in_category');
            $table->boolean('is_featured')->default(false)->after('show_in_search');
            $table->boolean('is_bestseller')->default(false)->after('is_featured');
            $table->boolean('is_new_arrival')->default(false)->after('is_bestseller');
            $table->integer('display_order')->default(0)->after('is_new_arrival');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'show_in_homepage',
                'show_in_category', 
                'show_in_search',
                'is_featured',
                'is_bestseller',
                'is_new_arrival',
                'display_order'
            ]);
        });
    }
};