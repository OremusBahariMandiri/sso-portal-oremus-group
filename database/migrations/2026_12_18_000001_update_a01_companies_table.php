<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('a01_companies', function (Blueprint $table) {
            $table->string('SingkatanPrsh', 20)->nullable()->after('NamaPrsh');
        });

        Schema::table('a01_companies', function (Blueprint $table) {
            $table->dropForeign(['parent_company_id']);
            $table->dropColumn('parent_company_id');
        });
    }

    public function down(): void
    {
        Schema::table('a01_companies', function (Blueprint $table) {
            $table->dropColumn('SingkatanPrsh');
            $table->foreignId('parent_company_id')->nullable()->constrained('a01_companies')->nullOnDelete();
        });
    }
};
