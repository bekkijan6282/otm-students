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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->integer('viloyat_id')->nullable();
            $table->integer('tuman_id')->nullable();
            $table->integer('maxalla_id')->nullable();
            $table->integer('sector')->nullable();
            $table->integer('university_id')->nullable();
            $table->integer('university_faculty_id')->nullable();
//            $table->integer('dean_office_id')->nullable();
            $table->integer('faculty_id')->nullable();
            $table->string('full_name');
            $table->string('username')->unique();
            $table->string('email')->nullable()->unique();
            $table->string('phone_number')->nullable();
            $table->string('passport_pin')->nullable();
            $table->string('passport_serial')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
