<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hero_sliders', function (Blueprint $table) {
            $table->id();
            $table->string('badge_text')->nullable();
            $table->string('heading_prefix')->nullable();
            $table->string('heading_highlight')->nullable();
            $table->string('heading_suffix')->nullable();
            $table->text('description')->nullable();
            $table->string('image_path');
            $table->string('cta_text')->nullable();
            $table->string('cta_route')->nullable();
            $table->string('cta_icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_sliders');
    }
};