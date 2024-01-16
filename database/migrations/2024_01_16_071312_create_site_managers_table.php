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
        Schema::create('site_managers', function (Blueprint $table) {
            $table->id();
            $table->string('tag_title_ru')->nullable();
            $table->string('tag_title_en')->nullable();
            $table->string('meta_keywords_ru')->nullable();
            $table->string('meta_keywords_en')->nullable();
            $table->string('meta_description_ru')->nullable();
            $table->string('meta_description_en')->nullable();
            $table->text('google_code_head')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_managers');
    }
};
