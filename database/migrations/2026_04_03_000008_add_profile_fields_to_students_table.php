<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('region', 100)->nullable()->after('program');
            $table->string('district', 100)->nullable()->after('region');
            $table->string('location_description', 500)->nullable()->after('district');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['region', 'district', 'location_description']);
        });
    }
};
