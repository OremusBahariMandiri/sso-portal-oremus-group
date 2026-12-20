<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('a08_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            // Salinan nama, supaya log tetap terbaca setelah user atau aplikasinya dihapus
            $table->string('nrk');
            $table->string('user_name');
            $table->string('activity', 20);
            $table->foreignId('application_id')->nullable()->constrained('a05_applications')->nullOnDelete();
            $table->string('application_name')->nullable();
            $table->string('environment')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('a08_activity_logs');
    }
};
