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
        Schema::create('color_schemes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('description', 255)->nullable();
            $table->boolean('is_active')->default(false);
            $table->boolean('is_default')->default(false);
            $table->json('colors'); // Store all color values as JSON
            $table->json('metadata')->nullable(); // Store additional metadata
            $table->timestamps();
            
            // Indexes
            $table->index('is_active');
            $table->index('is_default');
        });
        
        Schema::create('color_backups', function (Blueprint $table) {
            $table->id();
            $table->string('backup_name', 100);
            $table->string('description', 255)->nullable();
            $table->json('colors');
            $table->json('metadata')->nullable();
            $table->timestamp('created_at');
            
            // Indexes
            $table->index('backup_name');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('color_backups');
        Schema::dropIfExists('color_schemes');
    }
};
