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
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->string('page_slug'); // home, about, contact, {department-slug}
            $table->foreignId('component_id')->constrained('component_library')->onDelete('cascade');
            $table->json('settings')->nullable(); // Custom settings for this instance
            $table->json('content')->nullable(); // Actual content (title, subtitle, items, etc.)
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->string('section_id')->nullable(); // Unique identifier for this section instance
            $table->timestamps();

            $table->index(['page_slug', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_sections');
    }
};
