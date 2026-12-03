<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 16)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete(); // nursing subject
            $table->foreignId('tutor_id')->nullable()->constrained()->nullOnDelete();
            $table->string('support_type', 32);
            $table->string('turnaround', 16);
            $table->string('title');
            $table->string('course')->nullable();
            $table->string('citation_style', 16)->nullable();
            $table->unsignedInteger('word_count')->default(0);
            $table->text('questions');                 // what the student wants feedback on
            $table->date('due_date')->nullable();      // the student's own submission date, for context
            $table->unsignedInteger('amount_cents');
            $table->string('currency', 3);
            $table->string('status', 32)->default('pending_payment')->index();
            $table->string('stripe_checkout_session_id')->nullable()->unique();
            $table->string('stripe_payment_intent_id')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('due_back_at')->nullable(); // when we promise feedback
            $table->timestamp('delivered_at')->nullable();
            $table->text('feedback_summary')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('integrity_agreed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->morphs('attachable');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('role', 16); // draft, brief, feedback
            $table->string('original_name');
            $table->string('path');
            $table->string('mime', 120)->nullable();
            $table->unsignedInteger('size');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('document_requests');
    }
};
