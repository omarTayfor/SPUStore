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
            // Drop the existing foreign key constraint
            $table->dropForeign(['model_id']);
            
            // Modify the column to be nullable
            $table->foreignId('model_id')->nullable()->change();
            
            // Re-add the foreign key constraint with nullable
            $table->foreign('model_id')->references('id')->on('car_models')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop the nullable foreign key constraint
            $table->dropForeign(['model_id']);
            
            // Modify the column back to not nullable
            $table->foreignId('model_id')->nullable(false)->change();
            
            // Re-add the original foreign key constraint
            $table->foreign('model_id')->references('id')->on('car_models')->onDelete('cascade');
        });
    }
};