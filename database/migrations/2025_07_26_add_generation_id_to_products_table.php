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
            $table->foreignId('generation_id')->nullable()->after('model_id')
                  ->constrained('car_generations')->onDelete('set null');
            
            // إضافة فهرس للأداء
            $table->index('generation_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['generation_id']);
            $table->dropIndex(['generation_id']);
            $table->dropColumn('generation_id');
        });
    }
};