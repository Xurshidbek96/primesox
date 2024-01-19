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
            $table->text('terms')->nullable()->comment('Условия использования');
            $table->text('privacy_policy')->nullable()->comment('Политика конфиденциальности');
            $table->text('cookie_policy')->nullable()->comment('Политика использования файла cookie');
            $table->text('cancellation_policy')->nullable()->comment('Политика возврата и отмены');
            $table->text('service_level')->nullable()->comment('Соглашение об уровне обслуживания (SLA)');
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
