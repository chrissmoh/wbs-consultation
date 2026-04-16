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
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->longText('content');
            $table->string('duration');
            $table->decimal('price', 8, 2);
            $table->string('level'); // beginner, intermediate, advanced
            $table->json('modules'); // JSON array of training modules
            $table->json('outcomes'); // JSON array of learning outcomes
            $table->string('instructor_name');
            $table->string('instructor_bio');
            $table->json('schedule'); // JSON array of schedule info
            $table->string('location');
            $table->integer('max_participants');
            $table->integer('current_participants')->default(0);
            $table->string('image_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};
