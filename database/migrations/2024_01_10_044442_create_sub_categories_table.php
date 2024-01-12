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
        Schema::create('sub_categories', function (Blueprint $table) {
            $table->id();
            $table->integer('category_id')->index();
            $table->string('slug')->nullable();
            $table->text('body_ru')->nullable();
            $table->text('body_en')->nullable();
            $table->text('except_ru')->nullable();
            $table->text('except_en')->nullable();
            $table->string('url_slug')->nullable();
            $table->integer('disable_comments')->nullable();
            $table->integer('featured')->nullable();
            $table->string('status')->nullable();
            $table->string('how_to_use')->nullable();
            $table->string('photo')->nullable();
            $table->string('icon')->nullable();

            $table->string('seo_title')->nullable();
            $table->string('seo_description')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->string('seo_tag')->nullable();

            $table->string('name_ru')->nullable();
            $table->string('name_en')->nullable();
            $table->string('title_ru')->nullable();
            $table->string('title_en')->nullable();
            $table->string('description_ru')->nullable();
            $table->string('description_en')->nullable();
            $table->string('check_list')->nullable();
            $table->string('imageProduct')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_categories');
    }
};
