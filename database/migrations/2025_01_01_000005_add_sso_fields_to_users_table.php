<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('IdKode')->unique()->nullable();
            $table->string('NrkKry')->unique()->nullable();
            $table->foreignId('company_id')->nullable()->constrained('a01_companies')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('a02_departments')->nullOnDelete();
            $table->string('JabatanKry')->nullable();
            $table->foreignId('wilker_id')->nullable()->constrained('a03_wilker')->nullOnDelete();
            $table->foreignId('unit_kerja_id')->nullable()->constrained('a04_unit_kerja')->nullOnDelete();
            $table->boolean('is_admin')->default(false);
            $table->string('otp_secret')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'IdKode', 'NrkKry', 'company_id', 'department_id', 'JabatanKry',
                'wilker_id', 'unit_kerja_id', 'is_admin', 'otp_secret', 'is_active',
                'last_login_at', 'created_by', 'updated_by',
            ]);
        });
    }
};
