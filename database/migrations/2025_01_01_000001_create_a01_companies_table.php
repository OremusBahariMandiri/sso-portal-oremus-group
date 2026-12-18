<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('a01_companies', function (Blueprint $table) {
            $table->id();
            $table->string('IdKode')->unique();
            $table->string('NamaPrsh');
            $table->text('AlamatPrsh')->nullable();
            $table->string('TelpPrsh')->nullable();
            $table->string('TelpPrsh2')->nullable();
            $table->string('EmailPrsh')->nullable();
            $table->string('EmailPrsh2')->nullable();
            $table->string('WebPrsh')->nullable();
            $table->date('TglBerdiri')->nullable();
            $table->string('BidangUsh')->nullable();
            $table->string('IzinUsh')->nullable();
            $table->string('GolonganUsh')->nullable();
            $table->string('DirekturUtm')->nullable();
            $table->string('Direktur')->nullable();
            $table->string('KomisarisUtm')->nullable();
            $table->string('Komisaris')->nullable();
            $table->foreignId('parent_company_id')->nullable()->constrained('a01_companies')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('a01_companies');
    }
};
