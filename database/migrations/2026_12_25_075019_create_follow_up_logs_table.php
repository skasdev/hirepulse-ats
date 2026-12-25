<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('follow_up_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
    $table->string('handled_by'); // HR staff name
    $table->string('channel')->default('Call'); // Call, WhatsApp, Email, Interview
    $table->string('outcome'); // Answered, No Answer, Callback Requested, Interview Scheduled, etc.
    $table->text('notes')->nullable();
    $table->date('next_follow_up_date')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('follow_up_logs');
    }
};
