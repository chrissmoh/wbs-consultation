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
        Schema::create('home_pages', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->string('hero_button_text');
            $table->string('hero_button_link');
            $table->text('about_section_title');
            $table->longText('about_section_content');
            $table->string('services_title');
            $table->json('services_items'); // JSON array of services
            $table->string('testimonials_title');
            $table->json('testimonials'); // JSON array of testimonials
            $table->string('stats_title');
            $table->json('stats_items'); // JSON array of statistics
            $table->text('cta_title');
            $table->text('cta_content');
            $table->string('cta_button_text');
            $table->string('cta_button_link');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_pages');
    }
};
