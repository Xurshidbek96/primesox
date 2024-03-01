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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('surname')->nullable();
            $table->string('telegram')->nullable();
            $table->string('status')->nullable();
            $table->string('type')->nullable();
            $table->decimal('balance')->default(0);
            $table->integer('refs')->default(0);
            $table->string('ref_id')->nullable()->unique();
            $table->decimal('ref_amount')->default(0);
            $table->string('gander')->nullable();
            $table->string('email')->unique();
            $table->string('api_key')->unique();
            $table->string('proxy_login')->unique();
            $table->string('proxy_password')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->integer('block_account')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
