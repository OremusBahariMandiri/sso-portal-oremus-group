<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const MOVED = [
        'base_url', 'callback_path', 'db_connection', 'db_host', 'db_port', 'db_database',
        'db_username', 'db_password', 'db_table', 'db_identity_column', 'secret_key',
    ];

    public function up(): void
    {
        Schema::create('a07_application_environments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('a05_applications')->cascadeOnDelete();
            $table->string('environment', 50);
            $table->string('base_url');
            $table->string('callback_path')->default('/sso/callback');

            // Koneksi ke database aplikasi tujuan (untuk cek NRK ada/tidak)
            $table->string('db_connection')->default('mysql');
            $table->string('db_host')->nullable();
            $table->string('db_port')->nullable();
            $table->string('db_database')->nullable();
            $table->string('db_username')->nullable();
            $table->text('db_password')->nullable();
            $table->string('db_table')->default('users');
            $table->string('db_identity_column')->default('nrk');

            // Secret untuk sign payload redirect (beda per environment)
            $table->text('secret_key')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['application_id', 'environment'], 'a07_app_env_unique');
        });

        // Konfigurasi yang sudah ada menjadi production. Kolom terenkripsi
        // disalin mentah, jadi secret dan password tidak berubah.
        foreach (DB::table('a05_applications')->orderBy('id')->get() as $app) {
            $row = ['application_id' => $app->id, 'environment' => 'production', 'is_active' => true];
            foreach (self::MOVED as $column) {
                $row[$column] = $app->{$column};
            }
            DB::table('a07_application_environments')->insert($row + [
                'created_at' => $app->created_at,
                'updated_at' => $app->updated_at,
            ]);
        }

        Schema::table('a05_applications', function (Blueprint $table) {
            $table->dropColumn(self::MOVED);
        });
    }

    /**
     * Mengembalikan konfigurasi production ke a05_applications. Konfigurasi
     * environment lain hilang karena skema lama hanya menampung satu.
     */
    public function down(): void
    {
        Schema::table('a05_applications', function (Blueprint $table) {
            $table->string('base_url')->default('');
            $table->string('callback_path')->default('/sso/callback');
            $table->string('db_connection')->default('mysql');
            $table->string('db_host')->nullable();
            $table->string('db_port')->nullable();
            $table->string('db_database')->nullable();
            $table->string('db_username')->nullable();
            $table->text('db_password')->nullable();
            $table->string('db_table')->default('users');
            $table->string('db_identity_column')->default('nrk');
            $table->text('secret_key')->nullable();
        });

        foreach (DB::table('a07_application_environments')->where('environment', 'production')->get() as $env) {
            $row = [];
            foreach (self::MOVED as $column) {
                $row[$column] = $env->{$column};
            }
            DB::table('a05_applications')->where('id', $env->application_id)->update($row);
        }

        Schema::dropIfExists('a07_application_environments');
    }
};
