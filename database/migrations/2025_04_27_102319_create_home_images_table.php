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
        Schema::create('home_images', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('text_en')->nullable();
            $table->string('text_ar')->nullable();
            $table->string('link');
            $table->integer('order')->nullable()->default(1);
            $table->boolean('status')->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_images');
    }
};
