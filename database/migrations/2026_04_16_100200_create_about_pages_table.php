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
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_title');
            $table->text('hero_title');
            $table->longText('hero_content');
            $table->string('mission_title');
            $table->longText('mission_content');
            $table->string('vision_title');
            $table->longText('vision_content');
            $table->string('team_title');
            $table->json('team_members'); // JSON array of team members
            $table->string('history_title');
            $table->longText('history_content');
            $table->json('key_milestones'); // JSON array of milestones
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};
