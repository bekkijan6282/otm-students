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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->integer('author_id')->nullable();
            $table->integer('status_id')->default(1);
            $table->integer('region_id')->default(1);
            $table->integer('district_id')->nullable();
            $table->integer('maxalla_id')->default(1);
            $table->string('university_id')->nullable();
            $table->string('full_name')->nullable();
            $table->string('f_name')->nullable();
            $table->string('l_name')->nullable();
            $table->string('m_name')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('edu_type')->nullable();
            $table->text('speciality')->nullable();
            $table->string('pinfl')->nullable();
            $table->string('passport_serial')->nullable();
            $table->string('degree_name')->nullable();
            $table->string('edu_form_name')->nullable();
            $table->string('diploma_given_date')->nullable();
            $table->string('birthday')->nullable();
            $table->string('gender')->nullable();
            $table->string('hudud')->nullable();
            $table->string('tuman')->nullable();
            $table->string('otm_nomi')->nullable();
            $table->string('otm_hududi')->nullable();
            $table->boolean('is_other_otm')->nullable();
            $table->string('company_stir')->nullable();
            $table->text('company_name')->nullable();
            $table->text('rank')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
