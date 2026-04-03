<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultation_requests', function (Blueprint $table) {
            $table->string('research_stage', 100)->nullable()->after('research_topic_id');
            $table->enum('cover_charges', ['Yes', 'No', 'Need more information'])->nullable()->after('urgency_level');
            $table->enum('communication_mode', ['Call', 'WhatsApp', 'Email'])->nullable()->after('cover_charges');
        });
    }

    public function down(): void
    {
        Schema::table('consultation_requests', function (Blueprint $table) {
            $table->dropColumn(['research_stage', 'cover_charges', 'communication_mode']);
        });
    }
};
