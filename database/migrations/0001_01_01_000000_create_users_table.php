<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Создание таблицы пользователей.
     * Поля идут в порядке объявления — after() здесь не нужен.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();                              // Первичный ключ
            $table->string('login')->unique();         // Уникальный логин (для аутентификации)
            $table->string('full_name');               // ФИО пользователя
            $table->string('phone');                   // Контактный телефон
            $table->string('email')->unique();         // E-mail (уникальный)
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // Таблица для сброса паролей (стандартная, нужна Laravel)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Таблица сессий (нужна для работы auth-системы Laravel)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Откат миграции — удаление всех трёх таблиц.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
