<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultation_requests', function (Blueprint $table) {
            $table->string('public_token', 64)->nullable()->after('reference_number');
        });

        DB::table('consultation_requests')->orderBy('id')->select(['id'])->chunkById(200, function ($rows): void {
            foreach ($rows as $row) {
                DB::table('consultation_requests')
                    ->where('id', $row->id)
                    ->update(['public_token' => Str::random(40)]);
            }
        });

        Schema::table('consultation_requests', function (Blueprint $table) {
            $table->unique('public_token');
        });
    }

    public function down(): void
    {
        Schema::table('consultation_requests', function (Blueprint $table) {
            $table->dropUnique(['public_token']);
            $table->dropColumn('public_token');
        });
    }
};
