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
        Schema::create('car_generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->foreignId('model_id')->constrained('car_models')->onDelete('cascade');
            $table->string('generation_years'); // مثل: "2010-2012"
            $table->string('generation_display')->nullable(); // للعرض مثل: "الجيل الأول (2010-2012)"
            $table->timestamps();
            
            // فهرس مركب لتحسين الأداء
            $table->index(['brand_id', 'model_id']);
            $table->unique(['brand_id', 'model_id', 'generation_years']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_generations');
    }
};
