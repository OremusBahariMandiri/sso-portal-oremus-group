<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('a05_applications', function (Blueprint $table) {
            // Path di disk "public" (storage/app/public)
            $table->string('image_path')->nullable()->after('icon');
        });
    }

    public function down(): void
    {
        Schema::table('a05_applications', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
    }
};
