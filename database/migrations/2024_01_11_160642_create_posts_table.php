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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->integer('sub_category_id')->nullable()->index();
            $table->string('location')->nullable();
            $table->string('title_ru')->nullable();
            $table->string('title_en')->nullable();
            $table->string('slug')->nullable();
            $table->text('description_ru')->nullable();
            $table->text('description_en')->nullable();
            $table->text('except_ru')->nullable();
            $table->text('except_en')->nullable();
            $table->string('url_slug')->nullable();
            $table->string('target_location')->nullable();
            $table->string('status')->nullable();
            $table->integer('disable_comments')->nullable();
            $table->integer('featured')->nullable();
            $table->string('how_to_use')->nullable();
            $table->string('photo')->nullable();
            $table->string('icon')->nullable();

            $table->string('seo_title')->nullable();
            $table->string('seo_description')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->string('seo_tag')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
