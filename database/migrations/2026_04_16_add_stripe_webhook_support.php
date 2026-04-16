<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('stripe_payment_intent_id')->nullable()->after('stripe_payment_id');
            $table->string('stripe_customer_id')->nullable()->after('stripe_payment_intent_id');
            $table->text('stripe_receipt_url')->nullable()->after('stripe_customer_id');
            $table->index(['stripe_session_id', 'stripe_payment_intent_id']);
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['stripe_session_id', 'stripe_payment_intent_id']);
            $table->dropColumn(['stripe_payment_intent_id', 'stripe_customer_id', 'stripe_receipt_url']);
        });
    }
};
