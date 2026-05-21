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
        Schema::create('p_lace_cities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('citie_id');
            $table->foreign('citie_id')->references('id')->on('cities');
            $table->string('place_1');
            $table->string('place_2');
            $table->string('place_3');
            $table->string('place_4');
            $table->string('place_5');
            $table->string('place_6')->nullable();
            $table->string('place_7')->nullable();
            $table->string('place_8')->nullable();
            $table->string('place_9')->nullable();
            $table->string('place_10')->nullable();
            $table->string('place_11')->nullable();
            $table->string('place_12')->nullable();
            $table->string('place_13')->nullable();
            $table->string('place_14')->nullable();
            $table->string('place_15')->nullable();
            $table->string('place_16')->nullable();
            $table->string('place_17')->nullable();
            $table->string('place_18')->nullable();
            $table->string('place_19')->nullable();
            $table->string('place_20')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('p_lace_cities');
    }
};
