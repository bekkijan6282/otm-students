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
        Schema::create('student_job_histories', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id');
            $table->json('self_employed_data')->nullable();
            $table->json('employed_data')->nullable();
            $table->json('entrepreneur_data')->nullable();
            $table->json('diploma_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_job_histories');
    }
};
