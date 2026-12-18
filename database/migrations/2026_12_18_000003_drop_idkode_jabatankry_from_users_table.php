<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['IdKode']);
            $table->dropColumn(['IdKode', 'JabatanKry']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('IdKode')->unique()->nullable();
            $table->string('JabatanKry')->nullable();
        });
    }
};
