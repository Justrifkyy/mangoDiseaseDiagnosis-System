<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_konsultasi', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_konsultasi')->constrained('konsultasi', 'id_konsultasi')->cascadeOnDelete();
            $table->foreignId('id_gejala')->constrained('data_gejala', 'id_gejala')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_konsultasi');
    }
};
