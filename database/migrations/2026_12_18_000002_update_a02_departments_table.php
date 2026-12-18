<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('a02_departments', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropColumn(['company_id', 'is_active']);

            $table->string('id_kode')->nullable()->after('id');
            $table->renameColumn('code', 'kode_dep');
            $table->renameColumn('name', 'nama_dep');
            $table->string('singkatan_dep')->nullable()->after('nama_dep');
            $table->string('nama_jbt')->after('singkatan_dep');
            $table->string('singkatan_jbt')->nullable()->after('nama_jbt');
            $table->string('created_by')->nullable()->after('singkatan_jbt');
            $table->string('updated_by')->nullable()->after('created_by');
        });
    }

    public function down(): void
    {
        Schema::table('a02_departments', function (Blueprint $table) {
            $table->dropColumn(['id_kode', 'singkatan_dep', 'nama_jbt', 'singkatan_jbt', 'created_by', 'updated_by']);
            $table->renameColumn('kode_dep', 'code');
            $table->renameColumn('nama_dep', 'name');
            $table->foreignId('company_id')->nullable()->constrained('a01_companies')->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
        });
    }
};
