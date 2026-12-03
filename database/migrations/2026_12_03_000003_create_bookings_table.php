<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 16)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->string('session_type', 32);
            $table->unsignedTinyInteger('hours');
            $table->dateTime('scheduled_at');
            $table->string('timezone', 64);
            $table->string('topic');
            $table->text('notes')->nullable();
            $table->unsignedInteger('rate_cents');
            $table->unsignedInteger('amount_cents');
            $table->string('currency', 3);
            $table->string('status', 32)->default('pending_payment')->index();
            $table->string('stripe_checkout_session_id')->nullable()->unique();
            $table->string('stripe_payment_intent_id')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('meeting_link')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('integrity_agreed_at')->nullable();
            $table->timestamps();

            $table->index('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
