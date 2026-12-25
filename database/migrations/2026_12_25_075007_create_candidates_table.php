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
Schema::create('candidates', function (Blueprint $table) {
    $table->id();
    $table->foreignId('job_opening_id')->constrained()->cascadeOnDelete();
    $table->string('full_name');
    $table->string('email')->nullable();
    $table->string('phone');
    $table->string('source')->default('JobStreet'); // JobStreet, Indeed, WOBB, FastJobs, Facebook, Referral
    $table->string('stage')->default('Applied'); // Applied, Screening, Interview 1, Interview 2, Offer Sent, Hired, KIV, Rejected
    $table->string('resume_path')->nullable();
    $table->string('assigned_to')->nullable(); // HR recruiter name
    $table->date('next_follow_up')->nullable();
    $table->text('summary_notes')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
