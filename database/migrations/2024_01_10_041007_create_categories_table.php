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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable();
            $table->string('name_ru')->nullable();
            $table->string('name_en')->nullable();
            $table->text('description_ru')->nullable();
            $table->text('description_en')->nullable();
            $table->text('except_ru')->nullable();
            $table->text('except_en')->nullable();
            $table->string('status')->nullable();
            $table->integer('popular_category')->nullable();
            $table->integer('popular_asist')->nullable();
            
            $table->string('photo')->nullable();
            $table->string('icon')->nullable();

            // $table->string('seo_title')->nullable();
            // $table->string('seo_description')->nullable();
            // $table->string('seo_keywords')->nullable();
            // $table->string('seo_tag')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
