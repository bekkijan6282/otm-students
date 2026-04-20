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
        Schema::create('universities', function (Blueprint $table) {
            $table->id();
            $table->integer('viloyat_id')->nullable();
            $table->integer('tuman_id')->nullable();
            $table->text('address')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('name');
            $table->integer('otm_code')->nullable();
            $table->string('type')->nullable();
            $table->string('ownership_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('universities');
    }
};
