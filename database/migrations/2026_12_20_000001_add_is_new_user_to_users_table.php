<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Default true: semua user yang sudah ada (password masih NRK) maupun yang
     * diimpor nanti wajib setup akun dulu. Admin dikecualikan.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_new_user')->default(true)->after('is_active');
        });

        DB::table('users')->where('is_admin', true)->update(['is_new_user' => false]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_new_user');
        });
    }
};
