<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number', 20)->unique()->comment('Auto-generated reference e.g. WBS-2026-0001');
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('research_topic_id')->constrained('research_topics');
            $table->string('research_title', 300);
            $table->text('consultation_purpose')->comment('What help the student needs');
            $table->text('current_chapter')->nullable()->comment('Current chapter/stage of research');
            $table->date('preferred_date')->nullable();
            $table->enum('preferred_time', ['morning', 'afternoon', 'evening'])->nullable();
            $table->enum('urgency_level', ['low', 'medium', 'high'])->default('medium');
            $table->enum('status', [
                'pending',
                'under_review',
                'approved',
                'scheduled',
                'completed',
                'cancelled',
                'no_show',
            ])->default('pending');
            $table->text('student_message')->nullable()->comment('Additional message from student');
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('urgency_level');
            $table->index('preferred_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_requests');
    }
};
