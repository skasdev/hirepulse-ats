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
Schema::create('job_openings', function (Blueprint $table) {
    $table->id();
    $table->string('title'); // e.g. Sales Executive, Clinic Admin
    $table->string('department')->nullable();
    $table->string('employment_type')->default('Full-Time'); // Full-Time, Part-Time, Internship
    $table->boolean('is_open')->default(true);
    $table->timestamps();
}
);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_openings');
    }
};
