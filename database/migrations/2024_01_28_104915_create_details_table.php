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
        Schema::create('details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('cat_id');
            $table->foreign('cat_id')->references('id')->on('cats');
            $table->string('Duration');
            $table->string('Tour_Availability')->nullable();
            $table->string('Location');
            $table->string('Pickup');
            $table->string('Type');
            $table->string('inc_1');
            $table->string('inc_2');
            $table->string('inc_3');
            $table->string('inc_4');
            $table->string('inc_5')->nullable();
            $table->string('inc_6')->nullable();
            $table->string('inc_7')->nullable();
            $table->string('inc_8')->nullable();
            $table->string('inc_9')->nullable();
            $table->string('inc_10')->nullable();
            $table->string('inc_11')->nullable();
            $table->string('inc_12')->nullable();
            $table->string('exc_1');
            $table->string('exc_2');
            $table->string('exc_3')->nullable();
            $table->string('exc_4')->nullable();
            $table->string('exc_5')->nullable();
            $table->string('exc_6')->nullable();
            $table->string('Availability')->nullable();
            $table->string('name');
            $table->text('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('details');
    }
};
