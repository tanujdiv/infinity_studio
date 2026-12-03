<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name')->default('INFINITY');
            $table->string('brand_subname')->default('Studios Lush');
            $table->string('logo')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('location_text')->nullable();
            $table->string('offer_badge_text')->nullable();
            $table->string('discount_percent', 20)->default('20%');
            $table->string('referral_percent', 20)->default('5%');
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('working_hours')->nullable();
            $table->string('footer_copyright')->nullable();
            $table->string('footer_tagline')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};