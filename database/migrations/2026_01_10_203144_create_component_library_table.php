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
        Schema::create('component_library', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Featured Programs, Testimonials, etc.
            $table->string('slug')->unique(); // featured-programs, testimonials
            $table->string('category'); // sections, widgets, blocks
            $table->string('component_path'); // partials.page-builder.featured-programs
            $table->text('description')->nullable();
            $table->json('default_settings')->nullable(); // Default JSON config
            $table->json('editable_fields')->nullable(); // Which fields admin can edit
            $table->string('preview_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('component_library');
    }
};
