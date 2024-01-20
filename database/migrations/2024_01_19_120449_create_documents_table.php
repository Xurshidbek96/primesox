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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->text('terms_ru')->nullable()->comment('Условия использования');
            $table->text('terms_en')->nullable()->comment('Условия использования');
            $table->text('privacy_policy_ru')->nullable()->comment('Политика конфиденциальности');
            $table->text('privacy_policy_en')->nullable()->comment('Политика конфиденциальности');
            $table->text('cookie_policy_ru')->nullable()->comment('Политика использования файла cookie');
            $table->text('cookie_policy_en')->nullable()->comment('Политика использования файла cookie');
            $table->text('cancellation_policy_ru')->nullable()->comment('Политика возврата и отмены');
            $table->text('cancellation_policy_en')->nullable()->comment('Политика возврата и отмены');
            $table->text('service_level_ru')->nullable()->comment('Соглашение об уровне обслуживания (SLA)');
            $table->text('service_level_en')->nullable()->comment('Соглашение об уровне обслуживания (SLA)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
