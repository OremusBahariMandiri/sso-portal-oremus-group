<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('a07_application_environments', function (Blueprint $table) {
            // Koneksi tambahan (JSON terenkripsi); kolom db_* tetap menjadi koneksi utama
            $table->text('extra_db_connections')->nullable()->after('db_identity_column');
        });
    }

    public function down(): void
    {
        Schema::table('a07_application_environments', function (Blueprint $table) {
            $table->dropColumn('extra_db_connections');
        });
    }
};
