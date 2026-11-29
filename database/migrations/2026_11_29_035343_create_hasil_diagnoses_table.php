<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_diagnosis', function (Blueprint $table) {
            $table->id('id_hasil');
            $table->foreignId('id_konsultasi')->unique()->constrained('konsultasi', 'id_konsultasi')->cascadeOnDelete();
            $table->foreignId('id_penyakit')->nullable()->constrained('data_penyakit', 'id_penyakit')->nullOnDelete();
            $table->decimal('nilai_probabilitas', 6, 5)->default(0);
            $table->json('skor_detail')->nullable();
            $table->boolean('tersimpan_riwayat')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_diagnosis');
    }
};
