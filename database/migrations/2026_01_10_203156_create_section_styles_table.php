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
        Schema::create('section_styles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_section_id')->constrained('page_sections')->onDelete('cascade');
            $table->json('colors')->nullable(); // Background, text, accent colors
            $table->json('fonts')->nullable(); // Font family, sizes, weights
            $table->json('spacing')->nullable(); // Padding, margins
            $table->json('layout')->nullable(); // Grid, flex settings
            $table->string('background_image')->nullable();
            $table->string('background_type')->default('solid'); // solid, gradient, image
            $table->json('custom_css')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_styles');
    }
};
