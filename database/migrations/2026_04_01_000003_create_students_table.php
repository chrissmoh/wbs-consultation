<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 150);
            $table->string('email', 150)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('matric_number', 50)->nullable()->unique();
            $table->string('program', 150)->comment('Masters program name');
            $table->string('faculty', 150)->nullable();
            $table->string('university', 200)->nullable();
            $table->string('supervisor_name', 150)->nullable();
            $table->year('enrollment_year')->nullable();
            $table->timestamps();

            $table->index('email');
            $table->index('matric_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
