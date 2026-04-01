<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_request_id')
                ->unique()
                ->constrained('consultation_requests')
                ->cascadeOnDelete();
            $table->foreignId('consultation_slot_id')
                ->constrained('consultation_slots');
            $table->string('consultant_name', 150)->nullable();
            $table->string('meeting_link', 500)->nullable()->comment('For hybrid/online meetings');
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'no_show'])->default('scheduled');
            $table->text('session_notes')->nullable()->comment('Notes taken during/after the session');
            $table->text('outcome')->nullable()->comment('Summary of outcomes/recommendations');
            $table->foreignId('scheduled_by')->constrained('users');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_schedules');
    }
};
