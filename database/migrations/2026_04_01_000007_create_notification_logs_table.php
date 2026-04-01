<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_request_id')
                ->constrained('consultation_requests')
                ->cascadeOnDelete();
            $table->enum('type', ['confirmation', 'reminder', 'status_update', 'cancellation', 'completion']);
            $table->enum('channel', ['email', 'sms'])->default('email');
            $table->string('recipient_email', 150);
            $table->string('recipient_name', 150);
            $table->string('subject', 300);
            $table->text('body');
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
