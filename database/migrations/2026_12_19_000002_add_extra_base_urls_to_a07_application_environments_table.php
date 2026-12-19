<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('a07_application_environments', function (Blueprint $table) {
            // Daftar URL tambahan (JSON); base_url tetap menjadi URL utama
            $table->text('extra_base_urls')->nullable()->after('base_url');
        });
    }

    public function down(): void
    {
        Schema::table('a07_application_environments', function (Blueprint $table) {
            $table->dropColumn('extra_base_urls');
        });
    }
};
