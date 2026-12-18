<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('a05_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('base_url');
            $table->string('callback_path')->default('/sso/callback');
            $table->string('icon')->nullable();

            // Koneksi ke database aplikasi tujuan (untuk cek NRK ada/tidak)
            $table->string('db_connection')->default('mysql');
            $table->string('db_host')->nullable();
            $table->string('db_port')->nullable();
            $table->string('db_database')->nullable();
            $table->string('db_username')->nullable();
            $table->text('db_password')->nullable();
            $table->string('db_table')->default('users');
            $table->string('db_identity_column')->default('nrk');

            // Secret untuk sign payload redirect (beda per-aplikasi)
            $table->text('secret_key')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('a05_applications');
    }
};
